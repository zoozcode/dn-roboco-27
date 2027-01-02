<?php

namespace App\Http\Controllers;

// use App\Models\Pertandingan;
use App\Models\Pertandingan;
use App\Services\KlasemenService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

/** Layar skor publik: tanpa login, aman ditampilkan di TV / HP penonton. */
class SkorPublikController extends Controller
{
    private const KATEGORI = ['Robot Sumo', 'Robot Soccer'];

    /** Halaman: sudah membawa data awal, jadi tidak ada layar kosong saat dibuka. */
    public function index(Request $request, KlasemenService $klasemen)
    {
        $kategori = $this->kategori($request);

        return view('Page.skor', [
            'awal'       => $this->data($kategori, $klasemen) + ['ms' => now()->getTimestampMs()],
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
        // 'ms' = jam server (milidetik), di luar cache, supaya jam pertandingan Soccer akurat di semua layar
        return response()->json($this->data($this->kategori($request), $klasemen) + ['ms' => now()->getTimestampMs()])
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

            // Antrean: urutan kecil lebih dulu; laga tanpa urutan di belakang
            $urut   = fn ($q) => $q->orderByRaw('urutan is null')->orderBy('urutan')->orderBy('arena')->orderBy('id');
            $berikut = $urut($saring(Pertandingan::where('status', 'scheduled')->with($muat)))->limit(8)->get();

            // "Bersiap": satu laga berikutnya di tiap meja (urutan terkecil yang kedua timnya sudah pasti)
            $bersiap = $urut($saring(Pertandingan::where('status', 'scheduled')->whereNotNull('arena')->whereNotNull('tim_a_id')->whereNotNull('tim_b_id')->with($muat)))
                ->get()->groupBy(fn ($m) => $m->kategori . '|' . $m->arena)->map(fn ($g) => $g->first())->values();

            // Laga yang sedang dipanggil operator (pengeras suara), bisa di luar 6 laga berikutnya
            $dipanggil = Schema::hasColumn('pertandingans', 'dipanggil_at')
                ? $saring(Pertandingan::where('status', 'scheduled')->whereNotNull('dipanggil_at')->with($muat))->orderBy('dipanggil_at')->get()
                : collect();

            $hasil = $saring(Pertandingan::where('status', 'finished')->with($muat))
                ->orderByDesc('selesai_at')->limit(8)->get();

            $daftarKategori = $kategori === 'semua' ? self::KATEGORI : [$kategori];

            return [
                'waktu'    => now('Asia/Jakarta')->format('H.i.s'),
                'live'     => $live->map(fn ($m) => $this->laga($m))->values(),
                'panggil'  => $dipanggil->map(fn ($m) => $this->laga($m))->values(),
                'berikut'  => $berikut->map(fn ($m) => $this->laga($m))->values(),
                'bersiap'  => $bersiap->map(fn ($m) => $this->laga($m))->values(),
                'hasil'    => $hasil->map(fn ($m) => $this->laga($m))->values(),
                'bagan'    => collect($daftarKategori)->map(fn ($k) => $this->bagan($k))->filter()->values(),
                'klasemen' => collect($daftarKategori)->map(fn ($k) => [
                    'kategori' => $k,
                    'sumo'     => $k === 'Robot Sumo',
                    'aturan'   => KlasemenService::aturan($k === 'Robot Sumo'),
                    'grups'    => $klasemen->hitung($k)->map(fn ($d) => [
                        'nama'    => $d['grup']->nama,
                        'tuntas'  => $d['tuntas'],
                        'selesai' => $d['selesai'],
                        'total'   => $d['total'],
                        'baris'   => collect($d['baris'])->map(fn ($b) => [
                            'no' => $b['peringkat'], 'nama' => $b['nama'], 'main' => $b['main'], 'cat' => $b['catatan'],
                            'mn' => $b['menang'], 's' => $b['seri'], 'k' => $b['kalah'],
                            'sel' => $b['selisih'], 'poin' => $b['poin'], 'lolos' => $b['lolos'],
                        ])->values(),
                    ])->values(),
                ])->filter(fn ($k) => $k['grups']->isNotEmpty())->values(),
            ];
        });
    }

    /** Bagan babak gugur (untuk poster di layar skor). Null bila belum di-generate. */
    private function bagan(string $kategori): ?array
    {
        $gugur = Pertandingan::where('kategori', $kategori)->where('tahap', '!=', 'grup')
            ->with(['timA', 'timB'])->orderBy('id')->get();
        if ($gugur->isEmpty()) {
            return null;
        }

        // Keterangan lawan yang belum diketahui: "Pemenang QF1"
        $sumber = [];
        foreach ($gugur as $m) {
            if ($m->menang_ke_id) {
                $sumber[$m->menang_ke_id . ':' . $m->menang_ke_slot] = 'Pemenang ' . $m->kode();
            }
            if ($m->kalah_ke_id) {
                $sumber[$m->kalah_ke_id . ':' . $m->kalah_ke_slot] = 'Kalah ' . $m->kode();
            }
        }

        $ubah = function (Pertandingan $m) use ($sumber) {
            return [
                'id'     => $m->id,
                'kode'   => $m->kode(),
                'a'      => $m->timA?->nama_tim,
                'b'      => $m->timB?->nama_tim,
                'ketA'   => $sumber[$m->id . ':a'] ?? 'Menunggu',
                'ketB'   => $sumber[$m->id . ':b'] ?? 'Menunggu',
                'sa'     => (int) $m->skor_a,
                'sb'     => (int) $m->skor_b,
                'status' => $m->status,
                'meja'   => $m->arena ?: null,
                'tbp'    => $m->singkatTiebreak(),
                'pen'    => $m->tb_jenis === 'penalti' ? [(int) $m->tb_a, (int) $m->tb_b] : null,   // skor adu penalti [a, b]
                'menang' => ($m->status === 'finished' && $m->pemenang_id)
                    ? ((int) $m->pemenang_id === (int) $m->tim_a_id ? 'a' : 'b') : null,
            ];
        };

        $ronde = [];
        foreach (['r16', 'qf', 'sf'] as $t) {
            $laga = $gugur->where('tahap', $t)->sortBy('posisi')->map($ubah)->values();
            if ($laga->isNotEmpty()) {
                $ronde[] = $laga;
            }
        }
        $final  = $gugur->firstWhere('tahap', 'final');
        $juara3 = $gugur->firstWhere('tahap', 'juara3');
        $juara  = null;
        if ($final && $final->status === 'finished' && $final->pemenang_id) {
            $juara = ((int) $final->pemenang_id === (int) $final->tim_a_id ? $final->timA : $final->timB)?->nama_tim;
        }

        return [
            'kategori' => $kategori,
            'ronde'    => $ronde,
            'final'    => $final ? $ubah($final) : null,
            'juara3'   => $juara3 ? $ubah($juara3) : null,
            'juara'    => $juara,
        ];
    }

    private function laga(Pertandingan $m): array
    {
        return [
            'id'       => $m->id,
            'kategori' => $m->kategori,
            'sumo'     => $m->kategori === 'Robot Sumo',
            'target'   => WasitController::targetMenang($m->kategori, $m->tahap),   // ronde yang harus dimenangkan (BO3 = 2, final Sumo BO5 = 3)
            'tahap'    => $this->labelTahap($m),
            'a'        => $m->timA?->nama_tim ?? 'Menunggu pemenang',
            'b'        => $m->timB?->nama_tim ?? 'Menunggu pemenang',
            'sa'       => $m->skor_a === null ? null : (int) $m->skor_a,
            'sb'       => $m->skor_b === null ? null : (int) $m->skor_b,
            'tb'       => $m->ringkasTiebreak(),   // mis. "adu penalti 4-3"
            'tbp'      => $m->singkatTiebreak(),   // mis. "pen 4-3"
            'tbd'      => $m->tb_jenis ? [
                'pen' => $m->tb_jenis === 'penalti' ? [(int) $m->tb_a, (int) $m->tb_b] : null, // skor adu penalti [a, b]
            ] : null,
            'status'   => $m->status,
            'pemenang' => $m->pemenang_id ? ((int) $m->pemenang_id === (int) $m->tim_a_id ? 'a' : 'b') : null,
            'wasit'    => $m->wasit?->nama,
            'arena'    => $m->arena ?: null,                                    // meja: Sumo A1/A2, Soccer B1/B2
            'urutan'   => $m->urutan ? (int) $m->urutan : null,                 // nomor antrean di mejanya
            'siap'     => $m->tim_a_id !== null && $m->tim_b_id !== null,       // kedua tim sudah pasti (layak diantrekan)
            'jm'       => $m->status === 'live' ? $m->jamData() : null,   // jam pertandingan Soccer: fase, sisa, jalan, akhir
        ];
    }

    private function labelTahap(Pertandingan $m): string
    {
        if ($m->grup) {
            return 'Grup ' . $m->grup->nama . ($m->penentu ? ' · Laga penentu' : ' · Ronde ' . $m->ronde);
        }

        return $m->labelTahap();
    }
}
