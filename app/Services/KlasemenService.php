<?php

namespace App\Services;

use App\Models\Grup;
use App\Models\Pertandingan;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Klasemen babak grup, dihitung langsung dari pertandingan berstatus "finished".
 *
 * ATURAN PERINGKAT (berlaku bila poin sama, urut dari atas):
 *   1. Poin               Soccer: menang 3, seri 1, kalah 0.  Sumo: menang 1, seri 1, kalah 0
 *   2. Selisih skor       soccer: selisih gol, sumo: selisih ronde
 *   3. Skor masuk         soccer: gol memasukkan, sumo: ronde dimenangkan
 *   4. Head-to-head       HANYA bila tepat dua tim yang masih sama
 *   5. Pertandingan penentu (tie-break match), hanya bila kesamaan memengaruhi kelolosan ke babak gugur:
 *        Soccer: 1 ronde 2 menit, gol terbanyak menang, bila seri adu penalti.
 *        Sumo  : Best of Three.
 *      Hasilnya hanya menentukan peringkat (pertandingans.penentu = 1), tidak menambah poin atau skor klasemen.
 *      Bila 3 tim atau lebih masih sama, semua pasangannya bertanding; urut menurut jumlah kemenangan.
 *   6. Undian hanya cadangan terakhir (mis. tiga tim saling mengalahkan melingkar di laga penentu).
 *
 * Seri di babak grup DIPERBOLEHKAN, tanpa perpanjangan dan tanpa adu penalti.
 */
class KlasemenService
{
    public const POIN_MENANG = 3;
    public const POIN_SERI   = 1;
    public const POIN_KALAH  = 0;

    /** Poin Robot Sumo: menang, seri, kalah. */
    public const SUMO_POIN = [1, 1, 0];

    /** Jumlah tim terbaik per grup yang lolos ke babak gugur. */
    public const LOLOS = 2;

    /** Aturan peringkat dalam kalimat, untuk ditampilkan di halaman admin dan layar skor. */
    public static function aturan(bool $sumo): array
    {
        if ($sumo) {
            return [
                'Poin: menang 1, kalah 0. Menang 2-0 atau 2-1 sama-sama dapat 1 poin. Robot Sumo tidak ada seri. Poin klasemen berbeda dengan skor ronde.',
                'Selisih ronde (ronde dimenangkan dikurangi ronde kalah).',
                'Ronde dimenangkan terbanyak.',
                'Head-to-head (hasil pertemuan langsung), hanya bila tepat dua tim yang masih sama.',
                'Pertandingan penentu Best of Three bila semua kriteria masih sama dan memengaruhi kelolosan. Hasilnya hanya menentukan peringkat, tidak menambah poin atau skor klasemen.',
                'Bila laga penentu tiga tim atau lebih saling mengalahkan melingkar (mis. 1-1-1): tim yang lebih cepat memenangkan laganya (lebih cepat mencapai skor menang) peringkatnya di atas.',
                'Robot Sumo tidak memakai undian. Bila waktu menangnya persis sama, yang lebih dulu menyelesaikan laganya di atas.',
            ];
        }

        return [
            'Poin: menang 3, seri 1, kalah 0. Seri di babak grup tanpa adu penalti.',
            'Selisih gol (gol memasukkan dikurangi gol kemasukan).',
            'Gol memasukkan terbanyak.',
            'Head-to-head (hasil pertemuan langsung), hanya bila tepat dua tim yang masih sama.',
            'Pertandingan penentu 1 ronde (2 menit) bila semua kriteria masih sama dan memengaruhi kelolosan. Gol terbanyak menang, bila masih seri ditentukan adu penalti. Hasilnya hanya menentukan peringkat, tidak menambah poin atau gol klasemen.',
            'Undian hanya cadangan terakhir, bila laga penentu tiga tim atau lebih saling mengalahkan melingkar.',
        ];
    }

    /** Kolom laga yang dibutuhkan; kolom penentu hanya dibaca bila migration-nya sudah dijalankan. */
    private function kolomLaga(): array
    {
        $k = ['id', 'grup_id', 'tim_a_id', 'tim_b_id', 'skor_a', 'skor_b', 'status', 'pemenang_id'];
        if (Schema::hasColumn('pertandingans', 'penentu')) {
            $k[] = 'penentu';
        }

        return $k;
    }

    /**
     * @return Collection<int, array{grup: Grup, baris: array, selesai: int, total: int, tuntas: bool, perluUndian: bool, seriUndian: array, sudahUndi: bool, perluPenentu: bool, penentu: array}>
     */
    public function hitung(string $kategori): Collection
    {
        $sumo  = $kategori === 'Robot Sumo';
        $grups = Grup::where('kategori', $kategori)->with('tims')->orderBy('nama')->get();

        $laga = Pertandingan::where('kategori', $kategori)->where('tahap', 'grup')
            ->get($this->kolomLaga())
            ->groupBy('grup_id');

        $undian = Schema::hasColumn('grup_tim', 'undian')
            ? DB::table('grup_tim')->whereIn('grup_id', $grups->pluck('id'))->whereNotNull('undian')->pluck('undian', 'registrasi_id')->all()
            : [];

        return $grups->map(function (Grup $g) use ($laga, $undian, $sumo) {
            $semuaLaga = $laga->get($g->id, collect());
            $semua     = $semuaLaga->reject(fn ($m) => (bool) ($m->penentu ?? false));   // laga penentu tidak ikut klasemen
            $penentuDb = $semuaLaga->filter(fn ($m) => (bool) ($m->penentu ?? false))->values();
            $selesai   = $semua->where('status', 'finished');
            $tuntas    = $semua->count() > 0 && $selesai->count() === $semua->count();

            // 'w' = id tim pemenang laga penentu (dari pemenang_id: gol terbanyak, atau adu penalti bila seri)
            $penentu = $penentuDb->map(fn ($m) => ['id' => $m->id, 'a' => $m->tim_a_id, 'b' => $m->tim_b_id, 'w' => $m->pemenang_id ? (int) $m->pemenang_id : null, 'selesai' => $m->status === 'finished',
                'dur' => ($m->mulai_at && $m->selesai_at) ? max(1, $m->selesai_at->getTimestamp() - $m->mulai_at->getTimestamp()) : null,
                'fin' => $m->selesai_at ? $m->selesai_at->getTimestamp() : null])->all();

            $baris = self::susun(
                $g->tims->pluck('nama_tim', 'id')->all(),
                $selesai->map(fn ($m) => ['a' => $m->tim_a_id, 'b' => $m->tim_b_id, 'sa' => (int) $m->skor_a, 'sb' => (int) $m->skor_b])->all(),
                $undian,
                $tuntas,
                $sumo,
                $penentu
            );

            $seri = $tuntas ? self::himpunanSeri($baris) : [];
            $seriUndian  = array_values(array_filter($seri, fn ($k) => $k['jenis'] === 'undian'));
            $seriPenentu = array_values(array_filter($seri, fn ($k) => $k['jenis'] === 'penentu'));

            // Daftar pasangan yang harus bertanding (atau sedang menunggu hasil) di laga penentu
            $pasangan = [];
            foreach ($seriPenentu as $kel) {
                $tim = $kel['tim'];
                for ($i = 0; $i < count($tim); $i++) {
                    for ($j = $i + 1; $j < count($tim); $j++) {
                        $ada = collect($penentu)->first(fn ($p) => ($p['a'] === $tim[$i]['id'] && $p['b'] === $tim[$j]['id']) || ($p['a'] === $tim[$j]['id'] && $p['b'] === $tim[$i]['id']));
                        $pasangan[] = ['a' => $tim[$i], 'b' => $tim[$j], 'laga' => $ada['id'] ?? null, 'selesai' => $ada['selesai'] ?? false];
                    }
                }
            }

            return [
                'grup'         => $g,
                'baris'        => $baris,
                'selesai'      => $selesai->count(),
                'total'        => $semua->count(),
                'tuntas'       => $tuntas,
                'perluUndian'  => $seriUndian !== [],
                'seriUndian'   => array_map(fn ($k) => $k['tim'], $seriUndian),   // [[ ['id'=>, 'nama'=>], ... ], ...]
                'perluPenentu' => $seriPenentu !== [],
                'seriPenentu'  => array_map(fn ($k) => $k['tim'], $seriPenentu),
                'penentu'      => $pasangan,
                'sudahUndi'    => collect($baris)->contains(fn ($b) => $b['catatan'] === 'Undian'),
                'adaPenentu'   => $penentuDb->isNotEmpty(),
            ];
        })->values();
    }

    /**
     * Inti perhitungan (fungsi murni, tanpa database, mudah diuji).
     *
     * @param  array<int,string> $tims    [id => nama]
     * @param  array<int,array{a:int,b:int,sa:int,sb:int}> $laga  hanya pertandingan yang sudah selesai
     * @param  array<int,int>    $undian  [id tim => nomor undian], nomor kecil = peringkat lebih baik
     * @param  bool              $tuntas  bila false, kesamaan total belum dianggap perlu undian
     * @return array<int,array<string,mixed>> baris terurut + 'peringkat', 'lolos', 'catatan', 'perlu_undian', 'awal_seri'
     */
    public static function susun(array $tims, array $laga, array $undian = [], bool $tuntas = true, bool $sumo = false, array $penentu = []): array
    {
        $pt    = $sumo ? self::SUMO_POIN : [self::POIN_MENANG, self::POIN_SERI, self::POIN_KALAH];
        $baris = [];
        foreach ($tims as $id => $nama) {
            $baris[$id] = [
                'id' => $id, 'nama' => $nama,
                'main' => 0, 'menang' => 0, 'seri' => 0, 'kalah' => 0,
                'gm' => 0, 'gk' => 0, 'selisih' => 0, 'poin' => 0,
                'catatan' => null, 'perlu_undian' => false, 'seri_kunci' => null, 'jenis_seri' => null,
            ];
        }

        $sah = [];
        foreach ($laga as $m) {
            if (! isset($baris[$m['a']], $baris[$m['b']])) {
                continue; // tim sudah dikeluarkan dari grup
            }
            $sah[] = $m;

            foreach ([[$m['a'], $m['sa'], $m['sb']], [$m['b'], $m['sb'], $m['sa']]] as [$x, $sx, $sy]) {
                $baris[$x]['main']++;
                $baris[$x]['gm'] += $sx;
                $baris[$x]['gk'] += $sy;

                if ($sx > $sy)       { $baris[$x]['menang']++; $baris[$x]['poin'] += $pt[0]; }
                elseif ($sx === $sy) { $baris[$x]['seri']++;   $baris[$x]['poin'] += $pt[1]; }
                else                 { $baris[$x]['kalah']++;  $baris[$x]['poin'] += $pt[2]; }
            }
        }

        foreach ($baris as &$b) {
            $b['selisih'] = $b['gm'] - $b['gk'];
        }
        unset($b);

        $urut = self::urutkan(array_values($baris), $sah, $undian, $pt, $sumo, $penentu);

        foreach ($urut as $i => &$b) {
            $b['peringkat'] = $i + 1;
            $b['lolos']     = $i < self::LOLOS;
        }
        unset($b);

        // Tandai awal tiap kelompok yang sama persis; hanya penting bila memengaruhi 2 teratas dan grup sudah tuntas
        $awal = [];
        foreach ($urut as $b) {
            if ($b['seri_kunci'] !== null && ! isset($awal[$b['seri_kunci']])) {
                $awal[$b['seri_kunci']] = $b['peringkat'];
            }
        }
        foreach ($urut as &$b) {
            $b['awal_seri'] = $b['seri_kunci'] !== null ? $awal[$b['seri_kunci']] : null;
            if ($b['seri_kunci'] !== null) {
                $penting = $tuntas && $b['awal_seri'] <= self::LOLOS;
                $b['perlu_undian'] = $penting;
                $b['catatan']      = $penting ? ($b['jenis_seri'] === 'penentu' ? 'Perlu penentu' : 'Perlu undian') : null;
                if (! $penting) {
                    $b['seri_kunci'] = null;
                    $b['jenis_seri'] = null;
                }
            }
        }
        unset($b);

        return $urut;
    }

    /**
     * Kelompok tim yang masih sama persis: [['jenis' => 'undian'|'penentu', 'tim' => [['id'=>, 'nama'=>], ...]], ...]
     */
    public static function himpunanSeri(array $baris): array
    {
        $hasil = [];
        foreach ($baris as $b) {
            if ($b['perlu_undian'] && $b['seri_kunci'] !== null) {
                $hasil[$b['seri_kunci']]['jenis'] = $b['jenis_seri'] ?? 'undian';
                $hasil[$b['seri_kunci']]['tim'][] = ['id' => $b['id'], 'nama' => $b['nama']];
            }
        }

        return array_values($hasil);
    }

    // ------------------------------------------------------------------ INTERNAL

    private static function kunci(array $b): array
    {
        return [$b['poin'], $b['selisih'], $b['gm']];
    }

    /** Urutkan satu kelompok: poin, selisih, skor masuk; sisa yang sama dipecah lewat head-to-head lalu undian. */
    private static function urutkan(array $kelompok, array $laga, array $undian, array $pt, bool $sumo, array $penentu): array
    {
        usort($kelompok, fn ($x, $y) => self::kunci($y) <=> self::kunci($x) ?: strcasecmp($x['nama'], $y['nama']));

        $hasil = [];
        foreach (self::potong($kelompok, [self::class, 'kunci']) as $blok) {
            array_push($hasil, ...(count($blok) === 1 ? $blok : self::pecahPenentu($blok, $laga, $undian, $pt, $penentu, $sumo)));
        }

        return $hasil;
    }

    /** Bagi daftar terurut menjadi blok-blok berisi nilai kunci yang sama. */
    private static function potong(array $urut, callable $kunci): array
    {
        $blok = [];
        foreach ($urut as $b) {
            $k = json_encode($kunci($b));
            if ($blok && $k === $blok[array_key_last($blok)]['k']) {
                $blok[array_key_last($blok)]['isi'][] = $b;
            } else {
                $blok[] = ['k' => $k, 'isi' => [$b]];
            }
        }

        return array_column($blok, 'isi');
    }

    /** Urutkan kelompok yang setara lewat undian panitia; yang belum diundi ditandai "perlu undian". */
    private static function denganUndian(array $blok, array $undian, string $tanda): array
    {
        usort($blok, fn ($x, $y) => ($undian[$x['id']] ?? PHP_INT_MAX) <=> ($undian[$y['id']] ?? PHP_INT_MAX) ?: strcasecmp($x['nama'], $y['nama']));

        $hasil = [];
        foreach (self::potong($blok, fn ($b) => [$undian[$b['id']] ?? null]) as $kel) {
            foreach ($kel as $b) {
                $diundi = count($kel) === 1 && isset($undian[$b['id']]);
                $b['catatan']    = $diundi ? 'Undian' : null;
                $b['seri_kunci'] = $diundi ? null : $tanda . '|' . ($undian[$kel[0]['id']] ?? 'x');
                $b['jenis_seri'] = $diundi ? null : 'undian';
                $hasil[] = $b;
            }
        }

        return $hasil;
    }

    /**
     * Head-to-head hanya bila tepat dua tim yang sama, lalu laga penentu (Sumo: Best of Three, Soccer: 1 ronde 2 menit
     * lalu adu penalti), dan undian hanya bila laga penentu melingkar.
     *
     * @param array<int,array{a:int,b:int,w:?int,selesai:bool,dur:?int,fin:?int}> $penentu
     */
    private static function pecahPenentu(array $blok, array $laga, array $undian, array $pt, array $penentu, bool $sumo = false): array
    {
        $ids   = array_column($blok, 'id');
        $tanda = json_encode([self::kunci($blok[0]), 'penentu', $ids]);

        // 1) head-to-head, hanya untuk dua tim
        if (count($blok) === 2) {
            [$x, $y] = $ids;
            $sx = $sy = 0; $px = $py = 0;
            foreach ($laga as $m) {
                $cocok = ($m['a'] === $x && $m['b'] === $y) || ($m['a'] === $y && $m['b'] === $x);
                if (! $cocok) {
                    continue;
                }
                [$ax, $ay] = $m['a'] === $x ? [$m['sa'], $m['sb']] : [$m['sb'], $m['sa']];
                $sx += $ax; $sy += $ay;
                $px += $ax > $ay ? $pt[0] : ($ax === $ay ? $pt[1] : $pt[2]);
                $py += $ay > $ax ? $pt[0] : ($ax === $ay ? $pt[1] : $pt[2]);
            }
            $kx = [$px, $sx - $sy, $sx];
            $ky = [$py, $sy - $sx, $sy];
            if ($kx !== $ky) {
                $urut = $kx > $ky ? $blok : array_reverse($blok);
                foreach ($urut as &$b) {
                    $b['catatan'] = 'Head-to-head';
                }
                unset($b);

                return array_values($urut);
            }
        }

        // 2) laga penentu: semua pasangan harus sudah selesai, lalu urut menurut jumlah kemenangan
        $menang  = array_fill_keys($ids, 0);
        $waktu   = array_fill_keys($ids, 0);   // total detik tim itu memenangkan laga penentu (kecil = lebih cepat)
        $selesaiAt = array_fill_keys($ids, PHP_INT_MAX);
        $lengkap = true;
        for ($i = 0; $i < count($ids); $i++) {
            for ($j = $i + 1; $j < count($ids); $j++) {
                $ketemu = null;
                $durLaga = null;
                foreach ($penentu as $p) {
                    if ($p['selesai'] && $p['w'] && (($p['a'] === $ids[$i] && $p['b'] === $ids[$j]) || ($p['a'] === $ids[$j] && $p['b'] === $ids[$i]))) {
                        $ketemu = $p['w'];
                        $durLaga = $p['dur'] ?? null;
                        $finLaga = $p['fin'] ?? PHP_INT_MAX;
                    }
                }
                if ($ketemu === null) {
                    $lengkap = false;
                } else {
                    $menang[$ketemu]++;
                    $waktu[$ketemu] += $durLaga ?? PHP_INT_MAX / 8;   // waktu tak tercatat = dianggap paling lambat
                    $selesaiAt[$ketemu] = min($selesaiAt[$ketemu], $finLaga);
                }
            }
        }

        if (! $lengkap) {
            usort($blok, fn ($x, $y) => strcasecmp($x['nama'], $y['nama']));
            foreach ($blok as &$b) {
                $b['catatan']    = null;
                $b['seri_kunci'] = $tanda;
                $b['jenis_seri'] = 'penentu';
            }
            unset($b);

            return $blok;
        }

        usort($blok, fn ($x, $y) => $menang[$y['id']] <=> $menang[$x['id']] ?: strcasecmp($x['nama'], $y['nama']));

        $hasil = [];
        foreach (self::potong($blok, fn ($b) => [$menang[$b['id']]]) as $kel) {
            if (count($kel) === 1) {
                $kel[0]['catatan'] = 'Laga penentu';
                $hasil[] = $kel[0];
            } else {
                // saling mengalahkan melingkar. Sumo: yang lebih cepat memenangkan laganya (lebih cepat mencapai skor menang)
                // di atas, tanpa undian. Bila waktunya persis sama, yang lebih dulu selesai; terakhir urut nama.
                if ($sumo) {
                    usort($kel, fn ($x, $y) => $waktu[$x['id']] <=> $waktu[$y['id']] ?: $selesaiAt[$x['id']] <=> $selesaiAt[$y['id']] ?: strcasecmp($x['nama'], $y['nama']));
                    foreach ($kel as $b) {
                        $b['catatan'] = 'Tercepat';
                        $hasil[] = $b;
                    }
                    continue;
                }
                array_push($hasil, ...self::denganUndian($kel, $undian, $tanda . '|u' . $menang[$kel[0]['id']]));
            }
        }

        return $hasil;
    }
}
