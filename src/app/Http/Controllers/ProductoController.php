<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use App\Models\Categoria;
use Illuminate\Http\Request;

class ProductoController extends Controller
{
    public function index()
    {
        $productos = Producto::with('categoria')->get();
        return view('productos.index', compact('productos'));
    }

    public function create()
    {
        // trae todas las categorías para el select
        $categories = Categoria::all();
        return view('productos.create', compact('categories'));
    }

    public function store(Request $request)
    {
        // crea un nuevo producto usando los datos enviados desde el formulario
        Producto::create([
            'categoria_id' => $request->category_id, //le indica que la categoria viene de la tabla de categoria 
            'nombre'       => $request->name,
            'precio'       => $request->price,
            'stock'        => $request->stock,
        ]);
        //devuelve a la vista index de productos
        return redirect()->route('productos.index')
                        ->with('success', 'Producto creado correctamente');
    }

    public function edit(Producto $producto)
    {
        $categories = Categoria::all();
        return view('productos.edit', compact('producto', 'categories'));
    }

    public function update(Request $request, Producto $producto)
    {
        // actualiza el producto seleccionado con los nuevos datos

        $producto->update([
            'categoria_id' => $request->category_id,
            'nombre'       => $request->name,
            'precio'       => $request->price,
            'stock'        => $request->stock,
        ]);

        return redirect()->route('productos.index')
                        ->with('success', 'Producto actualizado correctamente');
    }


    public function destroy(Producto $producto)
    {
        //elimina el producto seleccionado de la tabla de productos
        $producto->delete();

        return redirect()->route('productos.index')
                        ->with('success', 'Producto eliminado correctamente');
    }
}
