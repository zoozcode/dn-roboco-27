<?php

namespace App\Http\Controllers;

use App\Events\SkorBerubah;
use App\Models\Grup;
use App\Models\Pertandingan;
use App\Models\Wasit;
use App\Services\KlasemenService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class KlasemenController extends Controller
{
    private const KATEGORI = ['Robot Sumo', 'Robot Soccer'];

    private function kategori(Request $request): string
    {
        $k = $request->input('kategori', $request->query('kategori'));

        return in_array($k, self::KATEGORI, true) ? $k : self::KATEGORI[0];
    }

    private function kembali(string $kategori, string $tipe, string $pesan)
    {
        $tujuan = request()->input('dari') === 'penentu' ? '/penentu' : '/klasemen';

        return redirect($tujuan . '?kategori=' . urlencode($kategori))->with($tipe, $pesan);
    }

    private function gugurSudahAda(string $kategori): bool
    {
        return Pertandingan::where('kategori', $kategori)->where('tahap', '!=', 'grup')->exists();
    }

    public function index(Request $request, KlasemenService $klasemen)
    {
        $kategori = $this->kategori($request);
        $data = $klasemen->hitung($kategori);

        return view('Admin.klasemen', [
            'kategori'       => $kategori,
            'daftarKategori' => self::KATEGORI,
            'data'           => $data,
            'lolosPerGrup'   => KlasemenService::LOLOS,
            'semuaTuntas'    => $data->isNotEmpty() && $data->every(fn ($d) => $d['tuntas']),
            'totalSelesai'   => $data->sum('selesai'),
            'totalLaga'      => $data->sum('total'),
            'aturan'         => KlasemenService::aturan($kategori === 'Robot Sumo'),
            'gugurAda'       => $this->gugurSudahAda($kategori),
        ]);
    }

    /** Halaman khusus laga penentu: status tiap grup, buat laga, lengkapi jadwal & wasit. */
    public function halamanPenentu(Request $request, KlasemenService $klasemen)
    {
        $kategori = $this->kategori($request);
        $data     = $klasemen->hitung($kategori);
        $laga     = Schema::hasColumn('pertandingans', 'penentu')
            ? Pertandingan::where('kategori', $kategori)->where('penentu', true)->with(['timA', 'timB', 'wasit'])->orderBy('ronde')->get()->groupBy('grup_id')
            : collect();

        return view('Admin.penentu', [
            'kategori'       => $kategori,
            'daftarKategori' => self::KATEGORI,
            'data'           => $data,
            'laga'           => $laga,
            'wasits'         => Wasit::orderBy('nama')->get(),
            'gugurAda'       => $this->gugurSudahAda($kategori),
            'migrasiOk'      => Schema::hasColumn('pertandingans', 'penentu'),
        ]);
    }

    /** Undi tim yang peringkatnya masih sama persis (setelah poin, selisih, skor masuk, dan head-to-head). */
    public function undi(Request $request, KlasemenService $klasemen)
    {
        $kategori = $this->kategori($request);
        $request->validate(['grup_id' => 'required|integer']);

        $grup = Grup::where('kategori', $kategori)->find($request->grup_id);
        if (! $grup) {
            return $this->kembali($kategori, 'error', 'Grup tidak ditemukan.');
        }
        if ($this->gugurSudahAda($kategori)) {
            return $this->kembali($kategori, 'error', 'Babak gugur sudah dibuat, jadi undian dikunci. Hapus babak gugur dulu bila ingin mengundi ulang.');
        }

        $d = $klasemen->hitung($kategori)->first(fn ($x) => $x['grup']->id === $grup->id);
        if (! $d || ! $d['tuntas']) {
            return $this->kembali($kategori, 'error', 'Undian baru bisa dilakukan setelah semua pertandingan grup selesai.');
        }
        if (! $d['perluUndian']) {
            return $this->kembali($kategori, 'error', 'Tidak ada tim yang perlu diundi di Grup ' . $grup->nama . '.');
        }

        $ringkas = [];
        DB::transaction(function () use ($d, $grup, &$ringkas) {
            foreach ($d['seriUndian'] as $kelompok) {
                $acak = collect($kelompok)->shuffle()->values();
                foreach ($acak as $i => $tim) {
                    DB::table('grup_tim')->where('grup_id', $grup->id)->where('registrasi_id', $tim['id'])->update(['undian' => $i + 1]);
                }
                $ringkas[] = $acak->pluck('nama')->implode(' > ');
            }
        });

        $this->siarkan($kategori);

        return $this->kembali($kategori, 'success', 'Undian Grup ' . $grup->nama . ' selesai. Urutan: ' . implode('; ', $ringkas) . '.');
    }

    /** Buat laga penentu untuk tim yang masih sama persis (Sumo: Best of Three, Soccer: 1 ronde 2 menit lalu adu penalti). Hasilnya hanya menentukan peringkat. */
    public function buatPenentu(Request $request, KlasemenService $klasemen)
    {
        $kategori = $this->kategori($request);
        $request->validate([
            'grup_id'  => 'required|integer',
            'wasit_id' => 'nullable|integer',
        ]);

        if (! Schema::hasColumn('pertandingans', 'penentu')) {
            return $this->kembali($kategori, 'error', 'Jalankan "php artisan migrate" dulu (kolom penentu belum ada).');
        }
        if ($this->gugurSudahAda($kategori)) {
            return $this->kembali($kategori, 'error', 'Babak gugur sudah dibuat, jadi laga penentu tidak bisa ditambah.');
        }

        $grup = Grup::where('kategori', $kategori)->find($request->grup_id);
        $d    = $grup ? $klasemen->hitung($kategori)->first(fn ($x) => $x['grup']->id === $grup->id) : null;
        if (! $d || ! $d['tuntas']) {
            return $this->kembali($kategori, 'error', 'Laga penentu baru bisa dibuat setelah semua pertandingan grup selesai.');
        }
        if (! $d['perluPenentu']) {
            return $this->kembali($kategori, 'error', 'Tidak ada tim yang perlu laga penentu di Grup ' . $grup->nama . '.');
        }

        $wasitId = $this->pilihWasit($grup, $kategori, $request->wasit_id ? (int) $request->wasit_id : null);

        $baru = 0;
        DB::transaction(function () use ($d, $grup, $kategori, &$baru, $wasitId) {
            $ronde = (int) Pertandingan::where('grup_id', $grup->id)->max('ronde');
            foreach ($d['penentu'] as $p) {
                if ($p['laga']) {
                    continue;   // sudah dibuat
                }
                [$meja, $urutan] = Pertandingan::tempatBerikut($kategori);   // meja dengan antrean terpendek, di belakang antrean itu
                Pertandingan::create([
                    'kategori' => $kategori, 'tahap' => 'grup', 'grup_id' => $grup->id, 'ronde' => ++$ronde,
                    'tim_a_id' => $p['a']['id'], 'tim_b_id' => $p['b']['id'],
                    'status'   => 'scheduled', 'penentu' => true,
                    'arena'    => $meja, 'urutan' => $urutan,
                    'wasit_id' => $wasitId,
                ]);
                $baru++;
            }
        });

        $this->siarkan($kategori);

        return $this->kembali($kategori, 'success', $baru
            ? $baru . ' laga penentu dibuat untuk Grup ' . $grup->nama . ' (masuk antrean meja)' . ($wasitId ? ', wasit ' . Wasit::find($wasitId)?->nama : '. PERHATIAN: belum ada akun wasit, buat dulu di menu Akun wasit lalu klik "Lengkapi meja & wasit"') . '.'
            : 'Laga penentu sudah dibuat. Selesaikan dulu pertandingannya.');
    }

    /** Lengkapi laga penentu yang sudah ada tapi belum punya meja, urutan, atau wasit (agar bisa dimainkan wasit). */
    public function lengkapiPenentu(Request $request)
    {
        $kategori = $this->kategori($request);
        $request->validate(['grup_id' => 'required|integer', 'wasit_id' => 'nullable|integer']);

        $grup = Grup::where('kategori', $kategori)->find($request->grup_id);
        if (! $grup) {
            return $this->kembali($kategori, 'error', 'Grup tidak ditemukan.');
        }

        $wasitId = $this->pilihWasit($grup, $kategori, $request->wasit_id ? (int) $request->wasit_id : null);

        $n = 0;
        DB::transaction(function () use ($grup, $kategori, $wasitId, &$n) {
            $laga = Pertandingan::where('grup_id', $grup->id)->where('penentu', true)->where('status', 'scheduled')->orderBy('ronde')->get();
            foreach ($laga as $m) {
                $isi = [];
                if (! $m->arena || ! $m->urutan) {
                    [$isi['arena'], $isi['urutan']] = Pertandingan::tempatBerikut($kategori);
                }
                if (! $m->wasit_id && $wasitId) {
                    $isi['wasit_id'] = $wasitId;
                }
                if ($isi) {
                    $m->update($isi);
                    $n++;
                }
            }
        });

        $this->siarkan($kategori);

        return $this->kembali($kategori, $n ? 'success' : 'error', $n
            ? $n . ' laga penentu dilengkapi (meja / urutan / wasit).'
            : 'Tidak ada laga penentu yang perlu dilengkapi, atau belum ada akun wasit.');
    }

    /**
     * Wasit untuk laga penentu: pilihan admin; atau wasit laga grup terakhir di grup itu; atau wasit yang paling sering
     * bertugas di kategori ini; atau wasit mana pun. Null hanya bila belum ada akun wasit sama sekali.
     */
    private function pilihWasit(Grup $grup, string $kategori, ?int $dipilih): ?int
    {
        // Hanya wasit yang perannya cocok dengan kategori (peran kosong = akun lama, boleh keduanya)
        $sah = Wasit::where(fn ($q) => $q->whereNull('kategori')->orWhere('kategori', $kategori))->pluck('id');

        if ($dipilih && $sah->contains($dipilih)) {
            return $dipilih;
        }

        return Pertandingan::where('grup_id', $grup->id)->where('penentu', false)->whereIn('wasit_id', $sah)->orderByDesc('ronde')->orderByDesc('id')->value('wasit_id')
            ?? Pertandingan::where('kategori', $kategori)->whereIn('wasit_id', $sah)->select('wasit_id', DB::raw('count(*) as n'))->groupBy('wasit_id')->orderByDesc('n')->value('wasit_id')
            ?? $sah->sort()->first();
    }

    /** Hapus hasil undian satu grup (hanya bila babak gugur belum dibuat). */
    public function batalUndi(Request $request)
    {
        $kategori = $this->kategori($request);
        $request->validate(['grup_id' => 'required|integer']);

        if ($this->gugurSudahAda($kategori)) {
            return $this->kembali($kategori, 'error', 'Babak gugur sudah dibuat, jadi undian dikunci.');
        }

        $grup = Grup::where('kategori', $kategori)->find($request->grup_id);
        if ($grup) {
            DB::table('grup_tim')->where('grup_id', $grup->id)->update(['undian' => null]);
            $this->siarkan($kategori);
        }

        return $this->kembali($kategori, 'success', 'Hasil undian dihapus.');
    }

    private function siarkan(string $kategori): void
    {
        SkorPublikController::lupakanCache();

        try {
            SkorBerubah::dispatch($kategori);
        } catch (\Throwable $e) {
            report($e);
        }
    }
}
