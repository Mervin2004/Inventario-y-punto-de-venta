@extends('layout')

@section('content')
<div class="container-fluid px-4 fade-in">
    
    <div class="d-flex justify-content-between align-items-center mb-4 mt-4">
        <div>
            <h3 class="fw-bold text-dark mb-0">👥 Gestión de Clientes</h3>
            <p class="text-muted small mb-0">Directorio de compradores registrados</p>
        </div>
        
        <button type="button" class="btn btn-primary shadow-sm fw-bold px-4 rounded-3 d-flex align-items-center gap-2" 
                onclick="abrirModal('cliente')">
            <span class="fs-5">+</span> <span>Nuevo Cliente</span>
        </button>
    </div>

    <div class="card border-0 shadow-sm rounded-4 mb-4 overflow-hidden">
        <div class="card-body p-1">
            <form action="{{ route('clientes.index') }}" method="GET" class="d-flex align-items-center">
                <div class="ps-3 text-primary">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" class="bi bi-search" viewBox="0 0 16 16">
                        <path d="M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001c.03.04.062.078.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1.007 1.007 0 0 0-.115-.1zM12 6.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0z"/>
                    </svg>
                </div>
                <input type="text" name="buscar" 
                       class="form-control border-0 shadow-none py-3 ps-3 fs-6" 
                       placeholder="Buscar por cédula, nombre o apellido..." 
                       value="{{ request('buscar') }}">
                
                @if(request('buscar')) 
                    <a href="{{ route('clientes.index') }}" class="btn btn-light text-muted me-2 rounded-circle" title="Limpiar búsqueda">✕</a> 
                @endif
                
                <button class="btn btn-dark rounded-3 m-1 px-4 fw-bold" type="submit">Buscar</button>
            </form>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table align-middle mb-0 table-hover">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-4 py-3 text-muted text-uppercase small fw-bold" style="letter-spacing: 1px;">Cliente</th>
                            <th class="py-3 text-muted text-uppercase small fw-bold">Cédula / DNI</th>
                            <th class="py-3 text-muted text-uppercase small fw-bold">Contacto</th>
                            <th class="text-end pe-4 py-3 text-muted text-uppercase small fw-bold">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($clientes as $cliente)
                        <tr class="border-bottom-0">
                            <td class="ps-4">
                                <div class="d-flex align-items-center">
                                    <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center me-3 shadow-sm" 
                                         style="width: 45px; height: 45px; font-size: 1.2rem;">
                                        <span class="fw-bold">{{ substr($cliente->nombres, 0, 1) }}{{ substr($cliente->apellidos, 0, 1) }}</span>
                                    </div>
                                    <div class="d-flex flex-column">
                                        <span class="fw-bold text-dark">{{ $cliente->nombres }} {{ $cliente->apellidos }}</span>
                                        <span class="text-muted small">Registrado el {{ $cliente->created_at->format('d/m/Y') }}</span>
                                    </div>
                                </div>
                            </td>
                            
                            <td>
                                <span class="font-monospace bg-light text-dark px-3 py-1 rounded-pill border fw-bold">
                                    {{ $cliente->cedula }}
                                </span>
                            </td>

                            <td>
                                @if($cliente->telefono)
                                    <span class="text-muted d-flex align-items-center gap-2">
                                        <span class="bg-success-subtle text-success rounded-circle p-1 d-flex align-items-center justify-content-center" style="width: 24px; height: 24px;">📞</span>
                                        {{ $cliente->telefono }}
                                    </span>
                                @else
                                    <span class="text-muted opacity-50 small fst-italic">-- Sin teléfono --</span>
                                @endif
                            </td>

                            <td class="text-end pe-4">
                                <div class="d-flex justify-content-end gap-2">
                                    <button class="btn btn-icon btn-light text-primary shadow-sm" 
                                        onclick="abrirModal('cliente', {{ $cliente }}, '{{ route('clientes.update', $cliente->id) }}')"
                                        data-bs-toggle="tooltip" title="Editar Cliente">
                                        ✏️
                                    </button>

                                    <form action="{{ route('clientes.destroy', $cliente->id) }}" method="POST" class="form-eliminar">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-icon btn-light text-danger shadow-sm" 
                                            data-bs-toggle="tooltip" title="Eliminar Cliente">
                                            🗑️
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center py-5">
                                <div class="text-muted opacity-50 display-1">👥</div>
                                <h5 class="text-muted mt-3">No hay clientes registrados</h5>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        
        @if($clientes->hasPages())
        <div class="card-footer bg-white border-0 py-3 d-flex justify-content-center">
            {{ $clientes->withQueryString()->links() }}
        </div>
        @endif
    </div>

    <div class="modal fade" id="modalCliente" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg rounded-4">
                <div class="modal-header border-0 bg-primary text-white rounded-top-4">
                    <h5 class="modal-title fw-bold" id="tituloCliente">Nuevo Cliente</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                
                <form id="formCliente" action="{{ route('clientes.store') }}" data-url-store="{{ route('clientes.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="_method" value="PUT" id="method_cliente" disabled>

                    <div class="modal-body p-4 bg-light">
                        <div class="card border-0 shadow-sm p-3 rounded-3">
                            <div class="mb-3">
                                <label class="form-label fw-bold small text-uppercase text-muted">Cédula / Identificación</label>
                                <input type="text" name="cedula" class="form-control border-0 bg-light-subtle shadow-sm" required>
                            </div>
                            
                            <div class="row g-3 mb-3">
                                <div class="col-6">
                                    <label class="form-label fw-bold small text-uppercase text-muted">Nombres</label>
                                    <input type="text" name="nombres" class="form-control border-0 bg-light-subtle shadow-sm" required>
                                </div>
                                <div class="col-6">
                                    <label class="form-label fw-bold small text-uppercase text-muted">Apellidos</label>
                                    <input type="text" name="apellidos" class="form-control border-0 bg-light-subtle shadow-sm" required>
                                </div>
                            </div>

                            <div class="mb-0">
                                <label class="form-label fw-bold small text-uppercase text-muted">Teléfono de Contacto</label>
                                <input type="text" name="telefono" class="form-control border-0 bg-light-subtle shadow-sm">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer border-0 bg-light rounded-bottom-4">
                        <button type="button" class="btn btn-link text-secondary text-decoration-none" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-success px-4 rounded-3 shadow-sm">Guardar Datos</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
    .bg-light-subtle { background-color: #f8f9fa !important; }
    .btn-icon {
        width: 36px; height: 36px;
        display: inline-flex; align-items: center; justify-content: center;
        border-radius: 8px; transition: all 0.2s ease;
    }
    .btn-icon:hover { transform: translateY(-2px); }
    .table-hover tbody tr:hover { background-color: rgba(13, 110, 253, 0.03); cursor: default; }
    .form-control:focus { background-color: #fff; }
    .fade-in { animation: fadeIn 0.5s ease-in; }
    @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
</style>
@endsection