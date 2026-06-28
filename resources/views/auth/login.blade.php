@extends('layout')

@section('content')

{{-- 
    Usamos 'min-vh-100' para que esta fila ocupe el 100% de la altura de la pantalla.
    'align-items-center' se encarga de centrar la tarjeta verticalmente.
--}}
<div class="row justify-content-center align-items-center min-vh-100">
    <div class="col-md-4 col-sm-8"> 
        
        <div class="card shadow-lg border-0 rounded-4">
            <div class="card-body p-4">
                
                <div class="text-center mb-4">
                    <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-inline-flex justify-content-center align-items-center mb-3" style="width: 70px; height: 70px;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="35" height="35" fill="currentColor" class="bi bi-person-fill" viewBox="0 0 16 16">
                            <path d="M3 14s-1 0-1-1 1-4 6-4 6 3 6 4-1 1-1 1H3Zm5-6a3 3 0 1 0 0-6 3 3 0 0 0 0 6Z"/>
                        </svg>
                    </div>
                    <h4 class="fw-bold text-dark">Bienvenido</h4>
                    <p class="text-muted small mb-0">Ingresa tus credenciales</p>
                </div>

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <div class="form-floating mb-3">
                        <input type="email" class="form-control rounded-3 @error('email') is-invalid @enderror" 
                               id="email" name="email" placeholder="nombre@ejemplo.com" 
                               value="{{ old('email') }}" required autocomplete="email" autofocus>
                        <label for="email" class="text-muted">📧 Correo Electrónico</label>
                        
                        @error('email')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>

                    <div class="form-floating mb-3">
                        <input type="password" class="form-control rounded-3 @error('password') is-invalid @enderror" 
                               id="password" name="password" placeholder="Contraseña" required>
                        <label for="password" class="text-muted">🔒 Contraseña</label>

                        @error('password')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                            <label class="form-check-label small text-secondary" for="remember">
                                Recuérdame
                            </label>
                        </div>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary btn-lg rounded-3 fw-bold shadow-sm">
                            INICIAR SESIÓN
                        </button>
                    </div>

                </form>
            </div>
            
            <div class="card-footer bg-light border-0 text-center py-3 rounded-bottom-4">
                <small class="text-muted" style="font-size: 0.8rem;">Sistema de Inventario</small>
            </div>
        </div>

    </div>
</div>
@endsection