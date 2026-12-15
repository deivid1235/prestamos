<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Roles extends Model
{
    public function usuarios()
    {
        return $this->hasMany(Usuario::class, 'rol_id');
    }
}
