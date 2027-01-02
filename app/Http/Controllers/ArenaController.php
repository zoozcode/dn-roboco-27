<?php

namespace App\Http\Controllers;

use App\Events\SkorBerubah;
use App\Models\Pertandingan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/** Admin: meja (Sumo A1/A2, Soccer B1/B2) dan nomor urutan antrean tiap pertandingan. Dipakai di layar skor ("Bersiap"), ruang wasit, dan giliran mulai. */
class ArenaController extends Controller
{
    private const KATEGORI = ['Robot Sumo', 'Robot Soccer'];

    private function kategori(Request $request): string
    {
        $k = $request->input('kategori', $request->query('kategori'));

        return in_array($k, self::KATEGORI, true) ? $k : self::KATEGORI[0];
    }

    private function kembali(string $kategori, string $tipe, string $pesan)
    {
        return redirect('/arena?kategori=' . urlencode($kategori))->with($tipe, $pesan);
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

    public function index(Request $request)
    {
        $kategori = $this->kategori($request);
        $siap     = Schema::hasColumn('pertandingans', 'arena');

        $laga = $siap
            ? Pertandingan::where('kategori', $kategori)->where('status', '!=', 'finished')
                ->with(['grup', 'timA', 'timB'])->orderByRaw('arena is null')->orderBy('arena')->orderByRaw('urutan is null')->orderBy('urutan')->orderBy('id')->get()
            : collect();

        return view('Admin.arena', [
            'kategori' => $kategori,
            'siap'     => $siap && Schema::hasColumn('pertandingans', 'urutan'),
            'daftarMeja' => Pertandingan::daftarMeja($kategori),
            'laga'     => $laga,
            'jumlah'   => $laga->whereNotNull('arena')->count(),
        ]);
    }

    /** Simpan meja + urutan tiap laga sekaligus: arena[id] = "A1", urutan[id] = 3. Urutan tidak boleh kembar di satu meja. */
    public function simpan(Request $request)
    {
        $kategori = $this->kategori($request);
        $mejaSah  = Pertandingan::daftarMeja($kategori);
        $data     = $request->validate([
            'arena'    => 'array', 'arena.*' => ['nullable', \Illuminate\Validation\Rule::in($mejaSah)],
            'urutan'   => 'array', 'urutan.*' => 'nullable|integer|min:1|max:999',
        ]);

        $laga = Pertandingan::where('kategori', $kategori)->pluck('id')->all();
        $baru = [];   // id => [meja, urutan]
        foreach ($data['arena'] ?? [] as $id => $meja) {
            if (! in_array((int) $id, $laga, true)) {
                continue;
            }
            $urutan = $data['urutan'][$id] ?? null;
            if ($meja && ! $urutan) {
                return $this->kembali($kategori, 'error', 'Laga dengan meja ' . $meja . ' harus diberi nomor urutan.');
            }
            $baru[(int) $id] = [$meja ?: null, $meja ? (int) $urutan : null];
        }

        // Gabungkan dengan laga yang tidak ikut diubah (mis. sudah selesai), lalu cari pasangan meja+urutan yang kembar
        $ada = Pertandingan::where('kategori', $kategori)->whereNotNull('arena')->whereNotNull('urutan')->get(['id', 'arena', 'urutan'])
            ->mapWithKeys(fn ($m) => [$m->id => [$m->arena, (int) $m->urutan]])->all();
        $semua = $baru + $ada;
        $pakai = [];
        foreach ($semua as $id => [$meja, $urutan]) {
            if (! $meja) {
                continue;
            }
            $k = $meja . '#' . $urutan;
            if (isset($pakai[$k])) {
                return $this->kembali($kategori, 'error', 'Urutan ' . $urutan . ' di Meja ' . $meja . ' dipakai dua pertandingan. Ubah salah satunya, tidak ada yang disimpan.');
            }
            $pakai[$k] = $id;
        }

        DB::transaction(function () use ($baru) {
            foreach ($baru as $id => [$meja, $urutan]) {
                Pertandingan::where('id', $id)->update(['arena' => $meja, 'urutan' => $urutan]);
            }
        });
        $this->siarkan($kategori);

        return $this->kembali($kategori, 'success', 'Meja dan urutan disimpan.');
    }

    /** Bagi otomatis: laga yang belum selesai dibagi bergiliran ke meja kategori ini, urutan lanjut setelah laga yang sudah selesai. */
    public function bagi(Request $request)
    {
        $kategori = $this->kategori($request);
        $daftar   = Pertandingan::daftarMeja($kategori);

        $laga = Pertandingan::where('kategori', $kategori)->where('status', '!=', 'finished')
            ->orderByRaw('urutan is null')->orderBy('urutan')->orderBy('ronde')->orderBy('id')->get();
        if (! $request->boolean('timpa')) {
            $laga = $laga->filter(fn ($m) => ! $m->arena || ! $m->urutan)->values();
        }

        $i = 0;
        DB::transaction(function () use ($laga, $daftar, $kategori, &$i) {
            // Nomor terakhir yang sudah terpakai oleh laga yang tidak ikut dibagi ulang
            $nomor = [];
            $tetap = $laga->pluck('id')->all();
            foreach ($daftar as $meja) {
                $nomor[$meja] = (int) Pertandingan::where('kategori', $kategori)->where('arena', $meja)->whereNotIn('id', $tetap)->max('urutan');
            }
            foreach ($laga as $m) {
                $meja = $daftar[$i % count($daftar)];
                $m->update(['arena' => $meja, 'urutan' => ++$nomor[$meja]]);
                $i++;
            }
        });
        $this->siarkan($kategori);

        return $this->kembali($kategori, 'success', $i . ' pertandingan dibagi ke meja ' . implode(' dan ', $daftar) . '.');
    }

    public function kosongkan(Request $request)
    {
        $kategori = $this->kategori($request);
        Pertandingan::where('kategori', $kategori)->where('status', '!=', 'finished')->update(['arena' => null, 'urutan' => null, 'dipanggil_at' => null]);
        $this->siarkan($kategori);

        return $this->kembali($kategori, 'success', 'Meja dan urutan dikosongkan.');
    }

    /** Operator memanggil tim lewat pengeras suara; layar skor menampilkan "Dipanggil" sampai laga dimulai atau panggilan dibatalkan. */
    public function panggil(Request $request, Pertandingan $pertandingan)
    {
        if ($pertandingan->status !== 'scheduled' || ! $pertandingan->tim_a_id || ! $pertandingan->tim_b_id) {
            return $this->kembali($pertandingan->kategori, 'error', 'Hanya laga terjadwal dengan kedua tim yang sudah pasti yang bisa dipanggil.');
        }
        $pertandingan->update(['dipanggil_at' => now()]);
        $this->siarkan($pertandingan->kategori);

        return $this->kembali($pertandingan->kategori, 'success', 'Memanggil ' . $pertandingan->timA->nama_tim . ' vs ' . $pertandingan->timB->nama_tim . ' (tampil di layar skor).');
    }

    public function batalPanggil(Request $request, Pertandingan $pertandingan)
    {
        $pertandingan->update(['dipanggil_at' => null]);
        $this->siarkan($pertandingan->kategori);

        return $this->kembali($pertandingan->kategori, 'success', 'Panggilan dibatalkan.');
    }
}
