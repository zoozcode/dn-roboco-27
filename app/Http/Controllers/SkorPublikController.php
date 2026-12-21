<?php

namespace App\Http\Controllers;

use App\Models\Pertandingan;
use App\Services\KlasemenService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

/** Layar skor publik: tanpa login, aman ditampilkan di TV / HP penonton. */
class SkorPublikController extends Controller
{
    private const KATEGORI = ['Robot Sumo', 'Robot Soccer'];

    /** Halaman: sudah membawa data awal, jadi tidak ada layar kosong saat dibuka. */
    public function index(Request $request, KlasemenService $klasemen)
    {
        $kategori = $this->kategori($request);

        return view('Page.skor', [
            'awal'       => $this->data($kategori, $klasemen),
            'kategori'   => $kategori,
            'sumoMenang' => WasitController::SUMO_MENANG,
            'reverb'     => $this->reverb(),
        ]);
    }

    /**
     * Pengaturan koneksi real-time untuk browser. Aktif hanya bila BROADCAST_CONNECTION=reverb.
     * Host memakai alamat yang sedang dibuka penonton, sehingga juga jalan lewat IP jaringan lokal (TV/HP).
     */
    private function reverb(): array
    {
        $kunci = config('broadcasting.connections.reverb.key');

        return [
            'aktif'  => config('broadcasting.default') === 'reverb' && ! empty($kunci),
            'key'    => $kunci,
            'port'   => (int) config('broadcasting.connections.reverb.options.port', 8080),
            'scheme' => config('broadcasting.connections.reverb.options.scheme', 'http'),
        ];
    }

    /** Dipanggil setiap ada perubahan, supaya data terbaru langsung terbaca (cache 2 detik dilewati). */
    public static function lupakanCache(): void
    {
        foreach (['semua', ...self::KATEGORI] as $k) {
            Cache::forget('skor-publik:' . md5($k));
        }
    }

    /** JSON untuk polling. Di-cache 2 detik agar banyak penonton tidak membebani database. */
    public function json(Request $request, KlasemenService $klasemen)
    {
        return response()->json($this->data($this->kategori($request), $klasemen))
            ->header('Cache-Control', 'no-store');
    }

    private function kategori(Request $request): string
    {
        $k = $request->query('kategori');

        return in_array($k, self::KATEGORI, true) ? $k : 'semua';
    }

    private function data(string $kategori, KlasemenService $klasemen): array
    {
        return Cache::remember('skor-publik:' . md5($kategori), 2, function () use ($kategori, $klasemen) {
            $saring = fn ($q) => $kategori === 'semua' ? $q : $q->where('kategori', $kategori);
            $muat   = ['grup', 'timA', 'timB', 'wasit'];

            $live = $saring(Pertandingan::where('status', 'live')->with($muat))->orderBy('mulai_at')->get();

            $berikut = $saring(Pertandingan::where('status', 'scheduled')->whereNotNull('jadwal')->with($muat))
                ->orderBy('jadwal')->limit(6)->get();

            $hasil = $saring(Pertandingan::where('status', 'finished')->with($muat))
                ->orderByDesc('selesai_at')->limit(8)->get();

            $daftarKategori = $kategori === 'semua' ? self::KATEGORI : [$kategori];

            return [
                'waktu'    => now('Asia/Jakarta')->format('H.i.s'),
                'live'     => $live->map(fn ($m) => $this->laga($m))->values(),
                'berikut'  => $berikut->map(fn ($m) => $this->laga($m))->values(),
                'hasil'    => $hasil->map(fn ($m) => $this->laga($m))->values(),
                'klasemen' => collect($daftarKategori)->map(fn ($k) => [
                    'kategori' => $k,
                    'sumo'     => $k === 'Robot Sumo',
                    'grups'    => $klasemen->hitung($k)->map(fn ($d) => [
                        'nama'    => $d['grup']->nama,
                        'tuntas'  => $d['tuntas'],
                        'selesai' => $d['selesai'],
                        'total'   => $d['total'],
                        'baris'   => collect($d['baris'])->map(fn ($b) => [
                            'no' => $b['peringkat'], 'nama' => $b['nama'], 'main' => $b['main'],
                            'mn' => $b['menang'], 's' => $b['seri'], 'k' => $b['kalah'],
                            'sel' => $b['selisih'], 'poin' => $b['poin'], 'lolos' => $b['lolos'],
                        ])->values(),
                    ])->values(),
                ])->filter(fn ($k) => $k['grups']->isNotEmpty())->values(),
            ];
        });
    }

    private function laga(Pertandingan $m): array
    {
        $wib = $m->jadwal?->copy()->timezone('Asia/Jakarta');

        return [
            'id'       => $m->id,
            'kategori' => $m->kategori,
            'sumo'     => $m->kategori === 'Robot Sumo',
            'tahap'    => $this->labelTahap($m),
            'a'        => $m->timA?->nama_tim,
            'b'        => $m->timB?->nama_tim,
            'sa'       => $m->skor_a === null ? null : (int) $m->skor_a,
            'sb'       => $m->skor_b === null ? null : (int) $m->skor_b,
            'status'   => $m->status,
            'jam'      => $wib?->format('H.i'),
            'tgl'      => $wib?->locale('id')->translatedFormat('d M'),
            'iso'      => $wib?->toIso8601String(),
            'pemenang' => $m->pemenang_id ? ($m->pemenang_id === $m->tim_a_id ? 'a' : 'b') : null,
            'wasit'    => $m->wasit?->nama,
        ];
    }

    private function labelTahap(Pertandingan $m): string
    {
        if ($m->grup) {
            return 'Grup ' . $m->grup->nama . ' · Ronde ' . $m->ronde;
        }

        return ['qf' => 'Perempat Final', 'sf' => 'Semi Final', 'final' => 'Final', 'juara3' => 'Perebutan Juara 3'][$m->tahap] ?? strtoupper($m->tahap);
    }
}
