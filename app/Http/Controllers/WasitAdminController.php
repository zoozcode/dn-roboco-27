<?php

namespace App\Http\Controllers;

use App\Models\Pertandingan;
use App\Models\User;
use App\Models\Wasit;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class WasitAdminController extends Controller
{
    private const KATEGORI = ['Robot Sumo', 'Robot Soccer'];
    private const DURASI_BAWAAN = 15; // menit, bila kolom durasi kosong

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

            Wasit::create([
                'user_id'   => $user->id,
                'nama'      => $data['nama'],
                'no_telpon' => $data['no_telpon'] ?? null,
                'aktif'     => true,
            ]);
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
            'password'  => 'nullable|string|min:6|max:50',
        ]);

        DB::transaction(function () use ($data, $wasit, $request) {
            $user = $wasit->user;
            $user->name  = $data['nama'];
            $user->email = $data['email'];
            if (! empty($data['password'])) {
                $user->password = Hash::make($data['password']);
            }
            $user->save();

            $wasit->update([
                'nama'      => $data['nama'],
                'no_telpon' => $data['no_telpon'] ?? null,
                'aktif'     => $request->boolean('aktif'),
            ]);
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
            ->orderByRaw('jadwal is null')->orderBy('jadwal')->orderBy('id')
            ->get();

        $wasits = Wasit::where('aktif', true)->withCount('pertandingans')->orderBy('nama')->get();

        return view('Admin.penugasan', [
            'kategori'       => $kategori,
            'daftarKategori' => self::KATEGORI,
            'semua'          => $semua,
            'tampil'         => $request->boolean('belum') ? $semua->whereNull('wasit_id')->values() : $semua,
            'wasits'         => $wasits,
            'belumSaja'      => $request->boolean('belum'),
        ]);
    }

    /** Simpan wasit + waktu untuk satu pertandingan, dengan cek bentrok. */
    public function simpan(Request $request, Pertandingan $pertandingan)
    {
        $request->validate([
            'wasit_id' => 'nullable|exists:wasits,id',
            'jadwal'   => 'nullable|date',
        ]);

        $kembali = fn (string $tipe, string $pesan) => redirect('/penugasan?kategori=' . urlencode($pertandingan->kategori))->with($tipe, $pesan);

        if ($pertandingan->status !== 'scheduled') {
            return $kembali('error', 'Pertandingan ini sudah dimulai atau selesai, penugasan dikunci.');
        }

        $mulai = $request->filled('jadwal')
            ? Carbon::parse($request->jadwal, 'Asia/Jakarta')->setTimezone(config('app.timezone'))
            : null;
        $durasi = $pertandingan->durasi ?: self::DURASI_BAWAAN;
        $wasitId = $request->filled('wasit_id') ? (int) $request->wasit_id : null;

        if ($wasitId && ! $mulai) {
            return $kembali('error', 'Isi waktu pertandingan dulu supaya bentrok jadwal wasit bisa dicek.');
        }

        // 1) Satu tim tidak boleh bermain di dua laga yang waktunya bertumpuk
        if ($mulai) {
            $a = $pertandingan->tim_a_id;
            $b = $pertandingan->tim_b_id;
            $tabrak = $this->cariBentrok($mulai, $durasi, $pertandingan->id,
                fn ($q) => $q->whereIn('tim_a_id', [$a, $b])->orWhereIn('tim_b_id', [$a, $b]));
            if ($tabrak) {
                return $kembali('error', 'Waktu bentrok: salah satu tim sudah punya laga ' . $this->deskripsi($tabrak) . '.');
            }
        }

        // 2) Satu wasit tidak boleh memegang dua laga yang waktunya bertumpuk
        if ($wasitId) {
            $wasit = Wasit::findOrFail($wasitId);
            if (! $wasit->aktif) {
                return $kembali('error', 'Wasit ' . $wasit->nama . ' tidak aktif.');
            }
            $tabrak = $this->cariBentrok($mulai, $durasi, $pertandingan->id, fn ($q) => $q->where('wasit_id', $wasitId));
            if ($tabrak) {
                return $kembali('error', 'Wasit ' . $wasit->nama . ' bentrok: sudah bertugas di laga ' . $this->deskripsi($tabrak) . '.');
            }
        }

        $pertandingan->update(['jadwal' => $mulai, 'wasit_id' => $wasitId]);

        return $kembali('success', 'Penugasan disimpan.');
    }

    /** Tugaskan otomatis: beban dibagi rata, tanpa bentrok. */
    public function otomatis(Request $request)
    {
        $kategori = $this->kategori($request);
        $kembali = fn (string $tipe, string $pesan) => redirect('/penugasan?kategori=' . urlencode($kategori))->with($tipe, $pesan);

        $wasits = Wasit::where('aktif', true)->withCount('pertandingans')->get();
        if ($wasits->isEmpty()) {
            return $kembali('error', 'Belum ada wasit aktif. Tambahkan akun wasit dulu.');
        }

        $laga = Pertandingan::where('kategori', $kategori)->where('status', 'scheduled')
            ->whereNull('wasit_id')->whereNotNull('jadwal')
            ->orderBy('jadwal')->orderBy('id')->get();
        if ($laga->isEmpty()) {
            return $kembali('error', 'Tidak ada pertandingan berjadwal yang masih butuh wasit.');
        }

        $beban = $wasits->pluck('pertandingans_count', 'id')->all();
        $berhasil = 0;
        $dilewati = 0;

        DB::transaction(function () use ($laga, $wasits, &$beban, &$berhasil, &$dilewati) {
            foreach ($laga as $m) {
                $durasi = $m->durasi ?: self::DURASI_BAWAAN;
                // wasit dengan beban paling sedikit dulu
                $urut = $wasits->sortBy(fn ($w) => $beban[$w->id])->values();

                $dipilih = null;
                foreach ($urut as $w) {
                    if (! $this->cariBentrok($m->jadwal, $durasi, $m->id, fn ($q) => $q->where('wasit_id', $w->id))) {
                        $dipilih = $w;
                        break;
                    }
                }

                if ($dipilih) {
                    $m->update(['wasit_id' => $dipilih->id]);
                    $beban[$dipilih->id]++;
                    $berhasil++;
                } else {
                    $dilewati++;
                }
            }
        });

        $pesan = $berhasil . ' pertandingan ditugaskan otomatis.';
        if ($dilewati) {
            $pesan .= ' ' . $dilewati . ' dilewati karena semua wasit bentrok; tambah wasit atau atur ulang waktunya.';
        }

        return $kembali($dilewati ? 'error' : 'success', $pesan);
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

    /**
     * Cari pertandingan lain yang waktunya bertumpuk dengan [mulai, mulai + durasi).
     * Dua laga bentrok bila: mulaiA < akhirB  DAN  mulaiB < akhirA.
     */
    private function cariBentrok(Carbon $mulai, int $durasi, int $kecualiId, \Closure $filter): ?Pertandingan
    {
        $akhir = $mulai->copy()->addMinutes($durasi);

        return Pertandingan::query()
            ->where('id', '!=', $kecualiId)
            ->whereNotNull('jadwal')
            ->where('jadwal', '<', $akhir)
            ->where('jadwal', '>', $mulai->copy()->subMinutes(360)) // batas aman durasi terpanjang
            ->where($filter)
            ->with(['timA', 'timB'])
            ->get()
            ->first(fn ($p) => $p->jadwal->copy()->addMinutes($p->durasi ?: self::DURASI_BAWAAN)->gt($mulai));
    }

    private function deskripsi(Pertandingan $p): string
    {
        return $p->timA?->nama_tim . ' vs ' . $p->timB?->nama_tim
            . ' (' . $p->jadwal->copy()->timezone('Asia/Jakarta')->format('d M, H.i') . ' WIB)';
    }
}
