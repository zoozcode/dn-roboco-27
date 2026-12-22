<?php

namespace App\Http\Controllers;

use App\Events\SkorBerubah;
use App\Services\BabakGugurService;
use App\Models\Pertandingan;
use App\Models\PertandinganLog;
use App\Models\Wasit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/** Halaman wasit: daftar tugas, mulai, input skor, selesai. */
class WasitController extends Controller
{
    /** Pertandingan baru bisa dimulai sekian menit sebelum jadwal. */
    public const MENIT_BOLEH_MULAI = 30;

    /** Robot Sumo: jumlah ronde yang harus dimenangkan (best of 3 = 2). Ubah di sini bila aturan lomba berbeda. */
    public const SUMO_MENANG = 2;

    // =====================================================================
    //  DAFTAR TUGAS
    // =====================================================================
    public function index(Request $request)
    {
        $wasit = $this->wasit();

        $semua = Pertandingan::where('wasit_id', $wasit->id)
            ->with(['grup', 'timA', 'timB'])
            ->orderByRaw('jadwal is null')->orderBy('jadwal')->orderBy('id')
            ->get();

        $sekarang = now();
        $hariIni  = now('Asia/Jakarta')->toDateString();
        $tanggal  = fn ($m) => $m->jadwal?->copy()->timezone('Asia/Jakarta')->toDateString();

        $filter = in_array($request->query('filter'), ['hari-ini', 'mendatang', 'selesai'], true) ? $request->query('filter') : 'semua';

        $tampil = match ($filter) {
            'hari-ini'  => $semua->filter(fn ($m) => $tanggal($m) === $hariIni),
            'mendatang' => $semua->filter(fn ($m) => $m->status !== 'finished'),
            'selesai'   => $semua->filter(fn ($m) => $m->status === 'finished'),
            default     => $semua,
        };

        $berikut = $semua->first(fn ($m) => $m->status === 'live')
            ?? $semua->first(fn ($m) => $m->status === 'scheduled' && $m->jadwal && $m->jadwal->gte($sekarang->copy()->subMinutes($m->durasi ?: 15)));

        return view('wasit.dashboard', [
            'wasit'      => $wasit,
            'filter'     => $filter,
            'berikut'    => $berikut,
            'perHari'    => $tampil->groupBy(fn ($m) => $tanggal($m) ?? 'tanpa'),
            'hariIni'    => $hariIni,
            'menitMulai' => self::MENIT_BOLEH_MULAI,
            'hitung'     => [
                'total'   => $semua->count(),
                'hariIni' => $semua->filter(fn ($m) => $tanggal($m) === $hariIni)->count(),
                'live'    => $semua->where('status', 'live')->count(),
                'selesai' => $semua->where('status', 'finished')->count(),
            ],
        ]);
    }

    // =====================================================================
    //  RUANG PERTANDINGAN (papan skor wasit)
    // =====================================================================
    public function ruang(Pertandingan $pertandingan)
    {
        $this->milik($pertandingan);

        $pertandingan->load(['grup', 'timA', 'timB']);

        return view('wasit.ruang', [
            'm'          => $pertandingan,
            'sumo'       => $pertandingan->kategori === 'Robot Sumo',
            'targetSumo' => self::SUMO_MENANG,
            'logs'       => $pertandingan->logs()->latest('id')->limit(10)->get(),
        ]);
    }

    // =====================================================================
    //  MULAI
    // =====================================================================
    public function mulai(Pertandingan $pertandingan)
    {
        $wasit = $this->milik($pertandingan);

        $hasil = DB::transaction(function () use ($pertandingan, $wasit) {
            $m = Pertandingan::whereKey($pertandingan->id)->lockForUpdate()->first();

            if ($m->status !== 'scheduled') {
                return 'Pertandingan ini sudah dimulai atau selesai.';
            }

            if (! $m->tim_a_id || ! $m->tim_b_id) {
                return 'Lawan belum ditentukan. Tunggu hasil pertandingan babak sebelumnya selesai.';
            }

            $buka = $m->jadwal?->copy()->subMinutes(self::MENIT_BOLEH_MULAI);
            if ($buka && now()->lt($buka)) {
                return 'Belum waktunya. Pertandingan bisa dimulai mulai pukul ' . $buka->timezone('Asia/Jakarta')->format('H.i') . ' WIB.';
            }

            if (Pertandingan::where('wasit_id', $wasit->id)->where('status', 'live')->where('id', '!=', $m->id)->exists()) {
                return 'Selesaikan dulu pertandingan lain yang sedang berlangsung.';
            }

            $m->update(['status' => 'live', 'mulai_at' => now(), 'skor_a' => 0, 'skor_b' => 0]);
            $this->catat($m, $wasit, 'mulai');

            return true;
        });

        if ($hasil === true) {
            $this->siarkan($pertandingan);
        }

        return $hasil === true
            ? redirect('/wasit/pertandingan/' . $pertandingan->id)->with('success', 'Pertandingan dimulai. Selamat bertugas!')
            : back()->with('error', $hasil);
    }

    // =====================================================================
    //  INPUT SKOR (dipanggil lewat fetch/AJAX dari ruang pertandingan)
    // =====================================================================
    public function skor(Request $request, Pertandingan $pertandingan)
    {
        $wasit = $this->milik($pertandingan);

        $request->validate([
            'tim'  => 'required|in:a,b',
            'aksi' => 'required|in:tambah,kurang',
        ]);

        try {
            $m = DB::transaction(function () use ($request, $pertandingan, $wasit) {
                $m = Pertandingan::whereKey($pertandingan->id)->lockForUpdate()->first();

                if ($m->status !== 'live') {
                    throw new \DomainException('Pertandingan tidak sedang berlangsung.');
                }

                [$a, $b] = self::hitungSkor($m->kategori, (int) $m->skor_a, (int) $m->skor_b, $request->tim, $request->aksi);

                $m->update(['skor_a' => $a, 'skor_b' => $b]);
                $this->catat($m, $wasit, $request->aksi, $request->tim);

                return $m;
            });
        } catch (\DomainException $e) {
            return response()->json(['pesan' => $e->getMessage()], 422);
        }

        $this->siarkan($m);

        return response()->json([
            'skor_a' => $m->skor_a,
            'skor_b' => $m->skor_b,
            'siap_selesai' => $this->bolehSelesai($m) === true,
        ]);
    }

    // =====================================================================
    //  SELESAI
    // =====================================================================
    public function selesai(Pertandingan $pertandingan)
    {
        $wasit = $this->milik($pertandingan);

        $hasil = DB::transaction(function () use ($pertandingan, $wasit) {
            $m = Pertandingan::whereKey($pertandingan->id)->lockForUpdate()->first();

            if ($m->status !== 'live') {
                return 'Pertandingan tidak sedang berlangsung.';
            }
            if (($salah = $this->bolehSelesai($m)) !== true) {
                return $salah;
            }

            $pemenang = $m->skor_a > $m->skor_b ? $m->tim_a_id : ($m->skor_b > $m->skor_a ? $m->tim_b_id : null);

            $m->update(['status' => 'finished', 'selesai_at' => now(), 'pemenang_id' => $pemenang]);
            $this->catat($m, $wasit, 'selesai');

            // Babak gugur: pemenang (dan yang kalah, untuk laga juara 3) langsung naik ke laga berikutnya
            if ($m->tahap !== 'grup') {
                app(BabakGugurService::class)->majukan($m);
            }

            return $m->load(['timA', 'timB']);
        });

        if (is_string($hasil)) {
            return back()->with('error', $hasil);
        }

        $this->siarkan($hasil);

        $ket = $hasil->pemenang_id
            ? 'Pemenang: ' . ($hasil->pemenang_id === $hasil->tim_a_id ? $hasil->timA->nama_tim : $hasil->timB->nama_tim) . '.'
            : 'Hasil seri.';

        if ($hasil->tahap !== 'grup' && $hasil->menang_ke_id) {
            $ket .= ' Pemenang otomatis melaju ke babak berikutnya.';
        } elseif ($hasil->tahap === 'final') {
            $ket .= ' Selamat untuk sang juara!';
        }

        return redirect('/wasit')->with('success', "Pertandingan selesai. {$hasil->timA->nama_tim} {$hasil->skor_a} - {$hasil->skor_b} {$hasil->timB->nama_tim}. {$ket}");
    }

    /** Salah mulai? Bisa dibatalkan selama skor masih 0 - 0. */
    public function batalMulai(Pertandingan $pertandingan)
    {
        $wasit = $this->milik($pertandingan);

        $hasil = DB::transaction(function () use ($pertandingan, $wasit) {
            $m = Pertandingan::whereKey($pertandingan->id)->lockForUpdate()->first();

            if ($m->status !== 'live') {
                return 'Pertandingan tidak sedang berlangsung.';
            }
            if ((int) $m->skor_a !== 0 || (int) $m->skor_b !== 0) {
                return 'Pertandingan yang sudah ada skornya tidak bisa dibatalkan. Kurangi skor sampai 0 - 0 dulu.';
            }

            $m->update(['status' => 'scheduled', 'mulai_at' => null, 'skor_a' => null, 'skor_b' => null]);
            $this->catat($m, $wasit, 'batal');

            return true;
        });

        if ($hasil === true) {
            $this->siarkan($pertandingan);
        }

        return $hasil === true
            ? redirect('/wasit')->with('success', 'Mulai pertandingan dibatalkan.')
            : back()->with('error', $hasil);
    }

    // =====================================================================
    //  ATURAN & BANTUAN
    // =====================================================================

    /**
     * Aturan perubahan skor (fungsi murni, mudah diuji).
     * Soccer : skor = gol, 0..99.
     * Sumo   : skor = ronde dimenangkan, maksimal SUMO_MENANG, dan tidak boleh bertambah bila lawan sudah menang.
     *
     * @return array{0:int,1:int} [skorA, skorB]
     */
    public static function hitungSkor(string $kategori, int $a, int $b, string $tim, string $aksi): array
    {
        $nilai = ['a' => $a, 'b' => $b];
        $lawan = $tim === 'a' ? 'b' : 'a';

        if ($aksi === 'kurang') {
            if ($nilai[$tim] <= 0) {
                throw new \DomainException('Skor sudah 0.');
            }
            $nilai[$tim]--;
        } else {
            if ($kategori === 'Robot Sumo') {
                if ($nilai[$lawan] >= self::SUMO_MENANG) {
                    throw new \DomainException('Lawan sudah memenangkan pertandingan. Kurangi skornya dulu bila ada salah input.');
                }
                if ($nilai[$tim] >= self::SUMO_MENANG) {
                    throw new \DomainException('Tim ini sudah menang ' . self::SUMO_MENANG . ' ronde.');
                }
            } elseif ($nilai[$tim] >= 99) {
                throw new \DomainException('Skor maksimal 99.');
            }
            $nilai[$tim]++;
        }

        return [$nilai['a'], $nilai['b']];
    }

    /** true bila pertandingan boleh diakhiri, selain itu pesan alasan. */
    private function bolehSelesai(Pertandingan $m): bool|string
    {
        $a = (int) $m->skor_a;
        $b = (int) $m->skor_b;

        if ($m->kategori === 'Robot Sumo' && max($a, $b) < self::SUMO_MENANG) {
            return 'Robot Sumo: pertandingan selesai setelah salah satu tim memenangkan ' . self::SUMO_MENANG . ' ronde.';
        }
        if ($m->tahap !== 'grup' && $a === $b) {
            return 'Babak gugur tidak boleh seri. Tentukan pemenangnya dulu.';
        }

        return true;
    }

    /**
     * Beritahu layar skor publik. Reverb mati atau belum dipasang TIDAK boleh menggagalkan input skor,
     * karena layar skor masih punya polling sebagai cadangan.
     */
    private function siarkan(Pertandingan $m): void
    {
        SkorPublikController::lupakanCache();

        try {
            SkorBerubah::dispatch($m->kategori);
        } catch (\Throwable $e) {
            report($e);
        }
    }

    private function catat(Pertandingan $m, Wasit $wasit, string $aksi, ?string $tim = null): void
    {
        PertandinganLog::create([
            'pertandingan_id' => $m->id,
            'wasit_id'        => $wasit->id,
            'aksi'            => $aksi,
            'tim'             => $tim,
            'skor_a'          => (int) $m->skor_a,
            'skor_b'          => (int) $m->skor_b,
        ]);
    }

    private function wasit(): Wasit
    {
        return Wasit::where('user_id', auth()->id())->firstOrFail();
    }

    /** Pastikan pertandingan ini memang tugas wasit yang login. */
    private function milik(Pertandingan $p): Wasit
    {
        $wasit = $this->wasit();
        abort_unless((int) $p->wasit_id === (int) $wasit->id, 403, 'Pertandingan ini bukan tugasmu.');

        return $wasit;
    }
}
