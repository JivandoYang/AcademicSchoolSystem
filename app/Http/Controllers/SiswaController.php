<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Kelas;
use App\Models\Siswa;
use App\Models\Orangtua;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;


class SiswaController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->filter_status === null
            ? true
            : ($request->filter_status === 'new' ? true : false);

        return inertia('Admin/DataMaster/siswa/index', [
            'siswas' => Siswa::with([
                'kelas:id_kelas,nama_kelas,id_tahun_ajaran',
                'kelas.tahunajaran:id_tahun_ajaran,status',
                'prestasi',
                'orangtua:id_ortu,nama_ayah,nama_ibu',
            ])
                ->when($request->search, function ($query) use ($request) {
                    $query->where('nama_siswa', 'like', '%' . $request->search . '%')
                        ->orWhereHas('kelas', function ($q) use ($request) {
                            $q->where('nama_kelas', 'like', '%' . $request->search . '%');
                        });
                })
                ->whereHas('kelas.tahunajaran', fn($q) => $q->where('status', $status))
                ->orderBy('id_kelas')
                ->paginate(10)
                ->withQueryString(),
            'searchterm' => $request->search,
            'filterStatus' => $request->filter_status,
        ]);
    }


    public function create()
    {
        return inertia('Admin/DataMaster/siswa/AddSiswa', [
            'orangtuas' => OrangTua::select('id_ortu', 'nama_ayah', 'nama_ibu')->get(),
            'kelass' => Kelas::select('kelas.id_kelas', 'kelas.nama_kelas')
                ->join('tahun_ajaran', 'kelas.id_tahun_ajaran', '=', 'tahun_ajaran.id_tahun_ajaran')
                ->where('tahun_ajaran.status', true)
                ->get()
        ]);
    }

    public function store(Request $request)
    {
        $validation = $request->validate([
            'nis' => ['required', 'regex:/^\d{2,6}$/', 'unique:siswa,nis'],
            'id_kelas' => 'required|exists:kelas,id_kelas',
            'id_ortu' => 'required|exists:orang_tua,id_ortu',
            'nisn' => ['required', 'regex:/^[0-9]{9,14}$/'],
            'nama_siswa' => 'required|string',
            'jenis_kelamin' => 'required|in:Laki,Perempuan',
            'agama' => 'required|string',
            'no_telp' => ['required', 'string', 'min:10', 'max:16'],
            'nama_gambar' => 'nullable|string',
            'path_gambar' => 'nullable|file|mimes:jpg,jpeg,png|max:800'
        ], [
            'nis.required' => 'NIS wajib diisi.',
            'nis.regex' => 'NIS harus berupa angka 2 hingga 6 digit.',
            'nis.unique' => 'NIS ini sudah terdaftar.',

            'id_kelas.required' => 'ID Kelas wajib diisi.',
            'id_kelas.exists' => 'ID Kelas tidak valid.',

            'id_ortu.required' => 'ID Orang Tua wajib diisi.',
            'id_ortu.exists' => 'ID Orang Tua tidak valid.',

            'nisn.required' => 'NISN wajib diisi.',
            'nisn.regex' => 'NISN harus berupa angka 9 hingga 14 digit.',

            'nama_siswa.required' => 'Nama siswa wajib diisi.',
            'nama_siswa.string' => 'Nama siswa harus berupa teks.',

            'jenis_kelamin.required' => 'Jenis kelamin wajib diisi.',
            'jenis_kelamin.in' => 'Jenis kelamin hanya boleh Laki atau Perempuan.',

            'agama.required' => 'Agama wajib diisi.',
            'agama.string' => 'Agama harus berupa teks.',

            'no_telp.min' => 'Nomor telepon terlalu pendek (minimal :min karakter).',
            'no_telp.max' => 'Nomor telepon terlalu panjang (maksimal :max karakter).',

            'nama_gambar.required' => 'gambar wajib diisi.',
            'nama_gambar.string' => 'Nama gambar harus berupa teks.',

            'path_gambar.required' => 'Wajib input gambar',
            'path_gambar.mimes' => 'Gambar yang diunggah harus tipe jpg, jpeg, atau png.',
            'path_gambar.max' => 'Ukuran file gambar tidak boleh lebih dari :max KB.',
        ]);

        if ($request->hasFile('path_gambar')) {
            $validation['path_gambar'] = Storage::disk('public')->put('gambars', $request->path_gambar);
        }

        $passwordRaw = Str::random(8);
        $password = Hash::make($passwordRaw);

        $user = User::create([
            'username' => $validation['nis'],
            'password' => $password,
            'role' => 'siswa',
        ]);

        Siswa::create([
            'nis' => $validation['nis'],
            'id_kelas' => $validation['id_kelas'],
            'id_ortu' => $validation['id_ortu'],
            'id_user' => $user->id_user,
            'nisn' => $validation['nisn'],
            'nama_siswa' => $validation['nama_siswa'],
            'jenis_kelamin' => $validation['jenis_kelamin'],
            'agama' => $validation['agama'],
            'no_telp' => $validation['no_telp'],
            'nama_gambar' => $validation['nama_gambar'] ?? null,
            'path_gambar' => $validation['path_gambar'] ?? null,
        ]);

        return redirect()->route('admin.siswa.index')
            ->with('message', "Berhasil tambah siswa baru! Password bisa diganti oleh siswa")
            ->with('status', 'success');
    }

    public function edit(Siswa $siswa)
    {
        return inertia('Admin/DataMaster/siswa/EditSiswa', [
            'siswa' => $siswa,
            'orangtuas' => OrangTua::select('id_ortu', 'nama_ayah', 'nama_ibu')->get(),
            'kelass' => Kelas::select('kelas.id_kelas', 'kelas.nama_kelas')
                ->join('tahun_ajaran', 'kelas.id_tahun_ajaran', '=', 'tahun_ajaran.id_tahun_ajaran')
                ->where('tahun_ajaran.status', true)
                ->get()
        ]);
    }

    public function update(Request $request, Siswa $siswa)
    {
        $validation = $request->validate([
            'nis' => ['required', 'regex:/^\d{2,6}$/', 'unique:siswa,nis,' . $siswa->nis . ',nis'],
            'id_kelas' => 'required|exists:kelas,id_kelas',
            'id_ortu' => 'required|exists:orang_tua,id_ortu',
            'nisn' => ['required', 'regex:/^[0-9]{9,14}$/'],
            'nama_siswa' => 'required|string',
            'jenis_kelamin' => 'required|in:Laki,Perempuan',
            'agama' => 'required|string',
            'no_telp' => ['required', 'string', 'min:10', 'max:16'],
            'nama_gambar' => 'nullable|string',
            'path_gambar' => 'nullable|file|mimes:jpg,jpeg,png|max:800'
        ], [
            'nis.required' => 'NIS wajib diisi.',
            'nis.regex' => 'NIS harus berupa angka 2 hingga 6 digit.',
            'nis.unique' => 'NIS ini sudah terdaftar.',

            'id_kelas.required' => 'ID Kelas wajib diisi.',
            'id_kelas.exists' => 'ID Kelas tidak valid.',

            'id_ortu.required' => 'ID Orang Tua wajib diisi.',
            'id_ortu.exists' => 'ID Orang Tua tidak valid.',

            'nisn.required' => 'NISN wajib diisi.',
            'nisn.regex' => 'NISN harus berupa angka 9 hingga 14 digit.',

            'nama_siswa.required' => 'Nama siswa wajib diisi.',
            'nama_siswa.string' => 'Nama siswa harus berupa teks.',

            'jenis_kelamin.required' => 'Jenis kelamin wajib diisi.',
            'jenis_kelamin.in' => 'Jenis kelamin hanya boleh Laki atau Perempuan.',

            'agama.required' => 'Agama wajib diisi.',
            'agama.string' => 'Agama harus berupa teks.',

            'no_telp.min' => 'Nomor telepon terlalu pendek (minimal :min karakter).',
            'no_telp.max' => 'Nomor telepon terlalu panjang (maksimal :max karakter).',

            'nama_gambar.required' => 'gambar wajib diisi.',
            'nama_gambar.string' => 'Nama gambar harus berupa teks.',

            'path_gambar.mimes' => 'Gambar yang diunggah harus tipe jpg, jpeg, atau png.',
            'path_gambar.max' => 'Ukuran file gambar tidak boleh lebih dari :max KB.',
        ]);

        if ($request->hasFile('path_gambar')) {
            if ($siswa->path_gambar) {
                Storage::disk('public')->delete($siswa->path_gambar);
            }
            $validation['path_gambar'] = $request->file('path_gambar')->store('gambars', 'public');
        } else {
            $validation['path_gambar'] = $siswa->path_gambar;
        }

        // Update username jika NIS berubah
        if ($siswa->nis !== $validation['nis']) {
            $siswa->user->update([
                'username' => $validation['nis']
            ]);
        }

        $siswa->update($validation);

        return redirect()->route('admin.siswa.index')
            ->with('message', 'Data siswa berhasil diperbarui!')
            ->with('status', 'success');
    }

    public function destroy(Siswa $siswa)
    {
        try {
            if ($siswa->path_gambar) {
                Storage::disk('public')->delete($siswa->path_gambar);
            }

            $user = $siswa->user;
            $siswa->delete();
            if ($user) {
                $user->delete();
            }
            return redirect()->back()
                ->with('message', 'Data siswa berhasil dihapus!')
                ->with('status', 'success');
        } catch (\Illuminate\Database\QueryException $e) {
            if ($e->getCode() === '23000') {
                return redirect()->back()
                    ->with('message', 'Gagal menghapus siswa: Data sedang digunakan.')
                    ->with('status', 'error');
            }
            return redirect()->back()
                ->with('message', 'Gagal menghapus siswa: ' . $e->getMessage())
                ->with('status', 'error');
        }
    }
}
