<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\Nilai;
use Illuminate\Http\Request;
use App\Models\MataPelajaran;
use App\Models\MapelSiswaGuru;
use Illuminate\Support\Facades\DB;
use Illuminate\Pagination\LengthAwarePaginator;

class NilaiController extends Controller
{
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

        // Ambil semua data MapelSiswaGuru dengan relasi
        $rawGroups = MapelSiswaGuru::with([
            'kelas:id_kelas,nama_kelas,id_tahun_ajaran',
            'kelas.tahunajaran:id_tahun_ajaran,nama_tahun_ajaran,semester',
            'mapel:id_mapel,nama_pelajaran'
        ])
            ->whereHas('nilai') // ✅ hanya yang punya nilai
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


        return inertia('Admin/Akademik/nilai/index', [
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

        return inertia('Admin/Akademik/nilai/DetailNilai', [
            'nilaiSiswa' => $nilaiSiswa,
            'kelas' => $kelas,
            'mapel' => $mapel,
            'searchterm' => $search,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function edit(Request $request, $id_kelas, $id_mapel)
    {
        $search = $request->search;

        $nilaiSiswa = Nilai::with([
            'mapel_siswa_guru.siswa:nis,nama_siswa',
            'mapel_siswa_guru.kelas:id_kelas,nama_kelas',
            'mapel_siswa_guru.mapel:id_mapel,nama_pelajaran',
        ])
            ->whereHas('mapel_siswa_guru', function ($q) use ($id_kelas, $id_mapel, $search) {
                $q->where('id_kelas', $id_kelas)
                    ->where('id_mapel', $id_mapel)
                    ->when(
                        $search,
                        fn($q) =>
                        $q->whereHas('siswa', fn($subQ) =>
                        $subQ->where('nama_siswa', 'like', '%' . $search . '%'))
                    );
            })
            ->get();

        $kelas = Kelas::findOrFail($id_kelas);
        $mapel = MataPelajaran::findOrFail($id_mapel);

        return inertia('Admin/Akademik/nilai/AddNilai', [
            'nilaiOptions' => $nilaiSiswa,
            'kelas' => $kelas,
            'mapel' => $mapel,
            'searchterm' => $search,
        ]);
    }


    // Method untuk upsert nilai
    public function update(Request $request)
    {
        $validated = $request->validate([
            'nilai_data' => 'required|array',
            'nilai_data.*.id_nilai' => 'required|exists:nilai,id_nilai',
            'nilai_data.*.nilai_tugas' => 'nullable|integer|min:0|max:100',
            'nilai_data.*.nilai_harian' => 'nullable|integer|min:0|max:100',
            'nilai_data.*.nilai_uts' => 'nullable|integer|min:0|max:100',
            'nilai_data.*.nilai_uas' => 'nullable|integer|min:0|max:100',
        ], [
            'nilai_data.required' => 'Data nilai wajib diisi.',
            'nilai_data.*.id_nilai.required' => 'ID nilai wajib diisi untuk setiap entri.',
            'nilai_data.*.id_nilai.exists' => 'ID nilai tidak valid untuk salah satu entri.',

            'nilai_data.*.nilai_tugas.integer' => 'Nilai tugas harus berupa angka.',
            'nilai_data.*.nilai_tugas.min' => 'Nilai tugas minimal adalah :min.',
            'nilai_data.*.nilai_tugas.max' => 'Nilai tugas maksimal adalah :max.',

            'nilai_data.*.nilai_harian.integer' => 'Nilai harian harus berupa angka.',
            'nilai_data.*.nilai_harian.min' => 'Nilai harian minimal adalah :min.',
            'nilai_data.*.nilai_harian.max' => 'Nilai harian maksimal adalah :max.',

            'nilai_data.*.nilai_uts.integer' => 'Nilai UTS harus berupa angka.',
            'nilai_data.*.nilai_uts.min' => 'Nilai UTS minimal adalah :min.',
            'nilai_data.*.nilai_uts.max' => 'Nilai UTS maksimal adalah :max.',

            'nilai_data.*.nilai_uas.integer' => 'Nilai UAS harus berupa angka.',
            'nilai_data.*.nilai_uas.min' => 'Nilai UAS minimal adalah :min.',
            'nilai_data.*.nilai_uas.max' => 'Nilai UAS maksimal adalah :max.',
        ]);


        DB::beginTransaction();

        try {

            $nilaiPertama = Nilai::with('mapel_siswa_guru')
                ->findOrFail($validated['nilai_data'][0]['id_nilai']);

            $mapelSiswaGuru = $nilaiPertama->mapel_siswa_guru;
            if (!$mapelSiswaGuru) {
                throw new \Exception('Data kelas/mapel tidak ditemukan untuk nilai ini.');
            }

            foreach ($validated['nilai_data'] as $nilai) {
                $nilaiTugas = $nilai['nilai_tugas'];
                $nilaiHarian = $nilai['nilai_harian'];
                $nilaiUts = $nilai['nilai_uts'];
                $nilaiUas = $nilai['nilai_uas'];

                // Cek jika ada nilai komponen yang null atau kosong
                if (
                    is_null($nilaiTugas) || $nilaiTugas === '' ||
                    is_null($nilaiHarian) || $nilaiHarian === '' ||
                    is_null($nilaiUts) || $nilaiUts === '' ||
                    is_null($nilaiUas) || $nilaiUas === ''
                ) {
                    $nilaiAkhir = null;
                } else {
                    // Semua nilai terisi, hitung nilai akhir
                    $totalNilai = $nilaiTugas + $nilaiHarian + $nilaiUts + $nilaiUas;
                    $nilaiAkhir = $totalNilai / 4;
                }

                Nilai::where('id_nilai', $nilai['id_nilai'])->update([
                    'nilai_tugas' => $nilaiTugas,
                    'nilai_harian' => $nilaiHarian,
                    'nilai_uts' => $nilaiUts,
                    'nilai_uas' => $nilaiUas,
                    'nilai_akhir' => $nilaiAkhir,
                ]);
            }

            DB::commit();

            $user = $request->user(); // Ambil user login

            // Redirect berdasarkan role
            return redirect()->route(
                $user->role === 'guru' ? 'guru.nilai.detail' : 'admin.nilai.detail',
                [
                    'id_kelas' => $mapelSiswaGuru->id_kelas,
                    'id_mapel' => $mapelSiswaGuru->id_mapel
                ]
            )->with('message', 'Nilai berhasil diperbarui!')->with('status', 'success');
        } catch (\Exception $e) {
            DB::rollBack();

            return redirect()->back()
                ->with('message', 'Gagal menyimpan nilai: ' . $e->getMessage())
                ->with('status', 'error');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Nilai $nilai)
    {
        try {
            $nilai->delete();
            return back()->with('message', 'Data nilai berhasil diperbarui!')
                ->with('status', 'success');
        } catch (\Exception $e) {
            return back()->with('message', $e->getMessage())
                ->with('status', 'error');
        }
    }
}
