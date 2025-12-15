@extends('layout')

@section('content')
    <h2>Editar Categoría</h2>

    <form action="{{ route('categorias.update', $categoria) }}" method="POST">
        @csrf
        @method('PUT')
        
        <label for="nombre">Nombre:</label><br>
        <input type="text" id="nombre" name="nombre" value="{{ $categoria->nombre }}" required><br><br>

        <label for="descripcion">Descripción:</label><br>
        <textarea id="descripcion" name="descripcion">{{ $categoria->descripcion }}</textarea><br><br>

        <button type="submit">Actualizar Categoría</button>
    </form>

    <br>
    <a href="{{ route('categorias.index') }}">Volver al listado</a>
@endsection
