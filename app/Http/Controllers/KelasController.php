<?php

namespace App\Http\Controllers;

use App\Models\Guru;
use App\Models\Kelas;
use App\Models\Siswa;
use App\Models\TahunAjaran;
use Illuminate\Http\Request;

class KelasController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $status = $request->filter_status === null
            ? true
            : ($request->filter_status === 'new' ? true : false);

        return inertia('Admin/Akademik/kelas/index', [
            'kelass' => Kelas::with(['guru:id_guru,nama_guru', 'tahunajaran:id_tahun_ajaran,nama_tahun_ajaran,semester'])
                ->select('kelas.*')
                ->addSelect([
                    'jumlah_siswa' => Siswa::selectRaw('count(*)')
                        ->whereColumn('id_kelas', 'kelas.id_kelas')
                ])
                ->when($request->search, function ($query) use ($request) {
                    $query->where('nama_kelas', 'like', '%' . $request->search . '%');
                })
                ->whereHas('tahunajaran', fn($q) => $q->where('status', $status))
                ->paginate(10)
                ->withQueryString(),
            'searchterm' => $request->search,
            'filterStatus' => $request->filter_status,
        ]);
    }


    public function create()
    {
        return inertia('Admin/Akademik/kelas/AddKelas', [
            'gurus' => Guru::select('id_guru', 'nama_guru')->get(),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_kelas' => ['required', 'string', 'max:255'],
            'id_guru' => ['required', 'integer'],
        ], [
            'nama_kelas.required' => 'Nama kelas wajib diisi.',
            'nama_kelas.string' => 'Nama kelas harus berupa teks.',
            'id_guru.required' => 'ID Guru wajib dipilih.',
        ]);

        $TahunAjaran = TahunAjaran::where('status', true)->first();
        if (!$TahunAjaran) {
            return redirect()->back()
                ->with('message', 'Tidak ada tahun ajaran yang aktif. Silakan aktifkan terlebih dahulu.')
                ->with('status', 'warning');
        }
        Kelas::create([
            'nama_kelas' => $request->nama_kelas,
            'id_guru' => $request->id_guru,
            'id_tahun_ajaran' => $TahunAjaran->id_tahun_ajaran, // Menyimpan id_tahun_ajaran yang aktif
        ]);
        return redirect()->route('admin.kelas.index')
            ->with('message', 'Berhasil tambah kelas!')
            ->with('status', 'success');
    }

    public function edit(kelas $kelas)
    {
        return inertia('Admin/Akademik/kelas/EditKelas', [
            'kelas' => $kelas,
            'gurus' => Guru::select('id_guru', 'nama_guru')->get(),
        ]);
    }
    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, kelas $kelas)
    {
        $request->validate([
            'nama_kelas' => ['required', 'string', 'max:255'],
            'id_guru' => ['required', 'integer'],
        ], [
            'nama_kelas.required' => 'Nama kelas wajib diisi.',
            'nama_kelas.string' => 'Nama kelas harus berupa teks.',
            'id_guru.required' => 'ID Guru wajib dipilih.',
        ]);

        $kelas->update($request->only(['nama_kelas', 'id_guru']));
        return redirect()->route('admin.kelas.index')
            ->with('message', 'Data kelas berhasil diperbarui!')
            ->with('status', 'success');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Kelas $kelas)
    {
        try {
            $kelas->delete();
            return redirect()->back()
                ->with('message', 'Data kelas berhasil dihapus!')
                ->with('status', 'success');
        } catch (\Illuminate\Database\QueryException $e) {
            if ($e->getCode() === '23000') {
                return redirect()->back()
                    ->with('message', 'Gagal menghapus kelas: Data sedang digunakan.')
                    ->with('status', 'error');
            }
            return redirect()->back()
                ->with('message', 'Gagal menghapus kelas: ' . $e->getMessage())
                ->with('status', 'error');
        }
    }
}
