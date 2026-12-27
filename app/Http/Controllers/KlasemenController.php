<?php

namespace App\Http\Controllers;

use App\Events\SkorBerubah;
use App\Models\Grup;
use App\Models\Pertandingan;
use App\Services\KlasemenService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class KlasemenController extends Controller
{
    private const KATEGORI = ['Robot Sumo', 'Robot Soccer'];

    private function kategori(Request $request): string
    {
        $k = $request->input('kategori', $request->query('kategori'));

        return in_array($k, self::KATEGORI, true) ? $k : self::KATEGORI[0];
    }

    private function kembali(string $kategori, string $tipe, string $pesan)
    {
        return redirect('/klasemen?kategori=' . urlencode($kategori))->with($tipe, $pesan);
    }

    private function gugurSudahAda(string $kategori): bool
    {
        return Pertandingan::where('kategori', $kategori)->where('tahap', '!=', 'grup')->exists();
    }

    public function index(Request $request, KlasemenService $klasemen)
    {
        $kategori = $this->kategori($request);
        $data = $klasemen->hitung($kategori);

        return view('Admin.klasemen', [
            'kategori'       => $kategori,
            'daftarKategori' => self::KATEGORI,
            'data'           => $data,
            'lolosPerGrup'   => KlasemenService::LOLOS,
            'semuaTuntas'    => $data->isNotEmpty() && $data->every(fn ($d) => $d['tuntas']),
            'totalSelesai'   => $data->sum('selesai'),
            'totalLaga'      => $data->sum('total'),
            'aturan'         => KlasemenService::aturan($kategori === 'Robot Sumo'),
            'gugurAda'       => $this->gugurSudahAda($kategori),
        ]);
    }

    /** Undi tim yang peringkatnya masih sama persis (setelah poin, selisih, skor masuk, dan head-to-head). */
    public function undi(Request $request, KlasemenService $klasemen)
    {
        $kategori = $this->kategori($request);
        $request->validate(['grup_id' => 'required|integer']);

        $grup = Grup::where('kategori', $kategori)->find($request->grup_id);
        if (! $grup) {
            return $this->kembali($kategori, 'error', 'Grup tidak ditemukan.');
        }
        if ($this->gugurSudahAda($kategori)) {
            return $this->kembali($kategori, 'error', 'Babak gugur sudah dibuat, jadi undian dikunci. Hapus babak gugur dulu bila ingin mengundi ulang.');
        }

        $d = $klasemen->hitung($kategori)->first(fn ($x) => $x['grup']->id === $grup->id);
        if (! $d || ! $d['tuntas']) {
            return $this->kembali($kategori, 'error', 'Undian baru bisa dilakukan setelah semua pertandingan grup selesai.');
        }
        if (! $d['perluUndian']) {
            return $this->kembali($kategori, 'error', 'Tidak ada tim yang perlu diundi di Grup ' . $grup->nama . '.');
        }

        $ringkas = [];
        DB::transaction(function () use ($d, $grup, &$ringkas) {
            foreach ($d['seriUndian'] as $kelompok) {
                $acak = collect($kelompok)->shuffle()->values();
                foreach ($acak as $i => $tim) {
                    DB::table('grup_tim')->where('grup_id', $grup->id)->where('registrasi_id', $tim['id'])->update(['undian' => $i + 1]);
                }
                $ringkas[] = $acak->pluck('nama')->implode(' > ');
            }
        });

        $this->siarkan($kategori);

        return $this->kembali($kategori, 'success', 'Undian Grup ' . $grup->nama . ' selesai. Urutan: ' . implode('; ', $ringkas) . '.');
    }

    /** Buat laga penentu untuk tim yang masih sama persis (Sumo: Best of Three, Soccer: 1 ronde 2 menit lalu adu penalti). Hasilnya hanya menentukan peringkat. */
    public function buatPenentu(Request $request, KlasemenService $klasemen)
    {
        $kategori = $this->kategori($request);
        $request->validate(['grup_id' => 'required|integer']);

        if (! Schema::hasColumn('pertandingans', 'penentu')) {
            return $this->kembali($kategori, 'error', 'Jalankan "php artisan migrate" dulu (kolom penentu belum ada).');
        }
        if ($this->gugurSudahAda($kategori)) {
            return $this->kembali($kategori, 'error', 'Babak gugur sudah dibuat, jadi laga penentu tidak bisa ditambah.');
        }

        $grup = Grup::where('kategori', $kategori)->find($request->grup_id);
        $d    = $grup ? $klasemen->hitung($kategori)->first(fn ($x) => $x['grup']->id === $grup->id) : null;
        if (! $d || ! $d['tuntas']) {
            return $this->kembali($kategori, 'error', 'Laga penentu baru bisa dibuat setelah semua pertandingan grup selesai.');
        }
        if (! $d['perluPenentu']) {
            return $this->kembali($kategori, 'error', 'Tidak ada tim yang perlu laga penentu di Grup ' . $grup->nama . '.');
        }

        $baru = 0;
        DB::transaction(function () use ($d, $grup, $kategori, &$baru) {
            $ronde = (int) Pertandingan::where('grup_id', $grup->id)->max('ronde');
            foreach ($d['penentu'] as $p) {
                if ($p['laga']) {
                    continue;   // sudah dibuat
                }
                Pertandingan::create([
                    'kategori' => $kategori, 'tahap' => 'grup', 'grup_id' => $grup->id, 'ronde' => ++$ronde,
                    'tim_a_id' => $p['a']['id'], 'tim_b_id' => $p['b']['id'],
                    'status'   => 'scheduled', 'penentu' => true,
                ]);
                $baru++;
            }
        });

        $this->siarkan($kategori);

        return $this->kembali($kategori, 'success', $baru
            ? $baru . ' laga penentu dibuat untuk Grup ' . $grup->nama . '. Tugaskan wasit dan jadwalkan seperti pertandingan biasa.'
            : 'Laga penentu sudah dibuat. Selesaikan dulu pertandingannya.');
    }

    /** Hapus hasil undian satu grup (hanya bila babak gugur belum dibuat). */
    public function batalUndi(Request $request)
    {
        $kategori = $this->kategori($request);
        $request->validate(['grup_id' => 'required|integer']);

        if ($this->gugurSudahAda($kategori)) {
            return $this->kembali($kategori, 'error', 'Babak gugur sudah dibuat, jadi undian dikunci.');
        }

        $grup = Grup::where('kategori', $kategori)->find($request->grup_id);
        if ($grup) {
            DB::table('grup_tim')->where('grup_id', $grup->id)->update(['undian' => null]);
            $this->siarkan($kategori);
        }

        return $this->kembali($kategori, 'success', 'Hasil undian dihapus.');
    }

    private function siarkan(string $kategori): void
    {
        SkorPublikController::lupakanCache();

        try {
            SkorBerubah::dispatch($kategori);
        } catch (\Throwable $e) {
            report($e);
        }
    }
}
