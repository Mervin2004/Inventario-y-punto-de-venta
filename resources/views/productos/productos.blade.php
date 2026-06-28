@extends('layout')

@section('content')
{{-- Librería para animaciones de mensajes --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<div class="container-fluid px-4 fade-in">
    
    <div class="d-flex justify-content-between align-items-center mb-4 mt-4">
        <div>
            <h3 class="fw-bold text-dark mb-0">📦 Inventario de Productos</h3>
            <p class="text-muted small mb-0">Gestión profesional de catálogo y costos</p>
        </div>
        
        <div class="d-flex gap-2">
            <a href="{{ route('categorias.index') }}" 
               class="btn btn-dark shadow-sm fw-bold px-3 rounded-3 d-flex align-items-center gap-2" 
               title="Gestionar Categorías">
                🏷️ <span class="d-none d-md-inline">Categorías</span>
            </a>

            <a href="{{ route('productos.pdf', request()->all()) }}" target="_blank" 
               class="btn btn-white shadow-sm border text-danger fw-bold d-flex align-items-center gap-2 btn-pdf">
                📄 <span class="d-none d-md-inline">Reporte PDF</span>
            </a>
            
            <button type="button" class="btn btn-primary shadow-sm fw-bold px-4 rounded-3 d-flex align-items-center gap-2" 
                    onclick="abrirModalCrear()">
                <span class="fs-5">+</span> <span class="d-none d-md-inline">Nuevo</span>
            </button>
        </div>
    </div>

    {{-- Buscador --}}
    <div class="card border-0 shadow-sm rounded-4 mb-4 overflow-hidden">
        <div class="card-body p-1">
            <form action="{{ route('productos.index') }}" method="GET" class="d-flex align-items-center">
                <div class="ps-3 text-primary">🔍</div>
                <input type="text" name="buscar" 
                       class="form-control border-0 shadow-none py-3 ps-3 fs-6" 
                       placeholder="Buscar por nombre, código de barras o descripción..." 
                       value="{{ request('buscar') }}">
                
                @if(request('buscar')) 
                    <a href="{{ route('productos.index') }}" class="btn btn-light text-muted me-2 rounded-circle" title="Limpiar">✕</a> 
                @endif
                <button class="btn btn-dark rounded-3 m-1 px-4 fw-bold" type="submit">Buscar</button>
            </form>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success mb-4">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger mb-4">{{ session('error') }}</div>
    @endif

    {{-- Tabla de Productos --}}
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table align-middle mb-0 table-hover">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-4 py-3 text-muted text-uppercase small fw-bold">Producto / Cat.</th>
                            <th class="py-3 text-muted text-uppercase small fw-bold text-center">Stock</th>
                            <th class="py-3 text-muted text-uppercase small fw-bold text-end">Finanzas (Unitario)</th>
                            <th class="text-end pe-4 py-3 text-muted text-uppercase small fw-bold">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($productos as $producto)
                        <tr class="border-bottom-0 {{ $producto->stock <= $producto->stock_minimo ? 'table-danger' : '' }}">
                            <td class="ps-4">
                                <div class="d-flex flex-column">
                                    <span class="fw-bold text-dark">{{ $producto->nombre }}</span>
                                    <div class="d-flex align-items-center gap-2 mt-1">
                                        @if($producto->codigo_barras)
                                            <span class="font-monospace bg-white border px-1 rounded small text-muted">{{ $producto->codigo_barras }}</span>
                                        @endif
                                        <span class="badge bg-info bg-opacity-10 text-info border border-info rounded-pill text-uppercase" style="font-size: 0.65rem;">
                                            {{ $producto->categoria->nombre ?? 'Sin Categoría' }}
                                        </span>
                                        <span class="badge {{ $producto->tipo_unidad == 'KG' ? 'bg-warning text-dark' : 'bg-secondary bg-opacity-10 text-secondary' }} border rounded-pill" style="font-size: 0.65rem;">
                                            {{ $producto->tipo_unidad == 'KG' ? '⚖️ Por Peso' : '📦 Por Unidad' }}
                                        </span>
                                    </div>
                                </div>
                            </td>

                            <td class="text-center">
                                @php
                                    // 🟢 Lógica de decimales: 3 para KG, 0 para UNIDAD
                                    $decimales = $producto->tipo_unidad == 'KG' ? 3 : 0;
                                @endphp

                                @if($producto->stock == 0)
                                    <span class="badge bg-dark text-white px-3 py-2">⛔ AGOTADO</span>
                                @elseif($producto->stock <= $producto->stock_minimo)
                                    <div class="d-flex flex-column align-items-center">
                                        {{-- 🟢 FORMATO ESPAÑOL --}}
                                        <span class="fw-bold text-danger fs-5">{{ number_format($producto->stock, $decimales, ',', '.') }}</span>
                                        <small class="text-danger fw-bold blink_me">¡BAJO STOCK!</small>
                                    </div>
                                @else
                                    {{-- 🟢 FORMATO ESPAÑOL --}}
                                    <span class="fw-bold text-success fs-5">{{ number_format($producto->stock, $decimales, ',', '.') }}</span>
                                @endif
                                <div class="text-muted small" style="font-size: 0.7rem;">
                                    {{ $producto->tipo_unidad == 'KG' ? 'Kg' : 'Und' }} 
                                    (Mín: {{ number_format($producto->stock_minimo, $decimales, ',', '.') }})
                                </div>
                            </td>

                            <td class="text-end">
                                {{-- 🟢 FORMATO ESPAÑOL (2 decimales con coma) --}}
                                <div class="small text-muted">Costo: ${{ number_format($producto->precio_compra, 2, ',', '.') }}</div>
                                <div class="fw-bold text-dark">Venta: ${{ number_format($producto->precio_venta, 2, ',', '.') }}</div>
                                <div class="text-success small fw-bold border-top mt-1 pt-1">
                                    Ganancia: ${{ number_format($producto->precio_venta - $producto->precio_compra, 2, ',', '.') }}
                                </div>
                            </td>

                            <td class="text-end pe-4">
                                <div class="d-flex justify-content-end gap-2">
                                    <a href="{{ route('kardex.show', $producto->id) }}" 
                                       class="btn btn-icon btn-light text-info shadow-sm" 
                                       data-bs-toggle="tooltip" title="Ver Kardex">
                                       📋
                                    </a>

                                    <button class="btn btn-icon btn-light text-primary shadow-sm" 
                                        onclick='editarProducto(@json($producto))'
                                        data-bs-toggle="tooltip" title="Editar">
                                        ✏️
                                    </button>

                                    <form action="{{ route('productos.destroy', $producto->id) }}" method="POST" class="form-eliminar">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-icon btn-light text-danger shadow-sm" 
                                            data-bs-toggle="tooltip" title="Eliminar">
                                            🗑️
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center py-5">
                                <h5 class="text-muted">No hay productos registrados</h5>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        
        @if($productos->hasPages())
        <div class="card-footer bg-white border-0 py-3 d-flex justify-content-center">
            {{ $productos->withQueryString()->links() }}
        </div>
        @endif
    </div>

    {{-- MODAL CREAR/EDITAR --}}
    <div class="modal fade" id="modalProducto" tabindex="-1">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg rounded-4">
                <div class="modal-header border-0 bg-primary text-white rounded-top-4">
                    <h5 class="modal-title fw-bold" id="tituloModal">Nuevo Producto</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                
                <form id="formProducto" action="{{ route('productos.store') }}" method="POST">
                    @csrf
                    <div id="method_field"></div> 
                    <div class="modal-body p-4 bg-light">
                        <div class="card border-0 shadow-sm p-3 rounded-3">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label fw-bold small text-muted">Proveedor *</label>
                                    <select name="proveedor_id" id="proveedor_id" class="form-select border-0 bg-light-subtle shadow-sm" required>
                                        <option value="">-- Seleccione --</option>
                                        @foreach($proveedores as $prov)
                                            <option value="{{ $prov->id }}">{{ $prov->nombre }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold small text-muted">Categoría</label>
                                    <div class="input-group">
                                        <select name="categoria_id" id="categoria_id" class="form-select border-0 bg-light-subtle shadow-sm">
                                            <option value="">-- Sin Categoría --</option>
                                            @foreach($categorias as $cat)
                                                <option value="{{ $cat->id }}">{{ $cat->nombre }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="col-12">
                                    <label class="form-label fw-bold small text-primary">¿Cómo se vende este producto?</label>
                                    <div class="d-flex gap-3 px-2">
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="tipo_unidad" id="tipo_unidad_modal" value="UNIDAD" checked>
                                            <label class="form-check-label" for="tipo_unidad_modal">Por Unidad</label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="tipo_unidad" id="tipo_peso_modal" value="KG">
                                            <label class="form-check-label" for="tipo_peso_modal">Por Peso (Kg)</label>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-8">
                                    <label class="form-label fw-bold small text-muted">Nombre del Producto *</label>
                                    <input type="text" name="nombre" id="nombre" class="form-control border-0 bg-light-subtle shadow-sm" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-bold small text-muted">Código Barras</label>
                                    <input type="text" name="codigo_barras" id="codigo_barras" class="form-control border-0 bg-light-subtle shadow-sm">
                                    <div id="error-codigo_barras" class="text-danger small fw-bold mt-1"></div>
                                </div>

                                <div class="col-12"><hr class="opacity-25 my-1"></div>

                                <div class="col-md-4">
                                    <label class="form-label fw-bold small text-muted">Costo Compra *</label>
                                    <div class="input-group shadow-sm">
                                        <span class="input-group-text border-0 bg-white text-muted">$</span>
                                        <input type="number" step="0.01" name="precio_compra" id="precio_compra" class="form-control border-0 bg-light-subtle" required>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-bold small text-success">Precio Venta *</label>
                                    <div class="input-group shadow-sm">
                                        <span class="input-group-text border-0 bg-success text-white">$</span>
                                        <input type="number" step="0.01" name="precio_venta" id="precio_venta" class="form-control border-0 fw-bold text-success" required>
                                    </div>
                                </div>

                                <div class="col-md-2">
                                    <label class="form-label fw-bold small text-muted">Stock Ini.</label>
                                    <input type="number" step="0.001" name="stock" id="stock" class="form-control border-0 bg-light-subtle shadow-sm" value="0">
                                </div>
                                <div class="col-md-2">
                                    <label class="form-label fw-bold small text-danger">Mínimo *</label>
                                    <input type="number" step="0.001" name="stock_minimo" id="stock_minimo" class="form-control border-0 bg-danger-subtle text-danger fw-bold shadow-sm" value="5" required>
                                </div>

                                <div class="col-12">
                                    <label class="form-label fw-bold small text-muted">Descripción</label>
                                    <textarea name="descripcion" id="descripcion" class="form-control border-0 bg-light-subtle shadow-sm" rows="2"></textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer border-0 bg-light rounded-bottom-4">
                        <button type="button" class="btn btn-link text-secondary text-decoration-none" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-primary px-4 rounded-3 shadow-sm">Guardar Datos</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    let modal; 
    let form;
    let title;
    let methodField;

    document.addEventListener("DOMContentLoaded", function() {
        const modalElement = document.getElementById('modalProducto');
        form = document.getElementById('formProducto');
        title = document.getElementById('tituloModal');
        methodField = document.getElementById('method_field');

        if (typeof bootstrap !== 'undefined') {
            modal = new bootstrap.Modal(modalElement);
        } else if(window.bootstrap) {
            modal = new window.bootstrap.Modal(modalElement);
        }

        form.addEventListener('submit', function(e) {
            e.preventDefault(); 
            
            const barcodeInput = document.getElementById('codigo_barras');
            const errorDiv = document.getElementById('error-codigo_barras');
            
            barcodeInput.classList.remove('is-invalid');
            errorDiv.innerText = '';

            const formData = new FormData(this);

            fetch(this.action, {
                method: 'POST', 
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value
                }
            })
            .then(async response => {
                const data = await response.json();
                
                if (!response.ok) {
                    if (response.status === 422) {
                        if (data.errors && data.errors.codigo_barras) {
                            barcodeInput.classList.add('is-invalid');
                            errorDiv.innerText = data.errors.codigo_barras[0];
                        } else {
                            Swal.fire({
                                icon: 'warning',
                                title: 'Revise el formulario',
                                text: 'Hay campos inválidos o faltantes.'
                            });
                        }
                    } else {
                        Swal.fire('Error', 'Ocurrió un error en el servidor', 'error');
                    }
                    return;
                }

                if (data.success) {
                    modal.hide();
                    Swal.fire({
                        title: '¡Operación Exitosa!',
                        text: data.message,
                        icon: 'success',
                        showConfirmButton: false,
                        timer: 1500,
                        timerProgressBar: true,
                        willClose: () => {
                            window.location.reload(); 
                        }
                    });
                }
            })
            .catch(error => {
                console.error('Error:', error);
                Swal.fire('Error', 'No se pudo conectar con el servidor', 'error');
            });
        });
    });

    function abrirModalCrear() {
        if (!modal) return;
        form.reset();
        form.action = "{{ route('productos.store') }}";
        title.innerText = 'Nuevo Producto';
        if(methodField) methodField.innerHTML = '';
        
        document.getElementById('codigo_barras').classList.remove('is-invalid');
        document.getElementById('error-codigo_barras').innerText = '';

        const stockInput = document.getElementById('stock');
        if(stockInput) stockInput.disabled = false;
        
        document.getElementById('tipo_unidad_modal').checked = true;
        modal.show();
    }

    function editarProducto(producto) {
        if (!modal) return;
        form.reset();
        form.action = `/productos/${producto.id}`;
        title.innerText = 'Editar Producto';

        if(methodField) methodField.innerHTML = '<input type="hidden" name="_method" value="PUT">';

        document.getElementById('nombre').value = producto.nombre;
        document.getElementById('codigo_barras').value = producto.codigo_barras || '';
        document.getElementById('codigo_barras').classList.remove('is-invalid');
        document.getElementById('error-codigo_barras').innerText = '';
        
        if(document.getElementById('proveedor_id')) document.getElementById('proveedor_id').value = producto.proveedor_id;
        if(document.getElementById('categoria_id')) document.getElementById('categoria_id').value = producto.categoria_id || '';

        if (producto.tipo_unidad === 'KG') {
            document.getElementById('tipo_peso_modal').checked = true;
        } else {
            document.getElementById('tipo_unidad_modal').checked = true;
        }

        document.getElementById('precio_compra').value = producto.precio_compra;
        document.getElementById('precio_venta').value = producto.precio_venta;
        
        const stockInput = document.getElementById('stock');
        stockInput.value = producto.stock;
        stockInput.disabled = true;

        document.getElementById('stock_minimo').value = producto.stock_minimo;
        document.getElementById('descripcion').value = producto.descripcion || '';

        modal.show();
    }
</script>

<style>
    .is-invalid { border: 2px solid #dc3545 !important; }
    .bg-light-subtle { background-color: #f8f9fa !important; }
    .btn-icon:hover { transform: translateY(-2px); }
    .blink_me { animation: blinker 1.5s linear infinite; }
    @keyframes blinker { 50% { opacity: 0; } }
    .fade-in { animation: fadeIn 0.4s ease-out; }
    @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
    .btn-pdf { transition: all 0.3s ease; }
    .btn-pdf:hover {
        background-color: #dc3545 !important;
        color: #ffffff !important;
        border-color: #dc3545 !important;
    }
</style>
@endsection