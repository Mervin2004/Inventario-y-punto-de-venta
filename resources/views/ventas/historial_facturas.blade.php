@extends('layout')

@section('content')
<div class="container-fluid px-4 fade-in">
    
    <div class="d-flex justify-content-between align-items-center mb-4 mt-4">
        <div>
            <h3 class="fw-bold text-dark mb-0">📜 Historial de Facturas</h3>
            <p class="text-muted small mb-0">Registro y auditoría de ventas</p>
        </div>
        
        <a href="{{ route('ventas.create') }}" 
           class="btn btn-success shadow-sm fw-bold px-4 rounded-3 d-flex align-items-center gap-2">
            <span class="fs-5">+</span> <span>Nueva Venta</span>
        </a>
    </div>

    {{-- BARRA DE BÚSQUEDA --}}
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-1">
            <form action="{{ route('ventas.index') }}" method="GET" class="d-flex align-items-center">
                <div class="ps-3 text-success">🔍</div>
                <input type="text" name="buscar" class="form-control border-0 shadow-none py-3 ps-3" 
                       placeholder="Buscar por código, cliente o referencia..." value="{{ request('buscar') }}">
                @if(request('buscar')) 
                    <a href="{{ route('ventas.index') }}" class="btn btn-light text-muted me-2 rounded-circle">✕</a> 
                @endif
                <button class="btn btn-dark rounded-3 m-1 px-4 fw-bold" type="submit">Buscar</button>
            </form>
        </div>
    </div>

    {{-- TABLA DE RESULTADOS --}}
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table align-middle mb-0 table-hover">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-4 py-3 text-muted small fw-bold">Código</th>
                            <th class="py-3 text-muted small fw-bold">Fecha Emisión</th>
                            <th class="py-3 text-muted small fw-bold">Cliente</th>
                            <th class="py-3 text-muted small fw-bold">Estado / Pagos</th>
                            <th class="py-3 text-muted small fw-bold text-end pe-5">Total (Bs / $)</th>
                            <th class="text-end pe-4 py-3 text-muted small fw-bold">Ver</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($ventas as $venta)
                        
                        {{-- 🟢 CÁLCULO DE TASA Y MONTOS PARA LA FILA ACTUAL --}}
                        @php
                            // Usar tasa guardada o la actual por defecto
                            $tasa = ($venta->tasa_cambio > 1) ? $venta->tasa_cambio : ($configuracion->tasa_cambio ?? 1);
                            
                            // Conversión de Totales
                            $totalBs = $venta->total * $tasa;
                            $abonadoBs = $venta->total_pagado * $tasa;
                            $restanteBs = $venta->deuda_restante * $tasa;
                        @endphp

                        <tr class="border-bottom-0">
                            <td class="ps-4">
                                <span class="font-monospace bg-light text-dark px-2 py-1 rounded border fw-bold">
                                    {{ $venta->codigo_factura }}
                                </span>
                            </td>
                            
                            <td>
                                <div class="d-flex flex-column">
                                    <span class="text-dark fw-bold">{{ $venta->fecha->format('d/m/Y') }}</span>
                                    <span class="text-muted small">{{ $venta->fecha->format('h:i A') }}</span>
                                </div>
                            </td>

                            <td>
                                @if($venta->cliente)
                                    <div class="d-flex flex-column">
                                        <span class="fw-bold text-dark">{{ $venta->cliente->nombres }} {{ $venta->cliente->apellidos }}</span>
                                    </div>
                                @else
                                    <span class="text-danger small">Cliente Eliminado</span>
                                @endif
                            </td>

                            <td>
                                @if($venta->estado == 'pendiente')
                                    <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle rounded-pill px-3 mb-1">
                                        ⏳ CRÉDITO PENDIENTE
                                    </span>
                                @else
                                    <span class="badge bg-success-subtle text-success-emphasis border border-success-subtle rounded-pill px-3 mb-1">
                                        ✅ PAGADO
                                    </span>
                                @endif

                                @if($venta->pagos->count() > 0)
                                    <div class="mt-2 border-start border-3 border-secondary ps-2">
                                        {{-- Título genérico --}}
                                        <div class="small text-muted fst-italic mb-1">Últimos pagos:</div>
                                        
                                        @foreach($venta->pagos->take(3) as $pago)
                                            @php
                                                // 🟢 LÓGICA DE VISUALIZACIÓN POR MONEDA
                                                $metodosBs = ['Efectivo (Bs)', 'Pago Móvil', 'Punto de Venta', 'Biopago'];
                                                $esBs = in_array($pago->metodo_pago, $metodosBs);
                                                
                                                // Si es Bs, reconvertimos usando la tasa de la factura para mostrar lo real
                                                if($esBs) {
                                                    $montoVisual = $pago->monto * $tasa;
                                                    $textoMonto = "Bs " . number_format($montoVisual, 2, ',', '.');
                                                    $claseColor = "text-primary"; // Azul para Bs
                                                } else {
                                                    $textoMonto = "$" . number_format($pago->monto, 2, ',', '.');
                                                    $claseColor = "text-success"; // Verde para USD
                                                }
                                            @endphp

                                            <div class="small text-muted d-flex gap-2 align-items-center">
                                                <span>📅 {{ $pago->fecha_pago->format('d/m') }}</span>
                                                
                                                {{-- Monto con color según moneda --}}
                                                <span class="{{ $claseColor }} fw-bold">
                                                    {{ $textoMonto }}
                                                </span>
                                                
                                                <span class="fst-italic opacity-75" style="font-size: 0.8em">
                                                    ({{ Str::limit($pago->metodo_pago, 12) }})
                                                </span>
                                            </div>
                                        @endforeach
                                    </div>
                                @else
                                    <div class="small text-muted mt-1 fst-italic">Sin pagos registrados</div>
                                @endif
                            </td>

                            {{-- COLUMNA TOTALES (Bs Primero) --}}
                            <td class="text-end pe-5">
                                @if($venta->estado == 'pendiente' && $venta->total_pagado > 0)
                                    {{-- CASO CRÉDITO CON ABONOS --}}
                                    <div class="d-flex flex-column align-items-end">
                                        {{-- Total --}}
                                        <span class="text-dark fw-bold" style="font-size: 0.9rem;">
                                            Bs {{ number_format($totalBs, 2, ',', '.') }}
                                        </span>
                                        <span class="text-muted small mb-1" style="font-size: 0.75rem;">Ref: ${{ number_format($venta->total, 2, ',', '.') }}</span>
                                        
                                        {{-- Abonado --}}
                                        <span class="text-success small fw-bold">
                                            - Abono: Bs {{ number_format($abonadoBs, 2, ',', '.') }}
                                        </span>
                                        
                                        {{-- Resta --}}
                                        <div class="border-top border-danger-subtle mt-1 pt-1 text-end">
                                            <span class="fw-bold text-danger fs-6">
                                                Resta: Bs {{ number_format($restanteBs, 2, ',', '.') }}
                                            </span><br>
                                            <span class="text-danger small opacity-75">
                                                (Ref: ${{ number_format($venta->deuda_restante, 2, ',', '.') }})
                                            </span>
                                        </div>
                                    </div>
                                @else
                                    {{-- CASO NORMAL / PAGADO --}}
                                    <div class="d-flex flex-column align-items-end">
                                        {{-- Principal en Bolívares --}}
                                        <span class="fw-bold text-dark fs-5">
                                            Bs {{ number_format($totalBs, 2, ',', '.') }}
                                        </span>
                                        {{-- Referencia en Dólares --}}
                                        <span class="text-muted fw-bold small">
                                            Ref: $ {{ number_format($venta->total, 2, ',', '.') }}
                                        </span>
                                        {{-- Tasa usada --}}
                                        <span class="text-secondary small fst-italic" style="font-size: 0.7rem;">
                                            (Tasa: {{ number_format($tasa, 2, ',', '.') }})
                                        </span>
                                    </div>
                                @endif
                            </td>

                            <td class="text-end pe-4">
                                <a href="{{ route('ventas.show', $venta->id) }}" class="btn btn-icon btn-light text-info shadow-sm" title="Ver Detalle">
                                    👁️
                                </a>
                                <a href="{{ route('ventas.ticket', $venta->id) }}" target="_blank" class="btn btn-icon btn-light text-dark shadow-sm ms-1" title="Imprimir Ticket">
                                    🖨️
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <div class="fs-1 text-muted opacity-25">📭</div>
                                <h5 class="text-muted">No hay facturas registradas</h5>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        
        @if(method_exists($ventas, 'links'))
        <div class="card-footer bg-white border-0 py-3 d-flex justify-content-center">
            {{ $ventas->withQueryString()->links() }}
        </div>
        @endif
    </div>
</div>

<style>
    .bg-light-subtle { background-color: #f8f9fa !important; }
    .btn-icon { width: 36px; height: 36px; display: inline-flex; align-items: center; justify-content: center; border-radius: 8px; transition: all 0.2s ease; }
    .btn-icon:hover { transform: translateY(-2px); background-color: #e9ecef; }
    .table-hover tbody tr:hover { background-color: rgba(25, 135, 84, 0.04); cursor: default; }
    .fade-in { animation: fadeIn 0.4s ease-out; }
    @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
</style>
@endsection