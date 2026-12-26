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

    /** Robot Soccer: 2 ronde x 3 menit, pergantian sisi 1 menit (detik). */
    public const DETIK_RONDE = 180;
    public const DETIK_SISI  = 60;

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

            $m->update(['status' => 'live', 'mulai_at' => now(), 'skor_a' => 0, 'skor_b' => 0, 'tb_jenis' => null, 'tb_a' => null, 'tb_b' => null, 'ot_a' => null, 'ot_b' => null,
                'jam_fase' => null, 'jam_sisa' => null, 'jam_mulai_at' => null]);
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

                if ($m->tb_jenis) {
                    throw new \DomainException('Tie-break sedang berjalan. Batalkan tie-break dulu bila ingin mengubah skor pertandingan.');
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
    //  PENENTUAN PEMENANG BABAK GUGUR, dipanggil lewat fetch.
    //  Skor seri -> perpanjangan waktu -> (bila masih seri) adu penalti.
    //  Skornya disimpan terpisah (ot_* perpanjangan, tb_* penalti), skor pertandingan tidak berubah.
    //  aksi: mulai (jenis: perpanjangan / penalti), lanjut (perpanjangan -> penalti), batal, tambah / kurang
    // =====================================================================
    public function tiebreak(Request $request, Pertandingan $pertandingan)
    {
        $wasit = $this->milik($pertandingan);

        $request->validate([
            'aksi'  => 'required|in:mulai,lanjut,batal,tambah,kurang',
            'jenis' => 'nullable|in:perpanjangan,penalti',
            'tim'   => 'nullable|in:a,b',
        ]);

        try {
            $m = DB::transaction(function () use ($request, $pertandingan, $wasit) {
                $m = Pertandingan::whereKey($pertandingan->id)->lockForUpdate()->first();

                if ($m->status !== 'live') {
                    throw new \DomainException('Pertandingan tidak sedang berlangsung.');
                }
                if ($m->tahap === 'grup') {
                    throw new \DomainException('Perpanjangan dan adu penalti hanya untuk babak gugur. Di babak grup, hasil seri diperbolehkan.');
                }

                $aksi = $request->aksi;

                if ($aksi === 'mulai') {
                    if ((int) $m->skor_a !== (int) $m->skor_b) {
                        throw new \DomainException('Skor belum seri, tidak perlu perpanjangan.');
                    }
                    if ($m->tb_jenis) {
                        throw new \DomainException('Sudah berjalan. Batalkan dulu bila ingin mengulang dari awal.');
                    }
                    if (! $request->jenis) {
                        throw new \DomainException('Pilih perpanjangan waktu atau adu penalti.');
                    }
                    $m->update($request->jenis === 'penalti'
                        ? ['tb_jenis' => 'penalti', 'ot_a' => null, 'ot_b' => null, 'tb_a' => 0, 'tb_b' => 0]
                        : ['tb_jenis' => 'perpanjangan', 'ot_a' => 0, 'ot_b' => 0, 'tb_a' => null, 'tb_b' => null]);
                } elseif ($aksi === 'lanjut') {
                    if ($m->tb_jenis !== 'perpanjangan') {
                        throw new \DomainException('Adu penalti hanya bisa dilanjutkan dari perpanjangan waktu.');
                    }
                    if ((int) $m->ot_a !== (int) $m->ot_b) {
                        throw new \DomainException('Perpanjangan sudah ada pemenangnya, tidak perlu adu penalti.');
                    }
                    $m->update(['tb_jenis' => 'penalti', 'tb_a' => 0, 'tb_b' => 0]);
                } elseif ($aksi === 'batal') {
                    $m->update(['tb_jenis' => null, 'ot_a' => null, 'ot_b' => null, 'tb_a' => null, 'tb_b' => null]);
                } else {
                    if (! $m->tb_jenis) {
                        throw new \DomainException('Perpanjangan atau adu penalti belum dimulai.');
                    }
                    if (! $request->tim) {
                        throw new \DomainException('Tim tidak dikenali.');
                    }
                    if ($m->tb_jenis === 'penalti') {
                        [$a, $b] = self::hitungTiebreak((int) $m->tb_a, (int) $m->tb_b, $request->tim, $aksi);
                        $m->update(['tb_a' => $a, 'tb_b' => $b]);
                    } else {
                        [$a, $b] = self::hitungTiebreak((int) $m->ot_a, (int) $m->ot_b, $request->tim, $aksi);
                        $m->update(['ot_a' => $a, 'ot_b' => $b]);
                    }
                }

                $m->refresh();
                $skor = $m->tb_jenis === 'penalti' ? [(int) $m->tb_a, (int) $m->tb_b] : [(int) $m->ot_a, (int) $m->ot_b];
                $this->catat($m, $wasit, 'tiebreak_' . $aksi, $request->tim, $skor);

                return $m;
            });
        } catch (\DomainException $e) {
            return response()->json(['pesan' => $e->getMessage()], 422);
        }

        $this->siarkan($m);

        $penalti = $m->tb_jenis === 'penalti';

        return response()->json([
            'tb_jenis'     => $m->tb_jenis,
            'a'            => (int) ($penalti ? $m->tb_a : $m->ot_a),   // skor tahap yang sedang berjalan
            'b'            => (int) ($penalti ? $m->tb_b : $m->ot_b),
            'ot_a'         => $m->ot_a === null ? null : (int) $m->ot_a,
            'ot_b'         => $m->ot_b === null ? null : (int) $m->ot_b,
            'siap_selesai' => $this->bolehSelesai($m) === true,
        ]);
    }

    // =====================================================================
    //  JAM PERTANDINGAN ROBOT SOCCER (2 ronde x 3 menit + 1 menit pergantian sisi)
    //  Waktu terus berjalan saat ronde berlangsung (termasuk retry), kecuali wasit menekan Jeda.
    //  Waktu habis hanya memberi tanda; wasit sendiri yang pindah fase.
    // =====================================================================
    public function jam(Request $request, Pertandingan $pertandingan)
    {
        $wasit = $this->milik($pertandingan);
        $request->validate(['aksi' => 'required|in:mulai,jeda,lanjut,fase,ulang']);

        try {
            $m = DB::transaction(function () use ($request, $pertandingan, $wasit) {
                $m = Pertandingan::whereKey($pertandingan->id)->lockForUpdate()->first();

                if ($m->kategori !== 'Robot Soccer') {
                    throw new \DomainException('Jam pertandingan hanya untuk Robot Soccer.');
                }
                if ($m->status !== 'live') {
                    throw new \DomainException('Pertandingan tidak sedang berlangsung.');
                }

                $baru = self::ubahJam($m->jam_fase, (int) $m->jam_sisa, $m->jam_mulai_at?->getTimestamp(), $request->aksi, now()->getTimestamp());
                if (is_string($baru)) {
                    throw new \DomainException($baru);
                }

                $m->update(['jam_fase' => $baru[0], 'jam_sisa' => $baru[1], 'jam_mulai_at' => $baru[2] === null ? null : \Illuminate\Support\Carbon::createFromTimestamp($baru[2])]);
                $this->catat($m, $wasit, 'jam_' . $request->aksi);

                return $m->refresh();
            });
        } catch (\DomainException $e) {
            return response()->json(['pesan' => $e->getMessage()], 422);
        }

        $this->siarkan($m);

        return response()->json(['jam' => $m->jamData(), 'ms' => now()->getTimestampMs()]);
    }

    /**
     * Transisi jam (fungsi murni, mudah diuji).
     *
     * @param  ?string $fase      null | ronde1 | sisi | ronde2 | selesai
     * @param  ?int    $mulaiTs   detik epoch saat jam dijalankan, null = dijeda
     * @return array{0:string,1:int,2:?int}|string  [fase, sisa, mulaiTs] baru, atau pesan kesalahan
     */
    public static function ubahJam(?string $fase, int $sisa, ?int $mulaiTs, string $aksi, int $sekarang): array|string
    {
        $jalan = $mulaiTs !== null && $fase !== null && $fase !== 'selesai';
        $kini  = $jalan ? max(0, $sisa - ($sekarang - $mulaiTs)) : $sisa;

        switch ($aksi) {
            case 'mulai':
                return $fase === null ? ['ronde1', self::DETIK_RONDE, $sekarang] : 'Jam sudah dimulai.';

            case 'jeda':
                return $jalan ? [$fase, $kini, null] : 'Jam tidak sedang berjalan.';

            case 'lanjut':
                if ($fase === null || $fase === 'selesai') {
                    return 'Tidak ada waktu yang bisa dilanjutkan.';
                }
                if ($jalan) {
                    return 'Jam sudah berjalan.';
                }

                return $sisa > 0 ? [$fase, $sisa, $sekarang] : 'Waktu fase ini sudah habis. Pindah ke fase berikutnya.';

            case 'fase':   // pindah ke fase berikutnya, jam berhenti sampai wasit menekan Mulai / Lanjut
                return match ($fase) {
                    'ronde1' => ['sisi', self::DETIK_SISI, null],
                    'sisi'   => ['ronde2', self::DETIK_RONDE, null],
                    'ronde2' => ['selesai', 0, null],
                    default  => 'Jam belum dimulai atau sudah selesai.',
                };

            case 'ulang':  // koreksi: waktu fase sekarang kembali penuh dan dijeda
                return match ($fase) {
                    'ronde1', 'ronde2' => [$fase, self::DETIK_RONDE, null],
                    'sisi'             => [$fase, self::DETIK_SISI, null],
                    default            => 'Tidak ada fase yang bisa diulang.',
                };
        }

        return 'Aksi tidak dikenal.';
    }

    /** Saat pertandingan selesai: jam dibekukan di sisa waktunya. */
    private function bekukanJam(Pertandingan $m): array
    {
        if (! $m->jam_fase) {
            return [];
        }
        $d = $m->jamData();

        return ['jam_sisa' => $d && $d['jalan'] ? max(0, (int) ceil(($d['akhir'] - now()->getTimestampMs()) / 1000)) : (int) $m->jam_sisa, 'jam_mulai_at' => null];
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

            $sisi = self::tentukanPemenang($m->tahap, (int) $m->skor_a, (int) $m->skor_b, $m->tb_jenis, (int) $m->ot_a, (int) $m->ot_b, (int) $m->tb_a, (int) $m->tb_b);
            $pemenang = $sisi === 'a' ? $m->tim_a_id : ($sisi === 'b' ? $m->tim_b_id : null);

            // Tie-break hanya dicatat bila skor utama memang seri di babak gugur
            $pakaiTb = $m->tahap !== 'grup' && (int) $m->skor_a === (int) $m->skor_b && $m->tb_jenis;

            $m->update([
                'status' => 'finished', 'selesai_at' => now(), 'pemenang_id' => $pemenang,
                'tb_jenis' => $pakaiTb ? $m->tb_jenis : null,
                'ot_a' => $pakaiTb && $m->ot_a !== null ? (int) $m->ot_a : null,
                'ot_b' => $pakaiTb && $m->ot_b !== null ? (int) $m->ot_b : null,
                'tb_a' => $pakaiTb && $m->tb_jenis === 'penalti' ? (int) $m->tb_a : null,
                'tb_b' => $pakaiTb && $m->tb_jenis === 'penalti' ? (int) $m->tb_b : null,
            ] + $this->bekukanJam($m));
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
            ? 'Pemenang: ' . ((int) $hasil->pemenang_id === (int) $hasil->tim_a_id ? $hasil->timA->nama_tim : $hasil->timB->nama_tim)
                . ($hasil->tb_jenis ? ' (' . $hasil->ringkasTiebreak() . ')' : '') . '.'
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

            $m->update(['status' => 'scheduled', 'mulai_at' => null, 'skor_a' => null, 'skor_b' => null, 'tb_jenis' => null, 'tb_a' => null, 'tb_b' => null, 'ot_a' => null, 'ot_b' => null,
                'jam_fase' => null, 'jam_sisa' => null, 'jam_mulai_at' => null]);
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

    /** Skor tie-break: 0..99, tidak ada aturan lain (penalti dan ronde tambahan bisa terus bertambah). */
    public static function hitungTiebreak(int $a, int $b, string $tim, string $aksi): array
    {
        $nilai = ['a' => $a, 'b' => $b];

        if ($aksi === 'kurang') {
            if ($nilai[$tim] <= 0) {
                throw new \DomainException('Skor tie-break sudah 0.');
            }
            $nilai[$tim]--;
        } else {
            if ($nilai[$tim] >= 99) {
                throw new \DomainException('Skor maksimal 99.');
            }
            $nilai[$tim]++;
        }

        return [$nilai['a'], $nilai['b']];
    }

    /**
     * Pemenang pertandingan: 'a', 'b', atau null (seri, hanya mungkin di babak grup).
     * Skor utama seri di babak gugur: dilihat skor perpanjangan, bila masih sama baru skor adu penalti.
     */
    public static function tentukanPemenang(string $tahap, int $a, int $b, ?string $tbJenis, int $otA, int $otB, int $tbA, int $tbB): ?string
    {
        if ($a !== $b) {
            return $a > $b ? 'a' : 'b';
        }
        if ($tahap === 'grup' || ! $tbJenis) {
            return null;
        }
        if ($tbJenis === 'penalti') {
            return $tbA === $tbB ? null : ($tbA > $tbB ? 'a' : 'b');
        }

        return $otA === $otB ? null : ($otA > $otB ? 'a' : 'b');   // perpanjangan
    }

    /** true bila pertandingan boleh diakhiri, selain itu pesan alasan (fungsi murni, mudah diuji). */
    public static function periksaSelesai(string $kategori, string $tahap, int $a, int $b, ?string $tbJenis, int $otA, int $otB, int $tbA, int $tbB, bool $penentu = false): bool|string
    {
        // Sumo grup biasa boleh seri 1-1 (3 ronde, satu ronde imbang). Laga penentu harus ada pemenang.
        $seriSumoGrup = $kategori === 'Robot Sumo' && $tahap === 'grup' && ! $penentu && $a === $b && $a === 1;

        if ($kategori === 'Robot Sumo' && max($a, $b) < self::SUMO_MENANG && ! $seriSumoGrup) {
            return 'Robot Sumo: pertandingan selesai setelah salah satu tim memenangkan ' . self::SUMO_MENANG . ' ronde.';
        }
        if ($tahap !== 'grup' && $a === $b) {
            if (! $tbJenis) {
                return 'Skor seri. Babak gugur harus ada pemenang: mulai perpanjangan waktu dulu.';
            }
            if ($tbJenis === 'perpanjangan' && $otA === $otB) {
                return 'Perpanjangan masih seri. Lanjutkan ke adu penalti.';
            }
            if ($tbJenis === 'penalti' && $tbA === $tbB) {
                return 'Skor adu penalti masih sama. Lanjutkan sampai ada pemenang.';
            }
        }

        return true;
    }

    private function bolehSelesai(Pertandingan $m): bool|string
    {
        return self::periksaSelesai($m->kategori, $m->tahap, (int) $m->skor_a, (int) $m->skor_b, $m->tb_jenis, (int) $m->ot_a, (int) $m->ot_b, (int) $m->tb_a, (int) $m->tb_b, (bool) $m->penentu);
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

    private function catat(Pertandingan $m, Wasit $wasit, string $aksi, ?string $tim = null, ?array $skor = null): void
    {
        PertandinganLog::create([
            'pertandingan_id' => $m->id,
            'wasit_id'        => $wasit->id,
            'aksi'            => $aksi,
            'tim'             => $tim,
            'skor_a'          => $skor[0] ?? (int) $m->skor_a,   // aksi tie-break mencatat skor tie-break
            'skor_b'          => $skor[1] ?? (int) $m->skor_b,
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
