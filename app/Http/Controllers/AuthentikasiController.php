<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Registrasi;
// use Illuminate\Support\Facades\Storage;

class AuthentikasiController extends Controller
{
    function login()
    {
        return view("Authentikasi.login");
    }

    function auth(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);


        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            return redirect()->intended('dashboard');
        }

        return back()->withErrors([
            'email' => 'email & password invalid',
        ])->onlyInput('email');
    }

    function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/login');
    }

    function registrasi()
    {
        return view("Authentikasi.registrasi");
    }

    // function registrasipost(Request $request)
    // {
    //     // Validasi data
    //     $validated = $request->validate([
    //         'nama_tim' => 'required|string|max:255|unique:registrasis,nama_tim',
    //         'kategori' => 'required|in:Robot Sumo,Robot Soccer',

    //         // anggota 1
    //         'anggota1' => 'required|string|max:255',
    //         'identitas1' => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048',
    //         'foto1' => 'required|image|mimes:jpg,jpeg,png|max:2048',

    //         // aanggota 2
    //         'anggota2' => 'required|string|max:255',
    //         'identitas2' => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048',
    //         'foto2' => 'required|image|mimes:jpg,jpeg,png|max:2048',

    //         'bukti_pembayaran' => 'required|image|mimes:jpg,jpeg,png|max:2048',
    //     ], [
    //         'nama_tim.unique' => 'Nama tim sudah digunakan.',
    //     ]);

    //     // Upload file anggota 1
    //     $identitas1 = $request->file('identitas1')
    //         ->store('identitas', 'public');

    //     $foto1 = $request->file('foto1')
    //         ->store('foto', 'public');

    //     // Upload file anggota 2
    //     $identitas2 = $request->file('identitas2')
    //         ->store('identitas', 'public');

    //     $foto2 = $request->file('foto2')
    //         ->store('foto', 'public');

    //     $bukti_pembayaran = $request->file('bukti_pembayaran')
    //         ->store('bukti_pembayaran', 'public');

    //     // Simpan ke database
    //     Registrasi::create([
    //         'nama_tim' => $validated['nama_tim'],
    //         'kategori' => $validated['kategori'],

    //         'anggota1' => $validated['anggota1'],
    //         'identitas1' => $identitas1,
    //         'foto1' => $foto1,

    //         'anggota2' => $validated['anggota2'],
    //         'identitas2' => $identitas2,
    //         'foto2' => $foto2,

    //         'bukti_pembayaran' => $bukti_pembayaran,

    //     ]);

    //     return redirect("/")->with('success', 'Registrasi tim berhasil!');
    // }

    function registrasipost(Request $request)
{
    // Validasi data
    $validated = $request->validate([
        'nama_tim' => 'required|string|max:255|unique:registrasis,nama_tim',
        'kategori' => 'required|in:Robot Sumo,Robot Soccer',
        'email_tim'=> 'required|string|max:255|unique:registrasis,email_tim',
        'no_telpon'=> 'required|string|min:12|max:20|unique:registrasis,no_telpon',

        // anggota 1
        'anggota1' => 'required|string|max:255|unique:registrasis,anggota1',
        'identitas1' => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048',
        'foto1' => 'required|image|mimes:jpg,jpeg,png|max:2048',

        // anggota 2
        'anggota2' => 'required|string|max:255|unique:registrasis,anggota2',
        'identitas2' => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048',
        'foto2' => 'required|image|mimes:jpg,jpeg,png|max:2048',

        // anggota 3, hanya diperiksa jika Robot Soccer
        'anggota3' => 'exclude_unless:kategori,Robot Soccer|required|string|max:255|unique:registrasis,anggota3',
        'identitas3' => 'exclude_unless:kategori,Robot Soccer|required|file|mimes:jpg,jpeg,png,pdf|max:2048',
        'foto3' => 'exclude_unless:kategori,Robot Soccer|required|image|mimes:jpg,jpeg,png|max:2048',

        'bukti_pembayaran' => 'required|image|mimes:jpg,jpeg,png|max:2048',
    ], [
        'nama_tim.unique' => 'Nama tim sudah digunakan.',
    ]);

    // Upload file anggota 1
    $identitas1 = $request->file('identitas1')->store('identitas', 'public');
    $foto1 = $request->file('foto1')->store('foto', 'public');

    // Upload file anggota 2
    $identitas2 = $request->file('identitas2')->store('identitas', 'public');
    $foto2 = $request->file('foto2')->store('foto', 'public');

    // Upload file anggota 3 (Robot Sumo: dibiarkan kosong)
    $identitas3 = null;
    $foto3 = null;

    if ($validated['kategori'] === 'Robot Soccer') {
        $identitas3 = $request->file('identitas3')->store('identitas', 'public');
        $foto3 = $request->file('foto3')->store('foto', 'public');
    }

    $bukti_pembayaran = $request->file('bukti_pembayaran')->store('bukti_pembayaran', 'public');

    // Simpan ke database
    Registrasi::create([
        'nama_tim' => $validated['nama_tim'],
        'kategori' => $validated['kategori'],
        'email_tim' => $validated['email_tim'],
        'no_telpon' => $validated['no_telpon'],

        'anggota1' => $validated['anggota1'],
        'identitas1' => $identitas1,
        'foto1' => $foto1,

        'anggota2' => $validated['anggota2'],
        'identitas2' => $identitas2,
        'foto2' => $foto2,

        'anggota3' => $validated['anggota3'] ?? null,
        'identitas3' => $identitas3,
        'foto3' => $foto3,

        'bukti_pembayaran' => $bukti_pembayaran,
    ]);

    return redirect('/')->with('success', 'Registrasi tim berhasil!');
}
}
