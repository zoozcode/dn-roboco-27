<?php

namespace App\Http\Controllers;

use App\Exports\PesertaExport;
use App\Exports\RegistrasiExport;
use App\Mail\StatusRegistrasiMail;
use App\Models\Registrasi;
use auth;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Maatwebsite\Excel\Facades\Excel;

class AdminController extends Controller
{
    // function dashboard()
    // {
    //     $pengguna = auth()->user();
    //     // --- DATA PENDAFTAR ---
    //     $totalPendaftar = Registrasi::count();
    //     $pendaftarHariIni = Registrasi::whereDate('created_at', today())->count();
    //     $pendaftarKemarin = Registrasi::whereDate('created_at', today()->subDay())->count();
    //     $persenPendaftar = $pendaftarKemarin > 0
    //         ? round((($pendaftarHariIni - $pendaftarKemarin) / $pendaftarKemarin) * 100, 2)
    //         : ($pendaftarHariIni > 0 ? 100 : 0);


    //     // --- DATA PESERTA (jumlah orang, bukan jumlah tim) ---
    //     $hitungPeserta = fn($query) => (int) $query->selectRaw(
    //         "COALESCE(SUM((COALESCE(anggota1,'') <> '') + (COALESCE(anggota2,'') <> '') + (COALESCE(anggota3,'') <> '')), 0) as total"
    //     )->value('total');

    //     $totalPeserta = $hitungPeserta(Registrasi::query());
    //     $pesertaHariIni = $hitungPeserta(Registrasi::whereDate('created_at', today()));
    //     $pesertaKemarin = $hitungPeserta(Registrasi::whereDate('created_at', today()->subDay()));
    //     $persenPeserta = $pesertaKemarin > 0
    //         ? round((($pesertaHariIni - $pesertaKemarin) / $pesertaKemarin) * 100, 2)
    //         : ($pesertaHariIni > 0 ? 100 : 0);


    //     //  --- DATA STATUS (hanya approved) ---
    //     $totalStatus = Registrasi::where('status', 'approved')->count();

    //     $statusHariIni = Registrasi::where('status', 'approved')
    //         ->whereDate('created_at', today())
    //         ->count();

    //     $statusKemarin = Registrasi::where('status', 'approved')
    //         ->whereDate('created_at', today()->subDay())
    //         ->count();

    //     $persenStatus = $statusKemarin > 0
    //         ? round((($statusHariIni - $statusKemarin) / $statusKemarin) * 100, 2)
    //         : ($statusHariIni > 0 ? 100 : 0);

    //     $totalApproved = Registrasi::where('status', 'approved')->count();
    //     $keuangan = $totalApproved * 100008; // biaya registrasi per tim (hanya approved)


    //     return view('Admin.dashboard', [
    //         'pengguna' => $pengguna,
    //         'registrasi' => $totalPendaftar,
    //         'pendaftarHariIni' => $pendaftarHariIni,
    //         'persenPendaftar' => $persenPendaftar,

    //         'peserta' => $totalPeserta,
    //         'pesertaHariIni' => $pesertaHariIni,
    //         'persenPeserta' => $persenPeserta,

    //         'status' => $totalStatus,
    //         'statusHariIni' => $statusHariIni,
    //         'persenStatus' => $persenStatus,

    //         'keuangan' => $keuangan
    //     ]);
    // }

    function dashboard()
    {
        $pengguna = auth()->user();
        $biayaRegistrasi = 100008; // biaya registrasi per tim

        // --- DATA PENDAFTAR ---
        $totalPendaftar = Registrasi::count();
        $pendaftarHariIni = Registrasi::whereDate('created_at', today())->count();
        $pendaftarKemarin = Registrasi::whereDate('created_at', today()->subDay())->count();
        $persenPendaftar = $pendaftarKemarin > 0
            ? round((($pendaftarHariIni - $pendaftarKemarin) / $pendaftarKemarin) * 100, 2)
            : ($pendaftarHariIni > 0 ? 100 : 0);


        // --- DATA PESERTA (jumlah orang, bukan jumlah tim) ---
        $hitungPeserta = fn($query) => (int) $query->selectRaw(
            "COALESCE(SUM((COALESCE(anggota1,'') <> '') + (COALESCE(anggota2,'') <> '') + (COALESCE(anggota3,'') <> '')), 0) as total"
        )->value('total');

        $totalPeserta = $hitungPeserta(Registrasi::query());
        $pesertaHariIni = $hitungPeserta(Registrasi::whereDate('created_at', today()));
        $pesertaKemarin = $hitungPeserta(Registrasi::whereDate('created_at', today()->subDay()));
        $persenPeserta = $pesertaKemarin > 0
            ? round((($pesertaHariIni - $pesertaKemarin) / $pesertaKemarin) * 100, 2)
            : ($pesertaHariIni > 0 ? 100 : 0);


        //  --- DATA STATUS (hanya approved) ---
        $totalStatus = Registrasi::where('status', 'approved')->count();

        $statusHariIni = Registrasi::where('status', 'approved')
            ->whereDate('created_at', today())
            ->count();

        $statusKemarin = Registrasi::where('status', 'approved')
            ->whereDate('created_at', today()->subDay())
            ->count();

        $persenStatus = $statusKemarin > 0
            ? round((($statusHariIni - $statusKemarin) / $statusKemarin) * 100, 2)
            : ($statusHariIni > 0 ? 100 : 0);

        $keuangan = $totalStatus * $biayaRegistrasi;


        // --- TRAFIK KEUANGAN (30 hari terakhir, per 5 hari) ---
        $mulai = today()->subDays(29);

        $hitungTrafik = fn($dari) => collect(range(0, 5))->map(function ($i) use ($dari, $biayaRegistrasi) {
            $awal = $dari->copy()->addDays($i * 5);
            $akhir = $awal->copy()->addDays(4)->endOfDay();

            return Registrasi::where('status', 'approved')
                ->whereBetween('created_at', [$awal, $akhir])
                ->count() * $biayaRegistrasi;
        });

        $trafikSekarang = $hitungTrafik($mulai);
        $trafikSebelumnya = $hitungTrafik($mulai->copy()->subDays(30));
        $trafikLabels = collect(range(0, 5))
            ->map(fn($i) => $mulai->copy()->addDays($i * 5)->format('d M'));


        return view('Admin.dashboard', [
            'pengguna' => $pengguna,
            'registrasi' => $totalPendaftar,
            'pendaftarHariIni' => $pendaftarHariIni,
            'persenPendaftar' => $persenPendaftar,

            'peserta' => $totalPeserta,
            'pesertaHariIni' => $pesertaHariIni,
            'persenPeserta' => $persenPeserta,

            'status' => $totalStatus,
            'statusHariIni' => $statusHariIni,
            'persenStatus' => $persenStatus,

            'keuangan' => $keuangan,

            'trafikLabels' => $trafikLabels,
            'trafikSekarang' => $trafikSekarang,
            'trafikSebelumnya' => $trafikSebelumnya,
        ]);
    }


    function pendaftar(Request $request)
    {
        $query = Registrasi::query();

        // Pencarian: nama tim ATAU kategori (dibungkus dalam satu grup)
        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('nama_tim', 'like', '%' . $request->search . '%')
                    ->orWhere('kategori', 'like', '%' . $request->search . '%');
            });
        }

        // Filter tombol Semua / Sumo / Soccer
        if ($request->filled('kategori')) {
            $query->where('kategori', $request->kategori);
        }

        $registrasi = $query->latest()->paginate(10)->withQueryString();

        return view('Admin.pendaftar', ['registrasi' => $registrasi]);
    }

    public function pendaftartambah(Request $request)
{
    // Error masuk ke bag "tambah" supaya modal terbuka lagi setelah gagal validasi
    $validated = $request->validateWithBag('tambah', [
        'nama_tim'  => 'required|string|max:255|unique:registrasis,nama_tim',
        'kategori'  => 'required|in:Robot Sumo,Robot Soccer',
        'email_tim' => 'required|email|max:255|unique:registrasis,email_tim',
        'no_telpon' => ['required', 'regex:/^[0-9+\-\s]{9,20}$/'],
        'status'    => 'nullable|in:pending,approved', // opsional; kosong = pending

        // anggota 1
        'anggota1'   => 'required|string|max:255|unique:registrasis,anggota1',
        'identitas1' => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048',
        'foto1'      => 'required|image|mimes:jpg,jpeg,png|max:2048',

        // anggota 2
        'anggota2'   => 'required|string|max:255|unique:registrasis,anggota2',
        'identitas2' => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048',
        'foto2'      => 'required|image|mimes:jpg,jpeg,png|max:2048',

        // anggota 3, hanya diperiksa jika Robot Soccer
        'anggota3'   => 'exclude_unless:kategori,Robot Soccer|required|string|max:255|unique:registrasis,anggota3',
        'identitas3' => 'exclude_unless:kategori,Robot Soccer|required|file|mimes:jpg,jpeg,png,pdf|max:2048',
        'foto3'      => 'exclude_unless:kategori,Robot Soccer|required|image|mimes:jpg,jpeg,png|max:2048',

        'bukti_pembayaran' => 'required|image|mimes:jpg,jpeg,png|max:2048',
    ], [
        'nama_tim.unique'  => 'Nama tim sudah digunakan.',
        'email_tim.unique' => 'Email tim sudah digunakan.',
        'anggota1.unique'  => 'Nama anggota 1 sudah terdaftar di tim lain.',
        'anggota2.unique'  => 'Nama anggota 2 sudah terdaftar di tim lain.',
        'anggota3.unique'  => 'Nama anggota 3 sudah terdaftar di tim lain.',
        'no_telpon.regex'  => 'No. WhatsApp hanya boleh angka, +, - dan spasi (9-20 karakter).',
        '*.max'            => 'Ukuran atau panjang :attribute melebihi batas.',
    ]);

    $soccer = $validated['kategori'] === 'Robot Soccer';

    $reg = Registrasi::create([
        'nama_tim'  => $validated['nama_tim'],
        'kategori'  => $validated['kategori'],
        'email_tim' => $validated['email_tim'],
        'no_telpon' => $validated['no_telpon'],
        'status'    => $validated['status'] ?? 'pending',

        'anggota1'   => $validated['anggota1'],
        'identitas1' => $request->file('identitas1')->store('identitas', 'public'),
        'foto1'      => $request->file('foto1')->store('foto', 'public'),

        'anggota2'   => $validated['anggota2'],
        'identitas2' => $request->file('identitas2')->store('identitas', 'public'),
        'foto2'      => $request->file('foto2')->store('foto', 'public'),

        'anggota3'   => $soccer ? $validated['anggota3'] : null,
        'identitas3' => $soccer ? $request->file('identitas3')->store('identitas', 'public') : null,
        'foto3'      => $soccer ? $request->file('foto3')->store('foto', 'public') : null,

        'bukti_pembayaran' => $request->file('bukti_pembayaran')->store('bukti_pembayaran', 'public'),
    ]);

    return redirect('/pendaftar')->with('success', 'Tim ' . $reg->nama_tim . ' berhasil ditambahkan.');
}

public function pendaftarupdate(Request $request, Registrasi $registrasi)
{
    $soccer = $request->input('kategori') === 'Robot Soccer';
    $uniq   = fn (string $kolom) => Rule::unique('registrasis', $kolom)->ignore($registrasi->id);

    $v = $request->validateWithBag('edit', [
        'nama_tim'  => ['required', 'string', 'max:255', $uniq('nama_tim')],
        'kategori'  => 'required|in:Robot Sumo,Robot Soccer',
        'email_tim' => ['required', 'email', 'max:255', $uniq('email_tim')],
        'no_telpon' => ['required', 'regex:/^[0-9+\-\s]{9,20}$/'],

        // file opsional: kosong = tetap pakai file lama
        'anggota1'   => ['required', 'string', 'max:255', $uniq('anggota1')],
        'identitas1' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
        'foto1'      => 'nullable|image|mimes:jpg,jpeg,png|max:2048',

        'anggota2'   => ['required', 'string', 'max:255', $uniq('anggota2')],
        'identitas2' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
        'foto2'      => 'nullable|image|mimes:jpg,jpeg,png|max:2048',

        // anggota 3: hanya Robot Soccer; file wajib hanya jika belum pernah ada
        'anggota3'   => ['exclude_unless:kategori,Robot Soccer', 'required', 'string', 'max:255', $uniq('anggota3')],
        'identitas3' => ['exclude_unless:kategori,Robot Soccer', Rule::requiredIf(! $registrasi->identitas3), 'nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
        'foto3'      => ['exclude_unless:kategori,Robot Soccer', Rule::requiredIf(! $registrasi->foto3), 'nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],

        'bukti_pembayaran' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
    ], [
        'nama_tim.unique'  => 'Nama tim sudah digunakan.',
        'email_tim.unique' => 'Email tim sudah digunakan.',
        'anggota1.unique'  => 'Nama anggota 1 sudah terdaftar di tim lain.',
        'anggota2.unique'  => 'Nama anggota 2 sudah terdaftar di tim lain.',
        'anggota3.unique'  => 'Nama anggota 3 sudah terdaftar di tim lain.',
        'no_telpon.regex'  => 'No. WhatsApp hanya boleh angka, +, - dan spasi (9-20 karakter).',
    ]);

    $data = [
        'nama_tim'  => $v['nama_tim'],
        'kategori'  => $v['kategori'],
        'email_tim' => $v['email_tim'],
        'no_telpon' => $v['no_telpon'],
        'anggota1'  => $v['anggota1'],
        'anggota2'  => $v['anggota2'],
        'anggota3'  => $soccer ? $v['anggota3'] : null,
    ];

    $hapusNanti = []; // file lama dihapus setelah database berhasil diperbarui

    // Ganti file hanya jika ada unggahan baru
    $ganti = function (string $kolom, string $folder) use ($request, $registrasi, &$data, &$hapusNanti) {
        if ($request->hasFile($kolom)) {
            $data[$kolom] = $request->file($kolom)->store($folder, 'public');
            if ($registrasi->{$kolom}) $hapusNanti[] = $registrasi->{$kolom};
        }
    };
    foreach ([1, 2] as $n) { $ganti("identitas$n", 'identitas'); $ganti("foto$n", 'foto'); }

    if ($soccer) {
        $ganti('identitas3', 'identitas');
        $ganti('foto3', 'foto');
    } else {
        // Pindah ke Sumo: anggota 3 dihapus beserta filenya
        $data['identitas3'] = null;
        $data['foto3']      = null;
        array_push($hapusNanti, ...array_filter([$registrasi->identitas3, $registrasi->foto3]));
    }
    $ganti('bukti_pembayaran', 'bukti_pembayaran');

    $registrasi->update($data);
    Storage::disk('public')->delete($hapusNanti);

    return redirect('/pendaftar')->with('success', 'Data tim ' . $registrasi->nama_tim . ' berhasil diperbarui.');
}

public function pendaftarhapus(Registrasi $registrasi)
{
    // Tim yang sudah punya pertandingan tidak boleh dihapus: jadwal & klasemen ikut rusak
    if (Schema::hasTable('pertandingans')
        && \App\Models\Pertandingan::where('tim_a_id', $registrasi->id)->orWhere('tim_b_id', $registrasi->id)->exists()) {
        return redirect('/pendaftar')->with('error', 'Tim ' . $registrasi->nama_tim . ' sudah punya jadwal pertandingan. Hapus jadwalnya di halaman Grup & Jadwal dulu.');
    }

    $file = array_filter([
        $registrasi->identitas1, $registrasi->foto1,
        $registrasi->identitas2, $registrasi->foto2,
        $registrasi->identitas3, $registrasi->foto3,
        $registrasi->bukti_pembayaran,
    ]);
    Storage::disk('public')->delete($file);

    $nama = $registrasi->nama_tim;
    $registrasi->delete(); // keanggotaan grup ikut terhapus (cascade)

    return redirect('/pendaftar')->with('success', 'Tim ' . $nama . ' berhasil dihapus.');
}
    function exportPendaftar(Request $request)
    {
        $namaFile = 'laporan-pendaftar-' . now('Asia/Jakarta')->format('Y-m-d-His') . '.xlsx';

        return Excel::download(new RegistrasiExport($request->only('search', 'kategori')), $namaFile);
    }

    function peserta(Request $request)
    {
        // Satu pendaftaran tim dipecah menjadi satu baris per anggota
        $peserta = Registrasi::query()
            ->when($request->filled('kategori'), fn($q) => $q->where('kategori', $request->kategori))
            ->latest()
            ->get()
            ->flatMap(function ($reg) {
                return collect([1, 2, 3])
                    ->filter(fn($i) => $reg->{"anggota$i"})
                    ->map(fn($i) => (object) [
                        'nama' => $reg->{"anggota$i"},
                        'kategori' => $reg->kategori,
                        'tim' => $reg->nama_tim,
                        'identitas' => $reg->{"identitas$i"},
                        'foto' => $reg->{"foto$i"},
                        'email' => $reg->email_tim,
                        'wa' => $reg->no_telpon,
                    ]);
            })
            ->values();

        // Cari berdasarkan nama peserta, nama tim, atau kategori
        if ($request->filled('search')) {
            $cari = mb_strtolower($request->search);
            $peserta = $peserta
                ->filter(fn($p) => str_contains(mb_strtolower($p->nama . ' ' . $p->tim . ' ' . $p->kategori), $cari))
                ->values();
        }

        $perHalaman = 10;
        $halaman = LengthAwarePaginator::resolveCurrentPage();

        $peserta = new LengthAwarePaginator(
            $peserta->forPage($halaman, $perHalaman)->values(),
            $peserta->count(),
            $perHalaman,
            $halaman,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        return view('Admin.peserta', ['peserta' => $peserta]);
    }


    function exportPeserta(Request $request)
    {
        $namaFile = 'peserta-roboco-' . now()->format('Ymd-His') . '.xlsx';

        return Excel::download(new PesertaExport($request->only('search', 'kategori')), $namaFile);
    }



    function status(Request $request)
    {
        $query = Registrasi::filter($request->only('search'))
            ->when($request->filled('status'), fn($q) => $q->where('status', $request->status));

        $registrasi = $query->latest()->paginate(10)->withQueryString();

        // Angka di tab filter
        $jumlah = Registrasi::selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status');
        $jumlah[''] = $jumlah->sum();

        return view('Admin.status', ['registrasi' => $registrasi, 'jumlah' => $jumlah]);
    }

    function statusUpdate(Request $request, Registrasi $registrasi)
    {
        $data = $request->validate([
            'status' => 'required|in:pending,approved,rejected',
        ]);

        $statusLama = $registrasi->status;

        $registrasi->update(['status' => $data['status']]);

        $pesan = 'Status ' . $registrasi->nama_tim . ' diubah menjadi ' . ucfirst($data['status']) . '.';

        // Email langsung dikirim saat status BERUBAH menjadi approved / rejected
        if ($data['status'] !== 'pending' && $statusLama !== $data['status']) {
            try {
                Mail::to($registrasi->email_tim)->send(new StatusRegistrasiMail($registrasi));
                $pesan .= ' Email pemberitahuan terkirim ke ' . $registrasi->email_tim . '.';
            } catch (\Throwable $e) {
                Log::error('Email status gagal: ' . $e->getMessage());

                return back()->with('success', $pesan . ' Namun email GAGAL terkirim: ' . $e->getMessage());
            }
        }

        return back()->with('success', $pesan);
    }
    function statusHapus(Registrasi $registrasi)
    {
        // Hapus juga semua file upload milik tim ini
        $file = array_filter([
            $registrasi->identitas1,
            $registrasi->foto1,
            $registrasi->identitas2,
            $registrasi->foto2,
            $registrasi->identitas3,
            $registrasi->foto3,
            $registrasi->bukti_pembayaran,
        ]);
        Storage::disk('public')->delete($file);

        $nama = $registrasi->nama_tim;
        $registrasi->delete();

        return back()->with('success', 'Tim ' . $nama . ' berhasil dihapus.');
    }
}
