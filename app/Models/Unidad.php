<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Unidad extends Model
{
    public function plazoPrestamos()
    {
        return $this->hasMany(PlazoPrestamo::class);
    }
}
