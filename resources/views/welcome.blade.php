@extends('layout')

@section('content')
<div class="container text-center mt-5">
    
    <h1 class="display-4 mb-3">Bienvenido al Sistema</h1>
    <p class="lead text-muted mb-5">Sistema de Inventario y Punto de Venta</p>

    <div class="row justify-content-center align-items-stretch">
        
        {{-- MÓDULO DE INVENTARIO (Solo visible para Administradores) --}}
        @if(Auth::user()->role === 'admin')
        <div class="col-md-5 mb-4">
            <div class="card h-100 shadow-sm border-primary hover-card">
                <div class="card-body p-5 d-flex flex-column justify-content-between">
                    <div>
                        <div class="display-1 mb-3">📦</div>
                        <h2 class="card-title text-primary">Módulo de Inventario</h2>
                        <p class="card-text text-muted">
                            Gestión completa del almacén. Control de stock, proveedores y ajustes.
                        </p>
                    </div>
                    
                    <div class="d-grid gap-2 mt-4">
                        <a href="{{ route('productos.index') }}" class="btn btn-outline-primary">
                            📦 Ver Productos
                        </a>
                        <a href="{{ route('proveedores.index') }}" class="btn btn-outline-primary">
                            🚛 Gestionar Proveedores
                        </a>
                        {{-- CAMBIO REALIZADO: Ahora apunta a AJUSTES --}}
                        <a href="{{ route('ajustes.index') }}" class="btn btn-outline-secondary">
                            ⚖️ Ajustes y Mermas
                        </a>
                    </div>
                </div>
            </div>
        </div>
        @endif

        {{-- MÓDULO DE FACTURACIÓN (Visible para todos) --}}
        <div class="col-md-5 mb-4">
            <div class="card h-100 shadow-sm border-success hover-card">
                <div class="card-body p-5 d-flex flex-column justify-content-between">
                    <div>
                        <div class="display-1 mb-3">💰</div>
                        <h2 class="card-title text-success">Módulo de Facturación</h2>
                        <p class="card-text text-muted">
                            Área de caja y ventas. Punto de venta, clientes y facturación.
                        </p>
                    </div>

                    <div class="d-grid gap-2 mt-4">
                        <a href="{{ route('ventas.create') }}" class="btn btn-success btn-lg">
                            🛒 Ir a Caja (Vender)
                        </a>
                        <a href="{{ route('clientes.index') }}" class="btn btn-outline-success">
                            👥 Gestionar Clientes
                        </a>
                        <a href="{{ route('ventas.index') }}" class="btn btn-outline-success">
                            📄 Ver Historial Facturas
                        </a>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

<style>
    .hover-card {
        transition: transform 0.2s ease-in-out, box-shadow 0.2s;
    }
    .hover-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.1) !important;
    }
</style>
@endsection