<?php

namespace App\Http\Controllers;

use App\Events\SkorBerubah;
use App\Models\Pertandingan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/** Admin: nomor arena / meja tiap pertandingan, dipakai di layar skor (antrean "Bersiap"), jadwal, dan ruang wasit. */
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
                ->with(['grup', 'timA', 'timB'])->orderBy('jadwal')->orderBy('id')->get()
            : collect();

        return view('Admin.arena', [
            'kategori' => $kategori,
            'siap'     => $siap,
            'laga'     => $laga,
            'jumlah'   => $laga->whereNotNull('arena')->count(),
        ]);
    }

    /** Simpan nomor arena tiap laga sekaligus: arena[id] = "Arena 2" (kosong = hapus). */
    public function simpan(Request $request)
    {
        $kategori = $this->kategori($request);
        $data     = $request->validate(['arena' => 'array', 'arena.*' => 'nullable|string|max:30']);

        DB::transaction(function () use ($data, $kategori) {
            foreach ($data['arena'] ?? [] as $id => $nilai) {
                Pertandingan::where('id', (int) $id)->where('kategori', $kategori)
                    ->update(['arena' => trim((string) $nilai) ?: null]);
            }
        });
        $this->siarkan($kategori);

        return $this->kembali($kategori, 'success', 'Nomor arena disimpan.');
    }

    /** Bagi otomatis: laga yang belum selesai dibagi bergiliran ke arena 1..N menurut urutan jadwal. */
    public function bagi(Request $request)
    {
        $kategori = $this->kategori($request);
        $data     = $request->validate([
            'jumlah' => 'required|integer|min:1|max:20',
            'nama'   => 'required|string|max:20',
            'timpa'  => 'nullable|boolean',
        ]);

        $laga = Pertandingan::where('kategori', $kategori)->where('status', '!=', 'finished')
            ->orderBy('jadwal')->orderBy('id')->get();
        if (! $request->boolean('timpa')) {
            $laga = $laga->filter(fn ($m) => ! $m->arena)->values();
        }

        // Laga satu jam jadwal yang sama dibagi ke arena berbeda; urutan berputar 1..N
        $i = 0;
        foreach ($laga as $m) {
            $m->update(['arena' => trim($data['nama']) . ' ' . (($i % $data['jumlah']) + 1)]);
            $i++;
        }
        $this->siarkan($kategori);

        return $this->kembali($kategori, 'success', $i . ' pertandingan dibagi ke ' . $data['jumlah'] . ' ' . trim($data['nama']) . '.');
    }

    public function kosongkan(Request $request)
    {
        $kategori = $this->kategori($request);
        Pertandingan::where('kategori', $kategori)->where('status', '!=', 'finished')->update(['arena' => null, 'dipanggil_at' => null]);
        $this->siarkan($kategori);

        return $this->kembali($kategori, 'success', 'Nomor arena dikosongkan.');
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
