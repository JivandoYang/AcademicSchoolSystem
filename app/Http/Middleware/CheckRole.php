<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @param  mixed ...$roles
     * @return \Symfony\Component\HttpFoundation\Response
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        $user = Auth::user();

        if ($user && in_array($user->role, $roles)) {
            return $next($request);
        }

        // Redirect ke dashboard sesuai role dengan pesan flash
        return match ($user->role ?? null) {
            'admin' => redirect('/admin/dashboard')->with('message', 'Akses ditolak: kamu tidak memiliki izin.')->with('status', 'error'),
            'guru'  => redirect('/guru/siswa')->with('message', 'Akses ditolak: kamu tidak memiliki izin.')->with('status', 'error'),
            'siswa' => redirect('/siswa/dashboard')->with('message', 'Akses ditolak: kamu tidak memiliki izin.')->with('status', 'error'),
            default => redirect('/login')->with('message', 'Akses tidak valid.')->with('status', 'error'),
        };
    }
}
