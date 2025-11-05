<?php

namespace App\Http\Controllers;

use App\Models\Guru;
use App\Models\TahunAjaran;
use Illuminate\Http\Request;
use App\Models\MataPelajaran;

class MapelController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        return inertia('Admin/Akademik/matapelajaran/index', [
            'mapels' => MataPelajaran::with('gurus') // ini penting biar relasi ikut diambil
                ->when($request->search, function ($query) use ($request) {
                    $query->where('nama_pelajaran', 'like', '%' . $request->search . '%');
                })
                ->paginate(10)
                ->withQueryString(),
            'searchterm' => $request->search,
        ]);
    }


    public function create()
    {
        return inertia('Admin/Akademik/matapelajaran/AddMapel', [
            'gurus' => Guru::select('id_guru', 'nama_guru')->get(),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_pelajaran' => ['required', 'string', 'max:255'],
            'kode_nama' => ['required', 'string', 'max:255'],
            'tingkat' => ['required', 'string', 'max:255'],
            'guru_ids' => ['required', 'array', 'min:1'],
            'guru_ids.*' => ['integer', 'exists:guru,id_guru'],
            'status' => 'required|boolean',
        ], [
            'nama_pelajaran.required' => 'Nama pelajaran wajib diisi.',
            'nama_pelajaran.string' => 'Nama pelajaran harus berupa teks.',

            'kode_nama.required' => 'Kode nama wajib diisi.',
            'kode_nama.string' => 'Kode nama harus berupa teks.',

            'tingkat.required' => 'Tingkat wajib diisi.',
            'tingkat.string' => 'Tingkat harus berupa teks.',

            'guru_ids.required' => 'Pilih setidaknya satu guru.',
            'guru_ids.array' => 'Daftar guru harus berupa array.',
            'guru_ids.min' => 'Pilih setidaknya satu guru.',

            'guru_ids.*.exists' => 'Salah satu ID guru yang dipilih tidak valid.',

            'status.required' => 'Status wajib diisi.',
            'status.boolean' => 'Status harus berupa nilai boolean (Ya/Tidak atau Benar/Salah).',
        ]);

        $newGuruIds = $request->guru_ids;
        $mapel = MataPelajaran::create([
            'nama_pelajaran' => $request->nama_pelajaran,
            'kode_nama' => $request->kode_nama,
            'tingkat' => $request->tingkat,
            'status' => $request->status,
        ]);

        foreach ($newGuruIds as $guruId) {
            if (!$mapel->gurus->contains('id_guru', $guruId)) {
                $mapel->gurus()->attach($guruId);
            }
        }

        return redirect()->route('admin.matapelajaran.index')
            ->with('message', 'Berhasil tambah mata pelajaran!')
            ->with('status', 'success');
    }


    public function edit(MataPelajaran $matapelajaran)
    {
        $matapelajaran->load('gurus');
        return inertia('Admin/Akademik/matapelajaran/EditMapel', [
            'mapel' => [
                'id_mapel' => $matapelajaran->id_mapel,
                'nama_pelajaran' => $matapelajaran->nama_pelajaran,
                'kode_nama' => $matapelajaran->kode_nama,
                'tingkat' => $matapelajaran->tingkat,
                'guru_ids' => $matapelajaran->gurus->pluck('id_guru'),
                'status' => !!$matapelajaran->status,
            ],
            'gurus' => Guru::select('id_guru', 'nama_guru')->get(),
        ]);
    }
    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, MataPelajaran $matapelajaran)
    {
        // Validasi data input
        $request->validate([
            'nama_pelajaran' => ['required', 'string', 'max:255'],
            'kode_nama' => ['required', 'string', 'max:255'],
            'tingkat' => ['required', 'string', 'max:255'],
            'guru_ids' => ['required', 'array', 'min:1'],
            'guru_ids.*' => ['integer', 'exists:guru,id_guru'],
            'status' => 'required|boolean',
        ], [
            'nama_pelajaran.required' => 'Nama pelajaran wajib diisi.',
            'nama_pelajaran.string' => 'Nama pelajaran harus berupa teks.',

            'kode_nama.required' => 'Kode nama wajib diisi.',
            'kode_nama.string' => 'Kode nama harus berupa teks.',

            'tingkat.required' => 'Tingkat wajib diisi.',
            'tingkat.string' => 'Tingkat harus berupa teks.',

            'guru_ids.required' => 'Pilih setidaknya satu guru.',
            'guru_ids.array' => 'Daftar guru harus berupa array.',
            'guru_ids.min' => 'Pilih setidaknya satu guru.',

            'guru_ids.*.exists' => 'Salah satu ID guru yang dipilih tidak valid.',

            'status.required' => 'Status wajib diisi.',
            'status.boolean' => 'Status harus berupa nilai boolean (Ya/Tidak atau Benar/Salah).',
        ]);

        $matapelajaran->update([
            'nama_pelajaran' => $request->nama_pelajaran,
            'kode_nama' => $request->kode_nama,
            'tingkat' => $request->tingkat,
            'status' => $request->status,
        ]);

        // Ambil ID guru yang baru
        $newGuruIds = $request->guru_ids;
        // Hapus guru yang tidak terpilih (jika ada)
        $matapelajaran->gurus()->whereNotIn('id_guru', $newGuruIds)->detach();
        // Tambahkan guru baru (jika ada)
        foreach ($newGuruIds as $guruId) {
            if (!$matapelajaran->gurus->contains('id_guru', $guruId)) {
                $matapelajaran->gurus()->attach($guruId);
            }
        }

        // Redirect dengan pesan sukses
        return redirect()->route('admin.matapelajaran.index')
            ->with('message', 'Berhasil update mata pelajaran!')
            ->with('status', 'success');
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(MataPelajaran $matapelajaran)
    {
        try {
            // soft‑delete mata pelajaran
            $matapelajaran->delete();

            return back()
                ->with('message', 'Data mata pelajaran berhasil dihapus!')
                ->with('status', 'success');
        } catch (\Throwable $e) {
            // log error jika perlu: \Log::error($e);
            return back()
                ->with('message', 'Gagal menghapus mata pelajaran: ' . $e->getMessage())
                ->with('status', 'error');
        }
    }
}
