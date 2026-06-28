@extends('layout')

@section('content')
<div class="container-fluid px-4 fade-in">
    
    {{-- ENCABEZADO DE IMPRESIÓN --}}
    <div class="d-none d-print-block text-center mt-4 mb-4">
        <h2 class="fw-bold text-uppercase mb-1">Sistema de Inventario</h2>
        <h5 class="text-muted fw-light mb-2">Reporte de Balance Gerencial y Arqueo</h5>
        <div class="d-flex justify-content-center gap-4 text-secondary small">
            <span>📅 Fecha: <strong>{{ date('d/m/Y') }}</strong></span>
            <span>⏰ Hora: <strong>{{ date('h:i A') }}</strong></span>
        </div>
        <hr class="my-3 border-dark opacity-50">
    </div>

    {{-- ENCABEZADO DE PANTALLA --}}
    <div class="d-flex justify-content-between align-items-center mb-4 mt-4">
        <div>
            <h3 class="fw-bold text-dark mb-0">📊 Dashboard Financiero</h3>
            <p class="text-muted small mb-0">Resumen de operaciones, ganancias y arqueo de caja</p>
        </div>
        
        <div class="no-print">
            <a href="{{ route('reportes.historial') }}" class="btn btn-outline-primary shadow-sm rounded-3 me-2 fw-bold">
                📅 Ver Historial
            </a>
            <a href="{{ route('arqueos.create') }}" class="btn btn-dark shadow-sm fw-bold px-4 rounded-3 me-2">
                🔐 Cerrar Caja
            </a>
            <button onclick="window.print()" class="btn btn-secondary shadow-sm rounded-3">
                🖨️ Imprimir
            </button>
        </div>
    </div>

    {{-- 1. INDICADORES DE RENDIMIENTO (KPIs) --}}
    <h6 class="fw-bold text-secondary mb-3 small text-uppercase ls-1">🏁 Resultados del Día</h6>
    <div class="row row-cols-1 row-cols-md-5 g-3 mb-4 print-keep-together">
        {{-- Ventas --}}
        <div class="col">
            <div class="p-3 bg-white border shadow-sm rounded-4 h-100">
                <small class="text-uppercase text-muted fw-bold" style="font-size: 0.7rem;">Ventas Totales</small>
                <h4 class="fw-bold text-dark mb-0">${{ number_format($totalVendidoHoy, 2) }}</h4>
            </div>
        </div>
        {{-- Ganancia Bruta --}}
        <div class="col">
            <div class="p-3 bg-success bg-opacity-10 border border-success border-opacity-25 rounded-4 h-100">
                <small class="text-uppercase text-success fw-bold" style="font-size: 0.7rem;">Ganancia Bruta</small>
                <h4 class="fw-bold text-success mb-0">+${{ number_format($gananciaDia, 2) }}</h4>
            </div>
        </div>
        {{-- Mermas --}}
        <div class="col">
            <div class="p-3 bg-danger bg-opacity-10 border border-danger border-opacity-25 rounded-4 h-100">
                <small class="text-uppercase text-danger fw-bold" style="font-size: 0.7rem;">Pérdidas (Mermas)</small>
                <h4 class="fw-bold text-danger mb-0">-${{ number_format($totalPerdidasHoy, 2) }}</h4>
            </div>
        </div>
        {{-- Dinero Real --}}
        <div class="col">
            <div class="p-3 bg-warning bg-opacity-10 border border-warning border-opacity-25 rounded-4 h-100">
                <small class="text-uppercase text-dark fw-bold" style="font-size: 0.7rem;">Dinero Recibido</small>
                <h4 class="fw-bold text-dark mb-0">${{ number_format($ingresoRealHoy, 2) }}</h4>
            </div>
        </div>
        {{-- Balance Neto --}}
        <div class="col">
            <div class="p-3 {{ $balanceNetoHoy >= 0 ? 'bg-primary text-white' : 'bg-dark text-white' }} rounded-4 shadow-sm h-100">
                <small class="text-uppercase fw-bold opacity-75" style="font-size: 0.7rem;">Ganancia Neta Real</small>
                <h4 class="fw-bold mb-0">{{ $balanceNetoHoy >= 0 ? '+' : '' }}${{ number_format($balanceNetoHoy, 2) }}</h4>
            </div>
        </div>
    </div>

    {{-- 2. DESGLOSE DE DINERO (ARQUEO) --}}
    <h6 class="fw-bold text-secondary mb-3 small text-uppercase ls-1">💰 Desglose de Caja (¿Dónde está el dinero?)</h6>
    <div class="row g-3 mb-4 print-keep-together">
        {{-- Efectivo USD --}}
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 bg-white border-start border-4 border-success h-100">
                <div class="card-body p-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="small text-muted fw-bold text-uppercase">Efectivo (Divisa)</div>
                            <div class="fs-4 fw-bold text-dark">$ {{ number_format($cajaDivisa ?? 0, 2, ',', '.') }}</div>
                        </div>
                        <div class="fs-2 text-success opacity-50">💵</div>
                    </div>
                </div>
            </div>
        </div>
        {{-- Banco BS --}}
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 bg-white border-start border-4 border-info h-100">
                <div class="card-body p-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="small text-muted fw-bold text-uppercase">Banco / Pago Móvil</div>
                            <div class="fs-4 fw-bold text-dark">$ {{ number_format($cajaBolivares ?? 0, 2, ',', '.') }}</div>
                            @php $tasa = \App\Models\Configuracion::first()->tasa_cambio ?? 1; @endphp
                            <small class="text-info fw-bold">≈ Bs {{ number_format(($cajaBolivares ?? 0) * $tasa, 2, ',', '.') }}</small>
                        </div>
                        <div class="fs-2 text-info opacity-50">🏦</div>
                    </div>
                </div>
            </div>
        </div>
        {{-- Zelle --}}
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 bg-white border-start border-4 border-primary h-100">
                <div class="card-body p-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="small text-muted fw-bold text-uppercase">Zelle / Digital</div>
                            <div class="fs-4 fw-bold text-dark">$ {{ number_format($cajaOtros ?? 0, 2, ',', '.') }}</div>
                        </div>
                        <div class="fs-2 text-primary opacity-50">📱</div>
                    </div>
                </div>
            </div>
        </div>
        {{-- Créditos --}}
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 bg-white border-start border-4 border-warning h-100">
                <div class="card-body p-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="small text-muted fw-bold text-uppercase">Créditos (Por Cobrar)</div>
                            <div class="fs-4 fw-bold text-dark">$ {{ number_format($creditosHoy ?? 0, 2, ',', '.') }}</div>
                        </div>
                        <div class="fs-2 text-warning opacity-50">📒</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- 3. GRÁFICAS Y TOP 5 --}}
    <div class="row g-4 mb-4 print-keep-together">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-header bg-white border-0 pt-4 px-4 d-flex justify-content-between">
                    <h5 class="fw-bold text-dark mb-0">📈 Rendimiento Semanal</h5>
                    <span class="badge bg-light text-muted border">Últimos 7 días</span>
                </div>
                <div class="card-body px-4 pb-4">
                    <div class="chart-container" id="chart-wrapper">
                        <canvas id="ventasChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-header bg-white border-0 pt-4 px-4">
                    <h5 class="fw-bold text-dark mb-0">🏆 Top Productos (Mes)</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <tbody class="border-top-0">
                                @forelse($topProductos as $index => $item)
                                <tr>
                                    <td class="ps-4" style="width: 50px;">
                                        <span class="badge bg-light text-dark border rounded-circle" style="width: 25px; height: 25px; line-height: 20px;">{{ $index + 1 }}</span>
                                    </td>
                                    <td>
                                        <div class="fw-bold text-dark">{{ $item->producto->nombre ?? 'Producto Eliminado' }}</div>
                                        <small class="text-muted">
                                            @if(isset($item->producto) && $item->producto->tipo_unidad == 'KG')
                                                {{ number_format($item->total_vendido, 3, ',', '.') }} Kg
                                            @else
                                                {{ number_format($item->total_vendido, 0, ',', '.') }} Und
                                            @endif
                                        </small>
                                    </td>
                                    <td class="pe-4 text-end">
                                        <div class="fw-bold text-success">
                                            ${{ number_format(($item->producto->precio_venta ?? 0) * $item->total_vendido, 2) }}
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="3" class="text-center py-4 text-muted">Sin ventas este mes 😴</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- 4. DETALLE DE MERMAS DEL DÍA --}}
    @if(isset($mermasHoy) && $mermasHoy->count() > 0)
        <div class="alert alert-danger border-0 rounded-4 shadow-sm mb-4 print-keep-together">
            <div class="d-flex align-items-center mb-2">
                <span class="fs-4 me-2">⚠️</span>
                <h6 class="fw-bold mb-0">Detalles de Mermas/Pérdidas de Hoy</h6>
            </div>
            <div class="table-responsive bg-white rounded-3 p-2">
                <table class="table table-sm table-borderless mb-0 align-middle">
                    <thead>
                        <tr class="text-muted small text-uppercase">
                            <th>Producto</th>
                            <th>Motivo</th>
                            <th class="text-center">Cant.</th>
                            <th class="text-end">Costo Perdido</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($mermasHoy as $merma)
                        <tr>
                            <td class="fw-bold">{{ $merma->producto->nombre }}</td>
                            <td class="text-muted fst-italic small">{{ $merma->motivo }}</td>
                            
                            {{-- Lógica de Decimales para KG/UND --}}
                            <td class="text-center fw-bold bg-light rounded">
                                @if($merma->producto->tipo_unidad == 'KG')
                                    {{ number_format($merma->cantidad, 3, ',', '.') }} Kg
                                @else
                                    {{ number_format($merma->cantidad, 0, ',', '.') }} Und
                                @endif
                            </td>

                            <td class="text-end text-danger fw-bold">
                                - ${{ number_format($merma->cantidad * $merma->producto->precio_compra, 2, ',', '.') }}
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    <hr class="my-5 border-secondary-subtle">

    {{-- 5. VALORIZACIÓN E INVENTARIO --}}
    <div class="d-md-flex justify-content-between align-items-end mb-3 d-print-block">
        <h4 class="fw-bold text-dark mb-0 print-black">📦 Valorización del Inventario</h4>
        
        @php
            $textoFiltro = "Inventario Completo";
            if(request('categoria_id')) {
                $cat = $categorias->firstWhere('id', request('categoria_id'));
                $textoFiltro = "Categoría: " . ($cat->nombre ?? 'Desconocida');
            }
            if(request('producto_id')) {
                $prod = $productos->firstWhere('id', request('producto_id'));
                $textoFiltro .= " ➤ Producto: " . ($prod->nombre ?? 'Desconocido');
            }
        @endphp
        
        @if(request('categoria_id') || request('producto_id'))
            <div class="alert alert-info py-1 px-3 mb-0 fw-bold border-info text-primary mt-2 mt-md-0 d-print-inline-block">
                🔍 Filtro Activo: {{ $textoFiltro }}
            </div>
        @endif
    </div>

    {{-- Formulario Filtros (No imprimir) --}}
    <div class="card border-0 shadow-sm rounded-4 mb-4 bg-white no-print">
        <div class="card-body p-3">
            <form action="{{ route('reportes.balance') }}" method="GET" class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label class="fw-bold small text-muted">Categoría</label>
                    <select name="categoria_id" class="form-select border-0 bg-light-subtle" onchange="this.form.submit()">
                        <option value="">-- Todo --</option>
                        @foreach($categorias as $cat)
                            <option value="{{ $cat->id }}" {{ request('categoria_id') == $cat->id ? 'selected' : '' }}>
                                {{ $cat->nombre }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="fw-bold small text-muted">Producto</label>
                    <select name="producto_id" class="form-select border-0 bg-light-subtle" onchange="this.form.submit()">
                        <option value="">
                            {{ request('categoria_id') ? '-- De esta categoría --' : '-- Todos --' }}
                        </option>
                        @foreach($productos as $prod)
                            <option value="{{ $prod->id }}" {{ request('producto_id') == $prod->id ? 'selected' : '' }}>
                                {{ $prod->nombre }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4 d-flex">
                    @if(request()->hasAny(['categoria_id', 'producto_id']))
                        <a href="{{ route('reportes.balance') }}" class="btn btn-light text-danger w-100 fw-bold">✕ Limpiar</a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    {{-- Tarjetas Totales --}}
    <div class="row g-3 mb-4 print-keep-together">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 bg-white overflow-hidden h-100">
                <div class="card-body p-4 border-start border-4 border-primary">
                    <small class="text-uppercase fw-bold text-muted">Inversión Total</small>
                    <h3 class="fw-bold text-dark mb-0">${{ number_format($totalCosto, 2) }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 bg-white overflow-hidden h-100">
                <div class="card-body p-4 border-start border-4 border-success">
                    <small class="text-uppercase fw-bold text-muted">Valor de Venta</small>
                    <h3 class="fw-bold text-dark mb-0">${{ number_format($totalVenta, 2) }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 bg-dark text-white overflow-hidden h-100">
                <div class="card-body p-4 position-relative">
                    <small class="text-uppercase fw-bold text-white-50">Ganancia Potencial</small>
                    <h3 class="fw-bold text-white mb-0">${{ number_format($totalGanancia, 2) }}</h3>
                </div>
            </div>
        </div>
    </div>

    {{-- 6. TABLA DESGLOSE POR CATEGORÍAS (CORREGIDO STOCK DECIMALES) --}}
    @if(!request('producto_id'))
    <div class="card border-0 shadow-sm rounded-4 mb-5 print-keep-together">
        <div class="card-header bg-white border-0 pt-4 px-4">
            <h5 class="fw-bold text-dark mb-0">📂 Desglose por Categorías</h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-4 py-3">Categoría</th>
                            <th class="text-center">Items (Und/Kg)</th>
                            <th class="text-end">Inversión</th>
                            <th class="text-end">Venta</th>
                            <th class="text-end pe-4">Ganancia Est.</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($desgloseCategorias as $cat)
                        <tr>
                            <td class="ps-4 fw-bold">{{ $cat->nombre }}</td>
                            
                            {{-- 🟢 CORRECCIÓN: FORMATO DECIMAL PARA SUMA DE STOCK --}}
                            <td class="text-center">
                                <span class="badge bg-secondary rounded-pill">
                                    {{ number_format($cat->stock_total, 2, ',', '.') }}
                                </span>
                            </td>

                            <td class="text-end text-muted">${{ number_format($cat->total_costo, 2) }}</td>
                            <td class="text-end fw-bold text-dark">${{ number_format($cat->total_venta, 2) }}</td>
                            <td class="text-end pe-4 text-success fw-bold">+ ${{ number_format($cat->total_venta - $cat->total_costo, 2) }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @endif

</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const labels = @json($fechasSemana);
        const dataVentas = @json($ventasSemana);
        const ctx = document.getElementById('ventasChart').getContext('2d');
        
        let gradient = ctx.createLinearGradient(0, 0, 0, 400);
        gradient.addColorStop(0, 'rgba(54, 162, 235, 0.8)');
        gradient.addColorStop(1, 'rgba(54, 162, 235, 0.1)');

        const myChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Ventas ($)',
                    data: dataVentas,
                    backgroundColor: gradient,
                    borderRadius: 5,
                    borderWidth: 0,
                    barThickness: 30,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false, 
                plugins: { legend: { display: false } },
                scales: {
                    y: { beginAtZero: true, grid: { borderDash: [5, 5] } },
                    x: { grid: { display: false } }
                }
            }
        });

        // Script para impresión (Canvas a Imagen)
        window.addEventListener('beforeprint', () => {
            const chartWrapper = document.getElementById('chart-wrapper');
            const originalCanvas = document.getElementById('ventasChart');
            const imgData = myChart.toBase64Image();
            originalCanvas.style.display = 'none';
            let img = document.getElementById('temp-chart-img');
            if (!img) {
                img = document.createElement('img');
                img.id = 'temp-chart-img';
                img.style.width = '100%'; 
                img.style.height = 'auto';
                chartWrapper.appendChild(img);
            }
            img.src = imgData;
            img.style.display = 'block';
        });

        window.addEventListener('afterprint', () => {
            const originalCanvas = document.getElementById('ventasChart');
            const img = document.getElementById('temp-chart-img');
            if (originalCanvas) originalCanvas.style.display = 'block';
            if (img) img.style.display = 'none';
        });
    });
</script>

<style>
    .bg-light-subtle { background-color: #f8f9fa !important; }
    .fade-in { animation: fadeIn 0.5s ease-out; }
    @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
    .chart-container { position: relative; height: 250px; width: 100%; }
    
    @media print {
        .no-print, nav, .navbar, header, .sb-topnav, .bg-dark { display: none !important; }
        .d-print-block { display: block !important; }
        .bg-success { background-color: #198754 !important; color: white !important; }
        .bg-info { background-color: #0dcaf0 !important; color: white !important; }
        .bg-primary { background-color: #0d6efd !important; color: white !important; }
        .bg-warning { background-color: #ffc107 !important; color: black !important; }
        .print-keep-together { break-inside: avoid !important; }
        .d-print-inline-block { display: inline-block !important; }
        body { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
        .card { border: 1px solid #ccc !important; box-shadow: none !important; }
        .chart-container { height: auto !important; width: 100% !important; }
    }
</style>
@endsection