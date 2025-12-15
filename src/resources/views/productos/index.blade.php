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
            @foreach ($productos as $product)
            <tr>
                <td>{{ $product->id }}</td>
                <td>{{ $product->categoria->nombre }}</td>
                <td>{{ $product->Nombre }}</td>
                <td>{{ $product->precio }}</td>
                <td>{{ $product->stock }}</td>
                <td>
                    @foreach($producto->proveedores as $prov)
                        <p>{{ $prov->nombre }} — {{ $prov->email }}</p>
                    @endforeach
                </td>
                <td>
                    <a href="{{ route('productos.edit', $product) }}">Editar</a>

                    <form action="{{ route('productos.destroy', $product) }}" method="POST" style="display:inline;">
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
