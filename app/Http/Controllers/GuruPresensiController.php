<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\Presensi;
use App\Models\TahunAjaran;
use Illuminate\Http\Request;
use App\Models\MataPelajaran;
use App\Models\MapelSiswaGuru;
use Illuminate\Pagination\LengthAwarePaginator;

class GuruPresensiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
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

        // Dropdown mata pelajaran (yang diajar guru di tahun aktif)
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

        // Dropdown nama kelas (yang diajar guru di tahun aktif)
        $kelasOptionsRaw = Kelas::where('id_tahun_ajaran', $tahunAjaranAktif->id_tahun_ajaran)
            ->whereHas(
                'mapelSiswaGuru',
                fn($q) =>
                $q->where('id_guru', $guru->id_guru)
            )
            ->select('nama_kelas')
            ->get();

        $kelasOptions = $kelasOptionsRaw->unique('nama_kelas')->values();

        $rawGroups = MapelSiswaGuru::with([
            'kelas:id_kelas,nama_kelas,id_tahun_ajaran',
            'kelas.tahunajaran:id_tahun_ajaran,nama_tahun_ajaran,semester',
            'mapel:id_mapel,nama_pelajaran'
        ])
            ->where('id_guru', $guru->id_guru)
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

        $uniqueGroups = $rawGroups->unique(function ($item) {
            return $item->id_kelas . '-' . $item->id_mapel;
        })->values();

        $page = request()->get('page', 1);
        $perPage = 10;
        $offset = ($page - 1) * $perPage;

        $groups = new LengthAwarePaginator(
            $uniqueGroups->slice($offset, $perPage)->values(),
            $uniqueGroups->count(),
            $perPage,
            $page,
            ['path' => request()->url(), 'query' => request()->query()]
        );

        return inertia('Guru/presensi/index', [
            'groups' => $groups,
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
        $search = $request->query('search');
        $kelas = Kelas::findOrFail($id_kelas);
        $mapel = MataPelajaran::findOrFail($id_mapel);

        // Ambil semua mapel_siswa_guru yang sesuai
        $mapelSiswaGuru = MapelSiswaGuru::with('siswa')
            ->where('id_kelas', $id_kelas)
            ->where('id_mapel', $id_mapel)
            ->get();

        $filtered = $mapelSiswaGuru->filter(function ($msg) use ($search) {
            return !$search || str($msg->siswa->nama_siswa)->lower()->contains(strtolower($search));
        });

        $result = $filtered->map(function ($msg) {
            $presensis = Presensi::where('id_mapel_siswa_guru', $msg->id_mapel_siswa_guru)
                ->orderBy('tanggal')
                ->get(['id_presensi', 'tanggal', 'status', 'keterangan']);

            return [
                'nis' => $msg->siswa->nis,
                'nama_siswa' => $msg->siswa->nama_siswa,
                'hadir' => $presensis->where('status', 'hadir')->count(),
                'izin' => $presensis->where('status', 'izin')->count(),
                'sakit' => $presensis->where('status', 'sakit')->count(),
                'alfa' => $presensis->where('status', 'alfa')->count(),
                'presensi' => $presensis,
            ];
        })->values();

        // Manual Pagination
        $perPage = 10;
        $page = $request->input('page', 1);
        $currentPageData = $result->forPage($page, $perPage)->values();

        $paginator = new LengthAwarePaginator(
            $currentPageData,
            $result->count(),
            $perPage,
            $page,
            ['path' => request()->url(), 'query' => request()->query()]
        );

        return inertia('Guru/presensi/GuruDetailPresensi', [
            'presensiSiswa' => $paginator,
            'kelas' => $kelas,
            'mapel' => $mapel,
            'searchterm' => $search,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request, $id_kelas, $id_mapel)
    {
        $validated = $request->validate([
            'search' => 'nullable|string',
        ]);

        $search = $validated['search'] ?? '';
        $kelas = Kelas::findOrFail($id_kelas);
        $mapel = MataPelajaran::findOrFail($id_mapel);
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

        // Ambil semua siswa untuk kelas dan mapel ini
        $presensiOptions = MapelSiswaGuru::with([
            'mapel:id_mapel,kode_nama',
            'kelas:id_kelas,nama_kelas',
        ])
            ->join('siswa', 'mapel_siswa_guru.nis', '=', 'siswa.nis')
            ->where('mapel_siswa_guru.id_guru', $guru->id_guru) // 🔴 filter guru login
            ->where('mapel_siswa_guru.id_kelas', $id_kelas)
            ->where('mapel_siswa_guru.id_mapel', $id_mapel)
            ->whereHas(
                'kelas',
                fn($q) =>
                $q->where('id_tahun_ajaran', $tahunAjaranAktif->id_tahun_ajaran)
            )
            ->when(
                $search,
                fn($q) =>
                $q->where('siswa.nama_siswa', 'like', "%{$search}%")
            )
            ->select(
                'mapel_siswa_guru.id_mapel_siswa_guru',
                'mapel_siswa_guru.nis',
                'mapel_siswa_guru.id_mapel',
                'mapel_siswa_guru.id_kelas',
                'siswa.nama_siswa'
            )
            ->orderBy('siswa.nama_siswa')
            ->get();


        return inertia('Guru/presensi/GuruAddPresensi', [
            'presensiOptions' => $presensiOptions,
            'kelas' => $kelas,
            'mapel' => $mapel,
            'searchterm' => $search,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Presensi $presensi)
    {
        $presensi->load([
            'mapel_siswa_guru.siswa:nis,nama_siswa',
            'mapel_siswa_guru.kelas:id_kelas,nama_kelas',
            'mapel_siswa_guru.mapel:id_mapel,kode_nama',
        ]);

        return inertia('Guru/presensi/GuruEditPresensi', [
            'presensi' => [
                'id_presensi' => $presensi->id_presensi,
                'id_kelas' => $presensi->mapel_siswa_guru->id_kelas,
                'id_mapel' => $presensi->mapel_siswa_guru->id_mapel,
                'id_mapel_siswa_guru' => $presensi->id_mapel_siswa_guru,
                'nama_siswa' => $presensi->mapel_siswa_guru->siswa->nama_siswa,
                'kode_nama' => $presensi->mapel_siswa_guru->mapel->kode_nama,
                'status' => $presensi->status,
                'keterangan' => $presensi->keterangan,
                'tanggal' => $presensi->tanggal,
            ]
        ]);
    }
}
