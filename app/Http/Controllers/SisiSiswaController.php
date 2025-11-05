<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\Nilai;
use App\Models\Tryout;
use App\Models\TahunAjaran;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\MataPelajaran;
use App\Models\MapelSiswaGuru;
use Illuminate\Support\Facades\DB;

class SisiSiswaController extends Controller
{
    public function index(Request $request)
    {
        $siswa = $request->user()->siswa;
        $nilai       = $this->nilaiRadarChart($siswa);
        $rataNilaiSiswa  = $nilai->avg('nilai_akhir');
        $peluangSNBP = $this->peluangSNBP($rataNilaiSiswa);
        $tryout = $this->tryoutRadarChart($siswa);
        $leaderboard = $this->leaderboard($siswa);
        $nilaiAll =  $this->nilaiSepanjangTahun($siswa);

        $latestTryout = Tryout::where('nis', $siswa->nis)->orderByDesc('periode')->first();

        return inertia('Siswa/Dashboard', [
            'nilai' => $nilai,
            'tryout' => $tryout,
            'leaderboard' => $leaderboard,
            'nilaiAll' => $nilaiAll,
            'peluangSNBP' => $peluangSNBP,
            'latestTryout' => $latestTryout
        ]);
    }


    public function tryoutRadarChart($siswa)
    {
        $tryoutTerbaru = $siswa->tryout()->with('jenisKemampuan')
            ->orderByDesc('periode')
            ->first();

        if (!$tryoutTerbaru) {
            return [];
        }

        return $tryoutTerbaru->jenisKemampuan->map(function ($item) {
            return [
                'nama_kemampuan' => $item->nama_kemampuan,
                'nilai_kemampuan' => $item->pivot->nilai_kemampuan,
            ];
        });
    }


    public function nilaiRadarChart($siswa)
    {
        return Nilai::with(['mapel_siswa_guru.mapel', 'mapel_siswa_guru.kelas.tahunajaran'])
            ->whereHas('mapel_siswa_guru.kelas.tahunajaran', function ($query) {
                $query->where('status', true);
            })
            ->whereHas('mapel_siswa_guru', function ($q) use ($siswa) {
                $q->where('nis', $siswa->nis);
            })
            ->get()
            ->map(function ($item) {
                $nilaiList = [
                    $item->nilai_tugas,
                    $item->nilai_harian,
                    $item->nilai_uts,
                    $item->nilai_uas
                ];
                $isi = collect($nilaiList)->filter(fn($n) => $n !== null);
                $count = $isi->count();
                $nilaiFinal = null;

                if ($count === 4) {
                    $nilaiFinal = $item->nilai_akhir;
                } else {
                    if ($count > 0) {
                        $nilaiFinal = round($isi->sum() / $count, 2);
                    } else {
                        $nilaiFinal = null;    // semua null
                    }
                }

                return [
                    'kode_nama' => $item->mapel_siswa_guru->mapel->kode_nama ?? '-',
                    'nama_pelajaran' => $item->mapel_siswa_guru->mapel->nama_pelajaran ?? '-',
                    'nilai_akhir' => $nilaiFinal,
                ];
            });
    }

    public function leaderboard()
    {
        // Ambil periode terbaru
        $latestPeriode = Tryout::max('periode');

        if (!$latestPeriode) {
            return [];
        }

        // Ambil semua tryout dari periode tersebut
        $tryoutIds = Tryout::where('periode', $latestPeriode)->pluck('id_tryout');

        // Ambil top 3 nilai per jenis_kemampuan dari semua tryout di periode itu
        $topScores = DB::table('jenis_kemampuan_tryout')
            ->join('jenis_kemampuan', 'jenis_kemampuan.id_kemampuan', '=', 'jenis_kemampuan_tryout.id_kemampuan')
            ->whereIn('jenis_kemampuan_tryout.id_tryout', $tryoutIds)
            ->select('jenis_kemampuan.nama_kemampuan', 'jenis_kemampuan_tryout.nilai_kemampuan')
            ->orderBy('jenis_kemampuan.nama_kemampuan')
            ->get()
            ->groupBy('nama_kemampuan')
            ->map(function ($group) {
                return $group->pluck('nilai_kemampuan')->sortDesc()->take(3)->values();
            });

        // Susun struktur untuk chart.js
        $labels = $topScores->keys()->values();

        $top1 = [];
        $top2 = [];
        $top3 = [];

        foreach ($topScores as $scores) {
            $top1[] = $scores[0] ?? null;
            $top2[] = $scores[1] ?? null;
            $top3[] = $scores[2] ?? null;
        }

        return [
            'labels' => $labels,
            'datasets' => [
                ['label' => 'Top 1', 'data' => $top1],
                ['label' => 'Top 2', 'data' => $top2],
                ['label' => 'Top 3', 'data' => $top3],
            ],
        ];
    }

    public function nilaiSepanjangTahun($siswa)
    {
        // Ambil semua nilai matapelajaran untuk siswa, tanpa filter nilai lengkap dulu
        $nilaiData = Nilai::with([
            'mapel_siswa_guru.kelas.tahunajaran:id_tahun_ajaran,nama_tahun_ajaran,semester',
        ])
            ->whereHas('mapel_siswa_guru', function ($q) use ($siswa) {
                $q->where('nis', $siswa->nis)
                    ->whereHas('kelas.tahunajaran');
            })
            ->get();

        // Group berdasarkan tahun ajaran + semester
        $grouped = $nilaiData->groupBy(function ($item) {
            $tahunAjaran = $item->mapel_siswa_guru->kelas->tahunajaran;

            // Ambil dua angka terakhir dari tahun awal dan akhir
            if (preg_match('/(\d{4})\/(\d{4})/', $tahunAjaran->nama_tahun_ajaran, $matches)) {
                $start = substr($matches[1], -2); // "24"
                $end = substr($matches[2], -2);   // "25"
                $shortLabel = "{$start}/{$end}";
            } else {
                $shortLabel = $tahunAjaran->nama_tahun_ajaran; // fallback jika format aneh
            }

            return "{$shortLabel} - {$tahunAjaran->semester}";
        });


        $result = [];

        foreach ($grouped as $label => $items) {
            $totalMapel = $items->count(); // jumlah matapelajaran pada tahun ajaran ini
            $lengkapMapel = $items->filter(function ($nilai) {
                return $nilai->nilai_harian !== null && $nilai->nilai_harian > 0
                    && $nilai->nilai_tugas !== null && $nilai->nilai_tugas > 0
                    && $nilai->nilai_uts !== null && $nilai->nilai_uts > 0
                    && $nilai->nilai_uas !== null && $nilai->nilai_uas > 0;
            })->count();

            // Jika semua matapelajaran lengkap (total == lengkap)
            if ($totalMapel === $lengkapMapel && $totalMapel > 0) {
                $result[] = [
                    'tahun_ajaran' => $label,
                    'nilai_akhir' => round($items->avg('nilai_akhir'), 2),
                ];
            }
        }

        return $result;
    }

    public function nilai(Request $request)
    {
        $siswa = $request->user()->siswa;

        $validated = $request->validate([
            'id_kelas' => 'nullable|string',
        ]);

        $kelasOptions = Kelas::whereHas('mapelSiswaGuru', function ($query) use ($siswa) {
            $query->where('nis', $siswa->nis);
        })
            ->with('tahunajaran:id_tahun_ajaran,semester')
            ->select('id_kelas', 'nama_kelas', 'id_tahun_ajaran')
            ->get()
            ->map(function ($kelas) {
                return [
                    'id_kelas' => $kelas->id_kelas,
                    'label' => "{$kelas->nama_kelas} ({$kelas->tahunajaran->semester})",
                ];
            });

        $defaultKelas = $kelasOptions->last();
        $selectedKelas = $validated['id_kelas'] ?? ($defaultKelas['id_kelas'] ?? null);

        $nilais = $siswa->mapelSiswaGuru()
            ->with([
                'mapel:id_mapel,nama_pelajaran',
                'guru:id_guru,nama_guru',
                'nilai:id_mapel_siswa_guru,nilai_tugas,nilai_harian,nilai_uts,nilai_uas,nilai_akhir',
            ])
            ->when($selectedKelas, function ($query) use ($selectedKelas) {
                $query->where('id_kelas', $selectedKelas);
            })
            ->paginate(10)->withQueryString();

        return inertia('Siswa/SiswaNilai', [
            'nilais' => $nilais,
            'kelasOptions' => $kelasOptions,
            'selectedKelas' => $selectedKelas,
        ]);
    }

    public function presensi(Request $request)
    {
        $siswa = $request->user()->siswa;

        $validated = $request->validate([
            'id_kelas' => 'nullable|string',
        ]);

        $kelasOptions = Kelas::whereHas('mapelSiswaGuru', fn($q) => $q->where('nis', $siswa->nis))
            ->with('tahunajaran:id_tahun_ajaran,semester')
            ->select('id_kelas', 'nama_kelas', 'id_tahun_ajaran')
            ->get()
            ->map(fn($k) => [
                'id_kelas' => $k->id_kelas,
                'label' => "{$k->nama_kelas} ({$k->tahunajaran->semester})",
            ]);

        $defaultKelas = $kelasOptions->last();
        $selectedKelas = $validated['id_kelas'] ?? ($defaultKelas ? $defaultKelas['id_kelas'] : null);

        $presensi = $siswa->mapelSiswaGuru()
            ->with([
                'mapel:id_mapel,nama_pelajaran',
                'guru:id_guru,nama_guru',
                'presensi:id_presensi,id_mapel_siswa_guru,tanggal,status,keterangan',
            ])
            ->when($selectedKelas, fn($q) => $q->where('id_kelas', $selectedKelas))
            ->paginate(10)
            ->withQueryString();

        $presensi->getCollection()->transform(function ($item) {
            $total = $item->presensi->count();
            $hadir = $item->presensi->where('status', 'hadir')->count();
            $item->persentase_hadir = $total ? round($hadir / $total * 100) : 0;
            return $item;
        });

        return inertia('Siswa/SiswaPresensi', [
            'presensi' => $presensi,
            'kelasOptions' => $kelasOptions,
            'selectedKelas' => $selectedKelas,
        ]);
    }

    public function prestasi(Request $request)
    {
        $siswa = $request->user()->siswa;

        $prestasis = $siswa->prestasi()->paginate(10);

        return inertia('Siswa/SiswaPrestasi', [
            'prestasis' => $prestasis,
        ]);
    }

    public function tryout(Request $request)
    {
        $siswa = $request->user()->siswa;

        $tryouts = $siswa->tryout()
            ->with('jenisKemampuan')
            ->paginate(10);

        return inertia('Siswa/SiswaTryouts', [
            'tryouts' => $tryouts,
        ]);
    }

    public function peluangSNBP(?float $rataNilaiSiswa)
    {
        /* ---------- 1. Pastikan siswa punya rata‑rata ---------- */
        if ($rataNilaiSiswa === null) {
            return [
                'nilai_rapor_siswa' => null,
                'rata_rata_top_40'  => null,
                'peluang_snbp'      => null,
            ];
        }

        /* ---------- 2. Tahun ajaran non‑aktif (terbaru) -------- */
        $semesterSebelumnya = TahunAjaran::inactive()
            ->orderByDesc('id_tahun_ajaran')
            ->first();

        if (!$semesterSebelumnya) {
            return [
                'nilai_rapor_siswa' => round($rataNilaiSiswa, 2),
                'rata_rata_top_40'  => null,
                'peluang_snbp'      => null,
            ];
        }

        /* ---------- 3. Kumpulkan id_kelas kelas 12 ------------- */
        $kelas12 = Kelas::where('nama_kelas', 'like', '12%')
            ->where('id_tahun_ajaran', $semesterSebelumnya->id_tahun_ajaran)
            ->pluck('id_kelas');

        /* ---------- 4. Hitung AVG nilai_akhir per‑siswa -------- */
        $semuaNilai = DB::table('nilai as n')
            ->join(
                'mapel_siswa_guru as msg',
                'n.id_mapel_siswa_guru',
                '=',
                'msg.id_mapel_siswa_guru'
            )->whereIn('msg.id_kelas', $kelas12)
            ->groupBy('msg.nis')
            ->selectRaw('msg.nis, AVG(n.nilai_akhir) as avg_nilai')
            ->get();

        $avgPerSiswa = $semuaNilai
            ->pluck('avg_nilai')            // ambil hanya nilainya
            ->filter();                     // buang null kalau ada

        if ($avgPerSiswa->isEmpty()) {
            return [
                'nilai_rapor_siswa' => round($rataNilaiSiswa, 2),
                'rata_rata_top_40'  => null,
                'peluang_snbp'      => null,
            ];
        }

        /* ---------- 5. Ambil Top 40 % lalu rata‑ratanya -------- */
        $top40Percent   = $avgPerSiswa
            ->sortDesc()
            ->take(ceil($avgPerSiswa->count() * 0.40));

        $nilaiRataTop40 = $top40Percent->avg();

        if (!$nilaiRataTop40 || $nilaiRataTop40 <= 0) {
            return [
                'nilai_rapor_siswa' => round($rataNilaiSiswa, 2),
                'rata_rata_top_40'  => null,
                'peluang_snbp'      => null,
            ];
        }

        /* ---------- 6. Hitung peluang siswa ------------------- */
        $peluang = ($rataNilaiSiswa >= $nilaiRataTop40)
            ? 100
            : round(($rataNilaiSiswa / $nilaiRataTop40) * 100, 1);

        /* ---------- 7. Kembalikan hasil akhir ----------------- */
        return [
            'nilai_rapor_siswa' => round($rataNilaiSiswa, 2),
            'rata_rata_top_40'  => round($nilaiRataTop40, 2),
            'peluang_snbp'      => $peluang,
        ];
    }

    public function pilihMatapelajaran(Request $request)
    {
        /* ---------- 0. Data dasar siswa & kelas ---------------- */
        $siswa = $request->user()->siswa->load('kelas.tahunAjaran');
        $kelas = $siswa->kelas;
        $agama = Str::title(Str::lower($siswa->agama));  // normalisasi: Islam, Kristen, …

        /* ---------- 1. Nama tahun ajaran aktif ----------------- */
        $namaTahunAjaran = $kelas->tahunAjaran->nama_tahun_ajaran ?? null;

        /* ---------- 2. Semua id_kelas siswa di TA tsb ---------- */
        $kelasSamaTahun = $siswa->kelas()
            ->whereHas('tahunAjaran', fn($q) => $q->where('nama_tahun_ajaran', $namaTahunAjaran))
            ->pluck('id_kelas');

        /* ---------- 3. Mapel yg sudah dipilih siswa ------------ */
        $terpilihMapelIds = MapelSiswaGuru::where('nis', $siswa->nis)
            ->whereIn('id_kelas', $kelasSamaTahun)
            ->pluck('id_mapel')
            ->toArray();

        /* ---------- 4. Tentukan token kelas umum & jurusan ----- */
        $namaKelas   = $kelas->nama_kelas ?? '';        // ex: "11 IPA 2"
        $kelasUmum   = null;                            // "10" | "11" | "12"
        $kelasNormal = null;                            // "10 IPA" | "11 IPS" | dll.

        if (preg_match('/^(10|11|12)/', $namaKelas, $m)) {
            $kelasUmum = $m[1];                         // token umum

            if (Str::contains($namaKelas, 'IPA')) {
                $kelasNormal = $kelasUmum . ' IPA';
            } elseif (Str::contains($namaKelas, 'IPS')) {
                $kelasNormal = $kelasUmum . ' IPS';
            } else {
                $kelasNormal = $kelasUmum;              // tidak ada jurusan eksplisit
            }
        } else {
            // nama kelas tak sesuai pola, aman‑aman saja → tampilkan kosong
            return inertia('Siswa/PilihMatapelajaran', [
                'mapels'           => collect(),
                'terpilihMapelIds' => $terpilihMapelIds,
            ]);
        }

        /* ---------- 5. Ambil daftar mapel ---------------------- */
        $mapels = MataPelajaran::where(function ($q) use ($kelasNormal, $kelasUmum) {
            // selalu token umum (10/11/12)
            $q->whereRaw('FIND_IN_SET(?, tingkat)', [$kelasUmum]);

            // token jurusan (10 IPA / 11 IPS …) kalau berbeda dari umum
            if ($kelasNormal !== $kelasUmum) {
                $q->orWhereRaw('FIND_IN_SET(?, tingkat)', [$kelasNormal]);
            }
        })
            ->where(function ($q) use ($agama) {
                // mapel umum
                $q->where('nama_pelajaran', 'not like', 'Pendidikan Agama%')
                    // mapel agama sesuai siswa
                    ->orWhere('nama_pelajaran', 'like', 'Pendidikan Agama ' . $agama . '%');
            })
            ->orderBy('nama_pelajaran')
            ->get();

        /* ---------- 6. Kirim ke Inertia ------------------------ */
        return inertia('Siswa/PilihMatapelajaran', [
            'mapels'           => $mapels,
            'terpilihMapelIds' => $terpilihMapelIds,
        ]);
    }

    public function storeMatapelajaran(Request $request)
    {
        // Validasi input
        $request->validate([
            'matpel_ids' => 'required|array',
            'matpel_ids.*' => 'exists:mata_pelajaran,id_mapel',
        ]);

        // Ambil data siswa yang login
        $siswa = $request->user()->siswa;
        $nis = $siswa->nis;

        // Pastikan relasi 'kelas' dimuat
        $siswa->load('kelas');
        $kelas = $siswa->kelas;
        $id_kelas = $kelas->id_kelas;
        $id_tahun_ajaran = $kelas->id_tahun_ajaran;

        // Cek apakah siswa sudah memilih mapel untuk tahun ajaran ini
        $sudahPilih = MapelSiswaGuru::where('nis', $nis)
            ->where('id_kelas', $id_kelas)
            ->whereHas('kelas', function ($query) use ($id_tahun_ajaran) {
                $query->where('id_tahun_ajaran', $id_tahun_ajaran);
            })
            ->exists();

        if ($sudahPilih) {
            return back()->withErrors([
                'matpel_ids' => 'Anda sudah memilih mata pelajaran untuk tahun ajaran ini.',
            ]);
        }

        // Simpan data mapel yang dipilih
        foreach ($request->input('matpel_ids') as $id_mapel) {
            MapelSiswaGuru::create([
                'nis' => $nis,
                'id_kelas' => $id_kelas,
                'id_mapel' => $id_mapel,
                'id_guru' => null, // Isi nanti jika sudah ada guru
            ]);
        }

        return redirect()->back()
            ->with('message', 'Mata pelajaran berhasil dipilih!')
            ->with('status', 'success');
    }
}
