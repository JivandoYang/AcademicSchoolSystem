<?php

namespace App\Http\Controllers;

use App\Models\Guru;
use App\Models\User;
use App\Models\Kelas;
use App\Models\Siswa;
use App\Models\Presensi;
use App\Models\TahunAjaran;
use App\Models\MapelSiswaGuru;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function adminDashboard()
    {
        // Ambil data jumlah entitas
        $siswaCount = 0;
        $guruCount = Guru::count();
        $adminCount = User::where('role', 'admin')->count();

        // Ambil tahun ajaran aktif
        $tahunAjaranAktif = TahunAjaran::active()->first();

        // Inisialisasi default
        $kelasCount = 0;
        $presensiChartData = [];
        $nilaiChartData = [];

        if ($tahunAjaranAktif) {
            $kelasAktif = Kelas::where('id_tahun_ajaran', $tahunAjaranAktif->id_tahun_ajaran)
                ->withCount('siswa')
                ->get();

            $kelasCount = $kelasAktif->count();
            $siswaCount = $kelasAktif->sum('siswa_count');
        }

        // Ambil semua tahun ajaran untuk grafik presensi dan nilai (tidak hanya yang aktif)
        $tahunAjaranList = TahunAjaran::all();

        foreach ($tahunAjaranList as $tahunAjaran) {
            $presensiChartData[] = [
                'id' => $tahunAjaran->id_tahun_ajaran,
                'label' => $tahunAjaran->nama_tahun_ajaran . ' - ' . $tahunAjaran->semester,
                'data' => $this->getPresensiChartData($tahunAjaran->id_tahun_ajaran),
            ];

            $nilaiChartData[] = [
                'id' => $tahunAjaran->id_tahun_ajaran,
                'label' => $tahunAjaran->nama_tahun_ajaran . ' - ' . $tahunAjaran->semester,
                'data' => $this->getNilaiChartData($tahunAjaran->id_tahun_ajaran),
            ];
        }

        // Return ke Inertia
        return inertia('Admin/Dashboard', [
            'counts' => [
                ['label' => 'Siswa', 'value' => $siswaCount],
                ['label' => 'Kelas', 'value' => $kelasCount],
                ['label' => 'Guru', 'value' => $guruCount],
                ['label' => 'Admin', 'value' => $adminCount],
            ],
            'presensiChart' => $presensiChartData,
            'nilaiChart' => $nilaiChartData ?? [],
        ]);
    }


    /**
     * Mengambil data untuk grafik presensi per kelas.
     *
     * @param int $tahunAjaranId
     * @return array
     */
    private function getPresensiChartData(int $tahunAjaranId): array
    {
        $presensiData = [];
        $kelasList = Kelas::where('id_tahun_ajaran', $tahunAjaranId)->get();

        if ($kelasList->isEmpty()) {
            return $presensiData;
        }

        foreach ($kelasList as $kelas) {
            $presensiPerBulan = Presensi::select(
                DB::raw('MONTH(tanggal) as bulan_angka'),
                DB::raw('DATE_FORMAT(tanggal, "%M") as nama_bulan'),
                DB::raw("SUM(CASE WHEN status = 'Hadir' THEN 1 ELSE 0 END) as total_hadir"),
                DB::raw("COUNT(*) as total_presensi")
            )
                ->whereHas('mapel_siswa_guru', function ($query) use ($kelas) {
                    $query->where('id_kelas', $kelas->id_kelas);
                })
                ->groupBy(DB::raw('MONTH(tanggal)'), DB::raw('DATE_FORMAT(tanggal, "%M")'))
                ->orderBy(DB::raw('MONTH(tanggal)'))
                ->get();

            $labels = $presensiPerBulan->pluck('nama_bulan');
            $values = $presensiPerBulan->map(function ($item) {
                return ($item->total_presensi == 0) ? 0 : round(($item->total_hadir / $item->total_presensi) * 100, 2);
            });

            $presensiData[] = [
                'kelas' => $kelas->nama_kelas,
                'labels' => $labels,
                'data' => $values,
            ];
        }

        return $presensiData;
    }

    /**
     * Mengambil data untuk grafik nilai rata-rata per kelas dengan perhitungan progresif.
     *
     * @param int $tahunAjaranId
     * @return array
     */
    private function getNilaiChartData(int $tahunAjaranId): array
    {
        $nilaiChartData = [];

        // Ambil semua kelas pada tahun ajaran tsb
        $kelasList = Kelas::where('id_tahun_ajaran', $tahunAjaranId)->get();

        foreach ($kelasList as $kelas) {
            // Ambil semua mapel_siswa_guru untuk kelas ini
            $mapelSiswaGuruList = MapelSiswaGuru::where('id_kelas', $kelas->id_kelas)
                ->with('nilai')
                ->get();

            $siswaScores = [];

            foreach ($mapelSiswaGuruList as $msg) {
                if ($msg->nilai) {
                    $nilai = $msg->nilai;

                    $components = [
                        $nilai->nilai_tugas,
                        $nilai->nilai_harian,
                        $nilai->nilai_uts,
                        $nilai->nilai_uas,
                    ];

                    // Cek kalau semua null, skip
                    if (collect($components)->every(fn($v) => is_null($v))) {
                        continue;
                    }

                    // Ubah null jadi 0
                    $scores = array_map(fn($v) => $v ?? 0, $components);

                    $avg = array_sum($scores) / count($scores);
                    $siswaScores[] = $avg;
                }
            }

            $classAverage = count($siswaScores) > 0
                ? round(array_sum($siswaScores) / count($siswaScores), 2)
                : 0;

            $nilaiChartData[] = [
                'kelas' => $kelas->nama_kelas,
                'average_score' => $classAverage,
            ];
        }

        return array_filter($nilaiChartData, fn($item) => $item['average_score'] > 0);
    }
}
