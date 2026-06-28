@extends('layout')

@section('content')
{{-- SweetAlert para notificaciones --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<div class="container-fluid px-4 fade-in">
    <div class="d-flex justify-content-between align-items-center mt-4 mb-4">
        <div>
            <h3 class="fw-bold text-dark mb-0">⚙️ Configuración de Empresa</h3>
            <p class="text-muted small mb-0">Personaliza datos, logo y tasa de cambio</p>
        </div>
    </div>

    @if(session('success'))
        <script>
            document.addEventListener("DOMContentLoaded", function() {
                Swal.fire({
                    title: '¡Guardado!',
                    text: "{{ session('success') }}",
                    icon: 'success',
                    timer: 2000,
                    showConfirmButton: false
                });
            });
        </script>
    @endif

    @if($errors->any())
        <div class="alert alert-danger border-0 shadow-sm rounded-3 mb-4 fade show">
            <div class="d-flex align-items-center">
                <i class="fs-4 me-2">⚠️</i> 
                <div>
                    <strong>Atención:</strong> Hay errores en el formulario. Por favor revisa los campos resaltados.
                </div>
            </div>
        </div>
    @endif

    <form action="{{ route('configuracion.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="row">
            {{-- COLUMNA IZQUIERDA: FORMULARIO --}}
            <div class="col-lg-8">
                
                {{-- 🟢 1. TARJETA DE CONTROL MONETARIO (DESTACADA) --}}
                <div class="card border-warning border-2 shadow-sm rounded-4 mb-4">
                    <div class="card-header bg-warning bg-opacity-10 border-0 fw-bold text-dark pt-3">
                        💰 Configuración Monetaria (Tasa de Cambio)
                    </div>
                    <div class="card-body p-4 bg-white rounded-bottom-4">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="fw-bold small text-muted">Moneda Principal del Sistema</label>
                                <select name="moneda" class="form-select fw-bold text-dark border-secondary bg-light">
                                    <option value="$" {{ old('moneda', $config->moneda) == '$' ? 'selected' : '' }}>Dólar ($)</option>
                                    <option value="€" {{ old('moneda', $config->moneda) == '€' ? 'selected' : '' }}>Euro (€)</option>
                                    <option value="Bs" {{ old('moneda', $config->moneda) == 'Bs' ? 'selected' : '' }}>Bolívares (Bs)</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="fw-bold small text-dark">Tasa de Cambio (Paridad)</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white border-secondary fw-bold text-muted">1 $ = </span>
                                    <input type="number" step="0.01" name="tasa_cambio" 
                                           class="form-control fw-bold fs-5 text-success border-secondary"
                                           value="{{ old('tasa_cambio', $config->tasa_cambio) }}" required>
                                    <span class="input-group-text bg-white border-secondary text-muted">Bs</span>
                                </div>
                                <small class="text-muted fst-italic">Esta tasa se usará para calcular los totales en el ticket.</small>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- 2. DATOS DE LA EMPRESA --}}
                <div class="card border-0 shadow-sm rounded-4 h-100">
                    <div class="card-body p-4">
                        <div class="row g-3">
                            <div class="col-12">
                                <h6 class="fw-bold text-primary border-bottom pb-2">🏢 Información del Negocio</h6>
                            </div>

                            <div class="col-md-6">
                                <label class="fw-bold small text-muted">Nombre del Negocio *</label>
                                <input type="text" name="nombre_empresa" 
                                       class="form-control @error('nombre_empresa') is-invalid @enderror" 
                                       value="{{ old('nombre_empresa', $config->nombre_empresa) }}" 
                                       oninput="actualizarVistaPrevia('nombre', this.value)" required>
                                @error('nombre_empresa') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="fw-bold small text-muted">RIF / NIT / Cédula</label>
                                <input type="text" name="rif_nit" 
                                       class="form-control @error('rif_nit') is-invalid @enderror" 
                                       value="{{ old('rif_nit', $config->rif_nit) }}"
                                       oninput="actualizarVistaPrevia('rif', this.value)">
                                @error('rif_nit') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="fw-bold small text-muted">Teléfono de Contacto</label>
                                <input type="text" name="telefono" 
                                       class="form-control @error('telefono') is-invalid @enderror" 
                                       value="{{ old('telefono', $config->telefono) }}"
                                       oninput="actualizarVistaPrevia('tel', this.value)">
                                @error('telefono') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="fw-bold small text-muted">Correo Electrónico</label>
                                <input type="email" name="email" 
                                       class="form-control @error('email') is-invalid @enderror" 
                                       value="{{ old('email', $config->email) }}"
                                       oninput="actualizarVistaPrevia('email', this.value)">
                                @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-12">
                                <label class="fw-bold small text-muted">Dirección Física</label>
                                <textarea name="direccion" rows="2"
                                          class="form-control @error('direccion') is-invalid @enderror" 
                                          oninput="actualizarVistaPrevia('dir', this.value)">{{ old('direccion', $config->direccion) }}</textarea>
                                @error('direccion') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-12 mt-4">
                                <h6 class="fw-bold text-primary border-bottom pb-2">🖼️ Identidad Visual (Logo)</h6>
                            </div>

                            <div class="col-md-8">
                                <label class="fw-bold small text-muted">Subir Nuevo Logo</label>
                                <input type="file" name="logo" id="inputLogo" 
                                       class="form-control @error('logo') is-invalid @enderror" 
                                       accept="image/*" onchange="previewImage(event)">
                                {{-- 🟢 TEXTO ACTUALIZADO --}}
                                <small class="text-muted">Recomendado: Imagen cuadrada o rectangular (PNG/JPG, Máx 10MB).</small>
                                @error('logo') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <div class="mt-4 text-end">
                            <button type="submit" class="btn btn-primary px-5 fw-bold rounded-3 shadow-sm">
                                <span class="fs-5">💾</span> Guardar Cambios
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            {{-- COLUMNA DERECHA: VISTA PREVIA --}}
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm rounded-4 bg-light text-center sticky-top" style="top: 80px; z-index: 1;">
                    <div class="card-header bg-white border-0 fw-bold pt-4 text-primary">Vista Previa (Ticket)</div>
                    <div class="card-body p-4">
                        <div class="border p-3 bg-white shadow-sm mx-auto position-relative" style="width: 80%; font-family: 'Courier New', monospace; min-height: 300px;">
                            
                            {{-- LOGO --}}
                            <div class="mb-2">
                                <img id="logo-preview" 
                                     src="{{ $config->logo ? asset('storage/'.$config->logo) : '' }}" 
                                     alt="Logo" 
                                     style="max-height: 60px; max-width: 100%; display: {{ $config->logo ? 'inline-block' : 'none' }};">
                                
                                <div id="logo-placeholder" style="display: {{ $config->logo ? 'none' : 'block' }};" class="fs-1 text-muted opacity-25">
                                    🏪
                                </div>
                            </div>
                            
                            <h5 class="fw-bold mb-1 text-uppercase" id="preview-nombre">
                                {{ old('nombre_empresa', $config->nombre_empresa) }}
                            </h5>
                            
                            <div class="small" id="preview-rif">{{ old('rif_nit', $config->rif_nit) }}</div>
                            <div class="small" id="preview-dir">{{ old('direccion', $config->direccion) }}</div>
                            <div class="small text-muted" id="preview-tel">Tel: {{ old('telefono', $config->telefono) }}</div>
                            <div class="small text-muted" id="preview-email">{{ old('email', $config->email) }}</div>
                            
                            <hr class="border-dashed opacity-50 my-3">
                            
                            <div class="fw-bold">FACTURA N° 001</div>
                            <div class="text-start mt-2 small">
                                <div>1 x Producto A ...... $10.00</div>
                                <div>2 x Producto B ...... $ 5.00</div>
                            </div>
                            <hr class="border-dashed opacity-50 my-2">
                            <div class="d-flex justify-content-between fw-bold fs-5">
                                <span>TOTAL:</span>
                                <span>$ 20.00</span>
                            </div>
                        </div>
                        <p class="small text-muted mt-3">Los cambios se reflejan aquí en tiempo real.</p>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
    function previewImage(event) {
        var reader = new FileReader();
        reader.onload = function(){
            var output = document.getElementById('logo-preview');
            var placeholder = document.getElementById('logo-placeholder');
            output.src = reader.result;
            output.style.display = 'inline-block';
            placeholder.style.display = 'none';
        };
        if(event.target.files && event.target.files[0]) {
            reader.readAsDataURL(event.target.files[0]);
        }
    }

    function actualizarVistaPrevia(campo, valor) {
        if(campo === 'nombre') document.getElementById('preview-nombre').innerText = valor;
        if(campo === 'rif') document.getElementById('preview-rif').innerText = valor;
        if(campo === 'tel') document.getElementById('preview-tel').innerText = 'Tel: ' + valor;
        if(campo === 'email') document.getElementById('preview-email').innerText = valor;
        if(campo === 'dir') document.getElementById('preview-dir').innerText = valor;
    }
</script>

<style>
    .fade-in { animation: fadeIn 0.4s ease-out; }
    @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
    .border-dashed { border-style: dashed !important; }
    .invalid-feedback { font-size: 0.85em; font-weight: bold; }
</style>
@endsection