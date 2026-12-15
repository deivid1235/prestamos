<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cliente extends Model
{
    public function tipoDocumento()
    {
        return $this->belongsTo(TipoDocumento::class, 'tipodocumento_id');
    }

    public function genero()
    {
        return $this->belongsTo(Genero::class, 'genero_id');
    }

    public function estadoCivil()
    {
        return $this->belongsTo(EstadoCivil::class, 'estado_civil_id');
    }

    public function tipoCliente()
    {
        return $this->belongsTo(TipoCliente::class, 'tipo_cliente_id');
    }

    public function nivelRiesgo()
    {
        return $this->belongsTo(NivelRiesgo::class, 'nivel_riesgo_id');
    }
    
    public function prestamos()
    {
        return $this->hasMany(Prestamo::class);
    }
    
    public function sucursales()
    {
        return $this->hasMany(Sucursal::class, 'cliente_id');
    }

}
