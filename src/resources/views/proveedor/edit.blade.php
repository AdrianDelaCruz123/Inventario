@extends('layout')

@section('content')
    <h2>Editar Proveedor</h2>

    <form action="{{ route('proveedor.update', $proveedor->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label for="nombre">Nombre:</label><br>
        <input type="text" id="nombre" name="nombre" value="{{ $proveedor->nombre }}" required><br><br>

        <label for="email">Email:</label><br>
        <input type="email" id="email" name="email" value="{{ $proveedor->email }}"><br><br>

        <label for="telefono">Teléfono:</label><br>
        <input type="text" id="telefono" name="telefono" value="{{ $proveedor->telefono }}"><br><br>

        <label for="productos">Productos que provee:</label><br>
        <select name="productos[]" id="productos" multiple>
            @foreach($productos as $producto)
                <option value="{{ $producto->id }}"
                    {{ $proveedor->productos->contains($producto->id) ? 'selected' : '' }}>
                    {{ $producto->nombre }}
                </option>
            @endforeach
        </select>
        <br><br>

        <button type="submit">Actualizar Proveedor</button>
    </form>

    <br>
    <a href="{{ route('proveedor.index') }}">Volver al listado</a>
@endsection
