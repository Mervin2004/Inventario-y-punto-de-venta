@extends('layout')

@section('content')
<div class="container-fluid px-4 fade-in">
    <div class="d-flex justify-content-between align-items-center mt-4 mb-4">
        <h3 class="fw-bold text-dark mb-0">📥 Registrar Nueva Compra</h3>
        <a href="{{ route('compras.index') }}" class="btn btn-outline-secondary">
            ⬅ Volver al Historial
        </a>
    </div>

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger">
            <ul>@foreach($errors->all() as $error) <li>{{ $error }}</li> @endforeach</ul>
        </div>
    @endif

    <form action="{{ route('compras.store') }}" method="POST" id="formCompra">
        @csrf
        
        {{-- 1. DATOS DE LA FACTURA --}}
        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-bold text-primary">📝 Datos de Facturación</h5>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="fw-bold small text-muted">Proveedor *</label>
                        <select name="proveedor_id" id="compra_proveedor_id" class="form-select bg-light" required>
                            <option value="">-- Seleccione Proveedor --</option>
                            @foreach($proveedores as $prov)
                                <option value="{{ $prov->id }}">{{ $prov->nombre }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="fw-bold small text-muted">N° Factura / Referencia</label>
                        <input type="text" name="numero_factura" class="form-control bg-light" placeholder="Ej: A-000543">
                    </div>
                    <div class="col-md-4">
                        <label class="fw-bold small text-muted">Fecha de Compra *</label>
                        <input type="date" name="fecha_compra" class="form-control bg-light" value="{{ date('Y-m-d') }}" required>
                    </div>
                </div>
                <div class="row mt-3">
                    <div class="col-12">
                        <label class="fw-bold small text-muted">Notas Adicionales</label>
                        <textarea name="notas" class="form-control bg-light" rows="2" placeholder="Opcional: Detalles sobre la compra..."></textarea>
                    </div>
                </div>
            </div>
        </div>

        {{-- 2. AGREGADOR DE PRODUCTOS --}}
        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-bold text-success">📦 Detalle de Productos</h5>
                <span class="badge bg-success bg-opacity-10 text-success border border-success">Modo de Ingreso</span>
            </div>
            <div class="card-body">
                <div class="row g-3 align-items-start mb-4 p-3 bg-light rounded-3 border">
                    <div class="col-md-4">
                        <label class="small fw-bold">Producto</label>
                        <div class="input-group">
                            {{-- 🟢 ACTUALIZADO: Agregamos data-tipo para saber si es KG o UNIDAD --}}
                            <select id="temp_producto_id" class="form-select" onchange="configurarInputCantidad()">
                                <option value="">-- Buscar Producto --</option>
                                @foreach($productos as $prod)
                                    <option value="{{ $prod->id }}" 
                                            data-nombre="{{ $prod->nombre }}"
                                            data-descripcion="{{ $prod->descripcion ?? '' }}"
                                            data-stock="{{ $prod->stock }}"
                                            data-tipo="{{ $prod->tipo_unidad }}"> {{-- 🟢 Nuevo dato --}}
                                        {{ $prod->nombre }} (Stock: {{ $prod->stock }} {{ $prod->tipo_unidad == 'KG' ? 'Kg' : 'Und' }})
                                    </option>
                                @endforeach
                            </select>
                            <button type="button" class="btn btn-primary" onclick="abrirModalRapido()" title="Crear Nuevo Producto">
                                +
                            </button>
                        </div>
                        <small id="info_descripcion" class="text-muted fst-italic mt-1 d-block ps-1" style="min-height: 20px;"></small>
                    </div>

                    <div class="col-md-3">
                        <label class="small fw-bold" id="label_costo">Costo Unitario ($)</label>
                        <input type="number" id="temp_costo" class="form-control" step="0.01" min="0" placeholder="0.00">
                    </div>
                    
                    {{-- 🟢 CAMBIANTE: Cantidad o Peso --}}
                    <div class="col-md-2">
                        <label class="small fw-bold" id="label_cantidad">Cantidad</label>
                        <input type="number" id="temp_cantidad" class="form-control" min="0.001" step="1" value="1">
                    </div>
                    
                    <div class="col-md-3">
                        <label class="small fw-bold text-white">.</label>
                        <button type="button" class="btn btn-success w-100 fw-bold" onclick="agregarProducto()">
                            ➕ Agregar a la Lista
                        </button>
                    </div>
                </div>

                <div class="table-responsive mb-3">
                    <table class="table table-hover align-middle border">
                        <thead class="bg-light">
                            <tr>
                                <th>Producto</th>
                                <th class="text-center">Costo</th>
                                <th class="text-center">Cant. / Peso</th>
                                <th class="text-end">Subtotal</th>
                                <th class="text-center">Acción</th>
                            </tr>
                        </thead>
                        <tbody id="tablaDetalles">
                            <tr id="filaVacia">
                                <td colspan="5" class="text-center text-muted py-4">No hay productos agregados.</td>
                            </tr>
                        </tbody>
                        <tfoot class="bg-light">
                            <tr>
                                <td colspan="3" class="text-end fw-bold fs-5">TOTAL A PAGAR:</td>
                                <td class="text-end fw-bold fs-5 text-primary">
                                    $<span id="totalTexto">0.00</span>
                                </td>
                                <td></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                <div class="row bg-warning bg-opacity-10 p-3 rounded-3 mt-4 border border-warning mx-1">
                    <div class="col-md-6 d-flex align-items-center">
                        <div>
                            <h5 class="mb-1 fw-bold text-dark">💰 Estado del Pago</h5>
                            <small class="text-muted">Defina si paga ahora o queda debiendo.</small>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="small fw-bold text-muted">Monto Abonado Hoy</label>
                        <div class="input-group">
                            <span class="input-group-text">$</span>
                            <input type="number" name="monto_pagado" id="inputMontoPagado" 
                                   class="form-control fw-bold text-success fs-5" step="0.01" min="0">
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="card-footer bg-white border-0 py-3 d-flex justify-content-end">
                <button type="submit" class="btn btn-primary btn-lg shadow rounded-3 px-5 fw-bold" id="btnGuardar" disabled>
                    💾 Guardar Compra
                </button>
            </div>
        </div>
    </form>
</div>

{{-- MODAL DE CREACIÓN RÁPIDA (ACTUALIZADO CON TIPO DE UNIDAD) --}}
<div class="modal fade" id="modalRapidoProducto" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title fw-bold">✨ Nuevo Producto Rápido</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body bg-light">
                <form id="formRapidoProducto">
                    @csrf
                    <div class="row g-2">
                        <div class="col-12">
                            <label class="small fw-bold">Nombre del Producto *</label>
                            <input type="text" name="nombre" class="form-control" required>
                        </div>
                        
                        <div class="col-6">
                            <label class="small fw-bold">Proveedor *</label>
                            <select name="proveedor_id" id="modal_proveedor_id" class="form-select" required>
                                @foreach($proveedores as $prov)
                                    <option value="{{ $prov->id }}">{{ $prov->nombre }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-6">
                            <label class="small fw-bold">Categoría</label>
                            <select name="categoria_id" class="form-select">
                                <option value="">-- Sin Categoría --</option>
                                @foreach($categorias as $cat)
                                    <option value="{{ $cat->id }}">{{ $cat->nombre }}</option>
                                @endforeach
                            </select>
                        </div>

                        {{-- 🟢 NUEVO CAMPO: Tipo de Unidad --}}
                        <div class="col-12">
                            <label class="small fw-bold text-primary">¿Cómo se vende este producto?</label>
                            <div class="d-flex gap-3 mt-1">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="tipo_unidad" id="tipo_unidad" value="UNIDAD" checked>
                                    <label class="form-check-label" for="tipo_unidad">Por Unidad (Caja, Lata, Pieza)</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="tipo_unidad" id="tipo_peso" value="KG">
                                    <label class="form-check-label" for="tipo_peso">Por Peso (Kilogramos / Gramos)</label>
                                </div>
                            </div>
                        </div>

                        <div class="col-12">
                            <label class="small fw-bold">Código Barras</label>
                            <input type="text" name="codigo_barras" class="form-control">
                        </div>

                        <div class="col-6">
                            <label class="small fw-bold">Costo Compra *</label>
                            <input type="number" step="0.01" name="precio_compra" class="form-control" required>
                        </div>
                        <div class="col-6">
                            <label class="small fw-bold text-success">Precio Venta *</label>
                            <input type="number" step="0.01" name="precio_venta" class="form-control border-success" required>
                        </div>
                        
                        <div class="col-12">
                            <label class="small fw-bold">Descripción</label>
                            <textarea name="descripcion" class="form-control" rows="2" placeholder="Detalles del producto..."></textarea>
                        </div>

                        <input type="hidden" name="stock" value="0">
                        <input type="hidden" name="stock_minimo" value="5">
                    </div>
                    <div class="mt-3 text-end">
                        <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-primary btn-sm fw-bold">Guardar y Seleccionar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    let totalCompra = 0;
    let contadorFilas = 0;
    let modalRapido; 

    document.addEventListener("DOMContentLoaded", function() {
        if (typeof bootstrap !== 'undefined') {
            modalRapido = new bootstrap.Modal(document.getElementById('modalRapidoProducto'));
        }
    });

    function abrirModalRapido() {
        const provCompra = document.getElementById('compra_proveedor_id').value;
        if(provCompra) document.getElementById('modal_proveedor_id').value = provCompra;
        modalRapido.show();
    }

    // 🟢 FUNCIÓN MAGICA: Detecta si es KG o Unidad y ajusta el input
    function configurarInputCantidad() {
        const select = document.getElementById('temp_producto_id');
        const opcion = select.options[select.selectedIndex];
        const inputCantidad = document.getElementById('temp_cantidad');
        const labelCantidad = document.getElementById('label_cantidad');
        const labelCosto = document.getElementById('label_costo');
        const infoSpan = document.getElementById('info_descripcion');

        if (select.value === "") {
            inputCantidad.value = 1;
            infoSpan.innerHTML = "";
            return;
        }

        // Mostrar descripción
        const descripcion = opcion.getAttribute('data-descripcion');
        infoSpan.innerHTML = descripcion ? `📝 ${descripcion}` : '';
        infoSpan.classList.add('text-primary');

        // Detectar tipo
        const tipo = opcion.getAttribute('data-tipo');

        if (tipo === 'KG') {
            labelCantidad.innerHTML = "Peso (Kg) ⚖️";
            labelCosto.innerHTML = "Costo por Kilo ($)";
            inputCantidad.setAttribute('step', '0.001'); // Permite decimales (gramos)
            inputCantidad.value = ""; // Limpiar para obligar a pesar
            inputCantidad.placeholder = "Ej: 1.500";
        } else {
            labelCantidad.innerHTML = "Cantidad";
            labelCosto.innerHTML = "Costo Unitario ($)";
            inputCantidad.setAttribute('step', '1'); // Solo enteros
            inputCantidad.value = "1";
        }
    }

    document.getElementById('formRapidoProducto').addEventListener('submit', function(e) {
        e.preventDefault();
        const formData = new FormData(this);

        fetch("{{ route('productos.store') }}", {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest', 
                'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value
            }
        })
        .then(response => response.json())
        .then(data => {
            if(data.success) {
                const tipoTexto = data.producto.tipo_unidad === 'KG' ? 'Kg' : 'Und';
                const nuevoOption = new Option(
                    data.producto.nombre + " (Stock: " + data.producto.stock + " " + tipoTexto + ")", 
                    data.producto.id
                );
                
                nuevoOption.setAttribute('data-nombre', data.producto.nombre);
                nuevoOption.setAttribute('data-descripcion', data.producto.descripcion || '');
                nuevoOption.setAttribute('data-stock', data.producto.stock);
                nuevoOption.setAttribute('data-tipo', data.producto.tipo_unidad); // 🟢 Guardamos el tipo

                const select = document.getElementById('temp_producto_id');
                select.add(nuevoOption);
                select.value = data.producto.id;

                document.getElementById('temp_costo').value = data.producto.precio_compra;
                
                modalRapido.hide();
                configurarInputCantidad(); // Ajustar labels automáticamente
                this.reset(); 

                alert('✅ Producto creado correctamente.');
            } else {
                alert('❌ Error al crear producto.');
            }
        })
        .catch(error => { console.error(error); alert('❌ Error en el servidor.'); });
    });

    function agregarProducto() {
        const selectProducto = document.getElementById('temp_producto_id');
        const inputCosto = document.getElementById('temp_costo');
        const inputCantidad = document.getElementById('temp_cantidad');

        const productoId = selectProducto.value;
        const opcionSeleccionada = selectProducto.options[selectProducto.selectedIndex];
        
        if (!productoId) return alert('Seleccione un producto');

        const productoNombre = opcionSeleccionada.getAttribute('data-nombre');
        const productoDesc = opcionSeleccionada.getAttribute('data-descripcion');
        const productoStock = opcionSeleccionada.getAttribute('data-stock'); 
        const tipoUnidad = opcionSeleccionada.getAttribute('data-tipo'); // 🟢 Leemos el tipo
        
        const costo = parseFloat(inputCosto.value);
        const cantidad = parseFloat(inputCantidad.value); // 🟢 ParseFloat para soportar 1.5 kg

        if (isNaN(costo) || costo < 0) return alert('Ingrese un costo válido');
        if (isNaN(cantidad) || cantidad <= 0) return alert('Ingrese una cantidad/peso válido');

        // Validación extra: Si es UNIDAD, no permitir decimales (opcional pero recomendado)
        if (tipoUnidad === 'UNIDAD' && !Number.isInteger(cantidad)) {
            return alert('Este producto se vende por unidad, no puede ingresar decimales.');
        }

        const subtotal = costo * cantidad;
        totalCompra += subtotal;

        const filaVacia = document.getElementById('filaVacia');
        if(filaVacia) filaVacia.style.display = 'none';

        const tabla = document.getElementById('tablaDetalles');
        const fila = document.createElement('tr');
        fila.id = `fila-${contadorFilas}`;
        
        // 🟢 Visualización diferenciada Kg vs Und
        const badgeColor = tipoUnidad === 'KG' ? 'warning text-dark' : 'success';
        const simbolo = tipoUnidad === 'KG' ? 'Kg ⚖️' : 'Und';

        fila.innerHTML = `
            <td>
                <div class="d-flex flex-column">
                    <span class="fw-bold text-dark">${productoNombre}</span>
                    ${productoDesc ? `<small class="text-muted fst-italic" style="font-size: 0.8rem;">${productoDesc}</small>` : ''}
                    <small class="text-primary" style="font-size: 0.75rem;">
                        Stock actual: ${productoStock} ${simbolo}
                    </small>
                </div>
                <input type="hidden" name="productos[${contadorFilas}][producto_id]" value="${productoId}">
                <input type="hidden" name="productos[${contadorFilas}][cantidad]" value="${cantidad}">
                <input type="hidden" name="productos[${contadorFilas}][costo]" value="${costo}">
            </td>
            <td class="text-center align-middle">$${costo.toFixed(2)}</td>
            <td class="text-center align-middle">
                <span class="badge bg-${badgeColor} bg-opacity-10 border border-${badgeColor} px-2">
                    ${cantidad} ${simbolo}
                </span>
            </td>
            <td class="text-end fw-bold align-middle">$${subtotal.toFixed(2)}</td>
            <td class="text-center align-middle">
                <button type="button" class="btn btn-sm btn-outline-danger border-0" onclick="eliminarFila(${contadorFilas}, ${subtotal})">✕</button>
            </td>
        `;

        tabla.appendChild(fila);
        actualizarTotales();
        
        selectProducto.value = "";
        configurarInputCantidad(); // Resetear labels
        inputCosto.value = "";
        contadorFilas++;
        document.getElementById('btnGuardar').disabled = false;
    }

    function eliminarFila(index, subtotal) {
        document.getElementById(`fila-${index}`).remove();
        totalCompra -= subtotal;
        actualizarTotales();
        if (document.getElementById('tablaDetalles').querySelectorAll('tr').length <= 1) { 
            document.getElementById('filaVacia').style.display = 'table-row';
            document.getElementById('btnGuardar').disabled = true;
        }
    }

    function actualizarTotales() {
        document.getElementById('totalTexto').innerText = totalCompra.toFixed(2);
        document.getElementById('inputMontoPagado').value = totalCompra.toFixed(2);
    }
</script>

<style>
    .bg-light { background-color: #f8f9fa !important; }
    .fade-in { animation: fadeIn 0.5s ease-out; }
    @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
</style>
@endsection