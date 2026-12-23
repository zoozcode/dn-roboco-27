<?php

namespace App\Http\Controllers;

use App\Events\SkorBerubah;
use App\Models\Pertandingan;
use App\Services\BabakGugurService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BabakGugurController extends Controller
{
    private const KATEGORI = ['Robot Sumo', 'Robot Soccer'];

    public function __construct(private BabakGugurService $service) {}

    private function kategori(Request $request): string
    {
        $k = $request->input('kategori', self::KATEGORI[0]);

        return in_array($k, self::KATEGORI, true) ? $k : self::KATEGORI[0];
    }

    private function kembali(string $kategori, string $tipe, string $pesan)
    {
        return redirect('/babak-gugur?kategori=' . urlencode($kategori))->with($tipe, $pesan);
    }

    // ================= HALAMAN =================
    public function index(Request $request)
    {
        $kategori = $this->kategori($request);
        $q = $this->service->kualifikan($kategori);

        $gugur = Pertandingan::where('kategori', $kategori)->where('tahap', '!=', 'grup')
            ->with(['timA', 'timB', 'wasit'])->orderBy('id')->get();
        $ada = $gugur->isNotEmpty();

        // Kolom bagan (juara 3 diletakkan di bawah final)
        $kolom = collect(BabakGugurService::URUTAN)->reject(fn ($t) => $t === 'juara3')->map(fn ($t) => [
            'tahap' => $t,
            'judul' => BabakGugurService::JUDUL[$t],
            'laga'  => $gugur->where('tahap', $t)->sortBy('posisi')->values(),
        ])->filter(fn ($k) => $k['laga']->isNotEmpty())->values();

        $juara3 = $gugur->firstWhere('tahap', 'juara3');
        $final  = $gugur->firstWhere('tahap', 'final');

        // Keterangan lawan yang belum diketahui: "Pemenang QF1"
        $sumber = [];
        foreach ($gugur as $m) {
            if ($m->menang_ke_id) {
                $sumber[$m->menang_ke_id . ':' . $m->menang_ke_slot] = 'Pemenang ' . $m->kode();
            }
            if ($m->kalah_ke_id) {
                $sumber[$m->kalah_ke_id . ':' . $m->kalah_ke_slot] = 'Kalah ' . $m->kode();
            }
        }

        // Pratinjau pasangan sebelum generate
        $pratinjau = [];
        if (! $ada && ! $q['masalah']) {
            $peta = [];
            foreach ($q['grups'] as $g) {
                $peta[$g['juara']['id']]  = [$g['nama'] . '1', $g['juara']['nama']];
                $peta[$g['runner']['id']] = [$g['nama'] . '2', $g['runner']['nama']];
            }
            $rencana = BabakGugurService::rancang(
                array_map(fn ($g) => [$g['juara']['id'], $g['runner']['id']], $q['grups'])
            );
            $tahapAwal = $rencana[0]['tahap'];
            foreach ($rencana as $r) {
                if ($r['tahap'] === $tahapAwal) {
                    $pratinjau[] = ['kode' => strtoupper($r['tahap']) . $r['posisi'], 'a' => $peta[$r['a']], 'b' => $peta[$r['b']]];
                }
            }
        }

        // Data bagan ala poster: separuh pertandingan tiap ronde ke kiri, separuhnya ke kanan
        $putaran = $kolom->reject(fn ($k) => $k['tahap'] === 'final')->values();
        $kiri = $putaran->map(fn ($k) => ['judul' => $k['judul'], 'laga' => $k['laga']->take(intdiv($k['laga']->count(), 2))->values()])->all();
        $kanan = $putaran->map(fn ($k) => ['judul' => $k['judul'], 'laga' => $k['laga']->slice(intdiv($k['laga']->count(), 2))->values()])->all();
        $barisAwal = max(1, count($kiri) ? $kiri[0]['laga']->count() : 1);
        $namaJuara = ($final && $final->status === 'finished' && $final->pemenang_id)
            ? ((int) $final->pemenang_id === (int) $final->tim_a_id ? $final->timA : $final->timB)?->nama_tim
            : null;

        $sudahMulai = $gugur->where('status', '!=', 'scheduled')->isNotEmpty();
        $langkah = $ada ? 4 : ($q['masalah'] ? 1 : 3);
        if ($ada && $final && $final->status === 'finished') {
            $langkah = 5; // selesai
        }

        return view('Admin.babak-gugur', [
            'kategori'       => $kategori,
            'daftarKategori' => self::KATEGORI,
            'q'              => $q,
            'ada'            => $ada,
            'kolom'          => $kolom,
            'juara3'         => $juara3,
            'final'          => $final,
            'sumber'         => $sumber,
            'kiri'           => $kiri,
            'kanan'          => $kanan,
            'barisAwal'      => $barisAwal,
            'namaJuara'      => $namaJuara,
            'daftarLaga'     => $gugur,
            'pratinjau'      => $pratinjau,
            'sudahMulai'     => $sudahMulai,
            'langkah'        => $langkah,
            'jumlahLaga'     => $gugur->count(),
            'selesaiLaga'    => $gugur->where('status', 'finished')->count(),
        ]);
    }

    // ================= GENERATE =================
    public function generate(Request $request)
    {
        $request->validate([
            'mulai'  => 'nullable|date',
            'durasi' => 'nullable|integer|min:1|max:240',
            'jeda'   => 'nullable|integer|min:0|max:240',
        ]);
        $kategori = $this->kategori($request);

        if (Pertandingan::where('kategori', $kategori)->where('tahap', '!=', 'grup')->exists()) {
            return $this->kembali($kategori, 'error', 'Babak gugur ' . $kategori . ' sudah dibuat. Hapus dulu kalau ingin membuat ulang.');
        }

        $q = $this->service->kualifikan($kategori);
        if ($q['masalah']) {
            return $this->kembali($kategori, 'error', $q['masalah']);
        }

        $rencana = BabakGugurService::rancang(
            array_map(fn ($g) => [$g['juara']['id'], $g['runner']['id']], $q['grups']),
            $request->boolean('juara3')
        );

        $mulai  = $request->filled('mulai')
            ? Carbon::parse($request->mulai, 'Asia/Jakarta')->setTimezone(config('app.timezone'))
            : null;
        $durasi = (int) ($request->durasi ?: 15);
        $jeda   = (int) ($request->jeda ?? 5);

        DB::transaction(function () use ($rencana, $kategori, $mulai, $durasi, $jeda) {
            $id = [];
            foreach ($rencana as $i => $r) {
                $m = Pertandingan::create([
                    'kategori' => $kategori,
                    'tahap'    => $r['tahap'],
                    'ronde'    => array_search($r['tahap'], BabakGugurService::URUTAN, true) + 1,
                    'posisi'   => $r['posisi'],
                    'tim_a_id' => $r['a'],
                    'tim_b_id' => $r['b'],
                    'jadwal'   => $mulai ? $mulai->copy()->addMinutes($i * ($durasi + $jeda)) : null,
                    'durasi'   => $durasi,
                    'status'   => 'scheduled',
                ]);
                $id[$r['tahap'] . '-' . $r['posisi']] = $m->id;
            }

            foreach ($rencana as $r) {
                $ubah = [];
                if ($r['menang_ke']) {
                    $ubah['menang_ke_id']   = $id[$r['menang_ke']['tahap'] . '-' . $r['menang_ke']['posisi']];
                    $ubah['menang_ke_slot'] = $r['menang_ke']['slot'];
                }
                if ($r['kalah_ke']) {
                    $ubah['kalah_ke_id']   = $id[$r['kalah_ke']['tahap'] . '-' . $r['kalah_ke']['posisi']];
                    $ubah['kalah_ke_slot'] = $r['kalah_ke']['slot'];
                }
                if ($ubah) {
                    Pertandingan::whereKey($id[$r['tahap'] . '-' . $r['posisi']])->update($ubah);
                }
            }
        });

        $this->siarkan($kategori);

        return $this->kembali($kategori, 'success', count($rencana) . ' pertandingan babak gugur ' . $kategori . ' berhasil dibuat. Lanjutkan dengan menugaskan wasit.');
    }

    // ================= HAPUS =================
    public function hapus(Request $request)
    {
        $kategori = $this->kategori($request);
        $gugur = Pertandingan::where('kategori', $kategori)->where('tahap', '!=', 'grup');

        if ((clone $gugur)->where('status', '!=', 'scheduled')->exists()) {
            return $this->kembali($kategori, 'error', 'Ada pertandingan babak gugur yang sudah dimulai atau selesai, jadi tidak bisa dihapus.');
        }

        $gugur->delete();
        $this->siarkan($kategori);

        return $this->kembali($kategori, 'success', 'Babak gugur ' . $kategori . ' dihapus. Hasil babak grup tidak berubah.');
    }

    private function siarkan(string $kategori): void
    {
        SkorPublikController::lupakanCache();

        try {
            SkorBerubah::dispatch($kategori);
        } catch (\Throwable $e) {
            report($e); // Reverb mati tidak boleh menggagalkan aksi admin
        }
    }
}
