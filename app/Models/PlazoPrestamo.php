<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PlazoPrestamo extends Model
{
    public function unidad()
    {
        return $this->belongsTo(Unidad::class);
    }

}
