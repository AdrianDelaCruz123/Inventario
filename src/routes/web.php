<?php

use App\Models\Producto;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\ProveedorController;



Route::get('/', function () {
    return view('welcome');
});
Route::get('/usuarios/{usuario}/datos', [UsuarioController::class, 'datos'])->name('usuarios.datos');
Route::resource('categorias', CategoriaController::class);
Route::resource('productos', ProductoController::class);
Route::get('/almacen', function () {
    $productos = Producto::with('categoria')->get();
    return view('almacen.index', compact('productos'));
})->name('almacen.index');
Route::resource('proveedor', ProveedorController::class);

