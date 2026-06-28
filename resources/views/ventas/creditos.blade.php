@extends('layout')

@section('content')
<div class="container-fluid px-4 fade-in">
    
    <div class="d-flex justify-content-between align-items-center mb-4 mt-4">
        <div>
            <h3 class="fw-bold text-danger mb-0">📒 Cuentas por Cobrar</h3>
            <p class="text-muted small mb-0">Gestión de facturas a crédito y abonos parciales</p>
        </div>
        <a href="{{ route('ventas.index') }}" class="btn btn-outline-secondary shadow-sm rounded-3">
            Ver Historial Completo
        </a>
    </div>

    {{-- FILTROS --}}
    <div class="card border-0 shadow-sm rounded-4 mb-4 bg-white">
        <div class="card-body p-3">
            <form action="{{ route('ventas.creditos') }}" method="GET" class="row g-3 align-items-end justify-content-center">
                <div class="col-md-5">
                    <label class="fw-bold small text-muted">Filtrar por Cliente</label>
                    <select name="cliente_id" class="form-select border-secondary-subtle" onchange="this.form.submit()">
                        <option value="">-- Ver todos los deudores --</option>
                        @foreach($clientes as $c)
                            <option value="{{ $c->id }}" {{ request('cliente_id') == $c->id ? 'selected' : '' }}>
                                {{ $c->nombres }} {{ $c->apellidos }}
                            </option>
                        @endforeach
                    </select>
                </div>
                
                <div class="col-md-5">
                    <label class="fw-bold small text-muted">Buscar por Factura</label>
                    <div class="input-group">
                        <input type="text" name="buscar" class="form-control border-secondary-subtle" 
                               placeholder="Ej: FAC-0020..." value="{{ request('buscar') }}">
                        <button type="submit" class="btn btn-dark shadow-sm">🔍 Buscar</button>
                    </div>
                </div>
                
                <div class="col-md-2">
                    <a href="{{ route('ventas.creditos') }}" class="btn btn-light border w-100">Limpiar</a>
                </div>
            </form>
        </div>
    </div>

    {{-- TARJETA DE DEUDA TOTAL --}}
    @if($clienteSeleccionado)
        @if($totalDeudaCliente > 0)
            <div class="alert alert-warning border-warning border-opacity-50 shadow-sm rounded-4 mb-4 d-flex flex-column flex-md-row justify-content-between align-items-center p-4">
                <div class="mb-3 mb-md-0 text-center text-md-start">
                    <h5 class="fw-bold text-dark mb-1">👤 {{ $clienteSeleccionado->nombres }} {{ $clienteSeleccionado->apellidos }}</h5>
                    <div class="text-muted small text-uppercase fw-bold">Deuda Total Acumulada</div>
                    <div class="d-flex align-items-baseline gap-2 justify-content-center justify-content-md-start">
                        <span class="fs-2 fw-bold text-danger">Bs {{ number_format($totalDeudaCliente * ($configuracion->tasa_cambio ?? 1), 2, ',', '.') }}</span>
                        <span class="text-muted small">(Ref: ${{ number_format($totalDeudaCliente, 2, ',', '.') }})</span>
                    </div>
                </div>
                <button class="btn btn-warning fw-bold text-dark shadow-lg px-5 py-3 rounded-pill" 
                        data-bs-toggle="modal" data-bs-target="#modalAbonoGeneral">
                    💸 ABONAR A LA DEUDA GENERAL
                </button>
            </div>
        @else
            <div class="alert alert-success shadow-sm rounded-4 mb-4 text-center">
                🎉 ¡Excelente! El cliente <b>{{ $clienteSeleccionado->nombres }}</b> no tiene deudas pendientes.
            </div>
        @endif
    @endif

    {{-- TABLA DE DEUDAS --}}
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table align-middle mb-0 table-hover text-center">
                    <thead class="bg-light">
                        <tr>
                            <th class="py-3">Factura</th>
                            <th class="py-3">Fecha</th>
                            <th class="py-3">Cliente</th>
                            <th class="py-3">Total Orig.</th>
                            <th class="py-3 text-success">Abonado</th>
                            <th class="py-3 text-danger fw-bold">Resta</th>
                            <th class="py-3">Acción</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($ventasPendientes as $venta)
                        @php
                            $pagado = $venta->pagos->sum('monto');
                            $restante = $venta->total - $pagado;
                            $tasaHist = ($venta->tasa_cambio > 1) ? $venta->tasa_cambio : ($configuracion->tasa_cambio ?? 1);
                        @endphp
                        <tr>
                            <td>
                                <span class="badge bg-warning text-dark border fw-bold">{{ $venta->codigo_factura }}</span>
                            </td>
                            <td>{{ $venta->fecha->format('d/m/Y') }}</td>
                            <td>
                                <div class="fw-bold text-dark">{{ $venta->cliente->nombres }} {{ $venta->cliente->apellidos }}</div>
                                <small class="text-muted">{{ $venta->cliente->cedula }}</small>
                            </td>
                            <td>
                                <div class="fw-bold text-dark">Bs {{ number_format($venta->total * $tasaHist, 2, ',', '.') }}</div>
                                <small class="text-muted">${{ number_format($venta->total, 2, ',', '.') }}</small>
                            </td>
                            <td class="text-success">
                                <div class="fw-bold">+ Bs {{ number_format($pagado * $tasaHist, 2, ',', '.') }}</div>
                                <small class="opacity-75">+ ${{ number_format($pagado, 2, ',', '.') }}</small>
                            </td>
                            <td>
                                <div class="fw-bold text-danger fs-6 border-bottom border-danger d-inline-block">
                                    Bs {{ number_format($restante * $tasaHist, 2, ',', '.') }}
                                </div><br>
                                <small class="text-danger opacity-75">${{ number_format($restante, 2, ',', '.') }}</small>
                            </td>
                            <td>
                                <button type="button" class="btn btn-primary shadow-sm btn-sm fw-bold px-3 rounded-pill" 
                                        data-bs-toggle="modal" data-bs-target="#modalAbonar{{ $venta->id }}">
                                    💵 Abonar
                                </button>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-5">
                                <h5 class="text-muted">No hay cuentas pendientes por cobrar.</h5>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-footer bg-white border-0 py-3 d-flex justify-content-center">
            {{ $ventasPendientes->withQueryString()->links() }}
        </div>
    </div>
</div>

{{-- 🟢 BUCLE 2: MODALES FUERA DE LA TABLA (SOLUCIÓN CRÍTICA) --}}
@foreach ($ventasPendientes as $venta)
    @php
        $pagado = $venta->pagos->sum('monto');
        $restante = $venta->total - $pagado;
    @endphp
    <div class="modal fade" id="modalAbonar{{ $venta->id }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-sm modal-dialog-centered">
            <div class="modal-content rounded-4 border-0 shadow">
                <div class="modal-header border-0 bg-light">
                    <h6 class="modal-title fw-bold">Abonar a {{ $venta->codigo_factura }}</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                
                {{-- FORMULARIO AJAX --}}
                <form action="{{ route('ventas.abonar', $venta->id) }}" method="POST" class="form-abono-ajax text-start">
                    @csrf
                    <div class="modal-body">
                        
                        <div class="mb-2 text-center bg-danger bg-opacity-10 rounded p-2 border border-danger">
                            <small class="text-danger fw-bold text-uppercase">Deuda Pendiente</small>
                            <div class="fw-bold text-danger fs-5">
                                Bs {{ number_format($restante * ($configuracion->tasa_cambio ?? 1), 2, ',', '.') }}
                                <span class="text-muted small ms-1">(${{ number_format($restante, 2, ',', '.') }})</span>
                            </div>
                        </div>

                        <div class="mb-2">
                            <label class="small fw-bold text-muted">Método de Pago</label>
                            <select name="metodo_pago" class="form-select form-select-sm payment-method" onchange="actualizarMoneda(this)">
                                <option value="Efectivo (USD)">Efectivo (USD)</option>
                                <option value="Efectivo (Bs)">Efectivo (Bs)</option>
                                <option value="Pago Móvil">Pago Móvil</option>
                                <option value="Zelle">Zelle</option>
                                <option value="Punto de Venta">Punto de Venta</option>
                                <option value="Biopago">Biopago</option>
                            </select>
                        </div>

                        <div class="mb-2">
                            <label class="small fw-bold text-muted payment-label">Monto ($)</label>
                            
                            {{-- Input VISUAL (El usuario escribe aquí) --}}
                            <input type="number" class="form-control text-center fw-bold amount-visual" 
                                   step="0.01" min="0.01" required placeholder="$ 0.00" oninput="calcularConversion(this)">
                            
                            {{-- Input OCULTO (Se envía al servidor) --}}
                            <input type="hidden" name="monto" class="amount-hidden">
                            
                            <div class="invalid-feedback d-block error-monto fw-bold mt-1 text-center"></div>
                        </div>

                        <div class="mb-0">
                            <input type="text" name="referencia" class="form-control form-control-sm" placeholder="Ref (Opcional)">
                            <div class="invalid-feedback d-block error-referencia fw-bold mt-1 text-center"></div>
                        </div>
                    </div>
                    <div class="modal-footer border-0 p-2 justify-content-center">
                        <button type="submit" class="btn btn-success w-100 rounded-3 btn-submit-abono">
                            Registrar Pago
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endforeach

{{-- MODAL ABONO GENERAL --}}
@if($clienteSeleccionado && $totalDeudaCliente > 0)
<div class="modal fade" id="modalAbonoGeneral" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header bg-warning border-0">
                <h5 class="modal-title fw-bold text-dark">💸 Abono General a Deuda</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            
            <form action="{{ route('ventas.abono_general') }}" method="POST" class="form-abono-ajax">
                @csrf
                <input type="hidden" name="cliente_id" value="{{ $clienteSeleccionado->id }}">
                
                <div class="modal-body p-4">
                    <div class="alert alert-warning border-0 bg-warning bg-opacity-10 text-dark small mb-4">
                        <i class="me-1 fw-bold">⚠️ Importante:</i> El pago se distribuirá automáticamente en las facturas más antiguas.
                    </div>

                    <div class="mb-3 text-center p-3 bg-light rounded-3 border">
                        <label class="small text-muted fw-bold mb-1 text-uppercase">Deuda Total ($)</label>
                        <div class="fs-1 fw-bold text-danger">${{ number_format($totalDeudaCliente, 2, ',', '.') }}</div>
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="fw-bold small text-muted">Método</label>
                            <select name="metodo_pago" class="form-select payment-method" required onchange="actualizarMoneda(this)">
                                <option value="Efectivo (USD)">Efectivo (USD)</option>
                                <option value="Efectivo (Bs)">Efectivo (Bs)</option>
                                <option value="Pago Móvil">Pago Móvil</option>
                                <option value="Zelle">Zelle</option>
                                <option value="Punto de Venta">Punto de Venta</option>
                                <option value="Biopago">Biopago</option>
                            </select>
                        </div>
                        <div class="col-6">
                            <label class="fw-bold small text-muted payment-label">Monto ($)</label>
                            <input type="number" class="form-control fw-bold amount-visual" 
                                   step="0.01" min="0.01" required placeholder="0.00" oninput="calcularConversion(this)">
                            
                            <input type="hidden" name="monto_abono" class="amount-hidden">
                            <div class="invalid-feedback d-block error-monto_abono fw-bold mt-1 text-center"></div>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="fw-bold small text-muted">Referencia</label>
                        <input type="text" name="referencia" class="form-control" placeholder="Ej: 123456">
                    </div>
                </div>
                <div class="modal-footer border-0 bg-light rounded-bottom-4">
                    <button type="button" class="btn btn-link text-secondary text-decoration-none" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-warning fw-bold px-4 shadow-sm text-dark btn-submit-abono">Aplicar Pago Masivo</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif

<script>
    const TASA_DIA = {{ $configuracion->tasa_cambio ?? 1 }};
    const METODOS_CON_TASA = ['Efectivo (Bs)', 'Pago Móvil', 'Punto de Venta', 'Biopago'];

    function actualizarMoneda(selectElement) {
        const form = selectElement.closest('form');
        const metodo = selectElement.value;
        const label = form.querySelector('.payment-label');
        const inputVisual = form.querySelector('.amount-visual');
        const inputHidden = form.querySelector('.amount-hidden');

        // Reseteamos valores al cambiar método para evitar confusiones
        inputVisual.value = '';
        inputHidden.value = '';

        if (METODOS_CON_TASA.includes(metodo)) {
            // Modo Bolívares
            label.innerHTML = `Monto (Bs) <span class="badge bg-info text-dark" style="font-size:0.7em">Tasa: ${TASA_DIA}</span>`;
            inputVisual.placeholder = "Ingrese Bolívares";
        } else {
            // Modo Dólares
            label.innerText = "Monto ($)";
            inputVisual.placeholder = "Ingrese Dólares";
        }
    }

    function calcularConversion(inputVisual) {
        const form = inputVisual.closest('form');
        const methodSelect = form.querySelector('.payment-method');
        const inputHidden = form.querySelector('.amount-hidden');
        const metodo = methodSelect.value;
        
        let valorVisual = parseFloat(inputVisual.value);

        if (isNaN(valorVisual)) {
            inputHidden.value = '';
            return;
        }

        if (METODOS_CON_TASA.includes(metodo)) {
            // Convertimos Bs a Dólares para el backend
            let enDolares = valorVisual / TASA_DIA;
            inputHidden.value = enDolares.toFixed(4); 
        } else {
            // Si es $, pasa igual
            inputHidden.value = valorVisual;
        }
    }

    // 🟢 JS AJAX ROBUSTO
    document.addEventListener('DOMContentLoaded', function() {
        const forms = document.querySelectorAll('.form-abono-ajax');

        forms.forEach(form => {
            form.addEventListener('submit', function(e) {
                e.preventDefault(); 
                
                // Limpiar errores previos
                form.querySelectorAll('.invalid-feedback').forEach(el => el.innerText = '');
                form.querySelectorAll('.form-control').forEach(el => el.classList.remove('is-invalid'));
                
                const btn = form.querySelector('.btn-submit-abono');
                const originalText = btn.innerText;
                btn.disabled = true;
                btn.innerText = "Procesando...";

                const formData = new FormData(form);

                fetch(form.action, {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest', // Solicitar JSON
                        'Accept': 'application/json'
                    }
                })
                .then(response => {
                    // Intentamos obtener el JSON
                    return response.text().then(text => {
                        try {
                            return JSON.parse(text); 
                        } catch (e) {
                            // Si falla el parseo, probablemente es error 500 HTML
                            console.error("Respuesta no JSON:", text);
                            throw { 'generic': 'Error interno del servidor (500). Revisa la consola.' };
                        }
                    }).then(data => {
                        if (!response.ok) {
                            if (response.status === 422) throw data.errors;
                            else throw { 'generic': data.message || 'Error desconocido' };
                        }
                        return data;
                    });
                })
                .then(data => {
                    // ÉXITO
                    Swal.fire({
                        icon: 'success',
                        title: '¡Abono Registrado!',
                        text: 'La deuda ha sido actualizada correctamente.',
                        timer: 1500,
                        showConfirmButton: false
                    }).then(() => {
                        window.location.reload(); 
                    });
                })
                .catch(errors => {
                    // ERROR
                    btn.disabled = false;
                    btn.innerText = originalText;
                    
                    if (errors.generic) {
                        Swal.fire('Error', errors.generic, 'error');
                        return;
                    }

                    // Errores de validación en los inputs
                    if (errors.monto) {
                        const errDiv = form.querySelector('.error-monto');
                        const inputVisual = form.querySelector('.amount-visual');
                        if(errDiv) errDiv.innerText = errors.monto[0];
                        if(inputVisual) inputVisual.classList.add('is-invalid');
                    }
                    if (errors.monto_abono) { 
                         const errDiv = form.querySelector('.error-monto_abono');
                         const inputVisual = form.querySelector('.amount-visual');
                         if(errDiv) errDiv.innerText = errors.monto_abono[0];
                         if(inputVisual) inputVisual.classList.add('is-invalid');
                    }
                    if (errors.referencia) {
                        const errDiv = form.querySelector('.error-referencia');
                        if(errDiv) errDiv.innerText = errors.referencia[0];
                    }
                });
            });
        });
    });
</script>

<style>
    .bg-light-subtle { background-color: #f8f9fa !important; }
    .fade-in { animation: fadeIn 0.4s ease-out; }
    @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
</style>
@endsection