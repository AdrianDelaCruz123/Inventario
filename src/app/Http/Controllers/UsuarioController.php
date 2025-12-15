<?php

namespace App\Http\Controllers;

use App\Models\Usuario;
use Illuminate\Http\Request;

class UsuarioController extends Controller
{
    
// Si la ruta es /usuarios/{usuario}/datos, Laravel busca en la base de datos 
// el Usuario con el id que viene en la URL.
//Ejemplo: si accedes a /usuarios/1/datos, $usuario será el usuario con ID = 1.
    

    public function datos(Usuario $usuario)
    {
        // Cargamos sus datos
        $datos = $usuario->datosUsuario;

        // Retornamos la misma vista de layout pero con sección content
        return view('usuarios.datos', compact('usuario', 'datos'));
    }
}


