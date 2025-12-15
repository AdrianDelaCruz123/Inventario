@extends('layout') <!-- Aqui agrego el layout en la pagina -->


@section('content')
    <h2>Datos de {{ $usuario->nombre }}</h2> <!-- Hago que el titulo sea el nombre del usuario -->


    @if($datos) <!-- Si datos tiene algo detro creara lo siguiente:  -->

        <table border="1" cellpadding="5">
            <!-- Creo la tabla con los datos de UsuarioDatos -->
            <tr>
                <th>Nombre</th>
                <td>{{ $usuario->nombre }}</td>
            </tr>
            <tr>
                <th>Dirección</th>
                <td>{{ $datos->direccion }}</td>
            </tr>
            <tr>
                <th>Teléfono</th>
                <td>{{ $datos->telefono }}</td>
            </tr>
        </table>
    @else
        <p>Este usuario no tiene datos registrados.</p>
    @endif
@endsection
