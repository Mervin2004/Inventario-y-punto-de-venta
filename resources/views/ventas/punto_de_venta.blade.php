@extends('layout')

@section('content')
{{-- Librerías Select2 --}}
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<div class="container-fluid px-4 fade-in">
    
    <div class="d-flex justify-content-between align-items-center mb-4 mt-4">
        <div>
            <h3 class="fw-bold text-dark mb-0">🛒 Punto de Venta (POS)</h3>
            <p class="text-muted small mb-0">Registro de ventas con pagos múltiples</p>
        </div>
        <a href="{{ route('ventas.index') }}" class="btn btn-outline-secondary shadow-sm rounded-3">
            ⬅ Volver al Historial
        </a>
    </div>

    <div class="row g-4">
        
        {{-- COLUMNA IZQUIERDA: BUSCADOR --}}
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-header bg-white border-0 pt-4 px-4 pb-0">
                    <h5 class="fw-bold text-primary mb-0">📦 Buscar Producto</h5>
                </div>
                <div class="card-body p-4">
                    <div class="mb-4">
                        <select id="selectProducto" class="form-select" style="width: 100%;">
                            <option value="">Buscar por nombre o código...</option>
                            @foreach($productos as $prod)
                                <option value="{{ $prod->id }}" 
                                        data-nombre="{{ $prod->nombre }}" 
                                        data-descripcion="{{ $prod->descripcion ?? '' }}" 
                                        data-precio="{{ $prod->precio_venta }}"
                                        data-stock="{{ $prod->stock }}"
                                        data-tipo="{{ $prod->tipo_unidad }}">
                                    {{ $prod->codigo_barras ? $prod->codigo_barras . ' - ' : '' }}{{ $prod->nombre }} 
                                    (Stock: {{ $prod->stock + 0 }} {{ $prod->tipo_unidad == 'KG' ? 'Kg' : 'Und' }}) - ${{ number_format($prod->precio_venta, 2) }}
                                </option>
                            @endforeach
                        </select>
                        <div class="form-text mt-2"><small>💡 Puedes buscar por nombre, código de barras o escanear.</small></div>
                    </div>

                    <div class="row g-3">
                        <div class="col-4">
                            <label class="form-label text-muted small fw-bold text-uppercase" id="labelCantidad">Cantidad</label>
                            <input type="number" id="cantidad" class="form-control border-0 bg-light-subtle shadow-sm p-3 text-center fw-bold fs-5" value="1" min="0.001" step="any">
                        </div>
                        <div class="col-8">
                            <label class="form-label text-white small">.</label> 
                            <button class="btn btn-primary w-100 shadow-sm p-3 fw-bold rounded-3" type="button" onclick="agregarAlCarrito()">
                                ⬇ AGREGAR A LA CUENTA
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- COLUMNA DERECHA: CARRITO Y PAGOS --}}
        <div class="col-lg-7">
            <form action="{{ route('ventas.store') }}" method="POST" id="formVenta">
                @csrf
                <input type="hidden" name="productos_array" id="productos_array">
                <input type="hidden" name="pagos_array" id="pagos_array">
                <input type="hidden" name="total_venta" id="inputTotalVenta">

                <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
                    <div class="card-header bg-dark text-white p-4 border-0">
                        <div class="row align-items-center">
                            <div class="col-md-8">
                                <label class="text-white-50 small fw-bold text-uppercase mb-1">Cliente Asignado</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-secondary border-0 text-white">👤</span>
                                    <select name="cliente_id" id="clienteSelect" class="form-select border-0 bg-secondary text-white shadow-none" required>
                                        <option value="" class="text-white">-- Seleccione Cliente --</option>
                                        @foreach($clientes as $client)
                                            <option value="{{ $client->id }}">
                                                {{ $client->nombres }} {{ $client->apellidos }} ({{ $client->cedula }})
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4 text-end mt-3 mt-md-0">
                                <button type="button" class="btn btn-sm btn-outline-light rounded-pill px-3" data-bs-toggle="modal" data-bs-target="#modalNuevoClientePOS">
                                    + Nuevo Cliente
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="card-body p-0 bg-white">
                        <div class="table-responsive" style="max-height: 300px; overflow-y: auto;">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="bg-light sticky-top">
                                    <tr>
                                        <th class="ps-4 py-3 text-muted small fw-bold">Producto</th>
                                        <th class="text-center py-3 text-muted small fw-bold">Cant.</th>
                                        <th class="text-end py-3 text-muted small fw-bold">Subtotal</th>
                                        <th class="text-center py-3 text-muted small fw-bold"></th>
                                    </tr>
                                </thead>
                                <tbody id="tablaCarrito"></tbody>
                            </table>
                        </div>
                        <div id="mensajeVacio" class="text-center py-5">
                            <div class="text-muted opacity-25 display-1">🧾</div>
                            <p class="text-muted mt-2">El carrito está vacío</p>
                        </div>
                    </div>

                    <div class="card-footer bg-light border-0 p-4">
                        
                        {{-- TOTALES GENERALES --}}
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="h5 text-muted mb-0">Total a Pagar:</span>
                            <span class="display-6 fw-bold text-dark">$<span id="totalTexto">0.00</span></span>
                        </div>
                        {{-- REFERENCIA BS TOTAL --}}
                        @if(($configuracion->tasa_cambio ?? 1) > 1)
                        <div class="d-flex justify-content-end mb-3">
                            <span class="badge bg-warning text-dark border border-warning shadow-sm">
                                Ref: Bs <span id="totalBsTexto">0,00</span> (Tasa: {{ number_format($configuracion->tasa_cambio, 2, ',', '.') }})
                            </span>
                        </div>
                        @endif

                        <hr>
                        
                        {{-- 🟢 SECCIÓN DE PAGOS --}}
                        <h6 class="fw-bold text-primary mb-3">💸 Registrar Pagos</h6>
                        
                        <div class="row g-2 mb-2 align-items-end">
                            <div class="col-md-4">
                                <label class="small text-muted fw-bold">Método</label>
                                <select id="tempMetodo" class="form-select form-select-sm bg-white border-secondary-subtle" onchange="cambiarPlaceholderMonto()">
                                    <option value="Efectivo (USD)">Efectivo (USD)</option>
                                    <option value="Efectivo (Bs)">Efectivo (Bs)</option>
                                    <option value="Pago Móvil">Pago Móvil</option>
                                    <option value="Zelle">Zelle</option>
                                    <option value="Punto de Venta">Punto de Venta</option>
                                    <option value="Biopago">Biopago</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="small text-muted fw-bold" id="labelMontoPago">Monto ($)</label>
                                <input type="number" id="tempMonto" class="form-control form-control-sm bg-white border-secondary-subtle fw-bold text-primary" placeholder="0.00" step="0.01" min="0.01">
                            </div>
                            <div class="col-md-3">
                                <label class="small text-muted fw-bold">Ref (Opcional)</label>
                                <input type="text" id="tempRef" class="form-control form-control-sm bg-white border-secondary-subtle" placeholder="Ej: 1234">
                            </div>
                            <div class="col-md-2">
                                {{-- Hint de ayuda para saber cuánto falta pagar --}}
                                <div id="hintMontoFaltante" class="text-end text-success fw-bold small mb-1" style="font-size: 0.7rem; display:none;">
                                    Falta: 0.00
                                </div>
                                <button type="button" class="btn btn-sm btn-primary w-100 fw-bold" onclick="agregarPago()">
                                    + Agregar
                                </button>
                            </div>
                        </div>

                        {{-- TABLA DE PAGOS --}}
                        <div class="bg-white rounded border p-2 mb-3">
                            <table class="table table-sm table-borderless mb-0">
                                <tbody id="listaPagos"></tbody>
                            </table>
                            <div id="msgSinPagos" class="text-center text-muted small py-2">Sin pagos registrados aún.</div>
                        </div>

                        {{-- 🟢 RESULTADOS DE PAGO (RESTANTE DINÁMICO) --}}
                        <div class="d-flex justify-content-between text-muted small mb-3 border-top pt-2">
                            <div>
                                <span class="fw-bold text-uppercase">Pagado:</span>
                                <b class="text-success fs-6 ms-1">$<span id="txtPagado">0.00</span></b>
                            </div>
                            <div class="text-end">
                                <div class="fw-bold text-uppercase text-danger">Restante por Pagar</div>
                                <div class="d-flex align-items-center justify-content-end gap-2">
                                    <span class="fs-5 fw-bold text-danger">$<span id="txtRestante">0.00</span></span>
                                    {{-- Aquí mostramos el restante en Bolívares --}}
                                    <span class="badge bg-danger bg-opacity-10 text-danger border border-danger" id="badgeRestanteBs" style="display:none;">
                                        Bs <span id="txtRestanteBs">0,00</span>
                                    </span>
                                </div>
                            </div>
                        </div>

                        <div id="alertEstado" class="alert alert-secondary py-2 small text-center mb-3">
                            Esperando productos...
                        </div>
                        
                        <button type="submit" class="btn btn-success w-100 py-3 rounded-3 fw-bold shadow-sm fs-5" id="btnTerminar" disabled>
                            ✅ PROCESAR VENTA
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    @include('ventas.partials.modal_cliente_pos') 
</div>

<script>
    const TASA_CAMBIO = {{ $configuracion->tasa_cambio ?? 1 }};
    const METODOS_BS = ['Efectivo (Bs)', 'Pago Móvil', 'Punto de Venta', 'Biopago'];

    $(document).ready(function() {
        $('#selectProducto').select2({
            placeholder: "🔍 Escribe para buscar producto...",
            allowClear: true,
            language: { noResults: () => "No se encontraron productos" }
        });

        $('#selectProducto').on('select2:select', function (e) {
            verificarTipoProducto();
        });
        
        cambiarPlaceholderMonto();
    });

    let carrito = [];
    let pagos = []; 

    // 🟢 FUNCIÓN MEJORADA: Muestra la moneda correcta y la sugerencia de cuánto falta
    function cambiarPlaceholderMonto() {
        const metodo = document.getElementById('tempMetodo').value;
        const label = document.getElementById('labelMontoPago');
        const input = document.getElementById('tempMonto');
        
        actualizarAyudaPago(); // Actualizar el hint de "Falta: ..."

        if (METODOS_BS.includes(metodo)) {
            label.innerText = "Monto (Bs)";
            input.placeholder = "Ingrese Bolívares";
        } else {
            label.innerText = "Monto ($)";
            input.placeholder = "Ingrese Dólares";
        }
    }

    function verificarTipoProducto() {
        const select = document.getElementById('selectProducto');
        const id = select.value;
        const inputCantidad = document.getElementById('cantidad');
        const labelCantidad = document.getElementById('labelCantidad');
        
        if (!id) {
            inputCantidad.value = 1;
            labelCantidad.innerText = "CANTIDAD";
            return;
        }

        const option = select.options[select.selectedIndex];
        const tipo = option.getAttribute('data-tipo');
        
        if (tipo === 'KG') {
            labelCantidad.innerText = "PESO (KG) ⚖️";
            inputCantidad.value = ""; 
            inputCantidad.placeholder = "0.000";
            inputCantidad.focus(); 
        } else {
            labelCantidad.innerText = "CANTIDAD";
            inputCantidad.value = "1";
            inputCantidad.focus();
            inputCantidad.select();
        }
    }

    function agregarAlCarrito() {
        const select = document.getElementById('selectProducto');
        const cantidadInput = document.getElementById('cantidad');
        const id = select.value;
        
        if (!id) return Swal.fire('Error', 'Selecciona un producto', 'error');

        const option = select.options[select.selectedIndex];
        const precio = parseFloat(option.getAttribute('data-precio'));
        const stock = parseFloat(option.getAttribute('data-stock')); 
        const tipo = option.getAttribute('data-tipo'); 
        
        const cantidad = parseFloat(cantidadInput.value);

        if (isNaN(cantidad) || cantidad <= 0) return Swal.fire('Error', 'Cantidad inválida', 'warning');
        if (tipo === 'UNIDAD' && !Number.isInteger(cantidad)) return Swal.fire('Error', 'Use números enteros', 'warning');
        if (cantidad > stock) return Swal.fire('Stock insuficiente', `Quedan ${stock}`, 'warning');

        const existe = carrito.find(item => item.id === id);
        
        if (existe) {
            if (existe.cantidad + cantidad > stock) return Swal.fire('Stock insuficiente', 'Tope alcanzado', 'warning');
            existe.cantidad += cantidad;
            existe.subtotal = existe.cantidad * precio;
        } else {
            carrito.push({ 
                id, 
                nombre: option.getAttribute('data-nombre'), 
                descripcion: option.getAttribute('data-descripcion'), 
                tipo: tipo,
                precio, 
                cantidad, 
                subtotal: cantidad * precio 
            });
        }

        renderizarCarrito();
        $('#selectProducto').val(null).trigger('change');
        document.getElementById('cantidad').value = 1;
        document.getElementById('labelCantidad').innerText = "CANTIDAD";
        $('#selectProducto').select2('open'); 

        const Toast = Swal.mixin({ toast: true, position: 'top-end', showConfirmButton: false, timer: 1500 });
        Toast.fire({ icon: 'success', title: 'Agregado' });
    }

    function renderizarCarrito() {
        const tbody = document.getElementById('tablaCarrito');
        const totalTexto = document.getElementById('totalTexto');
        const inputTotal = document.getElementById('inputTotalVenta');
        const inputArray = document.getElementById('productos_array');
        
        tbody.innerHTML = '';
        let totalGeneral = 0;

        document.getElementById('mensajeVacio').style.display = carrito.length === 0 ? 'block' : 'none';

        carrito.forEach((item, index) => {
            totalGeneral += item.subtotal;
            const unidadTexto = item.tipo === 'KG' ? 'Kg' : 'Und';
            
            tbody.innerHTML += `
                <tr>
                    <td class="ps-4">
                        <div class="fw-bold text-dark">${item.nombre}</div>
                        <small class="text-muted" style="font-size: 0.75rem;">$${item.precio.toFixed(2)} / ${unidadTexto}</small>
                    </td>
                    <td class="text-center">
                        <span class="badge bg-light text-dark border px-3 py-2 fs-6">
                            ${item.cantidad} ${unidadTexto}
                        </span>
                    </td>
                    <td class="text-end text-muted fw-bold">$${item.subtotal.toFixed(2)}</td>
                    <td class="text-center"><button type="button" class="btn btn-sm text-danger" onclick="eliminarItem(${index})">✕</button></td>
                </tr>`;
        });

        totalTexto.innerText = totalGeneral.toFixed(2);
        inputTotal.value = totalGeneral;
        inputArray.value = JSON.stringify(carrito);
        
        if(document.getElementById('totalBsTexto')) {
            const totalBs = totalGeneral * TASA_CAMBIO;
            const formatoBs = new Intl.NumberFormat('es-VE', { minimumFractionDigits: 2, maximumFractionDigits: 2 }).format(totalBs);
            document.getElementById('totalBsTexto').innerText = formatoBs;
        }

        recalcularPagos(); 
    }

    function eliminarItem(index) {
        carrito.splice(index, 1);
        renderizarCarrito();
    }

    // 🟢 Agregar Pago con lógica de visualización mejorada
    function agregarPago() {
        const metodo = document.getElementById('tempMetodo').value;
        const montoInput = document.getElementById('tempMonto');
        const refInput = document.getElementById('tempRef');
        
        let montoIngresado = parseFloat(montoInput.value);
        const totalVenta = parseFloat(document.getElementById('inputTotalVenta').value) || 0;

        if (!montoIngresado || montoIngresado <= 0) return Swal.fire('Atención', 'Ingresa un monto válido', 'warning');
        if (totalVenta === 0) return Swal.fire('Atención', 'Agrega productos primero', 'warning');

        let montoUSD = 0;
        let esBolivares = METODOS_BS.includes(metodo);

        if (esBolivares) {
            montoUSD = montoIngresado / TASA_CAMBIO;
        } else {
            montoUSD = montoIngresado;
        }

        const totalPagado = pagos.reduce((sum, p) => sum + p.monto_usd, 0);

        if (totalPagado + montoUSD > totalVenta + 0.02) { 
             return Swal.fire('Exceso', 'El monto supera el total de la venta', 'warning');
        }

        pagos.push({ 
            metodo: metodo, 
            monto_usd: montoUSD,    
            monto_original: montoIngresado, 
            referencia: refInput.value,
            es_bs: esBolivares 
        });

        montoInput.value = '';
        refInput.value = '';
        renderizarPagos();
    }

    function renderizarPagos() {
        const tbody = document.getElementById('listaPagos');
        const msg = document.getElementById('msgSinPagos');
        const txtPagado = document.getElementById('txtPagado');
        const txtRestante = document.getElementById('txtRestante');
        const txtRestanteBs = document.getElementById('txtRestanteBs');
        const badgeRestanteBs = document.getElementById('badgeRestanteBs');
        const alertEstado = document.getElementById('alertEstado');
        const btnTerminar = document.getElementById('btnTerminar');
        const inputPagos = document.getElementById('pagos_array');
        
        tbody.innerHTML = '';
        let totalPagadoUSD = 0;

        pagos.forEach((p, index) => {
            totalPagadoUSD += p.monto_usd;
            
            let montoMostrar = `$${p.monto_usd.toFixed(2)}`;
            if(p.es_bs) {
                // Muestra: Bs 100.00 ($2.50)
                montoMostrar = `<span class="text-primary">Bs ${p.monto_original.toFixed(2)}</span> <small class="text-muted">($${p.monto_usd.toFixed(2)})</small>`;
            }

            tbody.innerHTML += `
                <tr class="border-bottom border-light">
                    <td>
                        <small class="fw-bold">${p.metodo}</small> 
                        <span class="text-muted small">${p.referencia ? '('+p.referencia+')' : ''}</span>
                    </td>
                    <td class="text-end fw-bold text-success">${montoMostrar}</td>
                    <td class="text-end" style="width: 20px;"><a href="#" class="text-danger text-decoration-none" onclick="eliminarPago(${index})">×</a></td>
                </tr>`;
        });

        msg.style.display = pagos.length === 0 ? 'block' : 'none';
        
        const totalVenta = parseFloat(document.getElementById('inputTotalVenta').value) || 0;
        const restante = totalVenta - totalPagadoUSD;

        txtPagado.innerText = totalPagadoUSD.toFixed(2);
        
        // 🟢 CÁLCULO DEL RESTANTE DUAL (Bs y $)
        if (restante > 0.009) {
            txtRestante.innerText = restante.toFixed(2);
            
            // Calculamos el restante en Bs
            const restanteBs = restante * TASA_CAMBIO;
            txtRestanteBs.innerText = new Intl.NumberFormat('es-VE', { minimumFractionDigits: 2 }).format(restanteBs);
            badgeRestanteBs.style.display = 'inline-block';
        } else {
            txtRestante.innerText = '0.00';
            badgeRestanteBs.style.display = 'none';
        }
        
        const pagosParaBackend = pagos.map(p => ({
            metodo: p.metodo,
            monto: p.monto_usd, 
            referencia: p.referencia
        }));
        inputPagos.value = JSON.stringify(pagosParaBackend);

        if (carrito.length === 0) {
            btnTerminar.disabled = true;
            alertEstado.className = "alert alert-secondary py-2 small text-center mb-3";
            alertEstado.innerText = "Agrega productos para comenzar.";
        } else {
            btnTerminar.disabled = false;
            if (restante <= 0.01) {
                alertEstado.className = "alert alert-success py-2 small text-center mb-3";
                alertEstado.innerHTML = "✅ <b>Venta de Contado:</b> Pago completo.";
            } else {
                alertEstado.className = "alert alert-warning py-2 small text-center mb-3";
                alertEstado.innerHTML = "⏳ <b>A Crédito:</b> Restan $" + restante.toFixed(2) + " (Bs " + document.getElementById('txtRestanteBs').innerText + ")";
            }
        }

        actualizarAyudaPago(); // Actualizar el hint de ayuda
    }

    // 🟢 NUEVA FUNCIÓN: Muestra cuánto falta en la moneda seleccionada para el próximo pago
    function actualizarAyudaPago() {
        const metodo = document.getElementById('tempMetodo').value;
        const totalVenta = parseFloat(document.getElementById('inputTotalVenta').value) || 0;
        const totalPagado = pagos.reduce((sum, p) => sum + p.monto_usd, 0);
        const restanteUSD = totalVenta - totalPagado;
        
        const hintDiv = document.getElementById('hintMontoFaltante');

        if (restanteUSD > 0.009) {
            hintDiv.style.display = 'block';
            if (METODOS_BS.includes(metodo)) {
                // Si va a pagar en Bs, le decimos cuántos Bs faltan
                const faltaBs = restanteUSD * TASA_CAMBIO;
                const fmtBs = new Intl.NumberFormat('es-VE', { minimumFractionDigits: 2, maximumFractionDigits: 2 }).format(faltaBs);
                hintDiv.innerText = `Falta: Bs ${fmtBs}`;
            } else {
                // Si va a pagar en USD
                hintDiv.innerText = `Falta: $${restanteUSD.toFixed(2)}`;
            }
        } else {
            hintDiv.style.display = 'none';
        }
    }

    function eliminarPago(index) {
        pagos.splice(index, 1);
        renderizarPagos();
    }
    function recalcularPagos() { renderizarPagos(); }

    // AJAX Cliente (Igual que antes)
    document.getElementById('formNuevoClienteAjax').addEventListener('submit', function(e) {
        e.preventDefault(); 
        const data = {
            nombres: document.getElementById('new_nombres').value,
            apellidos: document.getElementById('new_apellidos').value,
            cedula: document.getElementById('new_cedula').value,
            telefono: document.getElementById('new_telefono').value,
            _token: '{{ csrf_token() }}'
        };
        fetch("{{ route('clientes.store') }}", {
            method: "POST",
            headers: { "Content-Type": "application/json", "Accept": "application/json" },
            body: JSON.stringify(data)
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                bootstrap.Modal.getInstance(document.getElementById('modalNuevoClientePOS')).hide();
                const select = document.getElementById('clienteSelect');
                const option = new Option(`${data.cliente.nombres} ${data.cliente.apellidos} (${data.cliente.cedula})`, data.cliente.id, true, true);
                select.add(option, undefined); 
                document.getElementById('formNuevoClienteAjax').reset();
                Swal.fire({ icon: 'success', title: 'Cliente seleccionado', timer: 1500, showConfirmButton: false });
            } else {
                document.getElementById('errorMsg').innerText = data.message || 'Error al guardar';
                document.getElementById('errorMsg').classList.remove('d-none');
            }
        })
        .catch(error => console.error('Error:', error));
    });
</script>

<style>
    .bg-light-subtle { background-color: #f8f9fa !important; }
    .fade-in { animation: fadeIn 0.4s ease-out; }
    @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
    .table-responsive::-webkit-scrollbar { width: 6px; }
    .table-responsive::-webkit-scrollbar-thumb { background: #dee2e6; border-radius: 3px; }

    .select2-container .select2-selection--single {
        height: 50px !important;
        border: 0 !important;
        background-color: #f8f9fa !important;
        box-shadow: 0 .125rem .25rem rgba(0,0,0,.075) !important;
        border-radius: 0.375rem !important;
        display: flex;
        align-items: center;
    }
    .select2-container--default .select2-selection--single .select2-selection__rendered {
        line-height: 50px !important;
        padding-left: 1rem !important;
        font-size: 1rem !important;
        color: #212529 !important;
    }
    .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 48px !important;
        right: 10px !important;
    }
</style>

@if(session('success') && session('id_venta'))
<script>
    document.addEventListener("DOMContentLoaded", function() {
        Swal.fire({
            title: '¡Venta Exitosa!',
            text: "{{ session('success') }}",
            icon: 'success',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#6c757d',
            confirmButtonText: '🖨️ Imprimir Ticket',
            cancelButtonText: 'Cerrar ventana'
        }).then((result) => {
            if (result.isConfirmed) {
                const url = "{{ route('ventas.ticket', session('id_venta')) }}";
                window.open(url, 'Ticket', 'width=400,height=600');
            }
        });
    });
</script>
@endif
@endsection