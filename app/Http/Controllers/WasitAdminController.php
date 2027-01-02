<?php

namespace App\Http\Controllers;

use App\Models\Pertandingan;
use App\Models\User;
use App\Models\Wasit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class WasitAdminController extends Controller
{
    private const KATEGORI = ['Robot Sumo', 'Robot Soccer'];

    // =====================================================================
    //  AKUN WASIT
    // =====================================================================
    public function index()
    {
        $wasits = Wasit::with('user')
            ->withCount([
                'pertandingans as tugas_count',
                'pertandingans as selesai_count' => fn ($q) => $q->where('status', 'finished'),
            ])
            ->orderBy('nama')
            ->get();

        return view('Admin.akun-wasit', compact('wasits'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama'      => 'required|string|max:100',
            'email'     => 'required|email|max:150|unique:users,email',
            'no_telpon' => 'nullable|string|max:20',
            'kategori'  => ['required', Rule::in(self::KATEGORI)],
            'password'  => 'required|string|min:6|max:50',
        ]);

        DB::transaction(function () use ($data) {
            $user = new User();
            $user->forceFill([
                'name'     => $data['nama'],
                'email'    => $data['email'],
                'password' => Hash::make($data['password']),
                'role'     => 'wasit',
            ])->save();

            (new Wasit())->forceFill([
                'user_id'   => $user->id,
                'nama'      => $data['nama'],
                'no_telpon' => $data['no_telpon'] ?? null,
                'kategori'  => $data['kategori'],   // peran: Robot Sumo atau Robot Soccer
                'aktif'     => true,
            ])->save();
        });

        return redirect('/akun-wasit')
            ->with('success', 'Akun wasit ' . $data['nama'] . ' berhasil dibuat.')
            ->with('kredensial', ['nama' => $data['nama'], 'email' => $data['email'], 'password' => $data['password']]);
    }

    public function update(Request $request, Wasit $wasit)
    {
        $data = $request->validate([
            'nama'      => 'required|string|max:100',
            'email'     => ['required', 'email', 'max:150', Rule::unique('users', 'email')->ignore($wasit->user_id)],
            'no_telpon' => 'nullable|string|max:20',
            'kategori'  => ['required', Rule::in(self::KATEGORI)],
            'password'  => 'nullable|string|min:6|max:50',
        ]);

        // Peran tidak boleh diganti selagi masih punya tugas belum selesai di kategori lain
        if ($wasit->kategori !== $data['kategori']
            && $wasit->pertandingans()->where('kategori', '!=', $data['kategori'])->where('status', '!=', 'finished')->exists()) {
            return redirect('/akun-wasit')->with('error', $wasit->nama . ' masih punya tugas ' . ($wasit->kategori ?: 'kategori lain') . ' yang belum selesai. Lepas penugasannya dulu di halaman Penugasan sebelum mengganti peran.');
        }

        DB::transaction(function () use ($data, $wasit, $request) {
            $user = $wasit->user;
            $user->name  = $data['nama'];
            $user->email = $data['email'];
            if (! empty($data['password'])) {
                $user->password = Hash::make($data['password']);
            }
            $user->save();

            $wasit->forceFill([
                'nama'      => $data['nama'],
                'no_telpon' => $data['no_telpon'] ?? null,
                'kategori'  => $data['kategori'],
                'aktif'     => $request->boolean('aktif'),
            ])->save();
        });

        $resp = redirect('/akun-wasit')->with('success', 'Data wasit ' . $data['nama'] . ' diperbarui.');

        return ! empty($data['password'])
            ? $resp->with('kredensial', ['nama' => $data['nama'], 'email' => $data['email'], 'password' => $data['password']])
            : $resp;
    }

    public function destroy(Wasit $wasit)
    {
        if ($wasit->pertandingans()->where('status', '!=', 'scheduled')->exists()) {
            return redirect('/akun-wasit')->with('error', $wasit->nama . ' sudah pernah memimpin pertandingan. Nonaktifkan saja agar riwayat tetap aman.');
        }

        $nama = $wasit->nama;
        // Hapus akun login; wasit ikut terhapus (cascade) dan wasit_id di jadwal menjadi kosong (nullOnDelete)
        $wasit->user?->delete() ?? $wasit->delete();

        return redirect('/akun-wasit')->with('success', 'Wasit ' . $nama . ' dihapus. Jadwal miliknya kembali tanpa wasit.');
    }

    // =====================================================================
    //  PENUGASAN
    // =====================================================================
    public function penugasan(Request $request)
    {
        $kategori = $this->kategori($request);

        $semua = Pertandingan::where('kategori', $kategori)
            ->with(['grup', 'timA', 'timB', 'wasit'])
            ->orderByRaw('arena is null')->orderBy('arena')->orderByRaw('urutan is null')->orderBy('urutan')->orderBy('id')
            ->get();

        // Hanya wasit yang perannya cocok dengan kategori ini (peran kosong = akun lama, boleh keduanya)
        $wasits = Wasit::where('aktif', true)->where(fn ($q) => $q->whereNull('kategori')->orWhere('kategori', $kategori))
            ->withCount('pertandingans')->orderBy('nama')->get();

        return view('Admin.penugasan', [
            'kategori'       => $kategori,
            'daftarKategori' => self::KATEGORI,
            'semua'          => $semua,
            'tampil'         => $request->boolean('belum') ? $semua->whereNull('wasit_id')->values() : $semua,
            'wasits'         => $wasits,
            'belumSaja'      => $request->boolean('belum'),
        ]);
    }

    /** Simpan wasit, meja, dan urutan untuk satu pertandingan. Urutan tidak boleh kembar di meja yang sama. */
    public function simpan(Request $request, Pertandingan $pertandingan)
    {
        $request->validate([
            'wasit_id' => 'nullable|exists:wasits,id',
            'arena'    => ['nullable', Rule::in(Pertandingan::daftarMeja($pertandingan->kategori))],
            'urutan'   => 'nullable|integer|min:1|max:999',
        ]);

        $kembali = fn (string $tipe, string $pesan) => redirect('/penugasan?kategori=' . urlencode($pertandingan->kategori))->with($tipe, $pesan);

        if ($pertandingan->status !== 'scheduled') {
            return $kembali('error', 'Pertandingan ini sudah dimulai atau selesai, penugasan dikunci.');
        }

        $meja    = $request->filled('arena') ? $request->arena : null;
        $urutan  = $request->filled('urutan') ? (int) $request->urutan : null;
        $wasitId = $request->filled('wasit_id') ? (int) $request->wasit_id : null;

        if ($meja && ! $urutan) {
            return $kembali('error', 'Isi nomor urutan untuk meja ' . $meja . '.');
        }
        if ($urutan && ! $meja) {
            return $kembali('error', 'Pilih mejanya dulu untuk urutan ' . $urutan . '.');
        }

        // Satu urutan di satu meja hanya untuk satu pertandingan
        if ($meja && $urutan) {
            $kembar = Pertandingan::where('kategori', $pertandingan->kategori)->where('arena', $meja)->where('urutan', $urutan)
                ->where('id', '!=', $pertandingan->id)->with(['timA', 'timB'])->first();
            if ($kembar) {
                return $kembali('error', 'Urutan ' . $urutan . ' di Meja ' . $meja . ' sudah dipakai ' . $this->deskripsi($kembar) . '. Pilih nomor lain.');
            }
        }

        if ($wasitId) {
            $wasit = Wasit::findOrFail($wasitId);
            if (! $wasit->aktif) {
                return $kembali('error', 'Wasit ' . $wasit->nama . ' tidak aktif.');
            }
            if (! WasitController::cocokKategori($wasit->kategori, $pertandingan->kategori)) {
                return $kembali('error', $wasit->nama . ' berperan wasit ' . $wasit->kategori . ', jadi tidak bisa ditugaskan di pertandingan ' . $pertandingan->kategori . '.');
            }
        }

        $pertandingan->update(['arena' => $meja, 'urutan' => $urutan, 'wasit_id' => $wasitId]);

        return $kembali('success', 'Penugasan disimpan.');
    }

    /** Tugaskan otomatis: beban dibagi rata antar wasit aktif. */
    public function otomatis(Request $request)
    {
        $kategori = $this->kategori($request);
        $kembali = fn (string $tipe, string $pesan) => redirect('/penugasan?kategori=' . urlencode($kategori))->with($tipe, $pesan);

        $wasits = Wasit::where('aktif', true)->where(fn ($q) => $q->whereNull('kategori')->orWhere('kategori', $kategori))->withCount('pertandingans')->get();
        if ($wasits->isEmpty()) {
            return $kembali('error', 'Belum ada wasit aktif berperan ' . $kategori . '. Tambahkan atau ubah peran akun wasit dulu.');
        }

        $laga = Pertandingan::where('kategori', $kategori)->where('status', 'scheduled')->whereNull('wasit_id')
            ->orderByRaw('urutan is null')->orderBy('urutan')->orderBy('arena')->orderBy('id')->get();
        if ($laga->isEmpty()) {
            return $kembali('error', 'Tidak ada pertandingan yang masih butuh wasit.');
        }

        $beban = $wasits->pluck('pertandingans_count', 'id')->all();

        DB::transaction(function () use ($laga, $wasits, &$beban) {
            foreach ($laga as $m) {
                $dipilih = $wasits->sortBy(fn ($w) => $beban[$w->id])->first();   // beban paling sedikit
                $m->update(['wasit_id' => $dipilih->id]);
                $beban[$dipilih->id]++;
            }
        });

        return $kembali('success', $laga->count() . ' pertandingan ditugaskan otomatis, beban dibagi rata.');
    }

    public function kosongkan(Request $request)
    {
        $kategori = $this->kategori($request);

        Pertandingan::where('kategori', $kategori)->where('status', 'scheduled')->update(['wasit_id' => null]);

        return redirect('/penugasan?kategori=' . urlencode($kategori))->with('success', 'Semua penugasan wasit ' . $kategori . ' dikosongkan.');
    }

    // =====================================================================
    //  BANTUAN
    // =====================================================================
    private function kategori(Request $request): string
    {
        $k = $request->input('kategori', self::KATEGORI[0]);

        return in_array($k, self::KATEGORI, true) ? $k : self::KATEGORI[0];
    }

    private function deskripsi(Pertandingan $p): string
    {
        return 'oleh ' . $p->timA?->nama_tim . ' vs ' . $p->timB?->nama_tim;
    }
}
