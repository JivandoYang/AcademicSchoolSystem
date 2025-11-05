<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\Siswa;
use App\Models\TahunAjaran;
use Illuminate\Http\Request;

class AturKelasController extends Controller
{
    public function index(Request $request)
    {
        $selectedTahunAjaran = $request->input('id_tahun_ajaran');
        $selectedKelas = $request->input('id_kelas');
        $tahunAktif = TahunAjaran::active()->with(['kelas.siswa'])->first();

        return inertia('Admin/Akademik/kelas/AturKelas', [
            'tahunAjaranOptions' => TahunAjaran::whereHas('kelas.siswa')
                ->orderBy('nama_tahun_ajaran', 'desc')
                ->orderBy('semester', 'desc')
                ->limit(4)
                ->get(),

            'kelasOptions' => $selectedTahunAjaran
                ? Kelas::with(['siswa:nis,nama_siswa,id_kelas'])
                ->where('id_tahun_ajaran', $selectedTahunAjaran)
                ->get()
                : [],

            // Kelas tujuan hanya dari tahun ajaran aktif
            'kelasTujuanOptions' => $tahunAktif
                ? $tahunAktif->kelas->load(['siswa:nis,nama_siswa,id_kelas'])
                : [],

            // Siswa tujuan bisa diambil dari frontend via kelasTujuanOptions
            'selected' => [
                'id_tahun_ajaran' => $selectedTahunAjaran,
                'id_kelas' => $selectedKelas,
                'id_kelas_tujuan' => $request->input('kelas_tujuan_id')
            ]
        ]);
    }

    public function update(Request $request)
    {
        $request->validate([
            'nis_list' => 'required|array',
            'nis_list.*' => 'exists:siswa,nis',
            'id_kelas_baru' => 'required|exists:kelas,id_kelas'
        ]);
    
        // Update kelas siswa
        Siswa::whereIn('nis', $request->nis_list)->update(['id_kelas' => $request->id_kelas_baru]);
        return redirect()->back()->with('success', 'Siswa berhasil dipindahkan');
    }
}
