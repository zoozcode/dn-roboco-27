<?php

namespace App\Services;

use App\Models\Grup;
use App\Models\Pertandingan;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class KlasemenService
{
    public const POIN_MENANG = 3;
    public const POIN_SERI   = 1;
    public const POIN_KALAH  = 0;

    /** Jumlah tim terbaik per grup yang lolos ke babak gugur. */
    public const LOLOS = 2;

    /** Aturan peringkat dalam kalimat, untuk ditampilkan di halaman admin dan layar skor. */
    public static function aturan(bool $sumo): array
    {
        $satuan = $sumo ? 'ronde' : 'gol';

        return [
            'Poin: menang 3, seri 1, kalah 0.',
            'Selisih ' . $satuan . ' (' . $satuan . ' masuk dikurangi ' . $satuan . ' kemasukan).',
            ($sumo ? 'Ronde dimenangkan' : 'Gol masuk') . ' terbanyak.',
            'Head-to-head: hanya pertandingan antar tim yang masih sama, dihitung poin, lalu selisih, lalu ' . $satuan . ' masuk dari pertemuan mereka saja.',
            'Undian oleh panitia bila masih sama persis. Hasil undian tercatat dan terkunci setelah babak gugur dibuat.',
        ];
    }

    public function hitung(string $kategori): Collection
    {
        $grups = Grup::where('kategori', $kategori)->with('tims')->orderBy('nama')->get();

        $laga = Pertandingan::where('kategori', $kategori)->where('tahap', 'grup')
            ->get(['id', 'grup_id', 'tim_a_id', 'tim_b_id', 'skor_a', 'skor_b', 'status'])
            ->groupBy('grup_id');

        $undian = Schema::hasColumn('grup_tim', 'undian')
            ? DB::table('grup_tim')->whereIn('grup_id', $grups->pluck('id'))->whereNotNull('undian')->pluck('undian', 'registrasi_id')->all()
            : [];

        return $grups->map(function (Grup $g) use ($laga, $undian) {
            $semua   = $laga->get($g->id, collect());
            $selesai = $semua->where('status', 'finished');
            $tuntas  = $semua->count() > 0 && $selesai->count() === $semua->count();

            $baris = self::susun(
                $g->tims->pluck('nama_tim', 'id')->all(),
                $selesai->map(fn ($m) => ['a' => $m->tim_a_id, 'b' => $m->tim_b_id, 'sa' => (int) $m->skor_a, 'sb' => (int) $m->skor_b])->all(),
                $undian,
                $tuntas
            );

            $seri = $tuntas ? self::himpunanSeri($baris) : [];

            return [
                'grup'        => $g,
                'baris'       => $baris,
                'selesai'     => $selesai->count(),
                'total'       => $semua->count(),
                'tuntas'      => $tuntas,
                'perluUndian' => $seri !== [],
                'seriUndian'  => $seri,
                'sudahUndi'   => collect($baris)->contains(fn ($b) => $b['catatan'] === 'Undian'),
            ];
        })->values();
    }

    public static function susun(array $tims, array $laga, array $undian = [], bool $tuntas = true): array
    {
        $baris = [];
        foreach ($tims as $id => $nama) {
            $baris[$id] = [
                'id' => $id, 'nama' => $nama,
                'main' => 0, 'menang' => 0, 'seri' => 0, 'kalah' => 0,
                'gm' => 0, 'gk' => 0, 'selisih' => 0, 'poin' => 0,
                'catatan' => null, 'perlu_undian' => false, 'seri_kunci' => null,
            ];
        }

        $sah = [];
        foreach ($laga as $m) {
            if (! isset($baris[$m['a']], $baris[$m['b']])) {
                continue;
            }
            $sah[] = $m;

            foreach ([[$m['a'], $m['sa'], $m['sb']], [$m['b'], $m['sb'], $m['sa']]] as [$x, $sx, $sy]) {
                $baris[$x]['main']++;
                $baris[$x]['gm'] += $sx;
                $baris[$x]['gk'] += $sy;

                if ($sx > $sy)       { $baris[$x]['menang']++; $baris[$x]['poin'] += self::POIN_MENANG; }
                elseif ($sx === $sy) { $baris[$x]['seri']++;   $baris[$x]['poin'] += self::POIN_SERI; }
                else                 { $baris[$x]['kalah']++;  $baris[$x]['poin'] += self::POIN_KALAH; }
            }
        }

        foreach ($baris as &$b) {
            $b['selisih'] = $b['gm'] - $b['gk'];
        }
        unset($b);

        $urut = self::urutkan(array_values($baris), $sah, $undian);

        foreach ($urut as $i => &$b) {
            $b['peringkat'] = $i + 1;
            $b['lolos']     = $i < self::LOLOS;
        }
        unset($b);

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
                $b['catatan']      = $penting ? 'Perlu undian' : null;
                if (! $penting) {
                    $b['seri_kunci'] = null;
                }
            }
        }
        unset($b);

        return $urut;
    }

    public static function himpunanSeri(array $baris): array
    {
        $hasil = [];
        foreach ($baris as $b) {
            if ($b['perlu_undian'] && $b['seri_kunci'] !== null) {
                $hasil[$b['seri_kunci']][] = ['id' => $b['id'], 'nama' => $b['nama']];
            }
        }

        return array_values($hasil);
    }

    // ------------------------------------------------------------------ INTERNAL

    private static function kunci(array $b): array
    {
        return [$b['poin'], $b['selisih'], $b['gm']];
    }

    private static function urutkan(array $kelompok, array $laga, array $undian): array
    {
        usort($kelompok, fn ($x, $y) => self::kunci($y) <=> self::kunci($x) ?: strcasecmp($x['nama'], $y['nama']));

        $hasil = [];
        foreach (self::potong($kelompok, [self::class, 'kunci']) as $blok) {
            array_push($hasil, ...(count($blok) === 1 ? $blok : self::pecah($blok, $laga, $undian)));
        }

        return $hasil;
    }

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

    private static function pecah(array $blok, array $laga, array $undian): array
    {
        $ids  = array_column($blok, 'id');
        $mini = array_fill_keys($ids, ['poin' => 0, 'selisih' => 0, 'gm' => 0]);

        foreach ($laga as $m) {
            if (! in_array($m['a'], $ids, true) || ! in_array($m['b'], $ids, true)) {
                continue;
            }
            foreach ([[$m['a'], $m['sa'], $m['sb']], [$m['b'], $m['sb'], $m['sa']]] as [$x, $sx, $sy]) {
                $mini[$x]['gm'] += $sx;
                $mini[$x]['selisih'] += $sx - $sy;
                $mini[$x]['poin'] += $sx > $sy ? self::POIN_MENANG : ($sx === $sy ? self::POIN_SERI : self::POIN_KALAH);
            }
        }

        $kunciMini = fn ($b) => [$mini[$b['id']]['poin'], $mini[$b['id']]['selisih'], $mini[$b['id']]['gm']];
        usort($blok, fn ($x, $y) => $kunciMini($y) <=> $kunciMini($x) ?: strcasecmp($x['nama'], $y['nama']));
        $sub = self::potong($blok, $kunciMini);

        $hasil = [];

        if (count($sub) === 1) {
            $tanda = json_encode([self::kunci($blok[0]), $kunciMini($blok[0])]);
            usort($blok, fn ($x, $y) => ($undian[$x['id']] ?? PHP_INT_MAX) <=> ($undian[$y['id']] ?? PHP_INT_MAX) ?: strcasecmp($x['nama'], $y['nama']));

            foreach (self::potong($blok, fn ($b) => [$undian[$b['id']] ?? null]) as $kel) {
                foreach ($kel as $b) {
                    $diundi = count($kel) === 1 && isset($undian[$b['id']]);
                    $b['catatan']    = $diundi ? 'Undian' : null;
                    $b['seri_kunci'] = $diundi ? null : $tanda . '|' . ($undian[$kel[0]['id']] ?? 'x');
                    $hasil[] = $b;
                }
            }

            return $hasil;
        }

        foreach ($sub as $s) {
            if (count($s) === 1) {
                $s[0]['catatan'] = 'Head-to-head';
                $hasil[] = $s[0];
            } else {
                foreach (self::pecah($s, $laga, $undian) as $b) {
                    $b['catatan'] = $b['catatan'] ?? 'Head-to-head';
                    $hasil[] = $b;
                }
            }
        }

        return $hasil;
    }
}
