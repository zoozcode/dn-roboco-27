<?php

namespace App\Http\Middleware;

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
            // Wasit yang salah masuk ke halaman admin diarahkan ke dashboard-nya, dan sebaliknya
            return redirect($role === 'wasit' ? '/wasit' : '/dashboard');
        }

        // Wasit yang dinonaktifkan tidak boleh masuk
        if ($role === 'wasit' && ! optional($user->wasit)->aktif) {
            auth()->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect('/login')->withErrors(['email' => 'Akun wasit ini tidak aktif. Hubungi admin.']);
        }

        return $next($request);
    }
}
