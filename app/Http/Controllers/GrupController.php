<?php

namespace App\Http\Controllers;

use App\Events\SkorBerubah;
use App\Models\Grup;
use App\Models\Pertandingan;
use App\Models\Registrasi;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class GrupController extends Controller
{
    private const KATEGORI = ['Robot Sumo', 'Robot Soccer'];

    private function kategori(Request $request): string
    {
        $k = $request->input('kategori', self::KATEGORI[0]);

        return in_array($k, self::KATEGORI, true) ? $k : self::KATEGORI[0];
    }

    private function kembali(string $kategori, string $tipe, string $pesan)
    {
        return redirect('/grup?kategori=' . urlencode($kategori))->with($tipe, $pesan);
    }

    /** Tim approved pada kategori ini. */
    private function timApproved(string $kategori)
    {
        return Registrasi::where('kategori', $kategori)->where('status', 'approved')->orderBy('nama_tim')->get();
    }

    /** Sudah ada pertandingan grup? */
    private function adaJadwal(string $kategori): bool
    {
        return Pertandingan::where('kategori', $kategori)->where('tahap', 'grup')->exists();
    }

    /** Sudah ada pertandingan yang dimulai/selesai? (grup dikunci total) */
    private function sudahMulai(string $kategori): bool
    {
        return Pertandingan::where('kategori', $kategori)->where('status', '!=', 'scheduled')->exists();
    }

    // ================= HALAMAN =================
    public function index(Request $request)
    {
        $kategori = $this->kategori($request);

        $grups = Grup::where('kategori', $kategori)->with('tims')->orderBy('nama')->get();
        $sudahMasuk = $grups->flatMap(fn ($g) => $g->tims)->pluck('id');

        $approved = $this->timApproved($kategori);
        $belum = $approved->whereNotIn('id', $sudahMasuk)->values();

        $pertandingan = Pertandingan::where('kategori', $kategori)->where('tahap', 'grup')
            ->with(['grup', 'timA', 'timB', 'wasit'])
            ->orderBy('ronde')->orderBy('grup_id')->orderBy('id')
            ->get();

        return view('Admin.grup', [
            'kategori'     => $kategori,
            'daftarKategori' => self::KATEGORI,
            'grups'        => $grups,
            'approved'     => $approved,
            'belum'        => $belum,
            'pertandingan' => $pertandingan,
            'sudahMulai'   => $pertandingan->where('status', '!=', 'scheduled')->isNotEmpty(),
            'menunggu'     => Registrasi::where('kategori', $kategori)->where('status', '!=', 'approved')->count(),
        ]);
    }

    // ================= LANGKAH 1: SIAPKAN GRUP =================
    public function siapkan(Request $request)
    {
        $request->validate(['jumlah' => 'required|integer|min:2|max:8']);
        $kategori = $this->kategori($request);

        if (Grup::where('kategori', $kategori)->exists()) {
            return $this->kembali($kategori, 'error', 'Grup untuk ' . $kategori . ' sudah dibuat. Reset dulu kalau ingin mengubah jumlahnya.');
        }

        for ($i = 0; $i < (int) $request->jumlah; $i++) {
            Grup::create(['kategori' => $kategori, 'nama' => chr(65 + $i)]);
        }

        return $this->kembali($kategori, 'success', $request->jumlah . ' grup untuk ' . $kategori . ' berhasil dibuat.');
    }

    // ================= LANGKAH 2: UNDI / MASUKKAN TIM =================
    public function undi(Request $request)
    {
        $kategori = $this->kategori($request);

        if ($this->adaJadwal($kategori)) {
            return $this->kembali($kategori, 'error', 'Jadwal sudah dibuat. Hapus jadwal dulu sebelum mengundi ulang.');
        }

        $grups = Grup::where('kategori', $kategori)->orderBy('nama')->get();
        if ($grups->isEmpty()) {
            return $this->kembali($kategori, 'error', 'Buat grup dulu sebelum mengundi.');
        }

        $tims = $this->timApproved($kategori)->shuffle()->values();
        if ($tims->count() < $grups->count() * 2) {
            return $this->kembali($kategori, 'error', 'Tim approved belum cukup. Setiap grup minimal 2 tim (butuh ' . ($grups->count() * 2) . ', baru ada ' . $tims->count() . ').');
        }

        DB::transaction(function () use ($grups, $tims) {
            DB::table('grup_tim')->whereIn('grup_id', $grups->pluck('id'))->delete();

            // Dibagi bergiliran, sehingga selisih jumlah tim antar grup paling banyak 1 (14 tim / 4 grup = 4,4,3,3)
            $baris = [];
            foreach ($tims as $i => $tim) {
                $baris[] = [
                    'grup_id'       => $grups[$i % $grups->count()]->id,
                    'registrasi_id' => $tim->id,
                    'created_at'    => now(),
                    'updated_at'    => now(),
                ];
            }
            DB::table('grup_tim')->insert($baris);
        });

        return $this->kembali($kategori, 'success', 'Undian selesai: ' . $tims->count() . ' tim dibagi ke ' . $grups->count() . ' grup.');
    }

    public function tambahTim(Request $request)
    {
        $request->validate([
            'grup_id'       => 'required|exists:grups,id',
            'registrasi_id' => 'required|exists:registrasis,id',
        ]);

        $grup = Grup::findOrFail($request->grup_id);
        $tim  = Registrasi::findOrFail($request->registrasi_id);
        $kategori = $grup->kategori;

        if ($this->adaJadwal($kategori)) {
            return $this->kembali($kategori, 'error', 'Jadwal sudah dibuat, anggota grup dikunci.');
        }
        if ($tim->kategori !== $kategori || $tim->status !== 'approved') {
            return $this->kembali($kategori, 'error', 'Tim harus berstatus Approved dan satu kategori dengan grup.');
        }
        if (DB::table('grup_tim')->where('registrasi_id', $tim->id)->exists()) {
            return $this->kembali($kategori, 'error', 'Tim ' . $tim->nama_tim . ' sudah ada di grup lain.');
        }

        $grup->tims()->attach($tim->id);

        return $this->kembali($kategori, 'success', $tim->nama_tim . ' dimasukkan ke Grup ' . $grup->nama . '.');
    }

    public function hapusTim(Grup $grup, Registrasi $registrasi)
    {
        if ($this->adaJadwal($grup->kategori)) {
            return $this->kembali($grup->kategori, 'error', 'Jadwal sudah dibuat, anggota grup dikunci.');
        }

        $grup->tims()->detach($registrasi->id);

        return $this->kembali($grup->kategori, 'success', $registrasi->nama_tim . ' dikeluarkan dari Grup ' . $grup->nama . '.');
    }

    // ================= LANGKAH 3: GENERATE JADWAL =================
    public function jadwal(Request $request)
    {
        $request->validate([
            'mulai'  => 'nullable|date',
            'selang' => 'nullable|integer|min:1|max:240',
        ]);
        $kategori = $this->kategori($request);

        if ($this->adaJadwal($kategori)) {
            return $this->kembali($kategori, 'error', 'Jadwal sudah ada. Hapus jadwal dulu kalau ingin membuat ulang.');
        }

        $grups = Grup::where('kategori', $kategori)->with('tims')->orderBy('nama')->get();
        if ($grups->isEmpty()) {
            return $this->kembali($kategori, 'error', 'Belum ada grup.');
        }
        foreach ($grups as $g) {
            if ($g->tims->count() < 2) {
                return $this->kembali($kategori, 'error', 'Grup ' . $g->nama . ' baru berisi ' . $g->tims->count() . ' tim. Minimal 2 tim.');
            }
        }

        $sudahMasuk = $grups->flatMap(fn ($g) => $g->tims)->pluck('id');
        $belum = $this->timApproved($kategori)->whereNotIn('id', $sudahMasuk)->count();
        if ($belum > 0) {
            return $this->kembali($kategori, 'error', $belum . ' tim Approved belum masuk grup. Undi atau masukkan dulu.');
        }

        // Kumpulkan semua laga: tiap tim bertemu semua tim lain di grupnya (round-robin)
        $laga = [];
        foreach ($grups as $g) {
            foreach ($this->roundRobin($g->tims->pluck('id')->all()) as $i => $pasangan) {
                foreach ($pasangan as [$a, $b]) {
                    $laga[] = ['grup_id' => $g->id, 'ronde' => $i + 1, 'a' => $a, 'b' => $b];
                }
            }
        }

        // Urut per ronde lalu per grup, agar tim punya jeda istirahat antar laganya
        usort($laga, fn ($x, $y) => [$x['ronde'], $x['grup_id']] <=> [$y['ronde'], $y['grup_id']]);

        $mulai  = $request->filled('mulai')
            ? Carbon::parse($request->mulai, 'Asia/Jakarta')->setTimezone(config('app.timezone'))
            : null;
        $selang = (int) ($request->selang ?: 15);

        DB::transaction(function () use ($laga, $kategori, $mulai, $selang) {
            foreach ($laga as $i => $l) {
                Pertandingan::create([
                    'kategori' => $kategori,
                    'tahap'    => 'grup',
                    'grup_id'  => $l['grup_id'],
                    'ronde'    => $l['ronde'],
                    'tim_a_id' => $l['a'],
                    'tim_b_id' => $l['b'],
                    'jadwal'   => $mulai ? $mulai->copy()->addMinutes($i * $selang) : null,
                    'status'   => 'scheduled',
                ]);
            }
        });

        return $this->kembali($kategori, 'success', count($laga) . ' pertandingan babak grup berhasil dibuat.');
    }

    public function hapusJadwal(Request $request)
    {
        $kategori = $this->kategori($request);

        if ($this->sudahMulai($kategori)) {
            return $this->kembali($kategori, 'error', 'Ada pertandingan yang sudah dimulai atau selesai. Jadwal tidak bisa dihapus.');
        }

        Pertandingan::where('kategori', $kategori)->where('tahap', 'grup')->delete();

        return $this->kembali($kategori, 'success', 'Jadwal babak grup dihapus.');
    }

    public function reset(Request $request)
    {
        $kategori = $this->kategori($request);

        if ($this->sudahMulai($kategori)) {
            return $this->kembali($kategori, 'error', 'Ada pertandingan yang sudah dimulai atau selesai. Grup tidak bisa direset.');
        }

        DB::transaction(function () use ($kategori) {
            Pertandingan::where('kategori', $kategori)->delete();
            Grup::where('kategori', $kategori)->delete(); // grup_tim ikut terhapus (cascade)
        });

        return $this->kembali($kategori, 'success', 'Grup dan jadwal ' . $kategori . ' direset.');
    }

    /**
     * Round-robin (metode lingkaran). Tiap ronde, setiap tim main paling banyak sekali.
     * Jumlah tim ganjil: satu tim istirahat (bye) tiap ronde.
     *
     * @return array<int, array<int, array{0:int,1:int}>>  [ronde => [[timA, timB], ...]]
     */
    private function roundRobin(array $ids): array
    {
        if (count($ids) % 2 === 1) {
            $ids[] = null;
        }
        $n = count($ids);
        $hasil = [];

        for ($r = 0; $r < $n - 1; $r++) {
            $pasangan = [];
            for ($i = 0; $i < $n / 2; $i++) {
                $a = $ids[$i];
                $b = $ids[$n - 1 - $i];
                if ($a !== null && $b !== null) {
                    $pasangan[] = ($r % 2 === 0) ? [$a, $b] : [$b, $a];
                }
            }
            $hasil[] = $pasangan;

            $terakhir = array_pop($ids);          // putar semua tim kecuali yang pertama
            array_splice($ids, 1, 0, [$terakhir]);
        }

        return $hasil;
    }

    /**
     * Ulangi semua pertandingan grup: skor dan status kembali ke awal,
     * tetapi isi grup, jadwal, dan wasit TETAP. Cocok untuk uji coba atau salah input massal.
     */
    public function resetSkor(Request $request)
    {
        $kategori = $this->kategori($request);

        DB::transaction(function () use ($kategori) {
            // Babak gugur bergantung pada hasil grup, jadi ikut dihapus (bisa digenerate ulang)
            $gugur = Pertandingan::where('kategori', $kategori)->where('tahap', '!=', 'grup')->pluck('id');
            if (Schema::hasTable('pertandingan_logs')) {
                DB::table('pertandingan_logs')->whereIn('pertandingan_id', $gugur)->delete();
            }
            Pertandingan::whereIn('id', $gugur)->delete();

            // Laga penentu (tie-break match) dibuat dari hasil grup, jadi ikut dihapus
            if (Schema::hasColumn('pertandingans', 'penentu')) {
                $penentu = Pertandingan::where('kategori', $kategori)->where('penentu', true)->pluck('id');
                if (Schema::hasTable('pertandingan_logs')) {
                    DB::table('pertandingan_logs')->whereIn('pertandingan_id', $penentu)->delete();
                }
                Pertandingan::whereIn('id', $penentu)->delete();
            }

            $ids = Pertandingan::where('kategori', $kategori)->pluck('id');

            if (Schema::hasTable('pertandingan_logs')) {
                DB::table('pertandingan_logs')->whereIn('pertandingan_id', $ids)->delete();
            }

            Pertandingan::whereIn('id', $ids)->update([
                'status' => 'scheduled', 'skor_a' => null, 'skor_b' => null,
                'pemenang_id' => null, 'mulai_at' => null, 'selesai_at' => null,
                'tb_jenis' => null, 'tb_a' => null, 'tb_b' => null,
            ] + (Schema::hasColumn('pertandingans', 'pen_urut') ? ['pen_urut' => null, 'ot_a' => null, 'ot_b' => null] : [])
              + (Schema::hasColumn('pertandingans', 'jam_fase') ? ['jam_fase' => null, 'jam_sisa' => null, 'jam_mulai_at' => null] : []));

            // Hasil undian klasemen ikut dihapus karena hasil grup diulang
            if (Schema::hasColumn('grup_tim', 'undian')) {
                DB::table('grup_tim')->whereIn('grup_id', Grup::where('kategori', $kategori)->pluck('id'))->update(['undian' => null]);
            }
        });

        $this->siarkan($kategori);

        return $this->kembali($kategori, 'success', 'Semua skor dan status pertandingan ' . $kategori . ' dikembalikan ke awal. Grup dan jadwal grup tetap; babak gugur dan laga penentu (kalau ada) dihapus.');
    }

    /**
     * Reset TOTAL walau pertandingan sudah berjalan: hapus skor, riwayat, jadwal, dan grup kategori ini.
     * Wajib mengetik kata RESET supaya tidak terpencet tanpa sengaja.
     */
    public function resetPaksa(Request $request)
    {
        $kategori = $this->kategori($request);

        if (strtoupper(trim((string) $request->input('konfirmasi'))) !== 'RESET') {
            return $this->kembali($kategori, 'error', 'Reset dibatalkan: kata konfirmasi tidak sesuai.');
        }

        DB::transaction(function () use ($kategori) {
            $ids = Pertandingan::where('kategori', $kategori)->pluck('id');

            if (Schema::hasTable('pertandingan_logs')) {
                DB::table('pertandingan_logs')->whereIn('pertandingan_id', $ids)->delete();
            }

            Pertandingan::whereIn('id', $ids)->delete();
            Grup::where('kategori', $kategori)->delete(); // grup_tim ikut terhapus (cascade)
        });

        $this->siarkan($kategori);

        return $this->kembali($kategori, 'success', 'Reset total ' . $kategori . ' selesai: grup, jadwal, skor, dan riwayat dihapus.');
    }

    /** Beritahu layar skor publik (aman bila Reverb mati). */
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
