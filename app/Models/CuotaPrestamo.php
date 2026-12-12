<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CuotaPrestamo extends Model
{
    public function prestamo()
    {
        return $this->belongsTo(Prestamo::class, 'prestamo_id');
    }

}
