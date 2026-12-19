<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Empresa extends Model
{
    protected $table = 'empresas';
    protected $fillable = ['ruc','razon_social','nombre_comercial','direccion','departamento',
        'provincia','distrito','telefono','celular','correo','sitio_web','logo','rubrica','titulo_web',
        'banco','cuenta_bancaria','cuenta_interbancaria','cuenta_detraccion','yape_numero','yape_titular',
        'yape_qr','estado',
    ];
}
