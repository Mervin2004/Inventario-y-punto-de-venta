@extends('layout')

@section('content')
<div class="container-fluid px-4 fade-in">
    <div class="d-flex justify-content-between align-items-center mb-4 mt-4">
        <h3 class="fw-bold text-dark mb-0">🔐 Historial de Arqueos</h3>
        <a href="{{ route('arqueos.create') }}" class="btn btn-primary shadow-sm rounded-3 fw-bold">
            + Nuevo Cierre
        </a>
    </div>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table align-middle mb-0 table-hover table-sm" style="font-size: 0.9rem;">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-4 py-3">Fecha</th>
                            <th class="text-end text-success">Base Inicial</th>
                            <th class="text-end text-primary">Ventas Efec.</th>
                            {{-- COLUMNA DIGITAL --}}
                            <th class="text-end text-info">Digital</th> 
                            <th class="text-end text-danger">Gastos</th>
                            
                            {{-- TOTALIZACIÓN --}}
                            <th class="text-end fw-bold bg-light border-start">Total Caja</th>
                            
                            {{-- AUDITORÍA DE EFECTIVO --}}
                            <th class="text-center fw-bold border-start">Estado (Cuadre)</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($arqueos as $arq)
                        @php
                            // Calculamos si hubo sobrante/faltante
                            $diferencia = $arq->diferencia;

                            // 🟢 CORRECCIÓN VISUAL: Separar comentario del usuario de la data técnica
                            // El controlador guarda: "Comentario | AUDIT: {json}"
                            // Aquí solo mostramos la parte antes del separador.
                            $comentarioGasto = "";
                            if ($arq->descripcion_gastos) {
                                $partes = explode(' | AUDIT:', $arq->descripcion_gastos);
                                $comentarioGasto = $partes[0]; // Tomamos solo el texto real
                            }
                        @endphp
                        <tr>
                            <td class="ps-4">
                                <div class="fw-bold text-dark">{{ $arq->fecha_cierre->format('d/m/Y') }}</div>
                                <div class="small text-muted">{{ $arq->fecha_cierre->format('h:i A') }}</div>
                                
                                {{-- Solo mostramos si hay texto real del usuario --}}
                                @if(!empty($comentarioGasto))
                                    <div class="text-danger small fst-italic" style="font-size: 0.75rem;">
                                        Gasto: {{ Str::limit($comentarioGasto, 20) }}
                                    </div>
                                @endif
                            </td>
                            
                            {{-- DESGLOSE --}}
                            <td class="text-end text-success fw-bold text-nowrap">
                                + ${{ number_format($arq->base_inicial, 2) }}
                            </td>
                            <td class="text-end text-primary text-nowrap">
                                + ${{ number_format($arq->efectivo_sistema, 2) }}
                            </td>
                            <td class="text-end text-info fw-bold text-nowrap">
                                + ${{ number_format($arq->digital_sistema, 2) }}
                            </td>
                            <td class="text-end text-danger fw-bold text-nowrap">
                                - ${{ number_format($arq->gastos_efectivo, 2) }}
                            </td>
                            
                            {{-- TOTAL DEL CIERRE (SISTEMA) --}}
                            <td class="text-end fw-bold bg-light border-start fs-6 text-dark text-nowrap">
                                ${{ number_format($arq->total_sistema, 2) }}
                            </td>
                            
                            {{-- ESTADO DEL CUADRE --}}
                            <td class="text-center border-start">
                                @if(abs($diferencia) < 0.01)
                                    <span class="badge bg-success shadow-sm">✅ Perfecto</span>
                                @elseif($diferencia < 0)
                                    <div class="d-flex flex-column align-items-center">
                                        <span class="badge bg-danger mb-1">Falta ${{ number_format(abs($diferencia), 2) }}</span>
                                        <small class="text-muted" style="font-size: 0.7rem;">(Real: ${{ number_format($arq->efectivo_real, 2) }})</small>
                                    </div>
                                @else
                                    <div class="d-flex flex-column align-items-center">
                                        <span class="badge bg-warning text-dark mb-1">Sobra ${{ number_format($diferencia, 2) }}</span>
                                        <small class="text-muted" style="font-size: 0.7rem;">(Real: ${{ number_format($arq->efectivo_real, 2) }})</small>
                                    </div>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">
                                No hay cierres registrados.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-footer bg-white border-0 py-3 d-flex justify-content-center">
            {{ $arqueos->links() }}
        </div>
    </div>
</div>
@endsection