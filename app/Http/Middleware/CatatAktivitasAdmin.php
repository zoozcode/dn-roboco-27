<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Mencatat setiap aksi admin yang mengubah data (POST/PUT/PATCH/DELETE): siapa, kapan, apa, terhadap apa, berhasil atau tidak.
 * Gagal mencatat TIDAK pernah boleh menggagalkan aksi admin.
 */
class CatatAktivitasAdmin
{
    /** 'Controller@metode' => [label, berbahaya?] */
    public const LABEL = [
        'AdminController@pendaftartambah'     => ['Tambah pendaftar', false],
        'AdminController@pendaftarupdate'     => ['Ubah data pendaftar', false],
        'AdminController@pendaftarhapus'      => ['Hapus pendaftar', true],
        'AdminController@sponsorpost'         => ['Tambah sponsor', false],
        'AdminController@sponsorhapus'        => ['Hapus sponsor', true],
        'AdminController@statusUpdate'        => ['Ubah status pendaftaran', false],
        'AdminController@statusHapus'         => ['Hapus data status', true],
        'GrupController@siapkan'              => ['Siapkan grup', false],
        'GrupController@undi'                 => ['Undi grup', false],
        'GrupController@tambahTim'            => ['Tambah tim ke grup', false],
        'GrupController@hapusTim'             => ['Keluarkan tim dari grup', true],
        'GrupController@jadwal'               => ['Buat jadwal grup', false],
        'GrupController@hapusJadwal'          => ['Hapus jadwal grup', true],
        'GrupController@reset'                => ['Reset grup', true],
        'GrupController@resetSkor'            => ['Reset skor', true],
        'GrupController@resetPaksa'           => ['Reset total (paksa)', true],
        'KlasemenController@undi'             => ['Undi peringkat klasemen', false],
        'KlasemenController@batalUndi'        => ['Batalkan undian klasemen', true],
        'KlasemenController@buatPenentu'      => ['Buat laga penentu', false],
        'BabakGugurController@generate'       => ['Buat babak gugur', false],
        'BabakGugurController@hapus'          => ['Hapus babak gugur', true],
        'WasitAdminController@store'          => ['Tambah akun wasit', false],
        'WasitAdminController@update'         => ['Ubah akun wasit', false],
        'WasitAdminController@destroy'        => ['Hapus akun wasit', true],
        'WasitAdminController@otomatis'       => ['Penugasan wasit otomatis', false],
        'WasitAdminController@kosongkan'      => ['Kosongkan penugasan wasit', true],
        'WasitAdminController@simpan'         => ['Atur wasit pertandingan', false],
        'ArenaController@simpan'              => ['Simpan nomor arena', false],
        'ArenaController@bagi'                => ['Bagi arena otomatis', false],
        'ArenaController@kosongkan'           => ['Kosongkan nomor arena', true],
        'ArenaController@panggil'             => ['Panggil tim', false],
        'ArenaController@batalPanggil'        => ['Batalkan panggilan', false],
        'KoreksiController@update'            => ['Koreksi skor', true],
        'BackupController@buat'               => ['Buat backup', false],
        'BackupController@hapus'              => ['Hapus backup', true],
    ];

    private const RAHASIA = ['password', 'password_confirmation', 'current_password', '_token', '_method', 'token'];

    public function handle(Request $request, Closure $next)
    {
        $response = $next($request);

        try {
            if (! in_array($request->method(), ['GET', 'HEAD', 'OPTIONS'], true) && auth()->check() && Schema::hasTable('log_aktivitas')) {
                $this->catat($request, $response);
            }
        } catch (\Throwable $e) {
            report($e);
        }

        return $response;
    }

    private function catat(Request $request, $response): void
    {
        $route = $request->route();
        $kunci = $route && $route->getActionMethod() && $route->getControllerClass()
            ? class_basename($route->getControllerClass()) . '@' . $route->getActionMethod()
            : null;
        [$aksi, $bahaya] = self::LABEL[$kunci] ?? [$request->method() . ' /' . ltrim($request->path(), '/'), false];

        $gagal = $response->getStatusCode() >= 400
            || ($request->hasSession() && ($request->session()->has('error') || $request->session()->has('errors')));

        $u = auth()->user();

        DB::table('log_aktivitas')->insert([
            'user_id'    => $u->id,
            'nama'       => mb_substr((string) ($u->name ?? $u->nama ?? $u->email ?? 'admin'), 0, 100),
            'aksi'       => mb_substr($aksi, 0, 80),
            'berbahaya'  => $bahaya,
            'sasaran'    => $this->sasaran($route),
            'metode'     => $request->method(),
            'jalur'      => mb_substr('/' . ltrim($request->path(), '/'), 0, 190),
            'data'       => $this->data($request),
            'hasil'      => $gagal ? 'gagal' : 'ok',
            'ip'         => $request->ip(),
            'created_at' => now(),
        ]);
    }

    /** Ringkas parameter rute yang berupa model: "Registrasi #12 · Garuda". */
    private function sasaran($route): ?string
    {
        $bagian = [];
        foreach ($route?->parameters() ?? [] as $p) {
            if ($p instanceof Model) {
                $nama = $p->nama_tim ?? $p->nama ?? $p->name ?? null;
                $bagian[] = class_basename($p) . ' #' . $p->getKey() . ($nama ? ' · ' . $nama : '');
            } elseif (is_scalar($p)) {
                $bagian[] = (string) $p;
            }
        }

        return $bagian ? mb_substr(implode(' ; ', $bagian), 0, 190) : null;
    }

    /** Isian formulir tanpa rahasia dan berkas, nilai panjang dipotong. */
    private function data(Request $request): ?string
    {
        $isi = [];
        foreach ($request->except(self::RAHASIA) as $k => $v) {
            if ($request->hasFile($k) || $v instanceof \Illuminate\Http\UploadedFile) {
                $isi[$k] = '[berkas]';
            } elseif (is_array($v)) {
                $isi[$k] = mb_substr(json_encode($v, JSON_UNESCAPED_UNICODE), 0, 160);
            } elseif (is_scalar($v) || $v === null) {
                $isi[$k] = mb_substr((string) $v, 0, 160);
            }
        }

        return $isi ? mb_substr(json_encode($isi, JSON_UNESCAPED_UNICODE), 0, 1500) : null;
    }
}
