<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthentikasiController;
use App\Http\Controllers\GrupController;
use App\Http\Controllers\KlasemenController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\SkorPublikController;
use App\Http\Controllers\WasitAdminController;
use App\Http\Controllers\WasitController;
use App\Http\Controllers\BabakGugurController;
use Illuminate\Support\Facades\Route;

// ===================== PUBLIK =====================
Route::get("/", [PageController::class, "home"]);
Route::get('/skor', [SkorPublikController::class, 'index']);
Route::get('/skor/data', [SkorPublikController::class, 'json']);

Route::get("/login", [AuthentikasiController::class, "login"])->name("login");
Route::post("/login", [AuthentikasiController::class, "auth"]);

Route::get("/registrasi", [AuthentikasiController::class, "registrasi"]);
Route::post("/registrasipost", [AuthentikasiController::class, "registrasipost"]);
Route::get("/registrasi/sukses", [AuthentikasiController::class, "registrasisukses"]);

// ===================== SEMUA AKUN LOGIN (admin & wasit) =====================
// GET dan POST, karena tombol Keluar di dashboard wasit memakai form POST
Route::middleware('auth')->match(['get', 'post'], '/logout', [AuthentikasiController::class, 'logout']);

// ===================== ADMIN =====================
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

    // Grup & jadwal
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

    // Penugasan wasit
    Route::get('/penugasan', [WasitAdminController::class, 'penugasan']);
    Route::post('/penugasan/otomatis', [WasitAdminController::class, 'otomatis']);
    Route::delete('/penugasan/kosongkan', [WasitAdminController::class, 'kosongkan']);
    Route::patch('/penugasan/{pertandingan}', [WasitAdminController::class, 'simpan']);

    Route::get('/klasemen', [KlasemenController::class, 'index']);

    Route::post('/grup/reset-skor', [GrupController::class, 'resetSkor']);
    Route::delete('/grup/reset-paksa', [GrupController::class, 'resetPaksa']);

    Route::get('/babak-gugur', [BabakGugurController::class, 'index']);
    Route::post('/babak-gugur/generate', [BabakGugurController::class, 'generate']);
    Route::delete('/babak-gugur', [BabakGugurController::class, 'hapus']);
});

// ===================== WASIT =====================
Route::middleware(['auth', 'peran:wasit'])->prefix('wasit')->group(function () {
    Route::get('/', [WasitController::class, 'index']);                                        // daftar tugas
    Route::get('/pertandingan/{pertandingan}', [WasitController::class, 'ruang']);             // papan skor
    Route::post('/pertandingan/{pertandingan}/mulai', [WasitController::class, 'mulai']);
    Route::post('/pertandingan/{pertandingan}/skor', [WasitController::class, 'skor']);
    Route::post('/pertandingan/{pertandingan}/tiebreak', [WasitController::class, 'tiebreak']);     // dipanggil via fetch
    Route::post('/pertandingan/{pertandingan}/selesai', [WasitController::class, 'selesai']);
    Route::post('/pertandingan/{pertandingan}/batal', [WasitController::class, 'batalMulai']);
});

// ===================== HALAMAN TIDAK DITEMUKAN (taruh paling bawah) =====================
Route::fallback(function () {
    return response()->view('Errors.404', [], 404);
});
