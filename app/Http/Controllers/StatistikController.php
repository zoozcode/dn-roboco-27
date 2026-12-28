<?php

namespace App\Http\Controllers;

use App\Models\Pertandingan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/** Halaman statistik publik: papan peringkat tim, rekor pertandingan, dan head-to-head. */
class StatistikController extends Controller
{
    private const KATEGORI = ['Robot Soccer', 'Robot Sumo'];

    public function index(Request $request)
    {
        $kat = in_array($request->query('kategori'), self::KATEGORI, true) ? $request->query('kategori') : self::KATEGORI[0];

        // Cache 20 detik: banyak penonton membuka halaman ini serentak
        $data = Cache::remember('statistik:' . md5($kat), 20, fn () => $this->hitung($kat));

        return view('Page.statistik', ['kategori' => $kat, 'sumo' => $kat === 'Robot Sumo', 'd' => $data]);
    }

    private function hitung(string $kat): array
    {
        $sumo = $kat === 'Robot Sumo';
        $laga = Pertandingan::where('kategori', $kat)->where('status', 'finished')->with(['timA', 'timB', 'grup'])->orderBy('selesai_at')->get();

        $tim = [];   // id => statistik
        $ambil = function ($id, $nama) use (&$tim) {
            $tim[$id] ??= ['id' => $id, 'nama' => $nama, 'main' => 0, 'mn' => 0, 's' => 0, 'k' => 0, 'gf' => 0, 'ga' => 0, 'bersih' => 0];
        };

        $h2h = [];
        $semua = [];
        $penalti = 0;
        $telak = 0;

        foreach ($laga as $m) {
            if (! $m->tim_a_id || ! $m->tim_b_id) {
                continue;
            }
            $a = (int) $m->skor_a;
            $b = (int) $m->skor_b;
            $na = $m->timA?->nama_tim ?? '?';
            $nb = $m->timB?->nama_tim ?? '?';
            $ambil($m->tim_a_id, $na);
            $ambil($m->tim_b_id, $nb);

            foreach ([[$m->tim_a_id, $a, $b], [$m->tim_b_id, $b, $a]] as [$id, $gf, $ga]) {
                $tim[$id]['main']++;
                $tim[$id]['gf'] += $gf;
                $tim[$id]['ga'] += $ga;
                if ($ga === 0) {
                    $tim[$id]['bersih']++;
                }
                if ($m->pemenang_id) {
                    (int) $m->pemenang_id === (int) $id ? $tim[$id]['mn']++ : $tim[$id]['k']++;
                } else {
                    $tim[$id]['s']++;
                }
            }

            $label = $m->grup ? 'Grup ' . $m->grup->nama . ($m->penentu ? ' · Laga penentu' : ' · Ronde ' . $m->ronde) : $m->labelTahap();
            $durasi = ($m->mulai_at && $m->selesai_at) ? $m->mulai_at->diffInSeconds($m->selesai_at, false) : null;
            if ($m->tb_jenis === 'penalti') {
                $penalti++;
            }
            if ($m->pemenang_id && abs($a - $b) >= ($sumo ? 2 : 3)) {
                $telak++;
            }

            $row = [
                'id' => $m->id, 'a' => $na, 'b' => $nb, 'sa' => $a, 'sb' => $b, 'label' => $label,
                'durasi' => $durasi !== null && $durasi > 0 ? (int) $durasi : null,
                'tbp' => $m->singkatTiebreak(),
                'menang' => $m->pemenang_id ? ((int) $m->pemenang_id === (int) $m->tim_a_id ? $na : $nb) : null,
                'ida' => (int) $m->tim_a_id, 'idb' => (int) $m->tim_b_id,
                'idmenang' => $m->pemenang_id ? (int) $m->pemenang_id : null,
            ];
            $semua[] = $row;
            $h2h[] = $row;
        }
        $semua = collect($semua);

        // Papan peringkat (5 teratas). Urutan seri diurai dengan selisih lalu nama supaya stabil.
        $top = function (callable $nilai, bool $naik = false, int $min = 1) use ($tim) {
            return collect($tim)->filter(fn ($t) => $t['main'] >= $min)
                ->map(fn ($t) => ['nama' => $t['nama'], 'v' => $nilai($t), 'main' => $t['main']])
                ->sort(fn ($x, $y) => $naik ? [$x['v'], $x['nama']] <=> [$y['v'], $y['nama']] : [$y['v'], $x['nama']] <=> [$x['v'], $y['nama']])
                ->take(5)->values()->all();
        };

        $papan = $sumo
            ? [
                ['judul' => 'Ronde dimenangkan terbanyak', 'satuan' => 'ronde', 'baris' => $top(fn ($t) => $t['gf'])],
                ['judul' => 'Kemenangan terbanyak', 'satuan' => 'menang', 'baris' => $top(fn ($t) => $t['mn'])],
                ['judul' => 'Pertahanan terkuat (ronde kebobolan paling sedikit)', 'satuan' => 'ronde', 'naik' => true, 'baris' => $top(fn ($t) => $t['ga'], true)],
            ]
            : [
                ['judul' => 'Penyerang tertajam (gol terbanyak)', 'satuan' => 'gol', 'baris' => $top(fn ($t) => $t['gf'])],
                ['judul' => 'Pertahanan terbaik (kebobolan paling sedikit)', 'satuan' => 'gol', 'naik' => true, 'baris' => $top(fn ($t) => $t['ga'], true)],
                ['judul' => 'Clean sheet terbanyak (tanpa kebobolan)', 'satuan' => 'laga', 'baris' => $top(fn ($t) => $t['bersih'])],
            ];

        $total = (int) $semua->sum(fn ($r) => $r['sa'] + $r['sb']);
        $n = $semua->count();

        // Rekor
        $rek = [];
        $dengan = $semua->filter(fn ($r) => $r['durasi'] !== null);
        if ($dengan->isNotEmpty()) {
            $rek[] = ['judul' => 'Laga tercepat', 'ikon' => '⚡', 'nilai' => self::waktu($dengan->min('durasi')), 'r' => $dengan->sortBy('durasi')->first()];
            $rek[] = ['judul' => 'Laga terpanjang', 'ikon' => '⏳', 'nilai' => self::waktu($dengan->max('durasi')), 'r' => $dengan->sortByDesc('durasi')->first()];
        }
        if ($n) {
            $rek[] = ['judul' => 'Kemenangan terbesar', 'ikon' => '💥', 'nilai' => 'selisih ' . $semua->max(fn ($r) => abs($r['sa'] - $r['sb'])), 'r' => $semua->sortByDesc(fn ($r) => abs($r['sa'] - $r['sb']))->first()];
            $rek[] = ['judul' => $sumo ? 'Laga paling banyak ronde' : 'Laga paling banyak gol', 'ikon' => '🔥', 'nilai' => $semua->max(fn ($r) => $r['sa'] + $r['sb']) . ($sumo ? ' ronde' : ' gol'), 'r' => $semua->sortByDesc(fn ($r) => $r['sa'] + $r['sb'])->first()];
        }
        if (! $sumo) {
            $cepat = $this->golTercepat($laga->pluck('id')->all(), $laga);
            if ($cepat) {
                $rek[] = $cepat;
            }
        }

        // Pertemuan ulang: pasangan tim yang bertemu lebih dari sekali
        $ulang = collect($h2h)->groupBy(fn ($r) => min($r['ida'], $r['idb']) . '-' . max($r['ida'], $r['idb']))->filter(fn ($g) => $g->count() > 1)->values()->all();

        return [
            'ringkas' => array_values(array_filter([
                ['label' => 'Laga selesai', 'nilai' => $n],
                ['label' => $sumo ? 'Total ronde' : 'Total gol', 'nilai' => $total],
                ['label' => $sumo ? 'Rata-rata ronde/laga' : 'Rata-rata gol/laga', 'nilai' => $n ? number_format($total / $n, 1, ',', '.') : '0'],
                $sumo ? ['label' => 'Menang telak (2-0)', 'nilai' => $telak] : ['label' => 'Adu penalti', 'nilai' => $penalti],
            ])),
            'papan'  => $papan,
            'rekor'  => $rek,
            'tim'    => collect($tim)->map(fn ($t) => ['id' => $t['id'], 'nama' => $t['nama']])->sortBy('nama', SORT_NATURAL | SORT_FLAG_CASE)->values()->all(),
            'h2h'    => $h2h,
            'ulang'  => $ulang,
        ];
    }

    /** Gol tercepat sejak laga dimulai, dari catatan tombol +1 wasit. */
    private function golTercepat(array $ids, $laga): ?array
    {
        if (! $ids || ! Schema::hasTable('pertandingan_logs')) {
            return null;
        }
        $mulai = $laga->keyBy('id');
        $terbaik = null;
        foreach (DB::table('pertandingan_logs')->whereIn('pertandingan_id', $ids)->where('aksi', 'tambah')->orderBy('created_at')->get() as $l) {
            $m = $mulai[$l->pertandingan_id] ?? null;
            if (! $m || ! $m->mulai_at) {
                continue;
            }
            $detik = $m->mulai_at->diffInSeconds(\Carbon\Carbon::parse($l->created_at), false);
            if ($detik >= 0 && ($terbaik === null || $detik < $terbaik['detik'])) {
                $terbaik = ['detik' => (int) $detik, 'tim' => $l->tim === 'a' ? $m->timA?->nama_tim : $m->timB?->nama_tim, 'm' => $m];
            }
        }
        if (! $terbaik) {
            return null;
        }
        $m = $terbaik['m'];

        return [
            'judul' => 'Gol tercepat', 'ikon' => '🎯', 'nilai' => self::waktu($terbaik['detik']),
            'r' => ['a' => $m->timA?->nama_tim, 'b' => $m->timB?->nama_tim, 'sa' => (int) $m->skor_a, 'sb' => (int) $m->skor_b, 'label' => 'dicetak ' . $terbaik['tim']],
        ];
    }

    private static function waktu(int $detik): string
    {
        return $detik >= 60 ? intdiv($detik, 60) . ' mnt ' . ($detik % 60) . ' dtk' : $detik . ' dtk';
    }
}
