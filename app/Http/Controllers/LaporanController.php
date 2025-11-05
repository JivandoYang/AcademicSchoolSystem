<?php

namespace App\Http\Controllers;

use App\Models\Guru;
use App\Models\Kelas;
use App\Models\Nilai;
use App\Models\Siswa;
use App\Models\Presensi;
use App\Models\TahunAjaran;
use Illuminate\Http\Request;
use App\Models\MapelSiswaGuru;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class LaporanController extends Controller
{
    public function laporanAdmin(Request $request)
    {
        $selectedTahunAjaran = $request->input('id_tahun_ajaran');
        $selectedKelas = $request->input('id_kelas');

        $tahunAjaranOptions = TahunAjaran::orderBy('nama_tahun_ajaran', 'desc')
            ->orderBy('semester', 'desc')
            ->limit(4)
            ->get();

        $kelasOptions = [];
        $siswaOptions = [];

        if ($selectedTahunAjaran) {
            $kelasOptions = MapelSiswaGuru::with('kelas')
                ->whereHas('kelas', function ($query) use ($selectedTahunAjaran) {
                    $query->where('id_tahun_ajaran', $selectedTahunAjaran);
                })
                ->select('id_kelas')
                ->distinct()
                ->get()
                ->map(function ($item) {
                    return $item->kelas; // Ambil objek kelas dari relasi
                })
                ->unique('id_kelas')
                ->values();
        }

        if ($selectedKelas) {
            $siswaOptions = MapelSiswaGuru::with('siswa')
                ->where('id_kelas', $selectedKelas)
                ->whereHas('kelas', function ($q) use ($selectedTahunAjaran) {
                    $q->where('id_tahun_ajaran', $selectedTahunAjaran);
                })
                ->select('nis')
                ->distinct()
                ->get()
                ->map(function ($item) {
                    return $item->siswa; // Ambil objek siswa
                })
                ->unique('nis')
                ->values();
        }

        return inertia('Admin/LaporanAdmin', [
            'tahunAjaranOptions' => $tahunAjaranOptions,
            'kelasOptions' => $kelasOptions,
            'siswaOptions' => $siswaOptions,
            'selected' => [
                'id_tahun_ajaran' => $selectedTahunAjaran,
                'id_kelas' => $selectedKelas,
            ]
        ]);
    }

    public function laporanGuru()
    {
        // Ambil tahun ajaran aktif beserta kelas dan siswa yang hanya field tertentu
        $tahunAjaran = TahunAjaran::with(['kelas.siswa:nis,nama_siswa,id_kelas'])
            ->active()
            ->first();

        // Kirim ke Inertia/Vue
        return inertia('Guru/LaporanGuru', [
            'tahunAjaran' => $tahunAjaran,
        ]);
    }

    public function cetakLaporanAdmin(Request $request)
    {
        $tahunAjaranId = $request->query('id_tahun_ajaran');
        $kelasId = $request->query('id_kelas');
        $nis = $request->query('nis');
        $komentar = $request->query('komentar'); // ✅ Ambil komentar dari query

        $request->validate([
            'id_kelas' => 'required|exists:kelas,id_kelas',
            'id_tahun_ajaran' => 'required|exists:tahun_ajaran,id_tahun_ajaran',
            'nis' => 'required|exists:siswa,nis',
        ]);

        $nilaiCheck = $this->checkNilai($tahunAjaranId, $kelasId, $nis);
        if ($nilaiCheck instanceof JsonResponse) {
            return $nilaiCheck; // langsung return json error
        }

        $presensiCheck = $this->checkPresensi($tahunAjaranId, $kelasId, $nis);
        if ($presensiCheck instanceof JsonResponse) {
            return $presensiCheck; // langsung return json error
        }

        // 🔽 Ambil data
        $siswa = Siswa::findOrFail($nis);
        $kelas = Kelas::with('guru')->findOrFail($kelasId);
        $tahunAjaran = TahunAjaran::findOrFail($tahunAjaranId);
        $nilai = $this->getNilai($tahunAjaranId, $kelasId, $nis);
        $presensi = $this->getPresensi($tahunAjaranId, $kelasId, $nis);
        $kepsek = Guru::where('isKPL', true)->first();

        // 🔽 Buat PDF
        $pdf = Pdf::loadView('pdf.laporan', compact('siswa', 'kelas', 'nilai', 'presensi', 'tahunAjaran', 'komentar', 'kepsek'));

        // 🔽 Download / stream
        return $pdf->download('Laporan_' . $siswa->nama_siswa . '.pdf');
    }

    public function cetakLaporanGuru(Request $request)
    {
        $kelasId = $request->query('id_kelas');
        $nis = $request->query('nis');
        $komentar = $request->query('komentar');
        $tahunAjaranId = TahunAjaran::active()->value('id_tahun_ajaran');

        $presensiCheck = $this->checkPresensi($tahunAjaranId, $kelasId, $nis);
        if ($presensiCheck instanceof JsonResponse) {
            return $presensiCheck; // langsung return json error
        }

        $nilaiCheck = $this->checkNilai($tahunAjaranId, $kelasId, $nis);
        if ($nilaiCheck instanceof JsonResponse) {
            return $nilaiCheck; // langsung return json error
        }

        // 🔽 Ambil data
        $siswa = Siswa::findOrFail($nis);
        $kelas = Kelas::findOrFail($kelasId);
        $tahunAjaran = TahunAjaran::findOrFail($tahunAjaranId);
        $nilai = $this->getNilai($tahunAjaranId, $kelasId, $nis);
        $presensi = $this->getPresensi($tahunAjaranId, $kelasId, $nis);
        $kepsek = Guru::where('isKPL', true)->first();

        // 🔽 Buat PDF
        $pdf = Pdf::loadView('pdf.laporan', compact('siswa', 'kelas', 'nilai', 'presensi', 'tahunAjaran', 'komentar', 'kepsek'));

        // 🔽 Download / stream
        return $pdf->download('Laporan_' . $siswa->nama_siswa . '.pdf');
    }

    public function cetakLaporanSiswa(Request $request)
    {
        $siswa = $request->user()->siswa;
        if (!$siswa) {
            return response()->json(['message' => 'Data siswa tidak ditemukan'], 404);
        }
        $nis = $siswa->nis;
        $kelasId = $siswa->id_kelas;
        $tahunAjaranId = TahunAjaran::active()->value('id_tahun_ajaran');

        $nilaiCheck = $this->checkNilai($tahunAjaranId, $kelasId, $nis);
        if ($nilaiCheck instanceof JsonResponse) {
            return $nilaiCheck; // langsung return json error
        }

        $presensiCheck = $this->checkPresensi($tahunAjaranId, $kelasId, $nis);
        if ($presensiCheck instanceof JsonResponse) {
            return $presensiCheck; // langsung return json error
        }

        $tahunAjaran = TahunAjaran::findOrFail($tahunAjaranId);
        $kelas = Kelas::findOrFail($kelasId);
        $nilai = $this->getNilai($tahunAjaranId, $kelasId, $nis);
        $presensi = $this->getPresensi($tahunAjaranId, $kelasId, $nis);
        $kepsek = Guru::where('isKPL', true)->first();

        // 🔽 Buat PDF
        $pdf = Pdf::loadView('pdf.laporan', compact('siswa', 'kelas', 'nilai', 'presensi', 'tahunAjaran', 'kepsek'));

        // 🔽 Download / stream
        return $pdf->download('Laporan_' . $siswa->nama_siswa . '.pdf');
    }

    /**
     * Ambil nilai akhir berdasarkan tahun ajaran, kelas, dan siswa.
     */
    private function getNilai($tahunAjaranId, $kelasId, $nis)
    {
        return Nilai::query()
            ->whereHas('mapel_siswa_guru', function ($q) use ($kelasId, $tahunAjaranId, $nis) {
                $q->where('id_kelas', $kelasId)
                    ->where('nis', $nis)
                    ->whereHas('kelas', fn($k) => $k->where('id_tahun_ajaran', $tahunAjaranId));
            })
            ->with('mapel_siswa_guru.mapel:id_mapel,nama_pelajaran')
            ->get()
            ->sortBy('mapel_siswa_guru.mapel.nama_pelajaran')
            ->values();
    }

    /**
     * Ambil ringkasan presensi (hadir, izin, alfa, sakit) per mapel.
     */
    private function getPresensi($tahunAjaranId, $kelasId, $nis)
    {
        $data = Presensi::query()
            ->select('status', DB::raw('count(*) as jumlah'))
            ->whereHas('mapel_siswa_guru', function ($q) use ($kelasId, $tahunAjaranId, $nis) {
                $q->where('id_kelas', $kelasId)
                    ->where('nis', $nis)
                    ->whereHas('kelas', fn($k) => $k->where('id_tahun_ajaran', $tahunAjaranId));
            })
            ->groupBy('status')
            ->get();

        return [
            'hadir' => $data->firstWhere('status', 'hadir')?->jumlah ?? 0,
            'izin' => $data->firstWhere('status', 'izin')?->jumlah ?? 0,
            'sakit' => $data->firstWhere('status', 'sakit')?->jumlah ?? 0,
            'alfa' => $data->firstWhere('status', 'alfa')?->jumlah ?? 0,
        ];
    }

    /**
     * Cek apakah nilai akhir sudah lengkap.
     */
    private function checkNilai($tahunAjaranId, $kelasId, $nis)
    {
        // Ambil semua mapel_siswa_guru untuk siswa tsb + relasi mapel
        $mapelSiswaGuruList = MapelSiswaGuru::with('mapel:id_mapel,nama_pelajaran')
            ->where('id_kelas', $kelasId)
            ->where('nis', $nis)
            ->whereHas('kelas', fn($k) => $k->where('id_tahun_ajaran', $tahunAjaranId))
            ->get();

        foreach ($mapelSiswaGuruList as $msg) {
            $nilaiKosong = Nilai::where('id_mapel_siswa_guru', $msg->id_mapel_siswa_guru)
                ->whereNull('nilai_akhir')
                ->exists();

            if ($nilaiKosong) {
                return response()->json([
                    'message' => "Nilai akhir untuk mata pelajaran {$msg->mapel->nama_pelajaran} belum terisi!",
                    'status' => 'error'
                ], 422);
            }
        }

        return true;
    }

    /**
     * Cek apakah jumlah presensi sudah mencukupi (minimal 16 pertemuan).
     */
    private function checkPresensi($tahunAjaranId, $kelasId, $nis)
    {
        // Ambil semua mapel_siswa_guru untuk siswa tsb + relasi mapel (dengan kolom tertentu)
        $mapelSiswaGuruList = MapelSiswaGuru::with('mapel:id_mapel,nama_pelajaran')
            ->where('id_kelas', $kelasId)
            ->where('nis', $nis)
            ->whereHas('kelas', fn($k) => $k->where('id_tahun_ajaran', $tahunAjaranId))
            ->get();

        // Loop setiap mapel siswa dan cek jumlah presensi
        foreach ($mapelSiswaGuruList as $msg) {
            $jumlahPresensi = Presensi::where('id_mapel_siswa_guru', $msg->id_mapel_siswa_guru)->count();

            if ($jumlahPresensi < 25) {
                return response()->json([
                    'message' => "Presensi untuk mata pelajaran {$msg->mapel->nama_pelajaran} belum lengkap, minimal 25 pertemuan harus tercatat!",
                    'status' => 'error'
                ], 422);
            }
        }
        return true;
    }
}