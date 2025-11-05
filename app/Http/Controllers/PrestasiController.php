<?php

namespace App\Http\Controllers;

use App\Models\Prestasi;
use App\Models\Siswa;
use Illuminate\Http\Request;

class PrestasiController extends Controller
{
    public function index(Request $request)
    {
        return inertia('Admin/Akademik/prestasi/index', [
            'prestasis' => Prestasi::with('siswa')
                ->when($request->search, function ($query) use ($request) {
                    $query->where(function ($q) use ($request) {
                        $q->where('jenis', 'like', '%' . $request->search . '%')
                            ->orWhere('tingkat', 'like', '%' . $request->search . '%');
                    });
                })
                ->paginate(10)
                ->withQueryString(),
            'searchterm' => $request->search,
        ]);
    }

    public function create()
    {
        return inertia('Admin/Akademik/prestasi/AddPrestasi', [
            'siswas' => Siswa::select('nis', 'nama_siswa')->get(),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nis' => ['required', 'digits_between:2,6', 'exists:siswa,nis'],
            'jenis' => ['required', 'string', 'max:255'],
            'tingkat' => ['required', 'string', 'max:255'],
            'keterangan' => ['nullable', 'string'],
        ], [
            'nis.required' => 'NIS wajib diisi.',
            'nis.digits_between' => 'NIS harus antara :min sampai :max digit.',
            'nis.exists' => 'NIS tidak ditemukan.',

            'jenis.required' => 'Jenis wajib diisi.',
            'jenis.string' => 'Jenis harus berupa teks.',

            'tingkat.required' => 'Tingkat wajib diisi.',
            'tingkat.string' => 'Tingkat harus berupa teks.',

            'keterangan.string' => 'Keterangan harus berupa teks.',
        ]);
        
        Prestasi::create($request->only(['nis', 'jenis', 'tingkat', 'keterangan']));
        return redirect()->route('admin.prestasi.index')
            ->with('message', 'Berhasil tambah prestasi!')
            ->with('status', 'success');
    }

    public function edit(Prestasi $prestasi)
    {
        return inertia('Admin/Akademik/prestasi/EditPrestasi', [
            'prestasi' => $prestasi,
            'siswas' => Siswa::select('nis', 'nama_siswa')->get(),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Prestasi $prestasi)
    {
        $request->validate([
            'nis' => ['required', 'digits_between:2,6', 'exists:siswa,nis'],
            'jenis' => ['required', 'string', 'max:255'],
            'tingkat' => ['required', 'string', 'max:255'],
            'keterangan' => ['nullable', 'string'],
        ], [
            'nis.required' => 'NIS wajib diisi.',
            'nis.digits_between' => 'NIS harus antara :min sampai :max digit.',
            'nis.exists' => 'NIS tidak ditemukan.',

            'jenis.required' => 'Jenis wajib diisi.',
            'jenis.string' => 'Jenis harus berupa teks.',

            'tingkat.required' => 'Tingkat wajib diisi.',
            'tingkat.string' => 'Tingkat harus berupa teks.',

            'keterangan.string' => 'Keterangan harus berupa teks.',
        ]);

        $prestasi->update($request->only(['nis', 'jenis', 'tingkat', 'keterangan']));
        return redirect()->route('admin.prestasi.index')
            ->with('message', 'Data prestasi berhasil diperbarui!')
            ->with('status', 'success');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Prestasi $prestasi)
    {
        $prestasi->delete();
        return redirect()->back()
            ->with('message', 'Data prestasi berhasil dihapus!')
            ->with('status', 'success');
    }
}
