<?php

namespace App\Http\Middleware;

use Illuminate\Http\Request;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    /**
     * The root template that's loaded on the first page visit.
     *
     * @see https://inertiajs.com/server-side-setup#root-template
     *
     * @var string
     */
    protected $rootView = 'app';

    /**
     * Determines the current asset version.
     *
     * @see https://inertiajs.com/asset-versioning
     */
    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    /**
     * Define the props that are shared by default.
     *
     * @see https://inertiajs.com/shared-data
     *
     * @return array<string, mixed>
     */
    public function share(Request $request)
    {
        $user = $request->user();

        // Menambah data foto berdasarkan role user
        $userData = $user ? $user->only('id_user','username','role') : null;
        if ($user) {
            if ($user->role === 'siswa' && $user->siswa) {
                // Pastikan siswa ada sebelum mengakses path_gambar
                $userData['foto'] = $user->siswa->path_gambar;
                $userData['username'] = $user->siswa->nama_siswa;
            } elseif ($user->role === 'guru' && $user->guru) {
                // Pastikan guru ada sebelum mengakses path_gambar
                $userData['foto'] = $user->guru->path_gambar;
                $userData['username'] = $user->guru->nama_guru;
            } elseif ($user->role === 'guru' && $user->guru) {
                $userData['username'] = $user->username;
            }
        }

        return array_merge(parent::share($request), [
            // Synchronously...
            'appName' => config('app.name'),
            // Lazily...
            'auth.user' => fn() => $userData,
            'flash' => [
                'message' => fn() => $request->session()->get('message'),
                'status' => $request->session()->get('status'),
            ],

        ]);
    }
}
