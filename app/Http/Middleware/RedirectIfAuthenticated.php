<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RedirectIfAuthenticated
{
    public function handle(Request $request, Closure $next, string ...$guards): Response
    {
        if (Auth::check()) {
            $role = Auth::user()->role;
            
            return match($role) {
                'admin' => redirect('/admin/dashboard'),
                'guru' => redirect('/guru/siswaktif'),
                'siswa' => redirect('/siswa/dashboard'),
            };
        }

        return $next($request);
    }
}