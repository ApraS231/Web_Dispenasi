<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @param  string  ...$roles  // Menerima satu atau lebih peran
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        // Periksa apakah pengguna sudah login
        if (!Auth::check()) {
            return redirect('login');
        }

        // Periksa apakah peran pengguna ada di dalam daftar $roles
        foreach ($roles as $role) {
            if (Auth::user()->role == $role) {
                // Jika sesuai, lanjutkan request
                return $next($request);
            }
        }

        // Jika tidak ada peran yang sesuai, kembalikan ke halaman dashboard
        // atau halaman lain dengan pesan error
        return redirect('/dashboard')->with('error', 'Anda tidak memiliki hak akses untuk halaman ini.');
    }
}
