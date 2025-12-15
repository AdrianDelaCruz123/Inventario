<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Usuario extends Model
{
    use HasFactory;

    protected $fillable = ['nombre'];

    public function datosUsuario()
    {
        // Hago que usuario se envie a la DB
        return $this->hasOne(DatosUsuario::class);
    }
}

