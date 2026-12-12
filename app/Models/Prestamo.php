<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Model;

class Prestamo extends Model
{

    public function cliente(): BelongsTo
    {
        return $this->belongsTo(Cliente::class);
    }

    public function estadoCivil(): BelongsTo
    {
        return $this->belongsTo(EstadoCivil::class);
    }

    public function tipoInteres(): BelongsTo
    {
        return $this->belongsTo(TipoInteres::class);
    }

    public function plazoPrestamo(): BelongsTo
    {
        return $this->belongsTo(PlazoPrestamo::class);
    }

    public function tipoGarantia(): BelongsTo
    {
        return $this->belongsTo(TipoGarantia::class);
    }

    public function cuotas()
    {
        return $this->hasMany(CuotaPrestamo::class, 'prestamo_id');
    }

}
