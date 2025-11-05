<?php

namespace App\Models;

use App\Models\Kelas;
use App\Models\Siswa;
use App\Models\MataPelajaran;
use Illuminate\Database\Eloquent\Model;

class TahunAjaran extends Model
{
    protected $table = 'tahun_ajaran';
    protected $primaryKey = 'id_tahun_ajaran';
    protected $fillable = ['nama_tahun_ajaran', 'semester', 'status'];
    public $incrementing = true;
    protected $keyType = 'int';
    public $timestamps = false;

    public function kelas()
    {
        return $this->hasMany(Kelas::class, 'id_tahun_ajaran');
    }
    protected $casts = [
        'status' => 'boolean',
    ];
    public static function active()
    {
        return self::where('status', true);
    }
    public static function inactive()
    {
        return self::where('status', false);
    }
    public function scopeActive($query)
    {
        return $query->where('status', 1);
    }
    public function siswa()
    {
        return $this->hasManyThrough(Siswa::class, Kelas::class, 'id_tahun_ajaran', 'id_kelas');
    }
}
