<?php

namespace App\Models;

use App\Models\User;
use App\Models\MataPelajaran;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Guru extends Model
{
    use SoftDeletes;
    protected $table = 'guru';
    protected $primaryKey = 'id_guru';
    protected $fillable = ['id_user', 'nama_guru', 'nik', 'kode_nama', 'no_telp','isKPL','nama_gambar', 'path_gambar'];
    public $timestamps = false;
    public $incrementing = true;
    protected $keyType = 'int';
    public function user()
    {
        return $this->hasOne(User::class, 'id_user', 'id_user');
    }
    public function matapelajarans()
    {
        return $this->belongsToMany(
            MataPelajaran::class,
            'mapel_guru',      // nama tabel pivot
            'id_guru',         // foreign key di pivot yang mengarah ke Guru
            'id_mapel'         // foreign key di pivot yang mengarah ke MataPelajaran
        );
    }
    public function mapel_siswa()
    {
        return $this->hasMany(MapelSiswaGuru::class, 'id_guru', 'id_guru');
    }
}
