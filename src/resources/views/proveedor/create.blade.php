@extends('layout')

@section('content')
    <h2>Crear Proveedor</h2>
    
    <form action="{{ route('proveedor.store') }}" method="POST">
        @csrf
        
        <label for="nombre">Nombre:</label><br>
        <input type="text" id="nombre" name="nombre" required><br><br>

        <label for="email">Email:</label><br>
        <textarea id="email" name="email"></textarea><br><br>

        <label for="telefono">Telefono:</label><br>
        <textarea id="telefono" name="telefono"></textarea><br>

        <label>Productos que provee:</label>
        <select name="productos[]" multiple>
            @foreach($productos as $producto)
                <option value="{{ $producto->id }}">{{ $producto->nombre }}</option>
            @endforeach
        </select>

        <button type="submit">Guardar Categoría</button>
    </form>
    
    <br>
    <a href="{{ route('proveedor.index') }}">Volver al listado</a>
@endsection
