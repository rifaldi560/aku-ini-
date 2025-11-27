<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        /** @var \Illuminate\Contracts\Auth\Guard $auth */
        $auth = auth();

        // Cek apakah pengguna sudah login (check()) dan role-nya adalah Admin (1)
        if ($auth->check() && $auth->user()->role == 1) {
            return $next($request);
        }

        // Jika bukan Admin, arahkan ke halaman utama atau halaman error
        return redirect('/dashboard')->with('error', 'Akses ditolak. Anda bukan Admin.');
    }
}
