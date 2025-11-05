<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ModelDasar extends Model
{
    public function getCreatedAtAttribute($value)
    {
        return \Carbon\Carbon::parse($value)->format('d-m-Y H:i:s');
    }
}