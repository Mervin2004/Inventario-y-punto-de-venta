@extends('layout')

@section('content')
<div class="container-fluid px-4 fade-in">
    
    <div class="d-flex justify-content-between align-items-center mb-4 mt-4">
        <div>
            <h3 class="fw-bold text-dark mb-0">🚛 Proveedores</h3>
            <p class="text-muted small mb-0">Gestión de socios comerciales y suministros</p>
        </div>
        
        <div class="d-flex gap-2">
            <a href="{{ route('proveedores.pdf', request()->all()) }}" target="_blank" 
               class="btn btn-white shadow-sm border text-danger fw-bold d-flex align-items-center gap-2">
                📄 <span class="d-none d-md-inline">Reporte PDF</span>
            </a>
            
            <button type="button" class="btn btn-primary shadow-sm fw-bold px-4 rounded-3 d-flex align-items-center gap-2" 
                    onclick="abrirModal('proveedor')">
                <span class="fs-5">+</span> <span>Nuevo Proveedor</span>
            </button>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4 mb-4 overflow-hidden">
        <div class="card-body p-1">
            <form action="{{ route('proveedores.index') }}" method="GET" class="d-flex align-items-center">
                <div class="ps-3 text-primary">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" class="bi bi-search" viewBox="0 0 16 16">
                        <path d="M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001c.03.04.062.078.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1.007 1.007 0 0 0-.115-.1zM12 6.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0z"/>
                    </svg>
                </div>
                <input type="text" name="buscar" 
                       class="form-control border-0 shadow-none py-3 ps-3 fs-6" 
                       placeholder="Buscar por nombre, RIF o teléfono..." 
                       value="{{ request('buscar') }}">
                
                @if(request('buscar')) 
                    <a href="{{ route('proveedores.index') }}" class="btn btn-light text-muted me-2 rounded-circle" title="Limpiar búsqueda">✕</a> 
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
                            <th class="ps-4 py-3 text-muted text-uppercase small fw-bold" style="letter-spacing: 1px;">Proveedor</th>
                            <th class="py-3 text-muted text-uppercase small fw-bold">Documento (RIF/NIT)</th>
                            <th class="py-3 text-muted text-uppercase small fw-bold">Contacto</th>
                            <th class="py-3 text-muted text-uppercase small fw-bold">Dirección</th>
                            <th class="text-end pe-4 py-3 text-muted text-uppercase small fw-bold">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($proveedores as $proveedor)
                        <tr class="border-bottom-0">
                            <td class="ps-4">
                                <div class="d-flex align-items-center">
                                    <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                        <span class="fw-bold">{{ substr($proveedor->nombre, 0, 1) }}</span>
                                    </div>
                                    <span class="fw-bold text-dark">{{ $proveedor->nombre }}</span>
                                </div>
                            </td>
                            
                            <td>
                                <span class="font-monospace bg-light text-dark px-2 py-1 rounded border">
                                    {{ $proveedor->rif_nit ?? 'S/D' }}
                                </span>
                            </td>

                            <td>
                                @if($proveedor->telefono)
                                    <span class="text-muted d-flex align-items-center gap-1">
                                        📞 {{ $proveedor->telefono }}
                                    </span>
                                @else
                                    <span class="text-muted opacity-50">--</span>
                                @endif
                            </td>
                            
                            <td>
                                <span class="text-muted small text-truncate d-inline-block" style="max-width: 200px;">
                                    {{ $proveedor->direccion ?? '--' }}
                                </span>
                            </td>

                            <td class="text-end pe-4">
                                <div class="d-flex justify-content-end gap-2">
                                    <button class="btn btn-icon btn-light text-primary shadow-sm" 
                                        onclick="abrirModal('proveedor', {{ $proveedor }}, '{{ route('proveedores.update', $proveedor->id) }}')"
                                        data-bs-toggle="tooltip" title="Editar">
                                        ✏️
                                    </button>

                                    <form action="{{ route('proveedores.destroy', $proveedor->id) }}" method="POST" class="form-eliminar">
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
                            <td colspan="5" class="text-center py-5">
                                <div class="text-muted opacity-50 display-1">🚛</div>
                                <h5 class="text-muted mt-3">No hay proveedores registrados</h5>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        
        @if($proveedores->hasPages())
        <div class="card-footer bg-white border-0 py-3 d-flex justify-content-center">
            {{ $proveedores->withQueryString()->links() }}
        </div>
        @endif
    </div>

    <div class="modal fade" id="modalProveedor" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg rounded-4">
                <div class="modal-header border-0 bg-primary text-white rounded-top-4">
                    <h5 class="modal-title fw-bold" id="tituloProveedor">Nuevo Proveedor</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                
                <form id="formProveedor" action="{{ route('proveedores.store') }}" data-url-store="{{ route('proveedores.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="_method" value="PUT" id="method_proveedor" disabled>

                    <div class="modal-body p-4 bg-light">
                        <div class="card border-0 shadow-sm p-3 rounded-3">
                            <div class="mb-3">
                                <label class="form-label fw-bold small text-uppercase text-muted">Nombre Empresa / Persona</label>
                                <input type="text" name="nombre" class="form-control border-0 bg-light-subtle shadow-sm" required>
                            </div>
                            
                            <div class="row mb-3">
                                <div class="col-6">
                                    <label class="form-label fw-bold small text-uppercase text-muted">RIF / NIT</label>
                                    <input type="text" name="rif_nit" class="form-control border-0 bg-light-subtle shadow-sm">
                                </div>
                                <div class="col-6">
                                    <label class="form-label fw-bold small text-uppercase text-muted">Teléfono</label>
                                    <input type="text" name="telefono" class="form-control border-0 bg-light-subtle shadow-sm">
                                </div>
                            </div>

                            <div class="mb-0">
                                <label class="form-label fw-bold small text-uppercase text-muted">Dirección Fiscal</label>
                                <textarea name="direccion" class="form-control border-0 bg-light-subtle shadow-sm" rows="3"></textarea>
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