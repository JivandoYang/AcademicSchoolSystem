<?php

namespace App\Http\Controllers;

use App\Models\Orangtua;
use Illuminate\Http\Request;

class OrangtuaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        return inertia('Admin/DataMaster/orangtua/index', [
            'orangtuas' => Orangtua::with('siswa') // <-- eager load siswa
                ->when($request->search, function ($query) use ($request) {
                    $query->where('nama_ayah', 'like', '%' . $request->search . '%')
                        ->orWhere('nama_ibu', 'like', '%' . $request->search . '%')
                        ->orWhereHas('siswa', function ($q) use ($request) {
                            $q->where('nama_siswa', 'like', '%' . $request->search . '%');
                        });
                })
                ->latest('id_ortu')
                ->paginate(10)
                ->withQueryString(),
            'searchterm' => $request->search,
        ]);
    }

    public function create()
    {
        return inertia('Admin/DataMaster/orangtua/AddOrangtua');
    }
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_ayah' => ['required', 'string', 'max:255'],
            'nama_ibu' => ['required', 'string', 'max:255'],
            'alamat' => ['required', 'string', 'max:255'],
            'no_telp' => ['required', 'string', 'min:10', 'max:16'],
        ], [
            'nama_ayah.required' => 'Nama ayah wajib diisi.',
            'nama_ayah.string' => 'Nama ayah harus berupa teks.',
            'nama_ayah.max' => 'Nama ayah tidak boleh lebih dari :max karakter.',
            'nama_ibu.required' => 'Nama ibu wajib diisi.',
            'nama_ibu.string' => 'Nama ibu harus berupa teks.',
            'nama_ibu.max' => 'Nama ibu tidak boleh lebih dari :max karakter.',
            'alamat.required' => 'Alamat wajib diisi.',
            'alamat.string' => 'Alamat harus berupa teks.',
            'alamat.max' => 'Alamat tidak boleh lebih dari :max karakter.',
            'no_telp.min' => 'Nomor telepon terlalu pendek (minimal :min karakter).',
            'no_telp.max' => 'Nomor telepon terlalu panjang (maksimal :max karakter).',
        ]);

        Orangtua::create($request->only(['nama_ayah', 'nama_ibu', 'alamat', 'no_telp']));
        return redirect()->route('admin.orangtua.index')
            ->with('message', 'Berhasil tambah orang tua!')
            ->with('status', 'success');
    }

    public function edit(Orangtua $orangtua)
    {
        return inertia('Admin/DataMaster/orangtua/EditOrangtua', [
            'orangtua' => $orangtua
        ]);
    }
    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Orangtua $orangtua)
    {
        $request->validate([
            'nama_ayah' => ['required', 'string', 'max:255'],
            'nama_ibu' => ['required', 'string', 'max:255'],
            'alamat' => ['required', 'string', 'max:255'],
            'no_telp' => ['required', 'string', 'min:10', 'max:16'],
        ], [
            'nama_ayah.required' => 'Nama ayah wajib diisi.',
            'nama_ayah.string' => 'Nama ayah harus berupa teks.',
            'nama_ayah.max' => 'Nama ayah tidak boleh lebih dari :max karakter.',
            'nama_ibu.required' => 'Nama ibu wajib diisi.',
            'nama_ibu.string' => 'Nama ibu harus berupa teks.',
            'nama_ibu.max' => 'Nama ibu tidak boleh lebih dari :max karakter.',
            'alamat.required' => 'Alamat wajib diisi.',
            'alamat.string' => 'Alamat harus berupa teks.',
            'alamat.max' => 'Alamat tidak boleh lebih dari :max karakter.',
            'no_telp.min' => 'Nomor telepon terlalu pendek (minimal :min karakter).',
            'no_telp.max' => 'Nomor telepon terlalu panjang (maksimal :max karakter).',
        ]);

        $orangtua->update($request->only(['nama_ayah', 'nama_ibu', 'alamat', 'no_telp']));
        return redirect()->route('admin.orangtua.index')
            ->with('message', 'Data orang tua berhasil diperbarui!')
            ->with('status', 'success');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Orangtua $orangtua)
    {
        try {
            $orangtua->delete();
            return back()->with('message', 'Data orang tua berhasil dihapus!')
                ->with('status', 'success');
        } catch (\Illuminate\Database\QueryException $e) {
            if ($e->getCode() === '23000') {
                return back()->with('message', 'Gagal menghapus orang tua: Data sedang digunakan.')
                    ->with('status', 'error');
            }
            return back()->with('message', 'Gagal menghapus orang tua: ' . $e->getMessage())
                ->with('status', 'error');
        }
    }
}
