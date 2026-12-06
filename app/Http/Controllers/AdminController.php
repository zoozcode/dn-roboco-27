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
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;

class AdminController extends Controller
{
    function dashboard()
    {
        $pengguna = auth()->user();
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

        $totalApproved = Registrasi::where('status', 'approved')->count();
        $keuangan = $totalApproved * 100008; // biaya registrasi per tim (hanya approved)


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

            'keuangan' => $keuangan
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
