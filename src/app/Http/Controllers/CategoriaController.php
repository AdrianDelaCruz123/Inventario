<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use Illuminate\Http\Request;

class CategoriaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // obtiene todas las categorias de la base de datos
        $categoria = Categoria::all();

        // devuelve la vista con el listado de categorias
        return view('categorias.index', ['categorias' => $categoria]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // obtiene todas las categorias (aunque no es necesario para crear una)
        $categorias = Categoria::all();

        // muestra el formulario de creacion
        return view('categorias.create', ['categorias' => $categorias]);
    }
    
    public function store(Request $request)
    {
        // crea una nueva categoria usando los datos enviados desde el formulario
        Categoria::create([
            'nombre' => $request->nombre,
            'descripcion' => $request->descripcion,
        ]);

        // redirige al listado con un mensaje de exito
        return redirect()->route('categorias.index')
                        ->with('success', 'categoria creada correctamente');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function update(Request $request, Categoria $categoria)
    {
        // actualiza la categoria seleccionada con los nuevos datos
        $categoria->update([
            'nombre' => $request->nombre,
            'descripcion' => $request->descripcion,
        ]);

        // regresa al listado con mensaje de actualizacion correcta
        return redirect()->route('categorias.index')
                        ->with('success', 'categoria actualizada correctamente');
    }

    /**
     * Display the specified resource.
     */
    public function show(Categoria $categoria)
    {
        // este metodo no esta implementado aun
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Categoria $categoria)
    {
        // muestra el formulario para editar una categoria especifica
        return view('categorias.edit', ['categoria' => $categoria]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Categoria $categoria)
    {
        // elimina la categoria de la base de datos
        $categoria->delete();

        // redirige al listado con mensaje de eliminacion correcta
        return redirect()->route('categorias.index')
                        ->with('success', 'categoria eliminada correctamente');
    }

}
