@extends('layout')

@section('content')
<div class="container-fluid px-4 fade-in">
    
    <div class="d-flex justify-content-between align-items-center mb-4 mt-4">
        <div>
            <h3 class="fw-bold text-dark mb-0">🕵️ Bitácora de Auditoría</h3>
            <p class="text-muted small mb-0">Historial de seguridad y movimientos del sistema</p>
        </div>
        
        <div class="d-flex gap-2 align-items-center">
            <span class="badge bg-light text-dark border p-2">
                Total: {{ $bitacoras->total() }}
            </span>
            
            {{-- BOTÓN NUEVO: REGRESAR A USUARIOS --}}
            <a href="{{ route('usuarios.index') }}" class="btn btn-outline-secondary shadow-sm rounded-3 fw-bold">
                ⬅ Volver a Usuarios
            </a>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 small">
                    <thead class="bg-light text-secondary">
                        <tr>
                            <th class="ps-4 py-3">Fecha / Hora</th>
                            <th>Usuario</th>
                            <th>Acción</th>
                            <th style="width: 40%;">Detalles</th>
                            <th class="text-end pe-4">IP / Origen</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($bitacoras as $log)
                        <tr>
                            <td class="ps-4 text-nowrap">
                                <div class="fw-bold text-dark">{{ $log->created_at->format('d/m/Y') }}</div>
                                <div class="text-muted" style="font-size: 0.8em;">{{ $log->created_at->format('h:i:s A') }}</div>
                            </td>
                            <td>
                                @if($log->user)
                                    {{-- LÓGICA PARA USUARIO ELIMINADO VS ACTIVO --}}
                                    @php
                                        $esEliminado = $log->user->trashed(); 
                                        $colorClass = $esEliminado ? 'text-danger' : 'text-primary';
                                        $bgClass = $esEliminado ? 'bg-danger' : 'bg-primary';
                                        $roleText = $log->user->role ?? 'Usuario';
                                        if($esEliminado) $roleText .= ' (Eliminado)';
                                    @endphp

                                    <div class="d-flex align-items-center gap-2">
                                        <div class="rounded-circle {{ $bgClass }} bg-opacity-10 {{ $colorClass }} d-flex align-items-center justify-content-center fw-bold" style="width: 30px; height: 30px; font-size: 0.7rem;">
                                            {{ strtoupper(substr($log->user->name, 0, 2)) }}
                                        </div>
                                        <div>
                                            <div class="fw-bold {{ $colorClass }}">
                                                {{ $log->user->name }}
                                                @if($esEliminado) <i class="ms-1 small">🚫</i> @endif
                                            </div>
                                            <div class="text-muted" style="font-size: 0.75rem;">{{ $roleText }}</div>
                                        </div>
                                    </div>
                                @else
                                    <span class="badge bg-secondary bg-opacity-10 text-secondary border">Sistema / Desconocido</span>
                                @endif
                            </td>
                            <td>
                                <span class="badge bg-white border text-dark fw-bold px-2 py-1">
                                    {{ $log->accion }}
                                </span>
                            </td>
                            <td class="text-muted text-break">
                                {{ $log->detalles ?? '-' }}
                            </td>
                            <td class="text-end pe-4">
                                <span class="font-monospace text-secondary" style="font-size: 0.8rem;">{{ $log->ip_address }}</span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-5">
                                <div class="text-muted opacity-50 display-6">📂</div>
                                <p class="text-muted mt-2">No hay registros de auditoría aún.</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-footer bg-white border-0 py-3 d-flex justify-content-center">
            {{ $bitacoras->links() }}
        </div>
    </div>
</div>

<style>
    .fade-in { animation: fadeIn 0.4s ease-out; }
    @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
</style>
@endsection