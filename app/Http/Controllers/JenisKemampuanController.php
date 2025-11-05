<?php

namespace App\Http\Controllers;

use App\Models\JenisKemampuan;
use Illuminate\Http\Request;

class JenisKemampuanController extends Controller
{
    public function index(Request $request)
    {
        return inertia('Admin/Akademik/jeniskemampuan/index', [
            'jeniskemampuans' => JenisKemampuan::when($request->search, function ($query) use ($request) {
                $query->where('nama_kemampuan', 'like', '%' . $request->search . '%');
            })
                ->paginate(10)
                ->withQueryString(),
            'searchterm' => $request->search,
        ]);
    }

    public function create()
    {
        return inertia('Admin/Akademik/jeniskemampuan/AddKemampuan');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_kemampuan' => ['required', 'string', 'max:255'],
        ], [
            'nama_kemampuan.required' => 'Nama kemampuan wajib diisi.',
            'nama_kemampuan.string' => 'Nama kemampuan harus berupa teks.',
        ]);

        JenisKemampuan::create($request->only(['nama_kemampuan']));
        return redirect()->route('admin.jeniskemampuan.index')
            ->with('message', 'Jenis kemampuan berhasil ditambahkan!')
            ->with('status', 'success');
    }

    public function edit(JenisKemampuan $jeniskemampuan)
    {
        return inertia('Admin/Akademik/jeniskemampuan/EditKemampuan', [
            'jeniskemampuan' => $jeniskemampuan
        ]);
    }

    public function update(Request $request, JenisKemampuan $jeniskemampuan)
    {
        $request->validate([
            'nama_kemampuan' => ['required', 'string', 'max:255'],
        ], [
            'nama_kemampuan.required' => 'Nama kemampuan wajib diisi.',
            'nama_kemampuan.string' => 'Nama kemampuan harus berupa teks.',
        ]);

        $jeniskemampuan->update($request->only(['nama_kemampuan']));

        return redirect()->route('admin.jeniskemampuan.index')
            ->with('message', 'Data kemampuan berhasil diperbarui!')
            ->with('status', 'success');
    }

    public function destroy(JenisKemampuan $jeniskemampuan)
    {
        $jeniskemampuan->tryouts()->detach();
        $jeniskemampuan->delete();

        return redirect()->back()
            ->with('message', 'Data kemampuan berhasil dihapus!')
            ->with('status', 'success');
    }
}
