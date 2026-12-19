<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GestionComprobante extends Model
{
    public function series()
    {
        return $this->hasMany(Serie::class, 'tipo_comprobante_id');
    }
}
