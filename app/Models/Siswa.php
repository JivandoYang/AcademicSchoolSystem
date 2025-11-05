<?php

namespace App\Models;

use App\Models\User;
use App\Models\Kelas;
use App\Models\Tryout;
use App\Models\Orangtua;
use App\Models\Prestasi;
use Illuminate\Database\Eloquent\Model;

class Siswa extends Model
{
    protected $table = 'siswa';
    protected $primaryKey = 'nis';
    protected $fillable = ['id_kelas', 'id_ortu', 'id_user', 'nis', 'nisn', 'nama_siswa', 'jenis_kelamin', 'agama', 'no_telp', 'nama_gambar', 'path_gambar'];
    public $incrementing = true;
    protected $keyType = 'int';

    public function kelas()
    {
        return $this->belongsTo(Kelas::class, 'id_kelas', 'id_kelas');
    }
    public function orangtua()
    {
        return $this->belongsTo(Orangtua::class, 'id_ortu', 'id_ortu');
    }
    public function user()
    {
        return $this->hasOne(User::class, 'id_user', 'id_user');
    }
    public function prestasi()
    {
        return $this->hasMany(Prestasi::class, 'nis'); // relasi dengan siswa
    }
    public function tryout()
    {
        return $this->hasMany(Tryout::class, 'nis'); // relasi dengan siswa
    }
    public function mapelSiswaGuru()
    {
        return $this->hasMany(MapelSiswaGuru::class, 'nis', 'nis');
    }
}
