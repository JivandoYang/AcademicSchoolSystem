<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kelas extends Model
{
    protected $table = 'kelas';
    protected $primaryKey = 'id_kelas';
    protected $fillable = ['id_guru', 'nama_kelas', 'id_tahun_ajaran'];
    public $incrementing = true;
    public $timestamps = false;
    protected $keyType = 'int';
    // Relasi ke Guru
    public function guru()
    {
        return $this->belongsTo(Guru::class, 'id_guru', 'id_guru')
            ->select('id_guru', 'nama_guru'); // Hanya pilih id_guru dan nama_guru
    }
    public function siswa()
    {
        return $this->hasMany(Siswa::class, 'id_kelas'); // relasi dengan siswa
    }
    public function tahunajaran()
    {
        return $this->belongsTo(TahunAjaran::class, 'id_tahun_ajaran', 'id_tahun_ajaran');
    }
    public function mapelSiswaGuru()
    {
        return $this->hasMany(MapelSiswaGuru::class, 'id_kelas', 'id_kelas');
    }
}
