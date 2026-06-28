@extends('layout')

@section('content')
<div class="container fade-in py-4">
    
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold text-dark mb-0">🔒 Cierre de Caja (Turno Actual)</h3>
            <p class="text-muted small mb-0">Montos calculados a Tasa del Día: Bs {{ number_format($tasaActual, 2, ',', '.') }}</p>
        </div>
        <a href="{{ route('arqueos.index') }}" class="btn btn-outline-secondary shadow-sm rounded-3 fw-bold">
            ⬅ Volver
        </a>
    </div>

    {{-- TARJETAS DE RESUMEN --}}
    <div class="row row-cols-1 row-cols-md-4 g-3 mb-4">
        <div class="col">
            <div class="p-3 bg-white border shadow-sm rounded-4 h-100 position-relative overflow-hidden">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <small class="text-uppercase text-muted fw-bold" style="font-size: 0.7rem;">Ventas Facturadas</small>
                        <h4 class="fw-bold text-dark mb-0">${{ number_format($totalFacturado, 2) }}</h4>
                    </div>
                    <div class="bg-light p-2 rounded-circle text-muted fs-4">📄</div>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="p-3 bg-success bg-opacity-10 border border-success border-opacity-25 shadow-sm rounded-4 h-100">
                <small class="text-uppercase text-success fw-bold" style="font-size: 0.7rem;">Ganancia Turno</small>
                <h4 class="fw-bold text-success mb-0">+ ${{ number_format($gananciaTurno, 2) }}</h4>
            </div>
        </div>
        <div class="col">
            <div class="p-3 bg-danger bg-opacity-10 border border-danger border-opacity-25 shadow-sm rounded-4 h-100">
                <small class="text-uppercase text-danger fw-bold" style="font-size: 0.7rem;">Pérdidas (Mermas)</small>
                <h4 class="fw-bold text-danger mb-0">- ${{ number_format($totalMermas, 2) }}</h4>
            </div>
        </div>
        <div class="col">
            <div class="p-3 bg-warning bg-opacity-10 border border-warning shadow-sm rounded-4 h-100">
                <small class="text-uppercase text-dark fw-bold" style="font-size: 0.7rem;">💰 Dinero Recibido</small>
                <h4 class="fw-bold text-dark mb-0">${{ number_format($totalRecibido, 2) }}</h4>
            </div>
        </div>
    </div>

    <form action="{{ route('arqueos.store') }}" method="POST" id="formArqueo">
        @csrf
        
        <div class="row justify-content-center">
            <div class="col-12">
                <div class="card border-0 shadow-lg rounded-4">
                    <div class="card-body p-4">
                        <div class="row g-5">
                            
                            {{-- COLUMNA IZQUIERDA: DETALLE DE MONTOS --}}
                            <div class="col-md-5 border-end">
                                <h6 class="text-secondary fw-bold text-uppercase small mb-3 border-bottom pb-2">1. Control de Efectivo y Gastos</h6>
                                
                                <div class="mb-3">
                                    <label class="form-label small fw-bold text-dark">Base Inicial (Vuelto $)</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-white border-end-0 text-success fw-bold">$</span>
                                        <input type="number" name="base_inicial" id="base_inicial" 
                                               class="form-control border-start-0 fw-bold text-success" 
                                               step="0.01" value="{{ $baseSugerida }}" required onkeyup="calcularTotales()">
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label small fw-bold text-dark">Gastos / Salidas ($)</label>
                                    <div class="input-group mb-2">
                                        <span class="input-group-text bg-white border-end-0 text-danger fw-bold">$</span>
                                        <input type="number" name="gastos_efectivo" id="gastos_efectivo" 
                                               class="form-control border-start-0 fw-bold text-danger" 
                                               step="0.01" value="0" onkeyup="calcularTotales()">
                                    </div>
                                    <textarea name="descripcion_gastos" class="form-control form-control-sm bg-light" rows="2" placeholder="Motivo..."></textarea>
                                </div>

                                <div class="mt-4 pt-3 border-top">
                                    <h6 class="text-secondary fw-bold text-uppercase small mb-3">Origen del Dinero Detallado</h6>
                                    
                                    <div class="bg-light p-3 rounded border small mb-3">
                                        
                                        <div class="d-flex justify-content-between align-items-center mb-1">
                                            <span class="text-dark fw-bold">🛒 Ventas del Turno</span>
                                            {{-- El total se mantiene en USD por coherencia contable --}}
                                            <span class="fw-bold text-success">+ ${{ number_format($ingresoVentas, 2) }}</span>
                                        </div>
                                        
                                        {{-- LISTADO DE VENTAS --}}
                                        @if(count($desgloseVentasVisual) > 0)
                                            <ul class="list-unstyled ps-3 mb-3 border-start border-3 border-success border-opacity-25">
                                                @foreach($desgloseVentasVisual as $metodo => $data)
                                                    <li class="d-flex justify-content-between text-muted" style="font-size: 0.9em;">
                                                        <span>{{ $metodo }}</span>
                                                        {{-- Lógica Visual: Si es Bs, sale en Azul y con formato de miles --}}
                                                        <span class="{{ $data['moneda'] == 'Bs' ? 'text-primary fw-bold' : '' }}">
                                                            {{ $data['moneda'] }} {{ number_format($data['monto'], 2, ',', '.') }}
                                                        </span>
                                                    </li>
                                                @endforeach
                                            </ul>
                                        @else
                                            <div class="text-muted fst-italic ps-3 mb-3 small">Sin ventas registradas.</div>
                                        @endif

                                        <div class="d-flex justify-content-between align-items-center mb-1 border-top border-secondary-subtle pt-2">
                                            <span class="text-dark fw-bold">📒 Cobros de Deuda</span>
                                            <span class="fw-bold text-primary">+ ${{ number_format($ingresoCobros, 2) }}</span>
                                        </div>
                                        
                                        {{-- LISTADO DE COBROS --}}
                                        @if(count($desgloseCobrosVisual) > 0)
                                            <ul class="list-unstyled ps-3 mb-3 border-start border-3 border-primary border-opacity-25">
                                                @foreach($desgloseCobrosVisual as $metodo => $data)
                                                    <li class="d-flex justify-content-between text-muted" style="font-size: 0.9em;">
                                                        <span>{{ $metodo }}</span>
                                                        <span class="{{ $data['moneda'] == 'Bs' ? 'text-primary fw-bold' : '' }}">
                                                            {{ $data['moneda'] }} {{ number_format($data['monto'], 2, ',', '.') }}
                                                        </span>
                                                    </li>
                                                @endforeach
                                            </ul>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            {{-- COLUMNA DERECHA: CONTEO --}}
                            <div class="col-md-7 ps-md-4">
                                <div class="d-flex justify-content-between align-items-center border-bottom pb-2 mb-3">
                                    <h6 class="text-primary fw-bold text-uppercase small mb-0">2. Arqueo de Efectivo</h6>
                                    <div class="badge bg-light text-muted border">
                                        Tasa: Bs {{ number_format($tasaActual, 2) }}
                                    </div>
                                </div>
                                
                                <div class="row">
                                    {{-- CALCULADORA USD --}}
                                    <div class="col-sm-6 border-end">
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <small class="d-block text-muted fw-bold text-center" style="font-size: 0.75rem">BILLETES (USD)</small>
                                            <span class="badge bg-success bg-opacity-10 text-success border border-success" style="font-size:0.65rem">
                                                Esp: ${{ number_format($esperadoUsd, 2) }}
                                            </span>
                                        </div>

                                        @foreach([100, 50, 20, 10, 5, 1] as $val)
                                        <div class="row g-1 align-items-center mb-1">
                                            <div class="col-3 text-end text-muted fw-bold small" style="font-size: 0.8rem">${{ $val }}</div>
                                            <div class="col-5">
                                                <input type="number" class="form-control form-control-sm text-center billete-input bg-light border-0" 
                                                       data-valor="{{ $val }}" placeholder="0">
                                            </div>
                                            <div class="col-4 text-primary fw-bold small total-fila text-end" style="font-size: 0.8rem">-</div>
                                        </div>
                                        @endforeach

                                        <div class="mt-2 border-top pt-2 text-end">
                                            <small class="text-muted fw-bold me-2">TOTAL USD:</small>
                                            <input type="number" name="efectivo_real_usd" id="efectivo_real_usd" 
                                                   class="form-control form-control-sm d-inline-block text-end fw-bold text-success border-0 bg-transparent p-0" 
                                                   style="width: 80px;" value="0.00" readonly>
                                        </div>
                                        <div id="diff_usd" class="text-end small fw-bold"></div>
                                    </div>

                                    {{-- CONTEO BS --}}
                                    <div class="col-sm-6 ps-3 d-flex flex-column">
                                        
                                        <div class="bg-info bg-opacity-10 p-3 rounded-3 mb-4 border border-info border-opacity-25">
                                            <div class="d-flex justify-content-between align-items-center mb-2">
                                                <label class="form-label small fw-bold text-dark mb-0">Efectivo en Bs</label>
                                                {{-- Muestra el esperado en BS con formato de miles --}}
                                                <span class="badge bg-white text-info border border-info">
                                                    Esp: Bs {{ number_format($esperadoBs, 2, ',', '.') }}
                                                </span>
                                            </div>

                                            <div class="input-group input-group-sm mb-2">
                                                <span class="input-group-text border-0 bg-white text-info fw-bold">Bs</span>
                                                <input type="number" name="efectivo_real_bs" id="efectivo_real_bs" 
                                                       class="form-control fw-bold text-dark border-0 bg-white text-center" 
                                                       placeholder="0.00" step="0.01" onkeyup="calcularTotales()">
                                            </div>

                                            <div id="diff_bs" class="text-center small fw-bold" style="min-height: 18px;"></div>
                                        </div>

                                        <div class="mt-auto text-center">
                                            <label class="form-label small fw-bold text-muted mb-0 text-uppercase d-block">Total Arqueo (Ref USD)</label>
                                            <h2 class="fw-bold text-primary mb-0" id="lblTotalRef">$0.00</h2>
                                            
                                            <div class="mt-2 text-center p-2 rounded-3 transition-all" id="boxResultado">
                                                <small class="fw-bold d-block text-uppercase" style="font-size: 0.7rem">Estado Global</small>
                                                <span id="lblEstadoGlobal" class="fw-bold small">-</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="d-grid gap-2 mt-5">
                            <button type="submit" class="btn btn-primary btn-lg fw-bold shadow-sm py-3 rounded-3">
                                🔐 CERRAR CAJA Y GUARDAR
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
    const esperadoUsd = {{ $esperadoUsd }};
    const esperadoBs = {{ $esperadoBs }};
    const tasaRef = {{ $tasaActual }};

    const inputsBilletes = document.querySelectorAll('.billete-input');
    
    inputsBilletes.forEach(input => {
        input.addEventListener('input', () => {
            let cantidad = parseFloat(input.value) || 0;
            let valor = parseFloat(input.dataset.valor);
            let totalFila = cantidad * valor;
            input.parentElement.nextElementSibling.innerText = totalFila > 0 ? "$" + totalFila.toLocaleString('en-US') : "-";
            calcularTotales();
        });
    });

    function calcularTotales() {
        // 1. USD
        let totalBilletes = 0;
        inputsBilletes.forEach(input => {
            totalBilletes += (parseFloat(input.value) || 0) * parseFloat(input.dataset.valor);
        });
        document.getElementById('efectivo_real_usd').value = totalBilletes.toFixed(2);

        let base = parseFloat(document.getElementById('base_inicial').value) || 0;
        let gastos = parseFloat(document.getElementById('gastos_efectivo').value) || 0;
        
        let objetivoUsd = (esperadoUsd + base) - gastos;
        let diffUsd = totalBilletes - objetivoUsd;
        
        let divDiffUsd = document.getElementById('diff_usd');
        if(Math.abs(diffUsd) < 0.01) { divDiffUsd.innerHTML = '<span class="text-success">✔ Cuadra</span>'; }
        else if(diffUsd > 0) { divDiffUsd.innerHTML = '<span class="text-warning">Sobran: $'+diffUsd.toFixed(2)+'</span>'; }
        else { divDiffUsd.innerHTML = '<span class="text-danger">Faltan: $'+Math.abs(diffUsd).toFixed(2)+'</span>'; }

        // 2. BS
        let realBs = parseFloat(document.getElementById('efectivo_real_bs').value);
        let divDiffBs = document.getElementById('diff_bs');

        if (isNaN(realBs)) {
            divDiffBs.innerHTML = '<span class="text-muted small">Ingrese monto...</span>';
        } else {
            let diffBs = realBs - esperadoBs;
            const fmt = (n) => n.toLocaleString('es-VE', {minimumFractionDigits: 2});

            // Usamos un margen de 1.00 Bs por redondeos
            if (Math.abs(diffBs) < 1.00) { 
                divDiffBs.innerHTML = '<span class="text-success fw-bold">✔ Bs Exactos</span>';
            } else if (diffBs > 0) {
                divDiffBs.innerHTML = '<span class="text-dark fw-bold">Sobra: Bs '+fmt(diffBs)+'</span>';
            } else {
                divDiffBs.innerHTML = '<span class="text-danger fw-bold">Falta: Bs '+fmt(Math.abs(diffBs))+'</span>';
            }
        }

        // 3. GLOBAL
        let realBsVal = isNaN(realBs) ? 0 : realBs;
        let totalRef = totalBilletes + (realBsVal / tasaRef);
        document.getElementById('lblTotalRef').innerText = "$" + totalRef.toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2});

        let isUsdOk = Math.abs(diffUsd) < 0.01;
        let isBsOk = (!isNaN(realBs) && Math.abs(realBs - esperadoBs) < 1.00);

        let box = document.getElementById('boxResultado');
        let lbl = document.getElementById('lblEstadoGlobal');

        if (isUsdOk && isBsOk) {
            box.className = "mt-2 text-center p-2 rounded-3 bg-success text-white";
            lbl.innerText = "CUADRE PERFECTO";
        } else {
            box.className = "mt-2 text-center p-2 rounded-3 bg-warning text-dark";
            lbl.innerText = "DIFERENCIAS DETECTADAS";
        }
    }
</script>
@endsection