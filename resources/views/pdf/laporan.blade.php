<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Laporan Nilai & Presensi</title>
    <style>
        body {
            font-family: sans-serif;
            font-size: 12px;
        }

        h2 {
            text-align: center;
            font-size: 16px;
            border-top: 1px solid;
            padding-top: 10px;
        }
    </style>
</head>

<body>
    <div style="width: 100%; ">
        <table style="width: 100%; font-size: 12px; border: none;">
            <tr>
                <td style="width: 20%; border: none;">Nama Sekolah</td>
                <td style="width: 40%; border: none;">: SMAS WITAMA NASIONAL PLUS</td>
                <td style="width: 20%; border: none;">Semester</td>
                <td style="width: 20%; border: none;">: {{ $tahunAjaran->semester == 'Ganjil' ? 'Ganjil' : 'Genap' }}</td>
            </tr>
            <tr>
                <td style="border: none;">Alamat</td>
                <td style="border: none;">: Jl. Jend. Sudirman No. 123, Pekanbaru</td>
                <td style="border: none;">Tahun Pelajaran</td>
                <td style="border: none;">: {{ $tahunAjaran->nama_tahun_ajaran }}</td>
            </tr>
        </table>
    </div>

    <!-- Judul -->
    <h2>LAPORAN HASIL BELAJAR</h2>

    <!-- Informasi Siswa -->
    <p><strong>Nama:</strong> {{ $siswa->nama_siswa }}</p>
    <p><strong>NIS:</strong> {{ $siswa->nis }}</p>
    <p><strong>Kelas:</strong> {{ $kelas->nama_kelas }}</p>

    <table style="min-width: 100%; background-color: white; border: 1px solid; margin-bottom: 1rem; border-collapse: collapse;">
        <thead style="border-bottom: 1px solid;">
            <tr>
                <th style="padding-top: 0.25rem; padding-bottom: 0.25rem; text-align: center; border: 1px solid;">No</th>
                <th style="padding-top: 0.25rem; padding-bottom: 0.25rem; padding-left: 1rem; text-align: left;">Mata Pelajaran</th>
                <th style="padding-top: 0.25rem; padding-bottom: 0.25rem; padding-left: 1rem; text-align: center; border: 1px solid;">Nilai Akhir</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($nilai as $index => $n)
            <tr>
                <td style="padding-top: 0.25rem; padding-bottom: 0.25rem; border: 1px solid; text-align: center;">{{ $loop->iteration }}</td>
                <td style="padding-top: 0.25rem; padding-bottom: 0.25rem; padding-left: 1rem; border: 1px solid;">
                    {{ $n->mapel_siswa_guru->mapel->nama_pelajaran }}
                </td>
                <td style="padding-top: 0.25rem; padding-bottom: 0.25rem; padding-left: 1rem; border: 1px solid; text-align: center;">
                    {{ $n->nilai_akhir }}
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    <table style="width: 40%; background-color: white; border: 1px solid; border-collapse: collapse; table-layout: fixed;">
        <colgroup>
            <col style="width: 60%;">
            <col style="width: 40%;">
        </colgroup>
        <tbody>
            <tr>
                <th style="text-align: center; padding: 0.25rem 1rem; border: 1px solid;">Izin</th>
                <td style="text-align: center; border: 1px solid;">{{ $presensi['izin'] }}</td>
            </tr>
            <tr>
                <th style="text-align: center; padding: 0.25rem 1rem; border: 1px solid;">Sakit</th>
                <td style="text-align: center; border: 1px solid;">{{ $presensi['sakit'] }}</td>
            </tr>
            <tr>
                <th style="text-align: center; padding: 0.25rem 1rem; border: 1px solid;">Alfa</th>
                <td style="text-align: center; border: 1px solid;">{{ $presensi['alfa'] }}</td>
            </tr>
        </tbody>
    </table>
    @if (!empty($komentar))
    <div>
        <p style="margin-bottom: 0.5rem; font-weight: bold; font-size: 14px;">Komentar: <span style="font-weight: normal;">{{ $komentar }}</span></p>
    </div>
    @endif
    <table style="width: 100%; margin-top: 2rem; padding-top: 0.5rem; border-collapse: collapse;">
        <tr>
            <td style="text-align: center; font-weight: bold;">
                Kepala Sekolah<br>
                {{ $kepsek->nama_guru ?? '-' }}
            </td>
            <td style="text-align: center; font-weight: bold;">
                Wali Kelas<br>
                {{ $kelas->guru->nama_guru ?? '-' }}
            </td>
        </tr>
    </table>
</body>

</html>