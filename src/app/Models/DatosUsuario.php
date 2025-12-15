<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DatosUsuario extends Model
{
    use HasFactory;
    // Meto los datos que quiero en la tabla
    protected $fillable = [
        'usuario_id', 
        'direccion', 
        'telefono'
    ];

    public function usuario()
    {
        //Hago que el usuario venga de la tabla de usuarios
        return $this->belongsTo(Usuario::class);
    }
}

