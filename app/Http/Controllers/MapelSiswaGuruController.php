<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\Nilai;
use App\Models\Siswa;
use Illuminate\Support\Str;
use App\Models\TahunAjaran;
use Illuminate\Http\Request;
use App\Models\MataPelajaran;
use App\Models\MapelSiswaGuru;

class MapelSiswaGuruController extends Controller
{
    public function index(Request $request)
    {
        $validated = $request->validate([
            'id_mapel' => 'nullable|string',
            'nama_kelas' => 'nullable|string', // ganti dari id_kelas
            'search' => 'nullable|string',
        ]);

        $selectedMapel = $validated['id_mapel'] ?? '';
        $selectedNamaKelas = $validated['nama_kelas'] ?? '';
        $search = $validated['search'] ?? '';
        $status = $request->filter_status === null
            ? true
            : ($request->filter_status === 'new' ? true : false);

        $tahunAjaranAktif = TahunAjaran::select('id_tahun_ajaran', 'semester')
            ->where('status', true)
            ->first();

        $mapelSiswaGuru = MapelSiswaGuru::with([
        'siswa:nis,nama_siswa,agama',
        'kelas:id_kelas,nama_kelas,id_tahun_ajaran',
        'kelas.tahunajaran:id_tahun_ajaran,status',
        'guru:id_guru,nama_guru',
        'mapel:id_mapel,nama_pelajaran',
        'mapel.gurus',
        ])
        ->when($selectedMapel, fn($q) =>
            $q->whereIn('id_mapel', explode(',', $selectedMapel))
        )
        ->when($selectedNamaKelas, fn($q) =>
            $q->whereHas('kelas', fn($sub) =>
                $sub->where('nama_kelas', $selectedNamaKelas)
            )
        )
        ->when($search, fn($q) =>
            $q->whereHas('siswa', fn($s) =>
                $s->where('nama_siswa', 'like', "%{$search}%")
            )
        )
        ->whereHas('kelas.tahunajaran', fn($q) =>
            $q->where('status', $status)
        )
        ->orderByDesc('id_mapel_siswa_guru')
        ->paginate(10)
        ->withQueryString();

        $mapelOptions = MataPelajaran::select('id_mapel', 'nama_pelajaran')->get();

        // Ambil semua kelas yang match dengan tahun ajaran status yang difilter
        $kelasOptionsRaw = $selectedMapel
            ? Kelas::whereHas('siswa.mapelSiswaGuru', fn($q) => $q->where('id_mapel', $selectedMapel))
            ->whereHas('tahunajaran', fn($q) => $q->where('status', $status))
            ->select('nama_kelas')
            ->get()
            : Kelas::whereHas('tahunajaran', fn($q) => $q->where('status', $status))
            ->select('nama_kelas')
            ->get();

        // Buat unique berdasarkan nama_kelas
        $kelasOptions = $kelasOptionsRaw->unique('nama_kelas')->values();

        return inertia('Admin/Kurikulum/Mengajar/index', [
            'mapelSiswaGuru' => $mapelSiswaGuru,
            'mapelOptions' => $mapelOptions,
            'kelasOptions' => $kelasOptions,
            'filters' => [
                'id_mapel' => $request->id_mapel ?? '',
                'nama_kelas' => $request->nama_kelas ?? '',
                'filter_status' => $request->filter_status,
            ],
            'tahun_ajaran_aktif' => $tahunAjaranAktif,
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nis' => 'required|exists:siswa,nis',
            'id_mapel' => 'required|exists:mata_pelajaran,id_mapel',
        ]);

        $siswa = Siswa::where('nis', $request->nis)->firstOrFail();

        $existing = MapelSiswaGuru::where('nis', $siswa->nis)
            ->where('id_mapel', $request->id_mapel)
            ->first();

        if ($existing) {
            return back()->with('error', 'Siswa sudah mengambil mata pelajaran ini');
        }

        MapelSiswaGuru::create([
            'nis' => $siswa->nis,
            'id_mapel' => $request->id_mapel,
            'id_kelas' => $siswa->id_kelas,
            'id_guru' => null, // default null
        ]);

        return back();
    }


    public function edit(Request $request, MapelSiswaGuru $mapelsiswaguru)
    {
        $validated = $request->validate([
            'id_mapel' => 'nullable|string',
        ]);

        // Load relasi untuk mapel_siswa_guru
        $mapelsiswaguru->load([
            'siswa:nis,nama_siswa',
            'kelas:id_kelas,nama_kelas',
            'mapel:id_mapel,nama_pelajaran',
            'guru:id_guru,nama_guru',
        ]);

        $selectedMapel = $validated['id_mapel'] ?? $mapelsiswaguru->id_mapel;
        $mapelOptions = MataPelajaran::select('id_mapel', 'nama_pelajaran')->get();
        $guruOptions = [];

        if ($selectedMapel) {
            $mapel = MataPelajaran::with('gurus')->find($selectedMapel);
            if ($mapel) {
                $guruOptions = $mapel->gurus->map(function ($guru) {
                    return [
                        'id_guru' => $guru->id_guru,
                        'nama_guru' => $guru->nama_guru,
                    ];
                })->values();
            }
        }

        return inertia('Admin/Kurikulum/Mengajar/EditAjaran', [
            'mapelSiswaGuru' => $mapelsiswaguru,
            'mapelOptions' => $mapelOptions,
            'guruOptions' => $guruOptions,
            'selectedMapel' => $selectedMapel,
        ]);
    }



    public function update(Request $request, MapelSiswaGuru $mapelsiswaguru)
    {
        $request->validate([
            'nis' => 'required|exists:siswa,nis',
            'id_kelas' => 'required|exists:kelas,id_kelas',
            'id_mapel' => 'required|exists:mata_pelajaran,id_mapel',
            'id_guru' => 'nullable|exists:guru,id_guru',
        ]);
        $mapelsiswaguru->update($request->only(['nis', 'id_kelas', 'id_mapel',  'id_guru']));
        return redirect()->route('admin.mengajar.index')
            ->with('message', 'Berhasil mengubah data ajaran!')
            ->with('status', 'success');
    }

    public function setGuruPengajar(Request $request, MapelSiswaGuru $mapelsiswaguru)
    {
        $request->validate([
            'id_guru' => 'required|exists:guru,id_guru',
        ]);

        $mapelsiswaguru->update([
            'id_guru' => $request->id_guru
        ]);

        // Buat data nilai kosong kalau belum ada
        Nilai::firstOrCreate([
            'id_mapel_siswa_guru' => $mapelsiswaguru->id_mapel_siswa_guru,
        ], [
            'nilai_tugas' => null,
            'nilai_harian' => null,
            'nilai_uts' => null,
            'nilai_uas' => null,
            'nilai_akhir' => null,
        ]);

        // Kalau sudah diset, hanya update biasa
        $mapelsiswaguru->update([
            'id_guru' => $request->id_guru
        ]);

        return back()->with('success', 'Guru pengajar berhasil di set');
    }

    public function duplicateMapelToGenap()
    {
        $tahunGenap = TahunAjaran::where('status', true)
            ->where('semester', 'Genap')
            ->first();

        if (!$tahunGenap) {
            return back()->with('message', 'Tahun ajaran semester Genap belum diset')
                ->with('status', 'error');
        }

        $tahunGanjil = TahunAjaran::where('nama_tahun_ajaran', $tahunGenap->nama_tahun_ajaran)
            ->where('semester', 'Ganjil')
            ->first();

        if (!$tahunGanjil) {
            return back()->with('message', 'Tahun ajaran Ganjil sebelumnya belum diset')
                ->with('status', 'error');
        }

        $kelasGenap = Kelas::where('id_tahun_ajaran', $tahunGenap->id_tahun_ajaran)->get();
        $totalDicopy = 0;

        foreach ($kelasGenap as $kelasBaru) {
            $kelasGanjil = Kelas::where('nama_kelas', $kelasBaru->nama_kelas)
                ->where('id_tahun_ajaran', $tahunGanjil->id_tahun_ajaran)
                ->first();
            if (!$kelasGanjil) continue;

            $siswaList = $kelasBaru->siswa;
            foreach ($siswaList as $siswa) {
                $sudahAda = MapelSiswaGuru::where('nis', $siswa->nis)
                    ->where('id_kelas', $kelasBaru->id_kelas)
                    ->exists();
                if ($sudahAda) continue;

                $mapelSebelumnya = MapelSiswaGuru::where('nis', $siswa->nis)
                    ->where('id_kelas', $kelasGanjil->id_kelas)
                    ->get();

                foreach ($mapelSebelumnya as $mapel) {
                    MapelSiswaGuru::create([
                        'nis' => $siswa->nis,
                        'id_kelas' => $kelasBaru->id_kelas,
                        'id_mapel' => $mapel->id_mapel,
                    ]);
                    $totalDicopy++;
                }
            }
        }

        return back()->with('message', $totalDicopy > 0
            ? "Berhasil menyalin $totalDicopy mata pelajaran ke semester Genap."
            : "Semua mata pelajaran sudah disalin sebelumnya.")
            ->with('status', $totalDicopy > 0 ? 'success' : 'info');
    }


    public function setMapelWajibKelas10()
    {
        $tahunGanjil = TahunAjaran::where('status', true)
            ->where('semester', 'Ganjil')
            ->first();

        if (!$tahunGanjil) {
            return back()->with('message', 'Tahun ajaran semester Ganjil belum diset')
                ->with('status', 'error');
        }

        $kelasList = Kelas::with('siswa')
            ->where('id_tahun_ajaran', $tahunGanjil->id_tahun_ajaran)
            ->where('nama_kelas', 'like', '10%')
            ->get();

        if ($kelasList->isEmpty()) {
            return back()->with('message', 'Tidak ada kelas 10 yang ditemukan')
                ->with('status', 'error');
        }

        $totalDiset = 0;

        foreach ($kelasList as $kelas) {
            $namaKelas = $kelas->nama_kelas;

            if (!Str::startsWith($namaKelas, '10')) {
                continue; // bukan kelas 10
            }

            // Tentukan IPA / IPS
            if (Str::contains($namaKelas, 'IPA')) {
                $kelasNormal = '10 IPA';
            } elseif (Str::contains($namaKelas, 'IPS')) {
                $kelasNormal = '10 IPS';
            } else {
                continue; // format nama kelas tak dikenal
            }

            /* ----------------------------------------------------------
         * 1) Mapel wajib UMUM (bukan Pendidikan Agama …)
         * -------------------------------------------------------- */
            $mapelUmum = MataPelajaran::where('status', 1)
                ->where(function ($q) use ($kelasNormal) {
                    $q->whereRaw('FIND_IN_SET(?, tingkat)', [$kelasNormal])   // spesifik IPA/IPS
                        ->orWhereRaw('FIND_IN_SET(?, tingkat)', ['10']);        // mapel umum 10
                })
                ->where('nama_pelajaran', 'not like', 'Pendidikan Agama%')
                ->pluck('id_mapel');                        // Collection

            /* ----------------------------------------------------------
         * 2) Proses tiap siswa: tambahkan mapel agama sesuai agamanya
         * -------------------------------------------------------- */
            foreach ($kelas->siswa as $siswa) {

                // pola LIKE berdasarkan kolom `agama` siswa
                // contoh: 'Pendidikan Agama Islam%' , 'Pendidikan Agama Katolik%'
                $polaAgama  = 'Pendidikan Agama ' . $siswa->agama . '%';

                $mapelAgama = MataPelajaran::where('status', 1)
                    ->where(function ($q) use ($kelasNormal) {
                        $q->whereRaw('FIND_IN_SET(?, tingkat)', [$kelasNormal])
                            ->orWhereRaw('FIND_IN_SET(?, tingkat)', ['10']);
                    })
                    ->where('nama_pelajaran', 'like', $polaAgama)
                    ->pluck('id_mapel');                
                    
                // Gabungkan umum + agama (hilangkan duplikat)
                $daftarMapel = $mapelUmum->merge($mapelAgama)->unique();

                // Insert ke mapel_siswa_guru jika belum ada
                foreach ($daftarMapel as $idMapel) {
                    $sudahAda = MapelSiswaGuru::where('nis', $siswa->nis)
                        ->where('id_kelas', $kelas->id_kelas)
                        ->where('id_mapel', $idMapel)
                        ->exists();

                    if (!$sudahAda) {
                        MapelSiswaGuru::create([
                            'nis'      => $siswa->nis,
                            'id_kelas' => $kelas->id_kelas,
                            'id_mapel' => $idMapel,
                            'id_guru'  => null,
                        ]);
                        $totalDiset++;
                    }
                }
            }
        }

        return back()->with('message', $totalDiset > 0
            ? "Berhasil menyetel $totalDiset mata pelajaran wajib ke siswa kelas 10."
            : "Semua siswa kelas 10 sudah disetel mapel wajib sebelumnya.")
            ->with('status', $totalDiset > 0 ? 'success' : 'info');
    }


    public function destroy(MapelSiswaGuru $mapelsiswaguru)
    {
        if ($mapelsiswaguru->nilai) {
            $mapelsiswaguru->nilai->delete();
        }

        $mapelsiswaguru->delete();

        return back()->with('message', 'Data guru berhasil dihapus!')
            ->with('status', 'success');
    }
}
