<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $users = User::with(['siswa:id_user,nama_siswa', 'guru:id_user,nama_guru'])
            ->when($request->search, function ($query) use ($request) {
                $search = $request->search;

                $query->whereHas('siswa', function ($q) use ($search) {
                    $q->where('nama_siswa', 'like', "%{$search}%");
                })
                    ->orWhereHas('guru', function ($q) use ($search) {
                        $q->where('nama_guru', 'like', "%{$search}%");
                    });
            })
            ->latest('id_user')
            ->paginate(10)
            ->withQueryString();

        return inertia('Admin/DataMaster/user/index', [
            'users' => $users,
            'searchterm' => $request->search,
        ]);
    }

    public function create()
    {
        return inertia('Admin/DataMaster/user/AddUser');
    }

    public function store(Request $request)
    {
        $request->validate([
            'username' => ['required', 'string', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'role' => ['required', 'string', 'max:255'],
        ], [
            'username.required' => 'Nama pengguna wajib diisi.',
            'username.string' => 'Nama pengguna harus berupa teks.',
            'username.unique' => 'Nama pengguna ini sudah digunakan. Silakan pilih yang lain.',

            'password.required' => 'Kata sandi wajib diisi.',
            'password.string' => 'Kata sandi harus berupa teks.',
            'password.min' => 'Kata sandi minimal harus :min karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',

            'role.required' => 'Peran pengguna wajib dipilih.',
            'role.string' => 'Peran pengguna harus berupa teks.',
        ]);

        try {
            User::create([
                'username' => $request->username,
                'password' => Hash::make($request->password),
                'role' => $request->role
            ]);

            return redirect()->route('admin.user.index')
                ->with('message', 'Berhasil tambah akun user!')
                ->with('status', 'success');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('message', 'Gagal menambahkan user: ' . $e->getMessage())
                ->with('status', 'error');
        }
    }

    public function edit(User $user)
    {
        return inertia('Admin/DataMaster/user/EditUser', [
            'user' => $user
        ]);
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'username' => [
                'required',
                'string',
                'max:255',
                Rule::unique('users')->ignore($user->id_user, 'id_user')
            ],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
            'role' => ['required', 'string', 'max:255'],
        ], [
            'username.required' => 'Nama pengguna wajib diisi.',
            'username.string' => 'Nama pengguna harus berupa teks.',
            'username.unique' => 'Nama pengguna ini sudah digunakan. Silakan pilih yang lain.',

            'password.required' => 'Kata sandi wajib diisi.',
            'password.string' => 'Kata sandi harus berupa teks.',
            'password.min' => 'Kata sandi minimal harus :min karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',

            'role.required' => 'Peran pengguna wajib dipilih.',
            'role.string' => 'Peran pengguna harus berupa teks.',
        ]);

        try {
            $data = [
                'username' => $request->username,
                'role' => $request->role
            ];
            if ($request->password) {
                $data['password'] = Hash::make($request->password);
            }
            $user->update($data);
            return redirect()->route('admin.user.index')
                ->with('message', 'Data user berhasil diperbarui!')
                ->with('status', 'success');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('message', 'Gagal memperbarui user: ' . $e->getMessage())
                ->with('status', 'error');
        }
    }

    public function destroy(User $user)
    {
        try {
            $user->delete();
            return redirect()->back()
                ->with('message', 'Data user berhasil dihapus!')
                ->with('status', 'success');
        } catch (\Illuminate\Database\QueryException $e) {
            if ($e->getCode() === '23000') {
                return redirect()->back()
                    ->with('message', 'Gagal menghapus user: Data sedang digunakan.')
                    ->with('status', 'error');
            }
            return redirect()->back()
                ->with('message', 'Gagal menghapus user: ' . $e->getMessage())
                ->with('status', 'error');
        }
    }
}
