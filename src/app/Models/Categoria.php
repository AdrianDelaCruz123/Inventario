<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;   // ← ESTA LÍNEA FALTA

class Categoria extends Model
{
    protected $fillable = [
        'nombre',
        'descripcion',
    ];  
    
    public function productos()
    {
        return $this->hasMany(Producto::class);
    }
}
