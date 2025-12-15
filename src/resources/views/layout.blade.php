<body>
    <header>
        <h1>Gestión de Inventario</h1>
        <nav>
            <ul>
                <li><a href="{{ route('categorias.index') }}">Gestionar Categorías</a></li>
                <li><a href="{{ route('productos.index') }}">Gestionar Productos</a></li>
                <li><a href="{{ route('almacen.index') }}">Gestionar Almacen</a></li>
                <li><a href="{{ route('proveedor.index') }}">Gestionar Proveedores</a></li>
            </ul>
            <h3>Usuarios:</h3>
            <ul>
                @php
                    $usuario = \App\Models\Usuario::with('datosUsuario')->first();
                @endphp

                @if($usuario)
                    <a href="{{ route('usuarios.datos', $usuario->id) }}" class="btn-usuario">
                        {{ $usuario->nombre }}
                    </a>
                @endif

            </ul>
        </nav>
        <hr>
    </header>

    <main>
        @yield('content')
    </main>

    <footer>
        <hr>
        <p>Proyecto CRUD Laravel Sin Estilos</p>
    </footer>
</body>
