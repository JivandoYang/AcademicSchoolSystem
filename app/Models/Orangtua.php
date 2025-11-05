<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Orangtua extends Model
{
    use HasFactory;
    protected $table = 'orang_tua';
    protected $primaryKey = 'id_ortu';
    protected $fillable = ['nama_ayah', 'nama_ibu', 'alamat', 'no_telp'];
    public $incrementing = true;
    protected $keyType = 'int';
    public $timestamps = false;

    public function siswa()
    {
        return $this->hasMany(Siswa::class, 'id_ortu'); // relasi dengan siswa
    }
}
