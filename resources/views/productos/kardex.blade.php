@extends('layout')

@section('content')
<div class="container-fluid px-4 fade-in">
    
    <div class="d-flex justify-content-between align-items-center mt-4 mb-4">
        <div>
            <h3 class="fw-bold text-dark mb-0">🕵️‍♂️ Kardex Físico</h3>
            <p class="text-muted small mb-0">Rastreo de movimientos del producto</p>
        </div>
        <a href="{{ route('productos.index') }}" class="btn btn-outline-secondary shadow-sm rounded-3">
            ⬅ Volver
        </a>
    </div>

    <div class="card border-0 shadow-sm rounded-4 mb-4 bg-primary bg-opacity-10 border-start border-primary border-5">
        <div class="card-body d-flex align-items-center p-4">
            <div class="bg-white p-3 rounded-circle shadow-sm me-4 text-primary fs-2">📦</div>
            <div>
                <h4 class="fw-bold text-primary mb-1">{{ $producto->nombre }}</h4>
                <div class="text-muted">
                    <span class="badge bg-white text-dark border me-2">Código: {{ $producto->codigo_barras ?? 'Sin Código' }}</span>
                    <span class="badge {{ $producto->tipo_unidad == 'KG' ? 'bg-warning text-dark' : 'bg-secondary text-white' }} border ms-1">
                        {{ $producto->tipo_unidad == 'KG' ? '⚖️ Por Peso' : '📦 Por Unidad' }}
                    </span>
                </div>
            </div>
            <div class="ms-auto text-end">
                <small class="text-uppercase fw-bold text-muted">Existencia Actual</small>
                <h1 class="fw-bold text-dark mb-0 display-6">
                    @if($producto->tipo_unidad == 'KG')
                        {{ number_format($producto->stock, 3, ',', '.') }} <small class="fs-6 text-muted">Kg</small>
                    @else
                        {{ number_format($producto->stock, 0, ',', '.') }} <small class="fs-6 text-muted">Und</small>
                    @endif
                </h1>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 text-center">
                    <thead class="bg-dark text-white">
                        <tr>
                            <th class="py-3 ps-4 text-start">Fecha</th>
                            <th>Movimiento</th>
                            <th>Referencia / Motivo</th>
                            <th class="text-success bg-success bg-opacity-25 fw-bold">Entrada (+)</th>
                            <th class="text-danger bg-danger bg-opacity-25 fw-bold">Salida (-)</th>
                            <th class="text-primary bg-primary bg-opacity-25 fw-bold border-start">Saldo</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($historial as $mov)
                            <tr>
                                <td class="ps-4 text-start fw-bold text-secondary">
                                    {{ date('d/m/Y', strtotime($mov['fecha'])) }}
                                </td>
                                <td>
                                    @if($mov['tipo'] == 'Compra')
                                        <span class="badge bg-success bg-opacity-10 text-success border border-success px-3">COMPRA</span>
                                    @elseif($mov['tipo'] == 'Venta')
                                        <span class="badge bg-danger bg-opacity-10 text-danger border border-danger px-3">VENTA</span>
                                    @else
                                        <span class="badge bg-warning text-dark border border-warning px-3">AJUSTE</span>
                                    @endif
                                </td>
                                <td class="small text-muted fst-italic text-uppercase">
                                    {{ $mov['referencia'] ?: '---' }}
                                </td>
                                
                                @php
                                    $decimales = $producto->tipo_unidad == 'KG' ? 3 : 0;
                                    $unidad = $producto->tipo_unidad == 'KG' ? 'Kg' : 'Und';
                                @endphp

                                <td class="bg-success bg-opacity-10 text-success fw-bold">
                                    @if($mov['entrada'] > 0) 
                                        +{{ number_format($mov['entrada'], $decimales, ',', '.') }} <small style="font-size: 0.7em; opacity: 0.7;">{{ $unidad }}</small>
                                    @endif
                                </td>
                                <td class="bg-danger bg-opacity-10 text-danger fw-bold">
                                    @if($mov['salida'] > 0) 
                                        -{{ number_format($mov['salida'], $decimales, ',', '.') }} <small style="font-size: 0.7em; opacity: 0.7;">{{ $unidad }}</small>
                                    @endif
                                </td>
                                <td class="bg-primary bg-opacity-10 fw-bold fs-5 text-dark border-start">
                                    {{ number_format($mov['saldo'], $decimales, ',', '.') }} <small class="fs-6 text-muted">{{ $unidad }}</small>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="py-5 text-center text-muted">Sin movimientos</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection