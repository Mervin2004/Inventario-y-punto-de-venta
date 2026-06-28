@extends('layout')

@section('content')
<div class="container-fluid px-4 fade-in">
    
    {{-- CAMBIO AQUÍ: Usamos flexbox para alinear título y botón --}}
    <div class="d-flex justify-content-between align-items-center mt-4 mb-4">
        <h3 class="fw-bold mb-0">🏷️ Gestión de Categorías</h3>
        <a href="{{ route('productos.index') }}" class="btn btn-outline-secondary shadow-sm rounded-3">
            ⬅ Volver a Productos
        </a>
    </div>

    <div class="row">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white pt-4 border-0">
                    <h5 class="fw-bold text-primary">Nueva Categoría</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('categorias.store') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label fw-bold small text-muted">Nombre</label>
                            <input type="text" name="nombre" class="form-control bg-light-subtle border-0" required placeholder="Ej: Bebidas, Limpieza...">
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold small text-muted">Descripción (Opcional)</label>
                            <textarea name="descripcion" class="form-control bg-light-subtle border-0" rows="3"></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary w-100 fw-bold rounded-3">Guardar Categoría</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-0">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="ps-4">Nombre</th>
                                <th class="text-center">Productos</th>
                                <th class="text-end pe-4">Acción</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($categorias as $cat)
                            <tr>
                                <td class="ps-4">
                                    <span class="fw-bold">{{ $cat->nombre }}</span><br>
                                    <small class="text-muted">{{ $cat->descripcion }}</small>
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-secondary rounded-pill">{{ $cat->productos_count }} items</span>
                                </td>
                                <td class="text-end pe-4">
                                    <form action="{{ route('categorias.destroy', $cat->id) }}" method="POST" class="form-eliminar">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-icon btn-light text-danger shadow-sm">🗑️</button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .bg-light-subtle { background-color: #f8f9fa !important; }
    .fade-in { animation: fadeIn 0.4s ease-out; }
    @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
    .btn-icon { width: 32px; height: 32px; display: inline-flex; align-items: center; justify-content: center; border-radius: 6px; }
</style>
@endsection