<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EstadoCivil extends Model
{
    public function clientes()
    {
        return $this->hasMany(Cliente::class);
    }
    
    public function prestamos()
    {
        return $this->hasMany(Prestamo::class);
    }

}
