<?php

namespace App\Http\Controllers;

use App\Events\SkorBerubah;
use App\Models\Pertandingan;
use App\Services\KlasemenService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Admin: koreksi skor laga yang sudah selesai, atau buka kunci supaya wasit bisa melanjutkan.
 * Klasemen dihitung langsung dari hasil laga, jadi otomatis ikut. Untuk babak gugur, pemenang/yang kalah
 * dipindahkan ulang ke laga berikutnya, selama laga itu belum dimulai. Semua perubahan dicatat siapa, kapan, dan alasannya.
 */
class KoreksiController extends Controller
{
    private const KATEGORI = ['Robot Sumo', 'Robot Soccer'];

    private function kategori(Request $request): string
    {
        $k = $request->input('kategori', $request->query('kategori'));

        return in_array($k, self::KATEGORI, true) ? $k : self::KATEGORI[0];
    }

    private function label(Pertandingan $m): string
    {
        $tahap = $m->grup ? 'Grup ' . $m->grup->nama . ($m->penentu ? ' · Laga penentu' : ' · Ronde ' . $m->ronde) : $m->labelTahap();

        return ($m->timA?->nama_tim ?? '?') . ' vs ' . ($m->timB?->nama_tim ?? '?') . ' (' . $tahap . ')';
    }

    private function keadaan(Pertandingan $m): array
    {
        return ['skor_a' => $m->skor_a, 'skor_b' => $m->skor_b, 'pemenang_id' => $m->pemenang_id, 'status' => $m->status,
                'penalti' => $m->tb_jenis === 'penalti' ? [(int) $m->tb_a, (int) $m->tb_b] : null];
    }

    // ------------------------------------------------------------------ halaman

    public function index(Request $request)
    {
        $kategori = $this->kategori($request);
        $siap     = Schema::hasTable('koreksi_skor');

        $laga = Pertandingan::where('kategori', $kategori)->where('status', 'finished')
            ->with(['grup', 'timA', 'timB'])->orderByDesc('selesai_at')->limit(80)->get();

        $riwayat = $siap ? DB::table('koreksi_skor')->where('kategori', $kategori)->orderByDesc('id')->limit(30)->get() : collect();

        return view('Admin.koreksi', compact('kategori', 'laga', 'riwayat', 'siap'));
    }

    public function edit(Pertandingan $pertandingan)
    {
        abort_unless($pertandingan->status === 'finished', 404);
        $pertandingan->load(['grup', 'timA', 'timB']);

        return view('Admin.koreksi-form', [
            'm'      => $pertandingan,
            'sumo'   => $pertandingan->kategori === 'Robot Sumo',
            'target' => WasitController::targetMenang($pertandingan->kategori, $pertandingan->tahap),
            'label'  => $this->label($pertandingan),
            'perluPen' => ($pertandingan->tahap !== 'grup' || $pertandingan->penentu) && $pertandingan->kategori === 'Robot Soccer',
        ]);
    }

    // ------------------------------------------------------------------ simpan koreksi

    public function update(Request $request, Pertandingan $pertandingan, KlasemenService $klas)
    {
        $data = $request->validate([
            'skor_a' => 'required|integer|min:0|max:99',
            'skor_b' => 'required|integer|min:0|max:99',
            'pen_a'  => 'nullable|integer|min:0|max:99',
            'pen_b'  => 'nullable|integer|min:0|max:99',
            'alasan' => 'required|string|min:5|max:255',
        ], ['alasan.required' => 'Alasan koreksi wajib diisi.', 'alasan.min' => 'Alasan koreksi terlalu singkat.']);

        try {
            $pesan = DB::transaction(function () use ($data, $pertandingan, $klas) {
                $m = Pertandingan::whereKey($pertandingan->id)->lockForUpdate()->with(['grup', 'timA', 'timB'])->first();
                if ($m->status !== 'finished') {
                    throw new \DomainException('Pertandingan ini belum selesai.');
                }

                $a = (int) $data['skor_a'];
                $b = (int) $data['skor_b'];
                $sumo = $m->kategori === 'Robot Sumo';
                $target = WasitController::targetMenang($m->kategori, $m->tahap);
                $perluPen = ! $sumo && ($m->tahap !== 'grup' || $m->penentu) && $a === $b;

                // Validasi sesuai aturan lomba
                if ($sumo) {
                    if ($a > $target || $b > $target || ($a === $target && $b === $target)) {
                        throw new \DomainException("Skor Sumo tidak masuk akal: pemenang berhenti di {$target} ronde dan lawannya kurang dari itu.");
                    }
                    if (($salah = WasitController::periksaSelesai($m->kategori, $m->tahap, $a, $b, null, '', (bool) $m->penentu, $target)) !== true) {
                        throw new \DomainException($salah);
                    }
                }
                $penA = $penB = null;
                if ($perluPen) {
                    $penA = $data['pen_a'] ?? null;
                    $penB = $data['pen_b'] ?? null;
                    if ($penA === null || $penB === null || (int) $penA === (int) $penB) {
                        throw new \DomainException('Skor seri di babak gugur / laga penentu: isi skor adu penalti yang berbeda untuk menentukan pemenang.');
                    }
                    $penA = (int) $penA;
                    $penB = (int) $penB;
                }

                $sisi = $a !== $b ? ($a > $b ? 'a' : 'b') : ($perluPen ? ($penA > $penB ? 'a' : 'b') : null);
                $baruMenang = $sisi === 'a' ? $m->tim_a_id : ($sisi === 'b' ? $m->tim_b_id : null);
                $baruKalah  = $sisi === 'a' ? $m->tim_b_id : ($sisi === 'b' ? $m->tim_a_id : null);
                $lamaMenang = $m->pemenang_id;
                $lamaKalah  = $m->pemenang_id ? ((int) $m->pemenang_id === (int) $m->tim_a_id ? $m->tim_b_id : $m->tim_a_id) : null;

                $sebelum = $this->keadaan($m);
                $adaBagan = Pertandingan::where('kategori', $m->kategori)->where('tahap', '!=', 'grup')->exists();
                $peringkatLama = $m->tahap === 'grup' ? $this->peringkat($klas, $m->kategori) : null;

                // Babak gugur: umpan ulang ke laga berikutnya, hanya bila laga itu belum dimulai
                $catatan = [];
                if ($m->tahap !== 'grup') {
                    foreach ([[$m->menang_ke_id, $m->menang_ke_slot, $lamaMenang, $baruMenang, 'pemenang'], [$m->kalah_ke_id, $m->kalah_ke_slot, $lamaKalah, $baruKalah, 'yang kalah']] as [$id, $slot, $lama, $baru, $peran]) {
                        if (! $id || ! in_array($slot, ['a', 'b'], true) || (int) $lama === (int) $baru) {
                            continue;
                        }
                        $next = Pertandingan::whereKey($id)->lockForUpdate()->first();
                        if ($next->status !== 'scheduled') {
                            throw new \DomainException('Perubahan ini mengganti ' . $peran . ' yang sudah melaju ke ' . $next->labelTahap() . ', padahal laga itu sudah ' . ($next->status === 'live' ? 'berjalan' : 'selesai') . '. Koreksi atau buka kunci laga tersebut dulu.');
                        }
                        $next->update([$slot === 'a' ? 'tim_a_id' : 'tim_b_id' => $baru]);
                        $catatan[] = $peran . ' dipindahkan ulang ke ' . $next->labelTahap();
                    }
                }

                $sama = $perluPen && $m->tb_jenis === 'penalti' && (int) $m->tb_a === $penA && (int) $m->tb_b === $penB;
                $m->update([
                    'skor_a' => $a, 'skor_b' => $b, 'pemenang_id' => $baruMenang,
                    'tb_jenis' => $perluPen ? 'penalti' : null,
                    'tb_a' => $perluPen ? $penA : null, 'tb_b' => $perluPen ? $penB : null,
                    'pen_urut' => $sama ? $m->pen_urut : null,
                ]);

                // Babak grup: klasemen ikut berubah. Bila bagan sudah dibuat, peringkat yang lolos tidak boleh bergeser.
                if ($m->tahap === 'grup') {
                    if ($adaBagan && $peringkatLama !== $this->peringkat($klas, $m->kategori)) {
                        throw new \DomainException('Koreksi ini mengubah tim yang lolos / urutan peringkat grup, sedangkan babak gugur sudah dibuat. Hapus babak gugur dulu (reset skor/babak gugur), baru koreksi.');
                    }
                    if (Schema::hasColumn('grup_tim', 'undian') && $m->grup_id && ($a !== (int) $sebelum['skor_a'] || $b !== (int) $sebelum['skor_b'])) {
                        $n = DB::table('grup_tim')->where('grup_id', $m->grup_id)->whereNotNull('undian')->update(['undian' => null]);
                        if ($n) {
                            $catatan[] = 'hasil undian grup dihapus (hitung ulang)';
                        }
                    }
                }

                $this->catat($m, 'koreksi', $data['alasan'], $sebelum, $this->keadaan($m->fresh()));

                return 'Skor dikoreksi: ' . $this->label($m) . ' → ' . $a . ' - ' . $b . ($perluPen ? " (pen {$penA}-{$penB})" : '') . '.' . ($catatan ? ' ' . ucfirst(implode('; ', $catatan)) . '.' : '') . ' Klasemen dihitung ulang.';
            });
        } catch (\DomainException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        $this->siarkan($pertandingan->kategori);

        return redirect('/koreksi?kategori=' . urlencode($pertandingan->kategori))->with('success', $pesan);
    }

    // ------------------------------------------------------------------ buka kunci

    /** Kembalikan laga selesai menjadi "berlangsung" supaya wasit bisa melanjutkan / memperbaiki sendiri. */
    public function buka(Request $request, Pertandingan $pertandingan)
    {
        $data = $request->validate(['alasan' => 'required|string|min:5|max:255'], ['alasan.required' => 'Alasan wajib diisi.', 'alasan.min' => 'Alasan terlalu singkat.']);

        try {
            $pesan = DB::transaction(function () use ($data, $pertandingan) {
                $m = Pertandingan::whereKey($pertandingan->id)->lockForUpdate()->with(['grup', 'timA', 'timB'])->first();
                if ($m->status !== 'finished') {
                    throw new \DomainException('Pertandingan ini belum selesai.');
                }
                $sebelum = $this->keadaan($m);

                if ($m->tahap === 'grup') {
                    if (Pertandingan::where('kategori', $m->kategori)->where('tahap', '!=', 'grup')->exists()) {
                        throw new \DomainException('Babak gugur sudah dibuat, hasil grup tidak bisa dibuka kembali. Hapus babak gugur dulu.');
                    }
                    if (Schema::hasColumn('grup_tim', 'undian') && $m->grup_id) {
                        DB::table('grup_tim')->where('grup_id', $m->grup_id)->update(['undian' => null]);
                    }
                } else {
                    // Tim yang sudah melaju ditarik lagi dari laga berikutnya
                    foreach ([[$m->menang_ke_id, $m->menang_ke_slot], [$m->kalah_ke_id, $m->kalah_ke_slot]] as [$id, $slot]) {
                        if (! $id || ! in_array($slot, ['a', 'b'], true)) {
                            continue;
                        }
                        $next = Pertandingan::whereKey($id)->lockForUpdate()->first();
                        if ($next->status !== 'scheduled') {
                            throw new \DomainException('Laga berikutnya (' . $next->labelTahap() . ') sudah dimulai atau selesai, jadi laga ini tidak bisa dibuka. Buka laga berikutnya dulu.');
                        }
                        $next->update([$slot === 'a' ? 'tim_a_id' : 'tim_b_id' => null]);
                    }
                }

                $m->update(['status' => 'live', 'selesai_at' => null, 'pemenang_id' => null]);
                $this->catat($m, 'buka', $data['alasan'], $sebelum, $this->keadaan($m->fresh()));

                return 'Dibuka kembali: ' . $this->label($m) . '. Wasit bisa memperbaiki skor lalu menekan Selesai lagi.';
            });
        } catch (\DomainException $e) {
            return back()->with('error', $e->getMessage());
        }

        $this->siarkan($pertandingan->kategori);

        return redirect('/koreksi?kategori=' . urlencode($pertandingan->kategori))->with('success', $pesan);
    }

    // ------------------------------------------------------------------ bantu

    /** Foto peringkat: per grup, tim yang lolos berurutan. Dipakai untuk menjaga bagan yang sudah dibuat. */
    private function peringkat(KlasemenService $klas, string $kategori): string
    {
        return $klas->hitung($kategori)->map(fn ($d) => $d['grup']->id . ':' . collect($d['baris'])->where('lolos', true)->pluck('nama')->implode('>'))->implode('|');
    }

    private function catat(Pertandingan $m, string $jenis, string $alasan, array $sebelum, array $sesudah): void
    {
        if (! Schema::hasTable('koreksi_skor')) {
            return;
        }
        $u = auth()->user();
        DB::table('koreksi_skor')->insert([
            'pertandingan_id' => $m->id,
            'user_id'         => $u?->id,
            'nama'            => (string) ($u->name ?? $u->nama ?? $u->email ?? 'admin'),
            'jenis'           => $jenis,
            'kategori'        => $m->kategori,
            'laga'            => mb_substr($this->label($m), 0, 190),
            'alasan'          => $alasan,
            'sebelum'         => json_encode($sebelum),
            'sesudah'         => json_encode($sesudah),
            'created_at'      => now(), 'updated_at' => now(),
        ]);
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
