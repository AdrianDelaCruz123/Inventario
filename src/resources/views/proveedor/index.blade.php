@extends('layout')

@section('content')
    <h2>Listado de Proveedores</h2>
    <a href="{{ route('proveedor.create') }}">Crear Nuevo Proveedor</a>
    <br><br>

    <table border="1" cellpadding="10">
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Email</th>
                <th>Telefono</th>
                <th>Productos</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($proveedores as $proveedor)
            <tr>
                <td>{{ $proveedor->id }}</td>
                <td>{{ $proveedor->nombre }}</td>
                <td>{{ $proveedor->email }}</td>
                <td>{{ $proveedor->telefono }}</td>
                <td>
                    @foreach($p->productos as $prod)
                        {{ $prod->nombre }}<br>
                    @endforeach
                </td>
                <td>
                    <a href="{{ route('proveedor.edit', $proveedor) }}">Editar</a>
                    
                    <form action="{{ route('proveedor.destroy', $proveedor) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" onclick="return confirm('¿Estás seguro?')">Borrar</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
@endsection
