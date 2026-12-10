<?php

use Illuminate\Support\Facades\Route;


use App\Http\Controllers\AuthentikasiController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\PageController;

// Route::middleware("guest")->group(function () {

    Route::get("/login", [AuthentikasiController::class, "login"])->name("login");
    Route::post("/login", [AuthentikasiController::class, "auth"]);
// });


Route::middleware("auth")->group(function () {

    Route::get("/dashboard", [AdminController::class, "dashboard"]);
    Route::get("/pendaftar", [AdminController::class, "pendaftar"]);
    Route::get("/sponsor", [AdminController::class, "sponsor"]);
    Route::post("/sponsor", [AdminController::class, "sponsorpost"]);
    Route::delete('/sponsor/{sponsor}', [AdminController::class, 'sponsorhapus']);

    Route::get("/peserta", [AdminController::class, "peserta"]);
    Route::get("/status", [AdminController::class, "status"]);
    Route::patch("/status/{registrasi}", [AdminController::class, "statusUpdate"]);
    Route::delete('/status/{registrasi}', [AdminController::class, 'statusHapus']);


    Route::get("/logout", [AuthentikasiController::class, "logout"]);
});

Route::get("/registrasi", [AuthentikasiController::class, "registrasi"]);
Route::post("/registrasipost", [AuthentikasiController::class, "registrasipost"]);
Route::get("/registrasi/sukses", [AuthentikasiController::class, "registrasisukses"]);


Route::get("/", [PageController::class, "home"]);

Route::fallback(function () {
    return response()->view('Errors.404', [], 404);
});

Route::get('/pendaftar/export', [AdminController::class, 'exportPendaftar']);
Route::get('/peserta/export', [AdminController::class, 'exportPeserta']);
