<?php

namespace App\Services;

use App\Models\Grup;
use App\Models\Pertandingan;
use Illuminate\Support\Collection;

/**
 * Klasemen babak grup, dihitung langsung dari pertandingan berstatus "finished".
 *
 * Urutan peringkat:
 *   1. Poin               (menang 3, seri 1, kalah 0)
 *   2. Selisih skor       (soccer: selisih gol, sumo: selisih ronde)
 *   3. Skor masuk         (soccer: gol masuk, sumo: ronde dimenangkan)
 *   4. Head-to-head       (hasil pertemuan langsung dua tim yang masih sama)
 *   5. Nama tim           (urutan abjad, sekadar penentu terakhir; undi/penentuan manual oleh panitia bila perlu)
 */
class KlasemenService
{
    public const POIN_MENANG = 3;
    public const POIN_SERI   = 1;
    public const POIN_KALAH  = 0;

    /** Jumlah tim terbaik per grup yang lolos ke babak gugur. */
    public const LOLOS = 2;

    /**
     * @return Collection<int, array{grup: Grup, baris: array, selesai: int, total: int, tuntas: bool}>
     */
    public function hitung(string $kategori): Collection
    {
        $grups = Grup::where('kategori', $kategori)->with('tims')->orderBy('nama')->get();

        $laga = Pertandingan::where('kategori', $kategori)->where('tahap', 'grup')
            ->get(['id', 'grup_id', 'tim_a_id', 'tim_b_id', 'skor_a', 'skor_b', 'status'])
            ->groupBy('grup_id');

        return $grups->map(function (Grup $g) use ($laga) {
            $semua   = $laga->get($g->id, collect());
            $selesai = $semua->where('status', 'finished');

            $baris = self::susun(
                $g->tims->pluck('nama_tim', 'id')->all(),
                $selesai->map(fn ($m) => ['a' => $m->tim_a_id, 'b' => $m->tim_b_id, 'sa' => (int) $m->skor_a, 'sb' => (int) $m->skor_b])->all()
            );

            return [
                'grup'    => $g,
                'baris'   => $baris,
                'selesai' => $selesai->count(),
                'total'   => $semua->count(),
                'tuntas'  => $semua->count() > 0 && $selesai->count() === $semua->count(),
            ];
        })->values();
    }

    /**
     * Inti perhitungan (fungsi murni, tanpa database, mudah diuji).
     *
     * @param  array<int,string> $tims  [id => nama]
     * @param  array<int,array{a:int,b:int,sa:int,sb:int}> $laga  hanya pertandingan yang sudah selesai
     * @return array<int,array<string,mixed>> baris klasemen terurut, lengkap dengan 'peringkat' dan 'lolos'
     */
    public static function susun(array $tims, array $laga): array
    {
        $baris = [];
        foreach ($tims as $id => $nama) {
            $baris[$id] = [
                'id' => $id, 'nama' => $nama,
                'main' => 0, 'menang' => 0, 'seri' => 0, 'kalah' => 0,
                'gm' => 0, 'gk' => 0, 'selisih' => 0, 'poin' => 0,
            ];
        }

        $h2h = []; // $h2h[x][y] = poin x saat bertemu y

        foreach ($laga as $m) {
            if (! isset($baris[$m['a']], $baris[$m['b']])) {
                continue; // tim sudah dikeluarkan dari grup
            }

            foreach ([[$m['a'], $m['b'], $m['sa'], $m['sb']], [$m['b'], $m['a'], $m['sb'], $m['sa']]] as [$x, $y, $sx, $sy]) {
                $baris[$x]['main']++;
                $baris[$x]['gm'] += $sx;
                $baris[$x]['gk'] += $sy;

                if ($sx > $sy)      { $baris[$x]['menang']++; $p = self::POIN_MENANG; }
                elseif ($sx === $sy) { $baris[$x]['seri']++;   $p = self::POIN_SERI; }
                else                 { $baris[$x]['kalah']++;  $p = self::POIN_KALAH; }

                $baris[$x]['poin'] += $p;
                $h2h[$x][$y] = ($h2h[$x][$y] ?? 0) + $p;
            }
        }

        foreach ($baris as &$b) {
            $b['selisih'] = $b['gm'] - $b['gk'];
        }
        unset($b);

        $urut = array_values($baris);
        usort($urut, function ($x, $y) use ($h2h) {
            return ([$y['poin'], $y['selisih'], $y['gm']] <=> [$x['poin'], $x['selisih'], $x['gm']])
                ?: (($h2h[$y['id']][$x['id']] ?? 0) <=> ($h2h[$x['id']][$y['id']] ?? 0))
                ?: strcasecmp($x['nama'], $y['nama']);
        });

        foreach ($urut as $i => &$b) {
            $b['peringkat'] = $i + 1;
            $b['lolos']     = $i < self::LOLOS;
        }

        return $urut;
    }
}
