@extends('layout')

@section('content')
<div class="container-fluid px-4 fade-in">
    {{-- Encabezado --}}
    <div class="d-flex justify-content-between align-items-center mt-4 mb-4">
        <div>
            <h3 class="fw-bold text-dark mb-0">📜 Historial de Compras</h3>
            <p class="text-muted small mb-0">Gestión de facturas y cuentas por pagar</p>
        </div>
        <a href="{{ route('compras.create') }}" class="btn btn-primary shadow-sm rounded-3 fw-bold px-4">
            + Registrar Compra
        </a>
    </div>

    {{-- Tarjeta de Deuda --}}
    <div class="row mb-4">
        <div class="col-md-4 col-xl-3">
            <div class="p-3 bg-danger bg-opacity-10 border border-danger border-opacity-25 rounded-4 shadow-sm h-100">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <small class="text-uppercase text-danger fw-bold" style="font-size: 0.7rem;">Deuda Total a Proveedores</small>
                        {{-- 🟢 CAMBIO: Formato de moneda español --}}
                        <h3 class="fw-bold text-danger mb-0">${{ number_format($totalDeuda, 2, ',', '.') }}</h3>
                    </div>
                    <div class="fs-1 text-danger opacity-25">📉</div>
                </div>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm rounded-3 mb-4">
            {{ session('success') }}
        </div>
    @endif
    
    @if($errors->any())
        <div class="alert alert-danger border-0 shadow-sm rounded-3 mb-4">
            <ul class="mb-0">
                @foreach($errors->all() as $error) <li>{{ $error }}</li> @endforeach
            </ul>
        </div>
    @endif

    {{-- Tabla de Compras --}}
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-4 py-3">Fecha</th>
                            <th>Proveedor</th>
                            <th>Factura</th>
                            <th class="text-center">Estado de Pago</th>
                            <th class="text-end">Total</th>
                            <th class="text-end">Deuda</th>
                            <th class="text-center pe-4">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($compras as $compra)
                            <tr>
                                <td class="ps-4 fw-bold text-secondary">
                                    {{ date('d/m/Y', strtotime($compra->fecha_compra)) }}
                                </td>
                                <td>
                                    <div class="fw-bold text-dark">{{ $compra->proveedor->nombre }}</div>
                                    <small class="text-muted" style="font-size: 0.75rem;">
                                        {{ $compra->proveedor->rif_nit ?? 'Sin ID' }}
                                    </small>
                                </td>
                                <td>
                                    @if($compra->numero_factura)
                                        <span class="badge bg-light text-dark border">{{ $compra->numero_factura }}</span>
                                    @else
                                        <span class="text-muted fst-italic small">--</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    @php $estado = $compra->estado_pago; @endphp
                                    <span class="badge bg-{{ $estado['color'] }} bg-opacity-10 text-{{ $estado['color'] }} border border-{{ $estado['color'] }} px-3 py-1 rounded-pill">
                                        {{ $estado['texto'] }}
                                    </span>
                                </td>
                                <td class="text-end fw-bold text-dark">
                                    {{-- 🟢 CAMBIO: Formato español (1.500,00) --}}
                                    ${{ number_format($compra->total_compra, 2, ',', '.') }}
                                </td>
                                <td class="text-end">
                                    @if($compra->deuda > 0.01)
                                        <span class="text-danger fw-bold bg-danger bg-opacity-10 px-2 py-1 rounded">
                                            -${{ number_format($compra->deuda, 2, ',', '.') }}
                                        </span>
                                    @else
                                        <span class="text-success small fw-bold">✔ Pagado</span>
                                    @endif
                                </td>
                                <td class="text-center pe-4">
                                    <div class="d-flex justify-content-center gap-2">
                                        @if($compra->deuda > 0.01)
                                            <button class="btn btn-sm btn-outline-success border-0 rounded-circle" 
                                                    data-bs-toggle="modal" 
                                                    data-bs-target="#modalPago{{ $compra->id }}"
                                                    title="Registrar Abono">
                                                💰
                                            </button>
                                        @endif
                                        <button class="btn btn-sm btn-outline-primary border-0 rounded-circle" 
                                                data-bs-toggle="modal" 
                                                data-bs-target="#modalDetalle{{ $compra->id }}"
                                                title="Ver Detalle Completo">
                                            👁️
                                        </button>
                                    </div>

                                    {{-- MODAL DE PAGO --}}
                                    @if($compra->deuda > 0.01)
                                    <div class="modal fade" id="modalPago{{ $compra->id }}" tabindex="-1" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered">
                                            <div class="modal-content border-0 shadow-lg rounded-4">
                                                <div class="modal-header bg-success text-white">
                                                    <h5 class="modal-title fw-bold">💰 Registrar Pago</h5>
                                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                                </div>
                                                <form action="{{ route('compras.abonar', $compra->id) }}" method="POST">
                                                    @csrf
                                                    @method('PUT')
                                                    <div class="modal-body p-4 text-start">
                                                        <div class="alert alert-warning border-0 text-dark mb-4">
                                                            <div class="d-flex justify-content-between mb-1">
                                                                <span>Total Factura:</span>
                                                                <strong>${{ number_format($compra->total_compra, 2, ',', '.') }}</strong>
                                                            </div>
                                                            <div class="d-flex justify-content-between text-danger fw-bold">
                                                                <span>Deuda Pendiente:</span>
                                                                <span>${{ number_format($compra->deuda, 2, ',', '.') }}</span>
                                                            </div>
                                                        </div>
                                                        <label class="fw-bold mb-2">Monto a Abonar ($)</label>
                                                        <input type="number" name="monto_abono" 
                                                               class="form-control form-control-lg fw-bold text-success" 
                                                               step="0.01" min="0.01" max="{{ $compra->deuda }}" 
                                                               value="{{ $compra->deuda }}" required>
                                                    </div>
                                                    <div class="modal-footer border-0">
                                                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancelar</button>
                                                        <button type="submit" class="btn btn-success fw-bold px-4">Confirmar Pago</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                    @endif

                                    {{-- MODAL DE DETALLES --}}
                                    <div class="modal fade text-start" id="modalDetalle{{ $compra->id }}" tabindex="-1" aria-hidden="true">
                                        <div class="modal-dialog modal-lg modal-dialog-centered">
                                            <div class="modal-content border-0 shadow-lg rounded-4">
                                                <div class="modal-header bg-primary text-white">
                                                    <h5 class="modal-title fw-bold">🧾 Detalle Compra #{{ $compra->id }}</h5>
                                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body p-4">
                                                    
                                                    {{-- CABECERA --}}
                                                    <div class="row mb-4 p-3 bg-light rounded-3 border mx-1">
                                                        <div class="col-md-6">
                                                            <small class="text-muted fw-bold text-uppercase">Proveedor</small>
                                                            <div class="fw-bold fs-5 text-dark">{{ $compra->proveedor->nombre }}</div>
                                                        </div>
                                                        <div class="col-md-6 text-end">
                                                            <small class="text-muted fw-bold text-uppercase">Factura</small>
                                                            <div class="fw-bold fs-5 text-dark">{{ $compra->numero_factura ?? 'N/A' }}</div>
                                                            <div class="small text-muted">{{ date('d F, Y', strtotime($compra->fecha_compra)) }}</div>
                                                        </div>
                                                    </div>

                                                    <div class="row">
                                                        {{-- PRODUCTOS --}}
                                                        <div class="col-md-7">
                                                            <h6 class="fw-bold text-secondary mb-3 ps-2">📦 Productos</h6>
                                                            <div class="table-responsive border rounded-3 mb-3">
                                                                <table class="table table-sm table-striped align-middle mb-0" style="font-size: 0.9rem;">
                                                                    <thead class="bg-white">
                                                                        <tr class="text-uppercase small text-muted">
                                                                            <th class="ps-3 py-2">Producto</th>
                                                                            <th class="text-center">Cant.</th>
                                                                            <th class="text-end pe-3">Subtotal</th>
                                                                        </tr>
                                                                    </thead>
                                                                    <tbody>
                                                                        @foreach($compra->detalles as $detalle)
                                                                        <tr>
                                                                            <td class="ps-3 fw-bold">{{ $detalle->producto->nombre ?? 'Eliminado' }}</td>
                                                                            
                                                                            {{-- 🟢 CAMBIO CRÍTICO: FORMATO ESPAÑOL --}}
                                                                            <td class="text-center">
                                                                                @if(isset($detalle->producto) && $detalle->producto->tipo_unidad == 'KG')
                                                                                    {{-- Si son 15000kg se verá: 15.000,000 --}}
                                                                                    {{ number_format($detalle->cantidad, 3, ',', '.') }} <small class="text-muted">Kg</small>
                                                                                @else
                                                                                    {{ number_format($detalle->cantidad, 0, ',', '.') }} <small class="text-muted">Und</small>
                                                                                @endif
                                                                            </td>
                                                                            
                                                                            <td class="text-end pe-3 fw-bold">${{ number_format($detalle->cantidad * $detalle->costo_unitario, 2, ',', '.') }}</td>
                                                                        </tr>
                                                                        @endforeach
                                                                    </tbody>
                                                                </table>
                                                            </div>
                                                        </div>

                                                        {{-- HISTORIAL PAGOS --}}
                                                        <div class="col-md-5">
                                                            <h6 class="fw-bold text-secondary mb-3 ps-2">💰 Historial de Pagos</h6>
                                                            <div class="table-responsive border rounded-3 bg-white" style="max-height: 200px; overflow-y: auto;">
                                                                <table class="table table-sm mb-0" style="font-size: 0.85rem;">
                                                                    <thead class="bg-light sticky-top">
                                                                        <tr>
                                                                            <th class="ps-3 py-2">Fecha</th>
                                                                            <th class="text-end pe-3">Monto</th>
                                                                        </tr>
                                                                    </thead>
                                                                    <tbody>
                                                                        @forelse($compra->pagos as $pago)
                                                                            <tr>
                                                                                <td class="ps-3 text-muted">
                                                                                    {{ date('d/m/Y', strtotime($pago->fecha_pago)) }}
                                                                                </td>
                                                                                <td class="text-end pe-3 text-success fw-bold">
                                                                                    + ${{ number_format($pago->monto, 2, ',', '.') }}
                                                                                </td>
                                                                            </tr>
                                                                        @empty
                                                                            <tr><td colspan="2" class="text-center text-muted py-3 small">Sin pagos registrados</td></tr>
                                                                        @endforelse
                                                                    </tbody>
                                                                </table>
                                                            </div>
                                                            
                                                            {{-- Resumen Financiero --}}
                                                            <div class="mt-3 p-3 bg-light rounded-3 border">
                                                                <div class="d-flex justify-content-between small mb-1">
                                                                    <span>Total:</span>
                                                                    <strong>${{ number_format($compra->total_compra, 2, ',', '.') }}</strong>
                                                                </div>
                                                                <div class="d-flex justify-content-between small mb-1">
                                                                    <span>Pagado:</span>
                                                                    <strong class="text-success">${{ number_format($compra->monto_pagado, 2, ',', '.') }}</strong>
                                                                </div>
                                                                <hr class="my-2">
                                                                <div class="d-flex justify-content-between fw-bold">
                                                                    <span>Deuda:</span>
                                                                    <span class="{{ $compra->deuda > 0 ? 'text-danger' : 'text-success' }}">
                                                                        ${{ number_format($compra->deuda, 2, ',', '.') }}
                                                                    </span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                </div>
                                                <div class="modal-footer border-0">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="text-center py-5"><h5 class="text-muted">No hay compras registradas</h5></td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-footer bg-white border-0 py-3">
            {{ $compras->links() }} 
        </div>
    </div>
</div>

<style>
    .bg-light { background-color: #f8f9fa !important; }
    .fade-in { animation: fadeIn 0.5s ease-out; }
    @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
    ::-webkit-scrollbar { width: 6px; height: 6px; }
    ::-webkit-scrollbar-thumb { background: #ccc; border-radius: 3px; }
</style>
@endsection