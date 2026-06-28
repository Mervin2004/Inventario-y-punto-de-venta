@extends('layout')

@section('content')
<div class="container-fluid px-4 fade-in">
    
    <div class="d-flex justify-content-between align-items-center mb-4 mt-4">
        <div>
            <h3 class="fw-bold text-dark mb-0">⚖️ Ajustes de Inventario</h3>
            <p class="text-muted small mb-0">Control de mermas, vencimientos y correcciones</p>
        </div>
    </div>

    <div class="row">
        {{-- COLUMNA IZQUIERDA: FORMULARIO --}}
        <div class="col-md-4 mb-4">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-header bg-white border-0 pt-4 px-4">
                    <h5 class="fw-bold text-primary mb-0">Nuevo Movimiento</h5>
                </div>
                <div class="card-body px-4">
                    <form action="{{ route('ajustes.store') }}" method="POST">
                        @csrf
                        
                        <div class="mb-3">
                            <label class="fw-bold small text-muted">Producto</label>
                            <select name="producto_id" id="selectProducto" class="form-select border-0 bg-light-subtle py-2" required onchange="actualizarInputCantidad()">
                                <option value="" data-tipo="UNIDAD">-- Seleccionar Producto --</option>
                                @foreach($productos as $prod)
                                    {{-- 🟢 FORMATO INTELIGENTE EN EL SELECT --}}
                                    @php
                                        $stockShow = ($prod->tipo_unidad == 'KG') 
                                            ? number_format($prod->stock, 3, ',', '.') . ' Kg' 
                                            : number_format($prod->stock, 0, ',', '.') . ' Und';
                                    @endphp
                                    <option value="{{ $prod->id }}" data-tipo="{{ $prod->tipo_unidad }}">
                                        {{ $prod->nombre }} (Stock: {{ $stockShow }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="row">
                            <div class="col-6 mb-3">
                                <label class="fw-bold small text-muted">Tipo</label>
                                <select name="tipo" class="form-select border-0 bg-light-subtle py-2" required>
                                    <option value="SALIDA">🔻 SALIDA (Resta)</option>
                                    <option value="ENTRADA">🟢 ENTRADA (Suma)</option>
                                </select>
                            </div>
                            <div class="col-6 mb-3">
                                <label class="fw-bold small text-muted" id="labelCantidad">Cantidad</label>
                                
                                {{-- 🟢 INPUT QUE ACEPTA DECIMALES (step="any") --}}
                                <input type="number" name="cantidad" id="inputCantidad" 
                                       class="form-control border-0 bg-light-subtle py-2" 
                                       min="0.001" step="any" required placeholder="0">
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="fw-bold small text-muted">Motivo</label>
                            <select name="motivo" class="form-select border-0 bg-light-subtle py-2 mb-2" onchange="checkMotivo(this)">
                                <option value="Merma / Dañado">Merma / Dañado</option>
                                <option value="Vencimiento">Producto Vencido</option>
                                <option value="Robo / Pérdida">Robo / Pérdida</option>
                                <option value="Uso Interno">Uso Interno / Consumo</option>
                                <option value="Corrección de Conteo">Corrección de Conteo</option>
                                <option value="Otro">Otro (Especifique)</option>
                            </select>
                            <input type="text" name="motivo_otro" id="input_otro" class="form-control border-0 bg-light-subtle d-none" placeholder="Especifique...">
                        </div>

                        <button type="submit" class="btn btn-primary w-100 fw-bold rounded-3 py-2">
                            💾 Aplicar Ajuste
                        </button>
                    </form>
                </div>
            </div>
        </div>

        {{-- COLUMNA DERECHA: HISTORIAL --}}
        <div class="col-md-8">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-header bg-white border-0 pt-4 px-4">
                    <h5 class="fw-bold text-dark mb-0">📜 Historial Reciente</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="ps-4">Fecha</th>
                                    <th>Producto</th>
                                    <th class="text-center">Tipo</th>
                                    <th class="text-center">Cant.</th>
                                    <th>Motivo</th>
                                    <th class="text-end pe-4">Resp.</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($ajustes as $ajuste)
                                <tr>
                                    <td class="ps-4 text-muted small">{{ $ajuste->created_at->format('d/m/Y h:i A') }}</td>
                                    <td class="fw-bold">{{ $ajuste->producto->nombre }}</td>
                                    <td class="text-center">
                                        @if($ajuste->tipo == 'ENTRADA')
                                            <span class="badge bg-success bg-opacity-10 text-success border border-success rounded-pill">ENTRADA</span>
                                        @else
                                            <span class="badge bg-danger bg-opacity-10 text-danger border border-danger rounded-pill">SALIDA</span>
                                        @endif
                                    </td>
                                    
                                    {{-- 🟢 AQUÍ ESTÁ LA CORRECCIÓN DE VISUALIZACIÓN --}}
                                    <td class="text-center fw-bold">
                                        @if($ajuste->producto->tipo_unidad == 'KG')
                                            {{ number_format($ajuste->cantidad, 3, ',', '.') }} Kg
                                        @else
                                            {{ number_format($ajuste->cantidad, 0, ',', '.') }} Und
                                        @endif
                                    </td>

                                    <td>{{ $ajuste->motivo }}</td>
                                    <td class="text-end pe-4 small text-muted">👤 {{ $ajuste->usuario->name }}</td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="text-center py-5 text-muted">
                                        No hay movimientos registrados.
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="card-footer bg-white border-0">
                    {{ $ajustes->links() }}
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // 1. Manejo del input "Otro"
    function checkMotivo(select) {
        const input = document.getElementById('input_otro');
        if (select.value === 'Otro') {
            input.classList.remove('d-none');
            input.name = 'motivo';
            select.name = '';
            input.required = true;
            input.focus();
        } else {
            input.classList.add('d-none');
            input.name = 'motivo_otro';
            select.name = 'motivo';
            input.required = false;
        }
    }

    // 2. Manejo visual del input cantidad según el producto
    function actualizarInputCantidad() {
        const select = document.getElementById('selectProducto');
        const input = document.getElementById('inputCantidad');
        const label = document.getElementById('labelCantidad');
        
        // Obtener la opción seleccionada
        const selectedOption = select.options[select.selectedIndex];
        const tipo = selectedOption.getAttribute('data-tipo');

        if (tipo === 'KG') {
            label.innerText = "Peso (Kg)";
            input.placeholder = "Ej: 0.500";
        } else {
            label.innerText = "Cantidad (Unidades)";
            input.placeholder = "Ej: 5";
        }
    }
</script>

<style>
    .bg-light-subtle { background-color: #f8f9fa !important; }
    .fade-in { animation: fadeIn 0.4s ease-out; }
    @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
</style>
@endsection