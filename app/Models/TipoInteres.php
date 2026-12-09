<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TipoInteres extends Model
{
    public function prestamos()
    {
        return $this->hasMany(Prestamo::class);
    }

}
