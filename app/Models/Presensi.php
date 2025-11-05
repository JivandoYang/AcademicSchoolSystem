<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Presensi extends Model
{
    protected $table = 'presensi';
    protected $primaryKey = 'id_presensi';
    protected $fillable = ['id_mapel_siswa_guru', 'tanggal', 'status', 'keterangan'];
    public $incrementing = true;
    protected $keyType = 'int';
    public $timestamps = false;
    public function mapel_siswa_guru()
    {
        return $this->belongsTo(MapelSiswaGuru::class, 'id_mapel_siswa_guru');
    }
}
