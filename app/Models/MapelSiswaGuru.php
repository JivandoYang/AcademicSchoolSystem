<?php

namespace App\Models;

use App\Models\Guru;
use App\Models\Siswa;
use App\Models\Presensi;
use App\Models\MataPelajaran;
use Illuminate\Database\Eloquent\Model;

class MapelSiswaGuru extends Model
{
    protected $table = 'mapel_siswa_guru';
    protected $primaryKey = 'id_mapel_siswa_guru';
    protected $fillable = ['nis', 'id_kelas','id_guru', 'id_mapel'];
    public $incrementing = true;
    protected $keyType = 'int';
    public $timestamps = false;

    public function siswa()
    {
        return $this->belongsTo(Siswa::class, 'nis', 'nis');
    }
    public function guru()
    {
        return $this->belongsTo(Guru::class, 'id_guru', 'id_guru');
    }
    public function mapel()
    {
        return $this->belongsTo(MataPelajaran::class, 'id_mapel', 'id_mapel');
    }
    public function kelas()
    {
        return $this->belongsTo(Kelas::class, 'id_kelas');
    }
    public function presensi()
    {
        return $this->hasMany(Presensi::class, 'id_mapel_siswa_guru');
    }
    public function nilai()
    {
        return $this->hasOne(Nilai::class, 'id_mapel_siswa_guru');
    }
}