<?php

namespace App\Services;

use App\Models\Pertandingan;
use InvalidArgumentException;

/**
 * Babak gugur dari klasemen grup: 2 terbaik tiap grup, bagan silang, sampai final.
 *
 * Pasangan babak pertama (contoh 4 grup):  A1-B2, C1-D2, B1-A2, D1-C2
 * Tim satu grup berada di dua sisi bagan yang berbeda, jadi baru bisa bertemu lagi di final.
 */
class BabakGugurService
{
    public const NAMA_TAHAP = [16 => 'r16', 8 => 'qf', 4 => 'sf', 2 => 'final'];
    public const URUTAN     = ['r16', 'qf', 'sf', 'juara3', 'final'];
    public const JUDUL      = [
        'r16' => 'Babak 16 Besar', 'qf' => 'Perempat Final', 'sf' => 'Semi Final',
        'juara3' => 'Perebutan Juara 3', 'final' => 'Final',
    ];
    /** Jumlah grup yang bisa dibuat baganya (2, 4, atau 8 grup = 4, 8, atau 16 tim lolos). */
    public const JUMLAH_GRUP_DIDUKUNG = [2, 4, 8];

    public function __construct(private KlasemenService $klasemen) {}

    // ------------------------------------------------------------------ DATA

    /**
     * Siapa saja yang lolos, dan apakah babak grup sudah boleh ditutup.
     *
     * @return array{grups: array, sisa: int, masalah: ?string, perluCek: bool}
     */
    public function kualifikan(string $kategori): array
    {
        $grups = [];
        $sisa = 0;
        $perluCek = false;
        $perluUndian = false;
        $perluPenentu = false;

        foreach ($this->klasemen->hitung($kategori) as $d) {
            $baris = $d['baris'];
            $sisa += $d['total'] - $d['selesai'];
            $cek = collect([$baris[0] ?? null, $baris[1] ?? null])->filter()->contains(fn ($b) => in_array($b['catatan'], ['Head-to-head', 'Undian', 'Laga penentu'], true));
            $perluCek = $perluCek || $cek;
            $perluUndian = $perluUndian || $d['perluUndian'];
            $perluPenentu = $perluPenentu || $d['perluPenentu'];

            $grups[] = [
                'nama'    => $d['grup']->nama,
                'tuntas'  => $d['tuntas'],
                'selesai' => $d['selesai'],
                'total'   => $d['total'],
                'baris'   => $baris,
                'juara'   => $baris[0] ?? null,
                'runner'  => $baris[1] ?? null,
                'cek'     => $cek,
            ];
        }

        $jumlah = count($grups);
        $masalah = null;

        if ($jumlah === 0) {
            $masalah = 'Belum ada grup. Buat grup dan jadwal di halaman Grup & Jadwal dulu.';
        } elseif (! in_array($jumlah, self::JUMLAH_GRUP_DIDUKUNG, true)) {
            $masalah = "Baganya mendukung 2, 4, atau 8 grup (saat ini {$jumlah} grup). Ubah jumlah grup di halaman Grup & Jadwal.";
        } elseif (collect($grups)->contains(fn ($g) => $g['total'] === 0)) {
            $masalah = 'Ada grup yang belum punya jadwal pertandingan.';
        } elseif (collect($grups)->contains(fn ($g) => $g['runner'] === null)) {
            $masalah = 'Setiap grup minimal berisi 2 tim.';
        } elseif ($sisa > 0) {
            $masalah = "Masih {$sisa} pertandingan babak grup yang belum selesai.";
        } elseif ($perluPenentu) {
            $masalah = 'Ada grup dengan peringkat yang masih sama persis. Buat dan selesaikan laga penentu di halaman Klasemen dulu.';
        } elseif ($perluUndian) {
            $masalah = 'Ada grup dengan peringkat yang masih sama persis (poin, selisih, skor masuk, dan head-to-head). Lakukan undian di halaman Klasemen dulu.';
        }

        return ['grups' => $grups, 'sisa' => $sisa, 'masalah' => $masalah, 'perluCek' => $perluCek];
    }

    // ---------------------------------------------------------------- RANCANGAN

    /**
     * Rancang seluruh bagan (fungsi murni, tanpa database).
     *
     * @param  array<int,array{0:int,1:int}> $grups  tiap grup [id juara, id runner-up], urut A, B, C, ...
     * @return array<int,array{tahap:string,posisi:int,a:?int,b:?int,menang_ke:?array,kalah_ke:?array}> urut dimainkan
     */
    public static function rancang(array $grups, bool $juara3 = false): array
    {
        $g = count($grups);
        if (! in_array($g, self::JUMLAH_GRUP_DIDUKUNG, true)) {
            throw new InvalidArgumentException('Jumlah grup harus 2, 4, atau 8.');
        }

        // Babak pertama: separuh atas = juara X vs runner-up Y, separuh bawah = juara Y vs runner-up X
        $atas = [];
        $bawah = [];
        for ($p = 0; $p < $g; $p += 2) {
            [$x, $y] = [array_values($grups[$p]), array_values($grups[$p + 1])];
            $atas[]  = [$x[0], $y[1]];
            $bawah[] = [$y[0], $x[1]];
        }
        $babak1 = array_merge($atas, $bawah);

        $tim = $g * 2;
        $hasil = [];
        foreach ($babak1 as $i => [$a, $b]) {
            $hasil[] = ['tahap' => self::NAMA_TAHAP[$tim], 'posisi' => $i + 1, 'a' => $a, 'b' => $b, 'menang_ke' => null, 'kalah_ke' => null];
        }

        // Babak berikutnya: pemenang laga 1&2 bertemu di laga 1, pemenang 3&4 di laga 2, dst.
        $awal = 0;
        $n = count($babak1);
        $t = $tim;
        while ($n > 1) {
            $tNext = intdiv($t, 2);
            $nextTahap = self::NAMA_TAHAP[$tNext];

            for ($i = 0; $i < intdiv($n, 2); $i++) {
                $hasil[] = ['tahap' => $nextTahap, 'posisi' => $i + 1, 'a' => null, 'b' => null, 'menang_ke' => null, 'kalah_ke' => null];
            }
            for ($i = 0; $i < $n; $i++) {
                $hasil[$awal + $i]['menang_ke'] = ['tahap' => $nextTahap, 'posisi' => intdiv($i, 2) + 1, 'slot' => $i % 2 === 0 ? 'a' : 'b'];
            }

            $awal += $n;
            $n = intdiv($n, 2);
            $t = $tNext;
        }

        if ($juara3) {
            $urut = 0;
            foreach ($hasil as &$m) {
                if ($m['tahap'] === 'sf') {
                    $m['kalah_ke'] = ['tahap' => 'juara3', 'posisi' => 1, 'slot' => $urut++ === 0 ? 'a' : 'b'];
                }
            }
            unset($m);
            $hasil[] = ['tahap' => 'juara3', 'posisi' => 1, 'a' => null, 'b' => null, 'menang_ke' => null, 'kalah_ke' => null];
        }

        usort($hasil, fn ($x, $y) => [array_search($x['tahap'], self::URUTAN, true), $x['posisi']] <=> [array_search($y['tahap'], self::URUTAN, true), $y['posisi']]);

        return $hasil;
    }

    // ------------------------------------------------------------------ MAJU

    /** Dipanggil setelah laga babak gugur selesai: pemenang (dan yang kalah, bila ada laga juara 3) naik. */
    public function majukan(Pertandingan $m): void
    {
        if (! $m->pemenang_id) {
            return;
        }

        $kalah = (int) $m->pemenang_id === (int) $m->tim_a_id ? $m->tim_b_id : $m->tim_a_id;

        foreach ([[$m->menang_ke_id, $m->menang_ke_slot, $m->pemenang_id], [$m->kalah_ke_id, $m->kalah_ke_slot, $kalah]] as [$id, $slot, $tim]) {
            if ($id && in_array($slot, ['a', 'b'], true)) {
                Pertandingan::whereKey($id)->where('status', 'scheduled')
                    ->update([$slot === 'a' ? 'tim_a_id' : 'tim_b_id' => $tim]);
            }
        }
    }
}
