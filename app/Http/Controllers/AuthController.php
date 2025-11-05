<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController extends Controller
{
    public function index()
    {
        if (Auth::check()) {
            $role = Auth::user()->role;

            return match ($role) {
                'admin' => redirect('/admin/dashboard'),
                'guru' => redirect('/guru/siswa'),
                'siswa' => redirect('/siswa/dashboard'),
            };
        }
        return redirect('/login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ], [
            'username.required' => 'username wajib diisi.',
            'username.string' => 'username harus berupa teks.',
            'password.required' => 'password ibu wajib diisi.',
            'password.string' => 'password harus berupa teks.',
        ]);

        $credentials = $request->only('username', 'password');
        if (Auth::attempt($credentials, $request->remember)) {
            $request->session()->regenerate();
            $role = Auth::user()->role;
            $redirect = match ($role) {
                'admin' => redirect()->intended('/admin/dashboard'),
                'guru' => redirect()->intended('/guru/siswa'),
                'siswa' => redirect()->intended('/siswa/dashboard'),
                default => redirect('/home'),
            };

            return $redirect
                ->with('message', 'Login berhasil!')
                ->with('status', 'success');
        }

        return back()->with('message', ' Username atau password salah!')
            ->with('status', 'error');
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'username' => 'required|exists:users,username',
            'password' => 'required|string|min:8|confirmed',
        ], [
            'username.required' => 'Username wajib diisi.',
            'username.exists' => 'Username tidak ditemukan dalam sistem.',
            'password.required' => 'Password wajib diisi.',
            'password.string' => 'Password harus berupa teks.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        $user = User::where('username', $request->username)->firstOrFail();

        $user->password = Hash::make($request->password);
        $user->save();

        return redirect('/login')->with([
            'message' => "Password untuk {$user->username} berhasil direset!",
            'status' => 'success',
        ]);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login')->with('message', "Berhasil logout!")
            ->with('status', 'success');;
    }
}
