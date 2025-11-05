<?php

namespace App\Http\Controllers;

use App\Models\Guru;
use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;


class GuruController extends Controller
{
    public function index(Request $request)
    {
        return inertia('Admin/DataMaster/guru/index', [
            'gurus' => Guru::when($request->search, function ($query) use ($request) {
                $query->where('nama_guru', 'like', '%' . $request->search . '%')
                    ->orWhere('kode_nama', 'like', '%' . $request->search . '%');
            })->paginate(10)->withQueryString(),
            'searchterm' => $request->search,
        ]);
    }

    public function create()
    {
        return inertia('Admin/DataMaster/guru/AddGuru');
    }

    public function store(Request $request)
    {
        $validation = $request->validate([
            'nama_guru' => 'required|string|max:255',
            'nik' => 'required|string|max:20|unique:guru,nik', // ✅ tambahkan validasi nik
            'kode_nama' => 'required|string|max:50',
            'no_telp' => ['required', 'string', 'min:10', 'max:16'],
            'nama_gambar' => 'nullable|string',
            'path_gambar' => 'nullable|file|mimes:jpg,jpeg,png|max:800'
        ], [
            'nama_guru.required' => 'Nama guru wajib diisi.',
            'nama_guru.string' => 'Nama guru harus berupa teks.',

            'nik.required' => 'NIK wajib diisi.',
            'nik.string' => 'NIK harus berupa teks.',
            'nik.unique' => 'NIK sudah digunakan.',

            'kode_nama.required' => 'Kode nama wajib diisi.',
            'kode_nama.string' => 'Kode nama harus berupa teks.',
            'kode_nama.max' => 'Kode nama tidak boleh lebih dari :max karakter.',

            'no_telp.min' => 'Nomor telepon terlalu pendek (minimal :min karakter).',
            'no_telp.max' => 'Nomor telepon terlalu panjang (maksimal :max karakter).',

            'nama_gambar.required' => 'Gambar wajib diisi.',
            'nama_gambar.string' => 'Nama gambar harus berupa teks.',

            'path_gambar.required' => 'Wajib input gambar',
            'path_gambar.mimes' => 'Gambar yang diunggah harus tipe jpg, jpeg, atau png.',
            'path_gambar.max' => 'Ukuran file gambar tidak boleh lebih dari :max KB.',
        ]);

        if ($request->hasFile('path_gambar')) {
            $validation['path_gambar'] = Storage::disk('public')->put('gambars', $request->path_gambar);
        }

        // generate password random 8 karakter
        $passwordRaw = Str::random(8);
        $password = Hash::make($passwordRaw);

        $user = User::create([
            'username' => $validation['nik'], // username = nik
            'password' => $password,
            'role' => 'guru',
        ]);

        Guru::create([
            'nama_guru' => $validation['nama_guru'],
            'nik' => $validation['nik'],
            'kode_nama' => $validation['kode_nama'],
            'no_telp' => $validation['no_telp'] ?? null,
            'nama_gambar' => $validation['nama_gambar'] ?? null,
            'path_gambar' => $validation['path_gambar'] ?? null,
            'id_user' => $user->id_user,
        ]);

        return redirect()->route('admin.guru.index')
            ->with('message', "Berhasil tambah guru baru! Password bisa diganti oleh guru")
            ->with('status', 'success');
    }

    public function edit(Guru $guru)
    {
        return inertia('Admin/DataMaster/guru/EditGuru', [
            'guru' => $guru
        ]);
    }

    public function update(Request $request, Guru $guru)
    {
        $validation = $request->validate([
            'nama_guru' => 'required|string|max:255',
            'nik' => 'required|string|max:20|unique:guru,nik,' . $guru->id_guru . ',id_guru',
            'kode_nama' => 'required|string|max:50',
            'no_telp' => ['required', 'string', 'min:10', 'max:16'],
            'isKPL' => 'required|boolean',
            'nama_gambar' => 'required|string',
            'path_gambar' => 'nullable|file|mimes:jpg,jpeg,png|max:800'
        ], [
            'nama_guru.required' => 'Nama guru wajib diisi.',
            'nama_guru.string' => 'Nama guru harus berupa teks.',

            'nik.required' => 'NIK wajib diisi.',
            'nik.string' => 'NIK harus berupa teks.',
            'nik.unique' => 'NIK sudah digunakan.',

            'kode_nama.required' => 'Kode nama wajib diisi.',
            'kode_nama.string' => 'Kode nama harus berupa teks.',
            'kode_nama.max' => 'Kode nama tidak boleh lebih dari :max karakter.',

            'no_telp.min' => 'Nomor telepon terlalu pendek (minimal :min karakter).',
            'no_telp.max' => 'Nomor telepon terlalu panjang (maksimal :max karakter).',

            'nama_gambar.required' => 'Gambar wajib diisi.',
            'nama_gambar.string' => 'Nama gambar harus berupa teks.',

            'path_gambar.mimes' => 'Gambar yang diunggah harus tipe jpg, jpeg, atau png.',
            'path_gambar.max' => 'Ukuran file gambar tidak boleh lebih dari :max KB.',
        ]);

        if ($request->hasFile('path_gambar')) {
            if ($guru->path_gambar) {
                Storage::disk('public')->delete($guru->path_gambar);
            }
            $validation['path_gambar'] = $request->file('path_gambar')->store('gambars', 'public');
        } else {
            $validation['path_gambar'] = $guru->path_gambar;
        }

        // Pastikan hanya satu guru yang isKPL
        if ($validation['isKPL']) {
            Guru::where('isKPL', true)->where('id_guru', '!=', $guru->id_guru)->update(['isKPL' => false]);
        }

        // Cek apakah NIK berubah → update username juga
        if ($guru->nik !== $validation['nik']) {
            $guru->user->update([
                'username' => $validation['nik'],
            ]);
        }

        // Update data guru
        $guru->update($validation);

        return redirect()->route('admin.guru.index')
            ->with('message', 'Data guru berhasil diperbarui!')
            ->with('status', 'success');
    }

    public function destroy(Guru $guru)
    {
        try {
            if ($guru->path_gambar) {
                Storage::disk('public')->delete($guru->path_gambar);
            }

            $guru->user?->delete();
            $guru->delete();

            return back()
                ->with('message', 'Data guru dan akun berhasil dihapus!')
                ->with('status', 'success');
        } catch (\Throwable $e) {
            return back()
                ->with('message', 'Gagal menghapus guru: ' . $e->getMessage())
                ->with('status', 'error');
        }
    }
}
