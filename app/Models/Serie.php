<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Serie extends Model
{
    public function sucursal()
    {
        return $this->belongsTo(Sucursal::class, 'sucursal_id');
    }
    
    public function tipoComprobante()
    {
        return $this->belongsTo(GestionComprobante::class, 'tipo_comprobante_id');
    }
}
