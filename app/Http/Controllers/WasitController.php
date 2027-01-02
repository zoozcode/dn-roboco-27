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

    /** Robot Sumo: jumlah ronde yang harus dimenangkan (best of 3 = 2). Ubah di sini bila aturan lomba berbeda. */
    public const SUMO_MENANG = 2;        // BO3: menang 2 ronde
    public const SUMO_MENANG_FINAL = 3;  // Final Robot Sumo: BO5, menang 3 ronde

    /** Ronde yang harus dimenangkan untuk menang. Sumo: final BO5 (3), selain itu BO3 (2). */
    public static function targetMenang(string $kategori, string $tahap): int
    {
        return $kategori === 'Robot Sumo' && $tahap === 'final' ? self::SUMO_MENANG_FINAL : self::SUMO_MENANG;
    }

    /** Robot Soccer: 2 ronde x 3 menit, pergantian sisi 1 menit (detik). */
    public const DETIK_RONDE = 180;
    public const DETIK_SISI  = 60;

    /** Laga penentu Soccer: 1 ronde 2 menit. */
    public const DETIK_PENENTU = 120;

    // =====================================================================
    //  DAFTAR TUGAS
    // =====================================================================
    public function index(Request $request)
    {
        $wasit = $this->wasit();

        $semua = Pertandingan::where('wasit_id', $wasit->id)
            ->with(['grup', 'timA', 'timB'])
            ->orderByRaw('arena is null')->orderBy('arena')->orderByRaw('urutan is null')->orderBy('urutan')->orderBy('id')
            ->get();

        $filter = in_array($request->query('filter'), ['giliran', 'mendatang', 'selesai'], true) ? $request->query('filter') : 'semua';

        // Laga yang sudah boleh dimulai sekarang (giliran mejanya tiba)
        $giliran = fn ($m) => $m->status === 'scheduled' && $m->tim_a_id && $m->tim_b_id && self::cekGiliran($m) === true;
        $boleh   = $semua->filter($giliran);

        $tampil = match ($filter) {
            'giliran'   => $boleh,
            'mendatang' => $semua->filter(fn ($m) => $m->status !== 'finished'),
            'selesai'   => $semua->filter(fn ($m) => $m->status === 'finished'),
            default     => $semua,
        };

        $berikut = $semua->first(fn ($m) => $m->status === 'live') ?? $boleh->first();

        return view('wasit.dashboard', [
            'wasit'      => $wasit,
            'filter'     => $filter,
            'berikut'    => $berikut,
            'perMeja'    => $tampil->groupBy(fn ($m) => $m->arena ?: 'tanpa'),
            'bolehIds'   => $boleh->pluck('id')->flip(),
            'hitung'     => [
                'total'   => $semua->count(),
                'giliran' => $boleh->count(),
                'live'    => $semua->where('status', 'live')->count(),
                'selesai' => $semua->where('status', 'finished')->count(),
            ],
        ]);
    }

    /**
     * Giliran di meja: laga baru boleh dimulai bila semua laga dengan urutan lebih kecil di meja yang sama sudah selesai
     * dan tidak ada laga lain yang sedang berlangsung di meja itu. Laga tanpa meja atau urutan boleh dimulai kapan saja.
     *
     * @return true|string true bila boleh, selain itu pesan alasannya
     */
    public static function cekGiliran(Pertandingan $m): bool|string
    {
        if (! $m->arena) {
            return true;
        }

        $meja = Pertandingan::where('kategori', $m->kategori)->where('arena', $m->arena)->where('id', '!=', $m->id);

        if ((clone $meja)->where('status', 'live')->exists()) {
            return 'Meja ' . $m->arena . ' masih dipakai pertandingan lain. Tunggu sampai selesai.';
        }

        if ($m->urutan) {
            $depan = (clone $meja)->where('status', '!=', 'finished')->where('urutan', '<', $m->urutan)->orderBy('urutan')->with(['timA', 'timB'])->first();
            if ($depan) {
                return 'Belum giliran. Di Meja ' . $m->arena . ' masih ada urutan ' . $depan->urutan . ' (' . $depan->timA?->nama_tim . ' vs ' . $depan->timB?->nama_tim . ') yang belum selesai. Bila tim tidak hadir, minta admin mengubah urutannya.';
            }
        }

        return true;
    }

    /** Wasit berperan satu kategori (Robot Sumo / Robot Soccer). Tanpa peran (kosong) = boleh keduanya, untuk akun lama. */
    public static function cocokKategori(?string $peranWasit, string $kategoriLaga): bool
    {
        return ! $peranWasit || $peranWasit === $kategoriLaga;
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
            'targetSumo' => self::targetMenang($pertandingan->kategori, $pertandingan->tahap),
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

            if (! self::cocokKategori($wasit->kategori, $m->kategori)) {
                return 'Kamu terdaftar sebagai wasit ' . $wasit->kategori . ', jadi tidak bisa memulai pertandingan ' . $m->kategori . '. Hubungi admin bila penugasan ini keliru.';
            }

            if (($giliran = self::cekGiliran($m)) !== true) {
                return $giliran;
            }

            if (Pertandingan::where('wasit_id', $wasit->id)->where('status', 'live')->where('id', '!=', $m->id)->exists()) {
                return 'Selesaikan dulu pertandingan lain yang sedang berlangsung.';
            }

            $m->update(['status' => 'live', 'mulai_at' => now(), 'skor_a' => 0, 'skor_b' => 0, 'tb_jenis' => null, 'tb_a' => null, 'tb_b' => null, 'ot_a' => null, 'ot_b' => null, 'pen_urut' => null,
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

                // Robot Soccer: gol baru bisa dicatat setelah jam pertandingan dimulai (tombol Mulai Ronde 1)
                if ($m->kategori === 'Robot Soccer' && $request->aksi === 'tambah' && ! $m->jam_fase) {
                    throw new \DomainException('Tekan "Mulai Ronde 1" dulu. Skor baru bisa ditambah setelah waktu pertandingan dimulai.');
                }

                [$a, $b] = self::hitungSkor($m->kategori, (int) $m->skor_a, (int) $m->skor_b, $request->tim, $request->aksi, self::targetMenang($m->kategori, $m->tahap));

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
    //  ADU PENALTI ROBOT SOCCER, dipanggil lewat fetch.
    //  Dipakai di babak gugur dan di laga penentu grup bila skor seri setelah 2 ronde (tanpa perpanjangan waktu).
    //  Tiap tim 3 tendangan bergantian; bila masih sama, sudden death: satu tendangan per tim per putaran,
    //  pemenang bila setelah jumlah tendangan kedua tim sama salah satu unggul.
    //  Dicatat tendangan demi tendangan di pen_urut (g = gol, x = gagal). Skor pertandingan tidak berubah.
    //  aksi: mulai, gol, gagal, urung (hapus tendangan terakhir), batal
    // =====================================================================
    public function tiebreak(Request $request, Pertandingan $pertandingan)
    {
        $wasit = $this->milik($pertandingan);

        $request->validate(['aksi' => 'required|in:mulai,gol,gagal,urung,batal']);

        try {
            $m = DB::transaction(function () use ($request, $pertandingan, $wasit) {
                $m = Pertandingan::whereKey($pertandingan->id)->lockForUpdate()->first();

                if ($m->status !== 'live') {
                    throw new \DomainException('Pertandingan tidak sedang berlangsung.');
                }
                if ($m->kategori !== 'Robot Soccer') {
                    throw new \DomainException('Adu penalti hanya untuk Robot Soccer.');
                }
                if ($m->tahap === 'grup' && ! $m->penentu) {
                    throw new \DomainException('Di babak grup hasil seri diperbolehkan, tanpa adu penalti. Adu penalti hanya untuk babak gugur dan laga penentu.');
                }

                $aksi  = $request->aksi;
                $urut  = (string) $m->pen_urut;
                $tim   = null;

                if ($aksi === 'mulai') {
                    if ((int) $m->skor_a !== (int) $m->skor_b) {
                        throw new \DomainException('Skor belum seri, tidak perlu adu penalti.');
                    }
                    if ($m->tb_jenis) {
                        throw new \DomainException('Adu penalti sudah berjalan. Batalkan dulu bila ingin mengulang dari awal.');
                    }
                    $urut = '';
                } elseif ($aksi === 'batal') {
                    $urut = null;
                } else {
                    if ($m->tb_jenis !== 'penalti') {
                        throw new \DomainException('Adu penalti belum dimulai.');
                    }
                    if ($aksi === 'urung') {
                        if ($urut === '') {
                            throw new \DomainException('Belum ada tendangan yang bisa diurungkan.');
                        }
                        $urut = substr($urut, 0, -1);
                    } else {
                        if (self::statusPenalti($urut)['pemenang'] !== null) {
                            throw new \DomainException('Adu penalti sudah ada pemenangnya. Urungkan tendangan terakhir bila ada kesalahan.');
                        }
                        if (strlen($urut) >= 150) {
                            throw new \DomainException('Jumlah tendangan sudah mencapai batas.');
                        }
                        $tim   = self::statusPenalti($urut)['giliran'];
                        $urut .= $aksi === 'gol' ? 'g' : 'x';
                    }
                }

                if ($urut === null) {
                    $m->update(['tb_jenis' => null, 'pen_urut' => null, 'tb_a' => null, 'tb_b' => null, 'ot_a' => null, 'ot_b' => null]);
                    $skor = null;
                } else {
                    $st = self::statusPenalti($urut);
                    $m->update(['tb_jenis' => 'penalti', 'pen_urut' => $urut, 'tb_a' => $st['a'], 'tb_b' => $st['b'], 'ot_a' => null, 'ot_b' => null]);
                    $skor = [$st['a'], $st['b']];
                }

                $this->catat($m, $wasit, 'penalti_' . $aksi, $tim, $skor);

                return $m->refresh();
            });
        } catch (\DomainException $e) {
            return response()->json(['pesan' => $e->getMessage()], 422);
        }

        $this->siarkan($m);

        return response()->json($this->dataPenalti($m));
    }

    /** Keadaan adu penalti untuk dikirim ke ruang wasit. */
    private function dataPenalti(Pertandingan $m): array
    {
        $st = self::statusPenalti((string) $m->pen_urut);

        return $st + [
            'tb_jenis'     => $m->tb_jenis,
            'urut'         => (string) $m->pen_urut,
            'siap_selesai' => $this->bolehSelesai($m) === true,
        ];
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

                $baru = self::ubahJam($m->jam_fase, (int) $m->jam_sisa, $m->jam_mulai_at?->getTimestamp(), $request->aksi, now()->getTimestamp(), (bool) $m->penentu);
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
    public static function ubahJam(?string $fase, int $sisa, ?int $mulaiTs, string $aksi, int $sekarang, bool $penentu = false): array|string
    {
        $jalan = $mulaiTs !== null && $fase !== null && $fase !== 'selesai';
        $kini  = $jalan ? max(0, $sisa - ($sekarang - $mulaiTs)) : $sisa;
        $ronde = $penentu ? self::DETIK_PENENTU : self::DETIK_RONDE;   // laga penentu: 1 ronde 2 menit, tanpa pergantian sisi

        switch ($aksi) {
            case 'mulai':
                return $fase === null ? ['ronde1', $ronde, $sekarang] : 'Jam sudah dimulai.';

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
                    'ronde1' => $penentu ? ['selesai', 0, null] : ['sisi', self::DETIK_SISI, null],
                    'sisi'   => ['ronde2', self::DETIK_RONDE, null],
                    'ronde2' => ['selesai', 0, null],
                    default  => 'Jam belum dimulai atau sudah selesai.',
                };

            case 'ulang':  // koreksi: waktu fase sekarang kembali penuh dan dijeda
                return match ($fase) {
                    'ronde1', 'ronde2' => [$fase, $ronde, null],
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

            $sisi = self::tentukanPemenang($m->tahap, (int) $m->skor_a, (int) $m->skor_b, $m->tb_jenis, (string) $m->pen_urut, (bool) $m->penentu);
            $pemenang = $sisi === 'a' ? $m->tim_a_id : ($sisi === 'b' ? $m->tim_b_id : null);

            // Adu penalti hanya dicatat bila skor utama memang seri di babak gugur / laga penentu
            $pakaiTb = ($m->tahap !== 'grup' || $m->penentu) && (int) $m->skor_a === (int) $m->skor_b && $m->tb_jenis === 'penalti';
            $st      = self::statusPenalti((string) $m->pen_urut);

            $m->update([
                'status' => 'finished', 'selesai_at' => now(), 'pemenang_id' => $pemenang,
                'tb_jenis' => $pakaiTb ? 'penalti' : null,
                'pen_urut' => $pakaiTb ? (string) $m->pen_urut : null,
                'ot_a' => null, 'ot_b' => null,
                'tb_a' => $pakaiTb ? $st['a'] : null,
                'tb_b' => $pakaiTb ? $st['b'] : null,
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

            $m->update(['status' => 'scheduled', 'mulai_at' => null, 'skor_a' => null, 'skor_b' => null, 'tb_jenis' => null, 'tb_a' => null, 'tb_b' => null, 'ot_a' => null, 'ot_b' => null, 'pen_urut' => null,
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
    public static function hitungSkor(string $kategori, int $a, int $b, string $tim, string $aksi, int $target = self::SUMO_MENANG): array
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
                if ($nilai[$lawan] >= $target) {
                    throw new \DomainException('Lawan sudah memenangkan pertandingan. Kurangi skornya dulu bila ada salah input.');
                }
                if ($nilai[$tim] >= $target) {
                    throw new \DomainException('Tim ini sudah menang ' . $target . ' ronde.');
                }
            } elseif ($nilai[$tim] >= 99) {
                throw new \DomainException('Skor maksimal 99.');
            }
            $nilai[$tim]++;
        }

        return [$nilai['a'], $nilai['b']];
    }

    /**
     * Keadaan adu penalti dari urutan tendangan (fungsi murni, mudah diuji).
     * Tendangan ke-1 tim A, ke-2 tim B, dst. Pemenang hanya ditentukan bila kedua tim sudah menendang
     * sama banyak (minimal 3 tendangan) dan jumlah golnya berbeda.
     *
     * @return array{a:int,b:int,kali_a:int,kali_b:int,giliran:string,pemenang:?string,sudden:bool}
     */
    public static function statusPenalti(string $urut): array
    {
        $a = $b = $ka = $kb = 0;
        foreach (str_split($urut) as $i => $c) {
            if ($i % 2 === 0) {
                $ka++;
                $a += $c === 'g' ? 1 : 0;
            } else {
                $kb++;
                $b += $c === 'g' ? 1 : 0;
            }
        }

        $pemenang = ($ka === $kb && $ka >= 3 && $a !== $b) ? ($a > $b ? 'a' : 'b') : null;

        return [
            'a' => $a, 'b' => $b, 'kali_a' => $ka, 'kali_b' => $kb,
            'giliran'  => strlen($urut) % 2 === 0 ? 'a' : 'b',
            'pemenang' => $pemenang,
            'sudden'   => min($ka, $kb) >= 3 && $pemenang === null,
        ];
    }

    /**
     * Pemenang pertandingan: 'a', 'b', atau null (seri, hanya mungkin di babak grup biasa).
     * Skor 2 ronde seri di babak gugur atau laga penentu: dilihat hasil adu penalti.
     */
    public static function tentukanPemenang(string $tahap, int $a, int $b, ?string $tbJenis, string $urut, bool $penentu = false): ?string
    {
        if ($a !== $b) {
            return $a > $b ? 'a' : 'b';
        }
        if (($tahap === 'grup' && ! $penentu) || $tbJenis !== 'penalti') {
            return null;
        }

        return self::statusPenalti($urut)['pemenang'];
    }

    /** true bila pertandingan boleh diakhiri, selain itu pesan alasan (fungsi murni, mudah diuji). */
    public static function periksaSelesai(string $kategori, string $tahap, int $a, int $b, ?string $tbJenis, string $urut, bool $penentu = false, int $target = self::SUMO_MENANG): bool|string
    {
        // Sumo tidak ada seri (grup, penentu, maupun gugur): selesai hanya setelah salah satu tim menang $target ronde.
        if ($kategori === 'Robot Sumo' && max($a, $b) < $target) {
            return 'Robot Sumo: pertandingan selesai setelah salah satu tim memenangkan ' . $target . ' ronde' . ($target > 2 ? ' (final BO5)' : '') . '.';
        }
        if (($tahap !== 'grup' || $penentu) && $a === $b) {
            if ($tbJenis !== 'penalti') {
                return 'Skor seri. Pemenang harus ditentukan lewat adu penalti: mulai adu penalti dulu.';
            }
            if (self::statusPenalti($urut)['pemenang'] === null) {
                return 'Adu penalti belum ada pemenang. Lanjutkan sampai ada pemenang.';
            }
        }

        return true;
    }

    private function bolehSelesai(Pertandingan $m): bool|string
    {
        return self::periksaSelesai($m->kategori, $m->tahap, (int) $m->skor_a, (int) $m->skor_b, $m->tb_jenis, (string) $m->pen_urut, (bool) $m->penentu, self::targetMenang($m->kategori, $m->tahap));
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
