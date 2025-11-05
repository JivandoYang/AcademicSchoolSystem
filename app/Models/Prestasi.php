<?php

namespace App\Models;

use App\Models\Siswa;
use Illuminate\Database\Eloquent\Model;

class Prestasi extends Model
{
    protected $table = 'prestasi';
    protected $primaryKey = 'id_prestasi';
    public $incrementing = true;
    protected $keyType = 'int';
    protected $fillable = [
        'nis',
        'jenis',
        'tingkat',
        'keterangan'
    ];

    // Relasi ke model Siswa
    public function siswa()
    {
        return $this->belongsTo(Siswa::class, 'nis', 'nis')
            ->select('nis', 'nama_siswa');;
    }
}
