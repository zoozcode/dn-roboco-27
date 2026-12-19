<?php

namespace App\Http\Middleware;

use App\Models\Wasit;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Pemakaian di route:  ->middleware(['auth', 'peran:admin'])  atau  'peran:wasit'
 */
class Peran
{
    public function handle(Request $request, Closure $next, string ...$peran): Response
    {
        $user = $request->user();

        if (! $user) {
            return redirect('/login');
        }

        // Akun lama yang role-nya kosong dianggap admin; huruf besar/kecil tidak dibedakan
        $role = strtolower(trim((string) ($user->role ?? ''))) ?: 'admin';

        if (! in_array($role, $peran, true)) {
            return redirect($role === 'wasit' ? '/wasit' : '/dashboard');
        }

        // Wasit yang dinonaktifkan tidak boleh masuk.
        // Dicek langsung ke tabel wasits, jadi tidak bergantung pada relasi wasit() di model User.
        if ($role === 'wasit' && ! Wasit::where('user_id', $user->id)->where('aktif', true)->exists()) {
            auth()->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect('/login')->withErrors(['email' => 'Akun wasit ini tidak aktif. Hubungi admin.']);
        }

        return $next($request);
    }
}
