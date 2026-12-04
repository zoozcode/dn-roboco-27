<?php

namespace App\Http\Controllers;

use auth;
use Illuminate\Http\Request;
use App\Models\Registrasi;
use App\Models\Sponsor;
use Illuminate\Support\Facades\Storage;
use App\Exports\RegistrasiExport;
use App\Exports\PesertaExport;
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

        // --- DATA SPONSOR ---
        $totalSponsor = Sponsor::count();
        $sponsorHariIni = Sponsor::whereDate('created_at', today())->count();
        $sponsorKemarin = Sponsor::whereDate('created_at', today()->subDay())->count();
        $persenSponsor = $sponsorKemarin > 0
            ? round((($sponsorHariIni - $sponsorKemarin) / $sponsorKemarin) * 100, 2)
            : ($sponsorHariIni > 0 ? 100 : 0);


        $keuangan = $totalPendaftar * 100008; // biaya registrasi per tim


        return view('Admin.dashboard', [
            'pengguna' => $pengguna,
            'registrasi' => $totalPendaftar,
            'pendaftarHariIni' => $pendaftarHariIni,
            'persenPendaftar' => $persenPendaftar,

            'sponsor' => $totalSponsor,
            'sponsorHariIni' => $sponsorHariIni,
            'persenSponsor' => $persenSponsor,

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

        $registrasi = $query->latest()->paginate(5)->withQueryString();

        return view('Admin.pendaftar', ['registrasi' => $registrasi]);
    }
    function exportPendaftar(Request $request)
    {
        $namaFile = 'laporan-pendaftar-' . now('Asia/Jakarta')->format('Y-m-d-His') . '.xlsx';

        return Excel::download(new RegistrasiExport($request->only('search', 'kategori')), $namaFile);
    }

    function sponsor()
    {
        $sponsor = Sponsor::latest()->paginate(5);
        return view("Admin.sponsor", ["sponsor" => $sponsor]);
    }

    function sponsorpost(Request $request)
    {
        $validated = $request->validate([
            'foto_sponsor' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $foto_sponsor = $request->file('foto_sponsor')
            ->store('sponsor', 'public');

        Sponsor::create([
            "foto_sponsor" => $foto_sponsor
        ]);

        return redirect("/sponsor")->with("success", "sponsor berhasil ditambahkan");
    }

    function sponsorhapus(Sponsor $sponsor)
    {
        Storage::disk('public')->delete($sponsor->foto_sponsor);
        $sponsor->delete();

        return redirect('/sponsor')->with('success', 'Sponsor berhasil dihapus.');
    }

    function peserta(Request $request)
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

        $registrasi = $query->latest()->paginate(5)->withQueryString();

        return view('Admin.peserta', ['registrasi' => $registrasi]);
    }


    function exportPeserta(Request $request)
    {
        $namaFile = 'peserta-roboco-' . now()->format('Ymd-His') . '.xlsx';

        return Excel::download(new PesertaExport($request->only('search', 'kategori')), $namaFile);
    }

    function status(){
        return view("Admin.status");
    }
}
