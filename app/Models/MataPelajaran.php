<?php

namespace App\Models;

use App\Models\Guru;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class MataPelajaran extends Model
{
    use SoftDeletes;
    protected $table = 'mata_pelajaran';
    protected $primaryKey = 'id_mapel';
    protected $fillable = ['nama_pelajaran', 'kode_nama', 'tingkat', 'status'];
    public $incrementing = true;
    protected $keyType = 'int';
    public $timestamps = false;

    public function gurus()
    {
        return $this->belongsToMany(
            Guru::class,
            'mapel_guru',     // nama tabel pivot
            'id_mapel',       // foreign key di pivot yg mengarah ke MataPelajaran
            'id_guru'         // foreign key di pivot yg mengarah ke Guru
        )->select(['guru.id_guru', 'guru.kode_nama', 'guru.nama_guru']);
    }
    public function siswa_guru()
    {
        return $this->hasMany(MapelSiswaGuru::class, 'id_mapel', 'id_mapel');
    }
}
