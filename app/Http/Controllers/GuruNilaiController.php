<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\Nilai;
use App\Models\TahunAjaran;
use Illuminate\Http\Request;
use App\Models\MataPelajaran;
use App\Models\MapelSiswaGuru;
use Illuminate\Pagination\LengthAwarePaginator;

class GuruNilaiController extends Controller
{
    public function index(Request $request)
    {
        $guru = $request->user()->guru;

        if (!$guru) {
            abort(403, 'Anda bukan guru.');
        }

        $tahunAjaranAktif = TahunAjaran::active()->first();

        if (!$tahunAjaranAktif) {
            return redirect()->back()->with([
                'status' => 'error',
                'message' => 'Tidak ada tahun ajaran aktif.',
            ]);
        }

        $validated = $request->validate([
            'id_mapel' => 'nullable|string',
            'nama_kelas' => 'nullable|string',
        ]);

        $selectedMapel = $validated['id_mapel'] ?? '';
        $selectedKelas = $validated['nama_kelas'] ?? '';

        // Dropdown mapel yang diajar guru di tahun aktif
        $mapelOptions = MataPelajaran::whereIn('id_mapel', function ($q) use ($guru, $tahunAjaranAktif) {
            $q->select('id_mapel')
                ->from('mapel_siswa_guru')
                ->where('id_guru', $guru->id_guru)
                ->whereIn('id_kelas', function ($sub) use ($tahunAjaranAktif) {
                    $sub->select('id_kelas')
                        ->from('kelas')
                        ->where('id_tahun_ajaran', $tahunAjaranAktif->id_tahun_ajaran);
                });
        })->get(['id_mapel', 'nama_pelajaran']);

        // Dropdown kelas yang diajar guru di tahun aktif
        $kelasOptionsRaw = Kelas::where('id_tahun_ajaran', $tahunAjaranAktif->id_tahun_ajaran)
            ->whereHas('mapelSiswaGuru', fn($q) => $q->where('id_guru', $guru->id_guru))
            ->select('nama_kelas')
            ->get();

        $kelasOptions = $kelasOptionsRaw->unique('nama_kelas')->values();

        // Data utama: ambil semua kombinasi, lalu filter unique
        $rawGroups = MapelSiswaGuru::with([
            'kelas:id_kelas,nama_kelas,id_tahun_ajaran',
            'kelas.tahunajaran:id_tahun_ajaran,nama_tahun_ajaran,semester',
            'mapel:id_mapel,nama_pelajaran'
        ])
            ->where('id_guru', $guru->id_guru)
            ->whereHas('nilai') // hanya yang sudah punya nilai
            ->whereHas(
                'kelas',
                fn($q) =>
                $q->where('id_tahun_ajaran', $tahunAjaranAktif->id_tahun_ajaran)
            )
            ->when(
                $selectedMapel,
                fn($q) =>
                $q->whereIn('id_mapel', explode(',', $selectedMapel))
            )
            ->when(
                $selectedKelas,
                fn($q) =>
                $q->whereHas(
                    'kelas',
                    fn($q) =>
                    $q->whereIn('nama_kelas', explode(',', $selectedKelas))
                )
            )
            ->get();

        // Group unique berdasarkan kombinasi id_kelas + id_mapel
        $uniqueGroups = $rawGroups->unique(
            fn($item) =>
            $item->id_kelas . '-' . $item->id_mapel
        )->values();

        // Manual pagination
        $page = (int) $request->get('page', 1);
        $perPage = 10;
        $offset = ($page - 1) * $perPage;

        $pagedGroups = new LengthAwarePaginator(
            $uniqueGroups->slice($offset, $perPage)->values(),
            $uniqueGroups->count(),
            $perPage,
            $page,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        return inertia('Guru/nilai/index', [
            'groups' => $pagedGroups,
            'mapelOptions' => $mapelOptions,
            'kelasOptions' => $kelasOptions,
            'filters' => [
                'id_mapel' => $selectedMapel,
                'nama_kelas' => $selectedKelas,
            ],
        ]);
    }


    public function detail(Request $request, $id_kelas, $id_mapel)
    {
        $search = $request->search;
        $kelas = Kelas::findOrFail($id_kelas);
        $mapel = MataPelajaran::findOrFail($id_mapel);

        $nilaiSiswa = Nilai::with([
            'mapel_siswa_guru.siswa:nis,nama_siswa',
        ])
            ->whereHas('mapel_siswa_guru', function ($q) use ($id_kelas, $id_mapel, $search) {
                $q->where('id_kelas', $id_kelas)
                    ->where('id_mapel', $id_mapel)
                    ->when(
                        $search,
                        fn($q) => $q->whereHas(
                            'siswa',
                            fn($subQ) =>
                            $subQ->where('nama_siswa', 'like', '%' . $search . '%')
                        )
                    );
            })
            ->paginate(10)
            ->withQueryString();

        return inertia('Guru/nilai/GuruDetailNilai', [
            'nilaiSiswa' => $nilaiSiswa,
            'kelas' => $kelas,
            'mapel' => $mapel,
            'searchterm' => $search,
        ]);
    }

    public function edit(Request $request, $id_kelas, $id_mapel)
    {
        $guru = $request->user()->guru;

        if (!$guru) {
            abort(403, 'Anda bukan guru.');
        }

        $search = $request->search;

        // Pastikan guru hanya akses kelas+mapel yang dia ajar
        $validMapelSiswaGuruIds = MapelSiswaGuru::where('id_guru', $guru->id_guru)
            ->where('id_kelas', $id_kelas)
            ->where('id_mapel', $id_mapel)
            ->pluck('id_mapel_siswa_guru');

        if ($validMapelSiswaGuruIds->isEmpty()) {
            abort(403, 'Belum ada data siswa yang mempelajari matpel ini.');
        }

        // Ambil nilai siswa yang sesuai
        $nilaiSiswa = Nilai::with([
            'mapel_siswa_guru.siswa:nis,nama_siswa',
            'mapel_siswa_guru.kelas:id_kelas,nama_kelas',
            'mapel_siswa_guru.mapel:id_mapel,nama_pelajaran',
        ])
            ->whereIn('id_mapel_siswa_guru', $validMapelSiswaGuruIds)
            ->when($search, function ($query) use ($search) {
                $query->whereHas('mapel_siswa_guru.siswa', function ($q) use ($search) {
                    $q->where('nama_siswa', 'like', '%' . $search . '%');
                });
            })
            ->get();

        $kelas = Kelas::findOrFail($id_kelas);
        $mapel = MataPelajaran::findOrFail($id_mapel);

        return inertia('Guru/nilai/GuruAddNilai', [
            'nilaiOptions' => $nilaiSiswa,
            'kelas' => $kelas,
            'mapel' => $mapel,
            'searchterm' => $search,
        ]);
    }
}
