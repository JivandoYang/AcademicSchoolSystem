<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Nilai extends Model
{
    protected $table = 'nilai';
    protected $primaryKey = 'id_nilai';
    protected $fillable = ['id_mapel_siswa_guru', 'nilai_tugas', 'nilai_harian', 'nilai_uts', 'nilai_uas', 'nilai_akhir'];
    public $incrementing = true;
    protected $keyType = 'int';
    public $timestamps = false;
    public function mapel_siswa_guru()
    {
        return $this->belongsTo(MapelSiswaGuru::class, 'id_mapel_siswa_guru');
    }
}
