<?php

namespace App\Http\Controllers;

use auth;
use Illuminate\Http\Request;
use App\Models\Registrasi;

class AdminController extends Controller
{
    function dashboard(){
        $pengguna = auth()->user();
        return view("admin.dashboard", ["pengguna"=>$pengguna]);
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

    function sponsor(){
        return view("Admin.sponsor");
    }
}
