<?php

namespace App\Http\Controllers;

use App\Models\TahunAjaran;
use Illuminate\Http\Request;

class TahunAjaranController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return inertia('Admin/Kurikulum/Tahunajaran/index', [
            'tahunajarans' => TahunAjaran::paginate(10),
        ]);
    }

    public function create()
    {
        return inertia('Admin/Kurikulum/Tahunajaran/AddTahunajaran');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_tahun_ajaran' => 'required|string|max:13',
            'semester' => 'required|string|in:Ganjil,Genap',
            'status' => 'required|boolean',
        ], [
            'nama_tahun_ajaran.required' => 'Nama tahun ajaran wajib diisi.',
            'nama_tahun_ajaran.string' => 'Nama tahun ajaran harus berupa teks.',
            'nama_tahun_ajaran.max' => 'Nama tahun ajaran tidak boleh lebih dari :max karakter.',

            'semester.required' => 'Semester wajib diisi.',
            'semester.string' => 'Semester harus berupa teks.',
            'semester.in' => 'Semester hanya boleh Ganjil atau Genap.',

            'status.required' => 'Status wajib diisi.',
            'status.boolean' => 'Status harus berupa nilai boolean (benar/salah).',
        ]);
        TahunAjaran::create($request->only(['nama_tahun_ajaran', 'semester', 'status']));
        return redirect()->route('admin.tahunajaran.index')
            ->with('message', 'Tahun ajaran berhasil ditambahkan!')
            ->with('status', 'success');
    }

    /**
     * Display the specified resource.
     */
    public function edit(TahunAjaran $tahunajaran)
    {
        return inertia('Admin/Kurikulum/Tahunajaran/EditTahunajaran', [
            'tahunajaran' => $tahunajaran
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, TahunAjaran $tahunajaran)
    {
        $request->validate([
            'nama_tahun_ajaran' => 'required|string|max:13',
            'semester' => 'required|string|in:Ganjil,Genap',
            'status' => 'required|boolean',
        ], [
            'nama_tahun_ajaran.required' => 'Nama tahun ajaran wajib diisi.',
            'nama_tahun_ajaran.string' => 'Nama tahun ajaran harus berupa teks.',
            'nama_tahun_ajaran.max' => 'Nama tahun ajaran tidak boleh lebih dari :max karakter.',

            'semester.required' => 'Semester wajib diisi.',
            'semester.string' => 'Semester harus berupa teks.',
            'semester.in' => 'Semester hanya boleh Ganjil atau Genap.',

            'status.required' => 'Status wajib diisi.',
            'status.boolean' => 'Status harus berupa nilai boolean (benar/salah).',
        ]);
        $tahunajaran->update($request->only(['nama_tahun_ajaran', 'semester', 'status']));

        return redirect()->route('admin.tahunajaran.index')
            ->with('message', 'Tahun ajaran berhasil diperbarui!')
            ->with('status', 'success');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(TahunAjaran $tahunajaran)
    {
        try {
            $tahunajaran->delete();

            return redirect()->route('admin.tahunajaran.index')
                ->with('message', 'Tahun ajaran berhasil dihapus!')
                ->with('status', 'success');
        } catch (\Illuminate\Database\QueryException $e) {
            // Cek error code 23000 (integrity constraint violation)
            if ($e->getCode() === '23000') {
                return back()
                    ->with('error', 'Data tidak dapat dihapus karena sedang digunakan.');
            }
            // Error lainnya (fallback)
            return back()
                ->with('error', 'Terjadi kesalahan saat menghapus data.');
        }
    }
}
