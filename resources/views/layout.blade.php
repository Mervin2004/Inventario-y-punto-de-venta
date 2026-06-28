<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Inventario</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { padding-top: 70px; } /* Espacio para que el menú fijo no tape el contenido */
    </style>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4 fixed-top">
    <div class="container-fluid">
        {{-- 🟢 TÍTULO CON NOMBRE DE EMPRESA DINÁMICO (Opcional, si quieres que cambie aquí también) --}}
        <a class="navbar-brand" href="{{ route('home') }}">
            {{ $configuracion->nombre_empresa ?? 'Sistema de Inventario' }}
        </a>
        
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                
                <li class="nav-item">
                    <a class="nav-link active" href="{{ route('home') }}">🏠 Inicio</a>
                </li>

                @auth
                    <li class="nav-item border-end mx-2 d-none d-lg-block"></li>

                    {{-- MENÚ DE FACTURACIÓN --}}
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle text-warning" href="#" role="button" data-bs-toggle="dropdown">
                            💰 Facturación
                        </a>
                        <ul class="dropdown-menu">
                            <li><h6 class="dropdown-header">Caja</h6></li>
                            <li><a class="dropdown-item fw-bold" href="{{ route('ventas.create') }}">🛒 Realizar Venta (POS)</a></li>
                            <li><a class="dropdown-item text-danger fw-bold" href="{{ route('ventas.creditos') }}">📒 Cuentas por Cobrar</a></li>
                            <li><a class="dropdown-item fw-bold text-primary" href="{{ route('arqueos.index') }}">🔐 Cierre de Caja</a></li>
                            
                            <li><hr class="dropdown-divider"></li>
                            <li><h6 class="dropdown-header">Administración</h6></li>
                            <li><a class="dropdown-item" href="{{ route('clientes.index') }}">Clientes</a></li>
                            <li><a class="dropdown-item" href="{{ route('ventas.index') }}">Historial de Facturas</a></li>
                        </ul>
                    </li>

                    {{-- 🛡️ ZONA ADMINISTRATIVA (Solo visible para ADMIN) --}}
                    @if(Auth::user()->role === 'admin')
                        
                        {{-- 1. GESTIÓN DE INVENTARIO --}}
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                                📦 Inventario
                            </a>
                            <ul class="dropdown-menu">
                                <li><h6 class="dropdown-header">Gestión</h6></li>
                                <li><a class="dropdown-item" href="{{ route('productos.index') }}">Productos</a></li>
                                <li><a class="dropdown-item" href="{{ route('categorias.index') }}">Categorías</a></li>
                                <li><a class="dropdown-item" href="{{ route('proveedores.index') }}">Proveedores</a></li>
                                <li><a class="dropdown-item fw-bold text-success" href="{{ route('compras.index') }}">📥 Compras / Entradas</a></li>
                                
                                <li><hr class="dropdown-divider"></li>
                                <li><h6 class="dropdown-header">Control y Auditoría</h6></li>
                                <li><a class="dropdown-item" href="{{ route('ajustes.index') }}">Ajustes y Mermas</a></li>
                            </ul>
                        </li>

                        {{-- 2. REPORTES --}}
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle text-info" href="#" role="button" data-bs-toggle="dropdown">
                                📊 Reportes
                            </a>
                            <ul class="dropdown-menu">
                                <li><h6 class="dropdown-header">Finanzas</h6></li>
                                <li><a class="dropdown-item" href="{{ route('reportes.balance') }}">💰 Balance de Inventario</a></li>
                                <li><a class="dropdown-item" href="{{ route('reportes.historial') }}">📅 Historial Diario</a></li>
                                
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="{{ route('productos.pdf') }}" target="_blank">📄 Listado Productos (PDF)</a></li>
                            </ul>
                        </li>

                        {{-- 3. GESTIÓN DE USUARIOS --}}
                        <li class="nav-item">
                            <a class="nav-link text-white fw-bold" href="{{ route('usuarios.index') }}">
                                🛡️ Usuarios
                            </a>
                        </li>

                        {{-- 🟢 4. CONFIGURACIÓN DE EMPRESA (NUEVO) --}}
                        <li class="nav-item">
                            <a class="nav-link text-warning fw-bold" href="{{ route('configuracion.index') }}" title="Configuración de la Empresa">
                                ⚙️ Configuración
                            </a>
                        </li>

                    @endif
                    {{-- Fin Zona Administrativa --}}
                @endauth

            </ul>

            <ul class="navbar-nav ms-auto">
                @auth
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                            👤 {{ Auth::user()->name }} <span class="badge bg-secondary">{{ ucfirst(Auth::user()->role) }}</span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item text-danger">Cerrar Sesión</button>
                                </form>
                            </li>
                        </ul>
                    </li>
                @else
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('login') }}">Iniciar Sesión</a>
                    </li>
                @endauth
            </ul>
        </div>
    </div>
</nav>

    <div class="container">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show mt-3" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show mt-3" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/scripts.js') }}"></script>
    
    @yield('scripts')

    <script>
    // Script global para confirmación de eliminación
    document.addEventListener('submit', function(e) {
        if (e.target.classList.contains('form-eliminar')) {
            e.preventDefault();
            
            Swal.fire({
                title: '¿Estás seguro?',
                text: "No podrás revertir esta acción",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Sí, borrarlo',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                    e.target.submit();
                }
            });
        }
    });
    </script>
</body>
</html>