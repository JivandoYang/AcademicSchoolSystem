<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\Presensi;
use Illuminate\Http\Request;
use App\Models\MataPelajaran;
use App\Models\MapelSiswaGuru;
use Illuminate\Pagination\LengthAwarePaginator;

class PresensiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $validated = $request->validate([
            'id_mapel' => 'nullable|string',
            'nama_kelas' => 'nullable|string',
            'filter_status' => 'nullable|string',
        ]);

        $selectedMapel = $validated['id_mapel'] ?? '';
        $selectedKelas = $validated['nama_kelas'] ?? '';
        $status = $request->filter_status === null
            ? true
            : ($request->filter_status === 'new' ? true : false);

        // Untuk dropdown filter
        $mapelOptions = MataPelajaran::select('id_mapel', 'nama_pelajaran')->get();

        $kelasOptionsRaw = $selectedMapel
            ? Kelas::whereHas('siswa.mapelSiswaGuru', fn($q) => $q->where('id_mapel', $selectedMapel))
            ->whereHas('tahunajaran', fn($q) => $q->where('status', $status))
            ->select('nama_kelas')
            ->get()
            : Kelas::whereHas('tahunajaran', fn($q) => $q->where('status', $status))
            ->select('nama_kelas')
            ->get();

        $kelasOptions = $kelasOptionsRaw->unique('nama_kelas')->values();

        // Ambil data mentah dengan relasi
        $rawGroups = MapelSiswaGuru::with([
            'kelas:id_kelas,nama_kelas,id_tahun_ajaran',
            'kelas.tahunajaran:id_tahun_ajaran,nama_tahun_ajaran,semester',
            'mapel:id_mapel,nama_pelajaran'
        ])
            ->whereHas('kelas.tahunajaran', fn($q) => $q->where('status', $status))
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

        // Buat kombinasi unik berdasarkan id_kelas + id_mapel
        $uniqueGroups = $rawGroups->unique(
            fn($item) =>
            $item->id_kelas . '-' . $item->id_mapel
        )->values();

        // Manual pagination
        $page = (int) request('page', 1);
        $perPage = 10;
        $offset = ($page - 1) * $perPage;

        $groups = new LengthAwarePaginator(
            $uniqueGroups->slice($offset, $perPage)->values(),
            $uniqueGroups->count(),
            $perPage,
            $page,
            ['path' => request()->url(), 'query' => request()->query()]
        );

        return inertia('Admin/Akademik/presensi/index', [
            'groups' => $groups,
            'mapelOptions' => $mapelOptions,
            'kelasOptions' => $kelasOptions,
            'filters' => [
                'id_mapel' => $selectedMapel,
                'nama_kelas' => $selectedKelas,
                'filter_status' => $request->filter_status,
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

        return inertia('Admin/Akademik/presensi/DetailPresensi', [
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

        // Ambil semua siswa untuk kelas dan mapel ini
        $presensiOptions = MapelSiswaGuru::with([
            'mapel:id_mapel,kode_nama',
            'kelas:id_kelas,nama_kelas',
        ])
            ->join('siswa', 'mapel_siswa_guru.nis', '=', 'siswa.nis')
            ->where('mapel_siswa_guru.id_kelas', $id_kelas)
            ->where('mapel_siswa_guru.id_mapel', $id_mapel)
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

        return inertia('Admin/Akademik/presensi/AddPresensi', [
            'presensiOptions' => $presensiOptions,
            'kelas' => $kelas,
            'mapel' => $mapel,
            'searchterm' => $search,
        ]);
    }


    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'presensi_data' => 'required|array',
            'presensi_data.*.id_mapel_siswa_guru' => 'required|exists:mapel_siswa_guru,id_mapel_siswa_guru',
            'presensi_data.*.tanggal' => 'required|date',
            'presensi_data.*.status' => 'required|in:hadir,izin,sakit,alfa',
            'presensi_data.*.keterangan' => 'nullable|string'
        ], [
            'presensi_data.required' => 'Data presensi wajib diisi.',
            'presensi_data.array' => 'Format data presensi tidak valid.',
            'presensi_data.*.tanggal.required' => 'Tanggal presensi wajib diisi.',
            'presensi_data.*.tanggal.date' => 'Format tanggal tidak valid.',
            'presensi_data.*.status.required' => 'Status presensi wajib diisi untuk setiap entri.',
            'presensi_data.*.status.in' => 'Status presensi tidak valid. Hanya boleh hadir, izin, sakit, atau alfa.',
            'presensi_data.*.keterangan.string' => 'Keterangan harus berupa teks.',
        ]);

        // 2. Validasi kombinasi unik: id_mapel_siswa_guru + tanggal
        $duplicateErrors = [];

        foreach ($validated['presensi_data'] as $index => $entry) {
            $exists = Presensi::where('id_mapel_siswa_guru', $entry['id_mapel_siswa_guru'])
                ->where('tanggal', $entry['tanggal'])
                ->first();

            if ($exists) {
                // Ambil informasi siswa atau pelajaran dari relasi
                $relasi = MapelSiswaGuru::with(['siswa', 'mapel']) // sesuaikan dengan relasi modelmu
                    ->find($entry['id_mapel_siswa_guru']);

                $namaSiswa = $relasi->siswa->nama_siswa ?? 'Siswa';
                $namaMapel = $relasi->mapel->nama_pelajaran ?? 'Mata Pelajaran';

                $duplicateErrors["presensi_data.$index.tanggal"] =
                    "Presensi untuk $namaSiswa pada mata pelajaran $namaMapel di tanggal {$entry['tanggal']} sudah tercatat.";
            }
        }

        // 3. Jika ada duplikat, kembalikan ke form dengan error
        if (!empty($duplicateErrors)) {
            return back()->withErrors($duplicateErrors)->withInput();
        }

        foreach ($validated['presensi_data'] as $presensi) {
            Presensi::create([
                'id_mapel_siswa_guru' => $presensi['id_mapel_siswa_guru'],
                'tanggal' => $presensi['tanggal'], // ← pakai dari frontend
                'status' => $presensi['status'],
                'keterangan' => $presensi['keterangan'] ?? null
            ]);
        }

        $mapelSiswaGuru = MapelSiswaGuru::find($validated['presensi_data'][0]['id_mapel_siswa_guru']);
        $id_kelas = $mapelSiswaGuru->id_kelas;
        $id_mapel = $mapelSiswaGuru->id_mapel;
        $user = $request->user(); // Ambil user login

        return redirect()->route($user->role === 'guru' ? 'guru.presensi.detail' : 'admin.presensi.detail', ['id_kelas' => $id_kelas, 'id_mapel' => $id_mapel])
            ->with('message', 'Presensi berhasil ditambah!')
            ->with('status', 'success');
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

        return inertia('Admin/Akademik/presensi/EditPresensi', [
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

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Presensi $presensi)
    {
        $validated = $request->validate([
            'id_mapel_siswa_guru' => 'required|exists:mapel_siswa_guru,id_mapel_siswa_guru',
            'tanggal' => 'required|date',
            'status' => 'required|in:hadir,izin,sakit,alfa',
            'keterangan' => 'nullable|string',
        ]);

        // ✅ Cek apakah tanggal ATAU id_mapel_siswa_guru berubah
        $isTanggalBerubah = $validated['tanggal'] !== $presensi->tanggal;
        $isRelasiBerubah = $validated['id_mapel_siswa_guru'] != $presensi->id_mapel_siswa_guru;
        $mapelSiswaGuru = MapelSiswaGuru::with(['siswa', 'mapel'])
            ->findOrFail($validated['id_mapel_siswa_guru']);

        if ($isTanggalBerubah || $isRelasiBerubah) {
            // Hanya cek duplikat kalau ada perubahan
            $exists = Presensi::where('id_mapel_siswa_guru', $validated['id_mapel_siswa_guru'])
                ->where('tanggal', $validated['tanggal'])
                ->where('id_presensi', '!=', $presensi->id_presensi) // abaikan diri sendiri
                ->exists();

            if ($exists) {
                $namaSiswa = $mapelSiswaGuru->siswa->nama_siswa ?? 'Siswa';
                $namaMapel = $mapelSiswaGuru->mapel->nama_pelajaran ?? 'Mata Pelajaran';

                return redirect()->back()
                    ->withErrors([
                        'tanggal' => "Presensi untuk $namaSiswa pada mata pelajaran $namaMapel di tanggal {$validated['tanggal']} sudah tercatat.",
                    ])
                    ->withInput();
            }
        }

        try {
            $presensi->update([
                'id_mapel_siswa_guru' => $validated['id_mapel_siswa_guru'],
                'tanggal' => $validated['tanggal'],
                'status' => $validated['status'],
                'keterangan' => $validated['keterangan'] ?? null,
            ]);

            $id_kelas = $mapelSiswaGuru->id_kelas;
            $id_mapel = $mapelSiswaGuru->id_mapel;

            $user = $request->user();

            return redirect()
                ->route(
                    $user->role === 'guru' ? 'guru.presensi.detail' : 'admin.presensi.detail',
                    ['id_kelas' => $id_kelas, 'id_mapel' => $id_mapel]
                )
                ->with('message', 'Presensi berhasil diperbarui!')
                ->with('status', 'success');
        } catch (\Exception $e) {
            return back()
                ->with('message', 'Terjadi kesalahan saat menyimpan presensi.')
                ->with('status', 'error');
        }
    }




    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Presensi $presensi)
    {
        $presensi->delete();
        return redirect()->back()->with('message', 'Presensi berhasil dihapus!')->with('status', 'success');;
    }
}
