@extends('layout')

@section('content')
<li><a href="{{ route('almacen.index') }}">Gestionar Almacén</a></li>
    <br><br>

    <table border="1" cellpadding="10">
        <thead>
            <tr>
                <th>ID</th>
                <th>Categoría</th>
                <th>Descripcion</th>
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
                <td>{{ $product->categoria->descripcion }}</td>
                <td>{{ $product->Nombre }}</td>
                <td>{{ $product->precio }}</td>
                <td>{{ $product->stock }}</td>
                <td>
                    <a href="{{ route('productos.edit', $product) }}">Editar Producto</a>

                    <form action="{{ route('productos.destroy', $product) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" onclick="return confirm('¿Borrar producto?')">Borrar Producto</button>
                    </form>
                    <a href="{{ route('categorias.edit', $product->categoria ) }}">Editar Categoria</a>

                    <form action="{{ route('categorias.destroy', $product->categoria ) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" onclick="return confirm('¿Borrar producto?')">Borrar Categoria</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
@endsection
