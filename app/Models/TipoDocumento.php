<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TipoDocumento extends Model
{
    public function clientes()
    {
        return $this->hasMany(Cliente::class);
    }
    
    public function usuarios()
    {
        return $this->hasMany(Usuario::class, 'tipo_documento_id');
    }
}
