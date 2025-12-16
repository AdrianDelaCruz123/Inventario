@extends('layout')

@section('content')
    <h2>Listado de Productos</h2>
    <a href="{{ route('productos.create') }}">Crear Nuevo Producto</a>
    <br><br>

    <table border="1" cellpadding="10">
        <thead>
            <tr>
                <th>ID</th>
                <th>Categoría</th>
                <th>Nombre</th>
                <th>Precio</th>
                <th>Stock</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($productos as $producto)
            <tr>
                <td>{{ $producto->id }}</td>
                <td>{{ $producto->categoria->nombre }}</td>
                <td>{{ $producto->Nombre }}</td>
                <td>{{ $producto->precio }}</td>
                <td>{{ $producto->stock }}</td>
                <td>
                    @foreach($producto->proveedores as $prov)
                        <p>{{ $prov->nombre }} — {{ $prov->email }}</p>
                    @endforeach
                </td>
                <td>
                    <a href="{{ route('productos.edit', $producto) }}">Editar</a>

                    <form action="{{ route('productos.destroy', $producto) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" onclick="return confirm('¿Borrar producto?')">Borrar</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
@endsection
