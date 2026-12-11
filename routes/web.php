<?php

use Illuminate\Support\Facades\Route;


use App\Http\Controllers\AuthentikasiController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\GrupController;
use App\Http\Controllers\WasitAdminController;
use App\Http\Controllers\WasitController;

// Route::middleware("guest")->group(function () {

Route::get("/login", [AuthentikasiController::class, "login"])->name("login");
Route::post("/login", [AuthentikasiController::class, "auth"]);
// });


Route::middleware("auth")->group(function () {
 Route::get("/logout", [AuthentikasiController::class, "logout"]);

});

Route::get("/registrasi", [AuthentikasiController::class, "registrasi"]);
Route::post("/registrasipost", [AuthentikasiController::class, "registrasipost"]);
Route::get("/registrasi/sukses", [AuthentikasiController::class, "registrasisukses"]);


Route::get("/", [PageController::class, "home"]);

Route::fallback(function () {
    return response()->view('Errors.404', [], 404);
});




Route::middleware(['auth', 'peran:admin'])->group(function () {

    Route::get("/dashboard", [AdminController::class, "dashboard"]);
    Route::get("/pendaftar", [AdminController::class, "pendaftar"]);
    Route::post("/pendaftar/tambah", [AdminController::class, "pendaftartambah"]);
    Route::put('/pendaftar/{registrasi}', [AdminController::class, 'pendaftarupdate']);
    Route::delete('/pendaftar/{registrasi}', [AdminController::class, 'pendaftarhapus']);

    Route::get("/sponsor", [AdminController::class, "sponsor"]);
    Route::post("/sponsor", [AdminController::class, "sponsorpost"]);
    Route::delete('/sponsor/{sponsor}', [AdminController::class, 'sponsorhapus']);

    Route::get("/peserta", [AdminController::class, "peserta"]);
    Route::get("/status", [AdminController::class, "status"]);
    Route::patch("/status/{registrasi}", [AdminController::class, "statusUpdate"]);
    Route::delete('/status/{registrasi}', [AdminController::class, 'statusHapus']);


    Route::get('/pendaftar/export', [AdminController::class, 'exportPendaftar']);
    Route::get('/peserta/export', [AdminController::class, 'exportPeserta']);


    Route::get('/grup', [GrupController::class, 'index']);
    Route::post('/grup/siapkan', [GrupController::class, 'siapkan']);
    Route::post('/grup/undi', [GrupController::class, 'undi']);
    Route::post('/grup/tambah-tim', [GrupController::class, 'tambahTim']);
    Route::delete('/grup/jadwal', [GrupController::class, 'hapusJadwal']);
    Route::post('/grup/jadwal', [GrupController::class, 'jadwal']);
    Route::delete('/grup/reset', [GrupController::class, 'reset']);
    Route::delete('/grup/{grup}/tim/{registrasi}', [GrupController::class, 'hapusTim']);


    // Akun wasit
    Route::get('/akun-wasit', [WasitAdminController::class, 'index']);
    Route::post('/akun-wasit', [WasitAdminController::class, 'store']);
    Route::put('/akun-wasit/{wasit}', [WasitAdminController::class, 'update']);
    Route::delete('/akun-wasit/{wasit}', [WasitAdminController::class, 'destroy']);

    // Penugasan
    Route::get('/penugasan', [WasitAdminController::class, 'penugasan']);
    Route::post('/penugasan/otomatis', [WasitAdminController::class, 'otomatis']);
    Route::delete('/penugasan/kosongkan', [WasitAdminController::class, 'kosongkan']);
    Route::patch('/penugasan/{pertandingan}', [WasitAdminController::class, 'simpan']);
});

// 2) Dashboard wasit
Route::middleware(['auth', 'peran:wasit'])->group(function () {
    Route::get('/wasit', [WasitController::class, 'index']);
});
