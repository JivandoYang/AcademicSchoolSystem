<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tryout extends Model
{
    protected $table = 'tryout';
    protected $primaryKey = 'id_tryout';
    protected $fillable = ['nis', 'nilai_tryout', 'periode'];
    public $incrementing = true;
    protected $keyType = 'int';

    public function siswa()
    {
        return $this->belongsTo(Siswa::class, 'nis', 'nis')->select(['siswa.nis', 'siswa.nama_siswa']);
    }

    public function jenisKemampuan()
    {
        return $this->belongsToMany(JenisKemampuan::class, 'jenis_kemampuan_tryout', 'id_tryout', 'id_kemampuan')
                    ->withPivot('nilai_kemampuan')
                    ->withTimestamps();
    }
    
}
