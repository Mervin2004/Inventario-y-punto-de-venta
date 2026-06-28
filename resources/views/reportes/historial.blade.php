@extends('layout')

@section('content')
<div class="container-fluid px-4 fade-in">
    
    <div class="d-flex justify-content-between align-items-center mb-4 mt-4 print-header">
        <div class="text-center text-md-start">
            <h3 class="fw-bold text-dark mb-0">📅 Historial de Cierres Diarios</h3>
            <p class="text-muted small mb-0">Registro histórico de ventas, ganancias y flujo de caja.</p>
        </div>
        
        <div class="d-print-none">
            <a href="{{ route('reportes.balance') }}" class="btn btn-outline-primary shadow-sm rounded-3 me-2">
                📊 Ver Balance General
            </a>
            <button onclick="window.print()" class="btn btn-secondary shadow-sm rounded-3">
                🖨️ Imprimir
            </button>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4 print-card">
        <div class="card-body p-0">
            <div class="table-responsive print-table-fix">
                <table class="table align-middle mb-0 table-hover">
                    <thead class="bg-light">
                        <tr>
                            <th class="py-3 text-uppercase small text-muted fw-bold text-center">Fecha</th>
                            <th class="py-3 text-uppercase small text-muted fw-bold text-center">Cant. Fac.</th>
                            <th class="py-3 text-uppercase small text-muted fw-bold text-center">Facturado</th>
                            
                            {{-- COLUMNA DE FLUJO REAL --}}
                            <th class="py-3 text-uppercase small text-primary fw-bold text-center bg-primary bg-opacity-10">Dinero Recibido</th>
                            
                            <th class="py-3 text-uppercase small text-success fw-bold text-center">Ganancia</th>
                            <th class="py-3 text-uppercase small text-danger fw-bold text-center" style="min-width: 250px;">Detalle Pérdidas</th>
                            <th class="py-3 text-uppercase small text-dark fw-bold text-center">Neto</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($registros as $dia)
                        <tr class="border-bottom-0">
                            <td class="text-center">
                                <div class="d-flex flex-column align-items-center">
                                    <span class="fw-bold text-dark fs-5">
                                        {{ \Carbon\Carbon::parse($dia->fecha)->format('d/m/Y') }}
                                    </span>
                                    <span class="text-muted small text-uppercase">
                                        {{ \Carbon\Carbon::parse($dia->fecha)->locale('es')->isoFormat('dddd') }}
                                    </span>
                                </div>
                            </td>

                            <td class="text-center">
                                <span class="badge bg-secondary bg-opacity-10 text-secondary rounded-pill px-3 print-badge">
                                    {{ $dia->ventas_count }}
                                </span>
                            </td>

                            <td class="text-center fw-bold text-muted">
                                ${{ number_format($dia->total_venta, 2) }}
                            </td>

                            <td class="text-center fw-bold text-primary bg-primary bg-opacity-10 print-color-adjust">
                                ${{ number_format($dia->total_ingreso, 2) }}
                            </td>

                            <td class="text-center text-success fw-bold">
                                + ${{ number_format($dia->ganancia_bruta, 2) }}
                            </td>

                            <td class="text-start ps-4">
                                @if($dia->total_perdida > 0)
                                    <div class="fw-bold text-danger mb-2 text-center">
                                        - ${{ number_format($dia->total_perdida, 2) }}
                                    </div>
                                    
                                    <div class="bg-danger bg-opacity-10 rounded-3 p-2 small print-color-adjust">
                                        @foreach($dia->mermas_list as $merma)
                                            <div class="border-bottom border-danger border-opacity-25 pb-1 mb-1 last-no-border">
                                                <div class="d-flex justify-content-between align-items-center">
                                                    <span class="fw-bold text-dark">{{ $merma->producto->nombre }}</span>
                                                    
                                                    {{-- 🟢 CORRECCIÓN: DETECCIÓN DE KILOGRAMOS VS UNIDAD --}}
                                                    <span class="text-danger fw-bold ms-2">
                                                        @if(optional($merma->producto)->tipo_unidad == 'KG')
                                                            x{{ number_format($merma->cantidad, 3, ',', '.') }} Kg
                                                        @else
                                                            x{{ number_format($merma->cantidad, 0, ',', '.') }} Und
                                                        @endif
                                                    </span>
                                                </div>
                                                
                                                @if($merma->producto->descripcion)
                                                    <div class="text-muted fst-italic text-start" style="font-size: 0.9em; line-height: 1.2;">
                                                        {{ Str::limit($merma->producto->descripcion, 40) }}
                                                    </div>
                                                @endif
                                                
                                                <div class="text-muted text-start" style="font-size: 0.85em;">
                                                    Motivo: {{ $merma->motivo }}
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                @else
                                    <div class="text-center text-muted opacity-25 small">-</div>
                                @endif
                            </td>

                            <td class="text-center">
                                @php $esPositivo = $dia->balance_neto >= 0; @endphp
                                <span class="fw-bold fs-5 {{ $esPositivo ? 'text-dark' : 'text-danger' }}">
                                    {{ $esPositivo ? '+' : '' }} ${{ number_format($dia->balance_neto, 2) }}
                                </span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-5">
                                <h4 class="text-muted opacity-50">No hay registros históricos aún 📅</h4>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card-footer bg-white border-0 py-3 d-flex justify-content-center d-print-none">
            {{ $registros->links() }}
        </div>
    </div>
</div>

<style>
    .bg-light-subtle { background-color: #f8f9fa !important; }
    .fade-in { animation: fadeIn 0.4s ease-out; }
    .last-no-border:last-child { border-bottom: 0 !important; margin-bottom: 0 !important; }
    @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }

    /* ESTILOS DE IMPRESIÓN */
    @media print {
        .d-print-none, .navbar, .btn, footer, .card-footer { display: none !important; }
        @page { size: landscape; margin: 10mm; }
        body { background: white !important; margin: 0 !important; padding: 0 !important; }
        .container-fluid { width: 100% !important; margin: 0 auto !important; }
        .print-header { display: block !important; text-align: center !important; margin-bottom: 20px !important; }
        .table th, .table td { text-align: center !important; vertical-align: middle !important; }
        .table td.text-start, .table td.text-start div, .table td.text-start span { text-align: left !important; }
        .print-card { border: none !important; box-shadow: none !important; }
        .table-responsive { overflow: visible !important; }
        .print-color-adjust { -webkit-print-color-adjust: exact !important; print-color-adjust: exact !important; }
        .print-badge { border: 1px solid #999 !important; color: #000 !important; }
    }
</style>
@endsection