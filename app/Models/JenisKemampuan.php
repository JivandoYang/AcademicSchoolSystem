<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class JenisKemampuan extends Model
{
    use SoftDeletes;
    protected $table = 'jenis_kemampuan';
    protected $primaryKey = 'id_kemampuan';
    protected $fillable = ['nama_kemampuan'];
    public $incrementing = true;
    protected $keyType = 'int';

    public function tryouts()
    {
        return $this->belongsToMany(Tryout::class, 'jenis_kemampuan_tryout', 'id_kemampuan', 'id_tryout')
                    ->withPivot('nilai_kemampuan')
                    ->withTimestamps();
    }
    
}
