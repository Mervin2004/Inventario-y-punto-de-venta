@extends('layout')

@section('content')
<div class="container-fluid px-4 fade-in">
    
    <div class="d-flex justify-content-between align-items-center mb-4 mt-4">
        <div>
            <h3 class="fw-bold text-dark mb-0">⚙️ Panel de Administración</h3>
            <p class="text-muted small mb-0">Gestión de Seguridad, Accesos y Respaldos</p>
        </div>
        <a href="{{ route('bitacora.index') }}" class="btn btn-outline-dark shadow-sm fw-bold px-4 rounded-3">
            🕵️ Ver Bitácora de Auditoría
        </a>
    </div>

    {{-- ========================================================= --}}
    {{-- SECCIÓN 1: GESTIÓN DE USUARIOS --}}
    {{-- ========================================================= --}}
    <div class="card border-0 shadow-sm rounded-4 mb-5">
        <div class="card-header bg-white border-0 pt-4 px-4 d-flex justify-content-between align-items-center">
            <h5 class="fw-bold text-primary mb-0">👤 Usuarios del Sistema</h5>
            <button type="button" class="btn btn-primary shadow-sm fw-bold px-3 rounded-3" onclick="abrirModalUsuario()">
                + Nuevo Usuario
            </button>
        </div>
        
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table align-middle mb-0 table-hover">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-4 py-3 text-muted small fw-bold">Usuario</th>
                            <th class="py-3 text-muted small fw-bold">Rol</th>
                            <th class="py-3 text-muted small fw-bold">Estado</th>
                            <th class="text-end pe-4 py-3 text-muted small fw-bold">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($users as $user)
                        @php
                            $isMaster = ($user->email === $masterEmail);
                            $isMe = (Auth::id() === $user->id);
                        @endphp
                        <tr>
                            <td class="ps-4">
                                <div class="d-flex align-items-center">
                                    <div class="rounded-circle d-flex align-items-center justify-content-center me-3 text-white
                                        {{ $isMaster ? 'bg-warning' : ($user->role === 'admin' ? 'bg-primary' : 'bg-secondary') }}" 
                                        style="width: 40px; height: 40px; font-weight:bold;">
                                        {{ substr($user->name, 0, 1) }}
                                    </div>
                                    <div>
                                        <div class="fw-bold text-dark">{{ $user->name }}</div>
                                        <div class="text-muted small">{{ $user->email }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="badge {{ $user->role === 'admin' ? 'bg-primary-subtle text-primary' : 'bg-secondary-subtle text-secondary' }} border rounded-pill">
                                    {{ ucfirst($user->role) }}
                                </span>
                            </td>
                            <td><span class="text-success small fw-bold">● Activo</span></td>
                            <td class="text-end pe-4">
                                <button class="btn btn-sm btn-light text-primary" onclick="editarUsuario({{ $user }})">✏️</button>
                                @if(!$isMaster && !$isMe)
                                    <form action="{{ route('usuarios.destroy', $user->id) }}" method="POST" class="d-inline">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-sm btn-light text-danger" onclick="return confirm('¿Eliminar usuario?')">🗑️</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-footer bg-white border-0 py-3 d-flex justify-content-center">
            {{ $users->appends(['buscar' => request('buscar')])->links() }}
        </div>
    </div>

    {{-- ========================================================= --}}
    {{-- SECCIÓN 2: COPIAS DE SEGURIDAD (BACKUPS) --}}
    {{-- ========================================================= --}}
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-header bg-white border-0 pt-4 px-4 d-flex justify-content-between align-items-center">
            <div>
                <h5 class="fw-bold text-success mb-1">💾 Copias de Seguridad (Base de Datos)</h5>
                <p class="text-muted small mb-0">Genera respaldos manuales para descargar y guardar en un lugar seguro.</p>
            </div>
            
            <form action="{{ route('backups.create') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-success shadow-sm fw-bold px-3 rounded-3">
                    ⚡ Generar Respaldo Ahora
                </button>
            </form>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-4 py-3 text-muted small fw-bold">Archivo</th>
                            <th class="py-3 text-muted small fw-bold">Fecha</th>
                            <th class="py-3 text-muted small fw-bold">Tamaño</th>
                            <th class="text-end pe-4 py-3 text-muted small fw-bold">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($backups as $file)
                        <tr>
                            <td class="ps-4 fw-bold text-dark font-monospace">
                                📄 {{ $file['nombre'] }}
                            </td>
                            <td>{{ $file['fecha'] }}</td>
                            <td><span class="badge bg-light text-dark border">{{ $file['size'] }}</span></td>
                            <td class="text-end pe-4">
                                <a href="{{ route('backups.download', $file['nombre']) }}" class="btn btn-sm btn-outline-primary fw-bold me-1">⬇ Descargar</a>
                                
                                <form action="{{ route('backups.delete', $file['nombre']) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('¿Borrar este respaldo permanentemente?');">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger fw-bold">🗑️</button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center py-5">
                                <div class="text-muted opacity-50 display-6">📦</div>
                                <p class="text-muted mt-2">No hay copias de seguridad disponibles.</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- MODAL DE USUARIO --}}
    <div class="modal fade" id="modalUsuario" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg rounded-4">
                <div class="modal-header border-0 bg-primary text-white rounded-top-4">
                    <h5 class="modal-title fw-bold" id="tituloModal">Nuevo Usuario</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form id="formUsuario" action="{{ route('usuarios.store') }}" method="POST">
                    @csrf
                    <div id="method_put"></div>
                    <div class="modal-body p-4 bg-light">
                        <div class="card border-0 shadow-sm p-3 rounded-3">
                            <div class="mb-3">
                                <label class="fw-bold small text-muted">Nombre</label>
                                <input type="text" name="name" id="userName" class="form-control border-0 bg-light-subtle shadow-sm" required>
                            </div>
                            <div class="mb-3">
                                <label class="fw-bold small text-muted">Correo</label>
                                <input type="email" name="email" id="userEmail" class="form-control border-0 bg-light-subtle shadow-sm" required>
                            </div>
                            <div class="mb-3">
                                <label class="fw-bold small text-muted">Rol</label>
                                <select name="role" id="userRole" class="form-select border-0 bg-light-subtle shadow-sm">
                                    <option value="user">Usuario Estándar</option>
                                    <option value="admin">Administrador</option>
                                </select>
                            </div>
                            <div class="mb-0">
                                <label class="fw-bold small text-muted">Contraseña</label>
                                <input type="password" name="password" class="form-control border-0 bg-light-subtle shadow-sm" placeholder="Vacío para no cambiar">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer border-0 bg-light rounded-bottom-4">
                        <button type="button" class="btn btn-link text-secondary text-decoration-none" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-primary px-4 rounded-3 shadow-sm">Guardar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    function abrirModalUsuario() {
        document.getElementById('formUsuario').reset();
        document.getElementById('tituloModal').innerText = 'Nuevo Usuario';
        document.getElementById('formUsuario').action = "{{ route('usuarios.store') }}";
        document.getElementById('method_put').innerHTML = '';
        new bootstrap.Modal(document.getElementById('modalUsuario')).show();
    }
    function editarUsuario(user) {
        document.getElementById('tituloModal').innerText = 'Editar Usuario';
        document.getElementById('formUsuario').action = `/usuarios/${user.id}`;
        document.getElementById('method_put').innerHTML = '<input type="hidden" name="_method" value="PUT">';
        document.getElementById('userName').value = user.name;
        document.getElementById('userEmail').value = user.email;
        document.getElementById('userRole').value = user.role;
        new bootstrap.Modal(document.getElementById('modalUsuario')).show();
    }
</script>
<style>
    .bg-light-subtle { background-color: #f8f9fa !important; }
    .fade-in { animation: fadeIn 0.4s ease-out; }
    @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
</style>
@endsection