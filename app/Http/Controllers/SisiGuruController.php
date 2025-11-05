<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\TahunAjaran;
use Illuminate\Http\Request;
use App\Models\MataPelajaran;
use App\Models\MapelSiswaGuru;
use Illuminate\Support\Collection;

class SisiGuruController extends Controller
{
    public function index(Request $request)
    {
        $guru = $request->user()->guru;
        $tahunAjaranAktif = TahunAjaran::active()->first();

        $validated = $request->validate([
            'id_mapel' => 'nullable|string',
            'nama_kelas' => 'nullable|string',
            'search' => 'nullable|string',
        ]);

        $selectedMapel = $validated['id_mapel'] ?? '';
        $selectedKelas = $validated['nama_kelas'] ?? '';
        $search = $validated['search'] ?? '';

        $query = MapelSiswaGuru::with([
            'siswa:nis,nama_siswa',
            'kelas:id_kelas,nama_kelas,id_tahun_ajaran',
            'mapel:id_mapel,nama_pelajaran'
        ])
            ->where('id_guru', $guru->id_guru)
            ->whereHas('kelas', fn($q) => $q->where('id_tahun_ajaran', $tahunAjaranAktif->id_tahun_ajaran))
            ->when($selectedMapel, fn($q) => $q->where('id_mapel', $selectedMapel))
            ->when($selectedKelas, fn($q) => $q->whereHas('kelas', fn($k) => $k->where('nama_kelas', $selectedKelas)))
            ->when($search, fn($q) => $q->whereHas('siswa', fn($s) => $s->where('nama_siswa', 'like', "%{$search}%")))
            ->get();

        // Group by nis + nama_kelas
        $grouped = $query->groupBy(fn($item) => $item->siswa->nis . '|' . $item->kelas->nama_kelas)
            ->map(function ($items) {
                $first = $items->first();
                return [
                    'siswa' => [
                        'nis' => $first->siswa->nis,
                        'nama_siswa' => $first->siswa->nama_siswa,
                    ],
                    'kelas' => [
                        'nama_kelas' => $first->kelas->nama_kelas,
                    ],
                    'mapel' => $items->pluck('mapel.nama_pelajaran')->unique()->values(),
                ];
            })
            ->values();

        // Pagination manual (opsional)
        $perPage = 10;
        $page = request('page', 1);
        $paginated = new \Illuminate\Pagination\LengthAwarePaginator(
            $grouped->forPage($page, $perPage),
            $grouped->count(),
            $perPage,
            $page,
            ['path' => request()->url(), 'query' => request()->query()]
        );

        // Filters dan options masih sama
        $mapelOptions = MataPelajaran::whereIn('id_mapel', function ($q) use ($guru, $tahunAjaranAktif) {
            $q->select('id_mapel')->from('mapel_siswa_guru')
                ->where('id_guru', $guru->id_guru)
                ->whereIn('id_kelas', function ($sub) use ($tahunAjaranAktif) {
                    $sub->select('id_kelas')->from('kelas')->where('id_tahun_ajaran', $tahunAjaranAktif->id_tahun_ajaran);
                });
        })->get(['id_mapel', 'nama_pelajaran']);

        $kelasOptionsRaw = Kelas::where('id_tahun_ajaran', $tahunAjaranAktif->id_tahun_ajaran)
            ->whereHas('mapelSiswaGuru', fn($q) => $q->where('id_guru', $guru->id_guru))
            ->select('nama_kelas')
            ->get();
        $kelasOptions = $kelasOptionsRaw->unique('nama_kelas')->values();

        return inertia('Guru/SiswaAktif', [
            'siswaList' => $paginated,
            'mapelOptions' => $mapelOptions,
            'kelasOptions' => $kelasOptions,
            'filters' => [
                'id_mapel' => $selectedMapel,
                'nama_kelas' => $selectedKelas,
                'search' => $search,
            ]
        ]);
    }
}
