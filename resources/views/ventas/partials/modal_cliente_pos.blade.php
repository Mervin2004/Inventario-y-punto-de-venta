<div class="modal fade" id="modalNuevoClientePOS" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header border-0 bg-primary text-white rounded-top-4">
                <h5 class="modal-title fw-bold">👤 Registrar Cliente Rápido</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            
            <form id="formNuevoClienteAjax">
                <div class="modal-body p-4 bg-light">
                    
                    <div class="alert alert-info border-0 shadow-sm mb-3 py-2 small">
                        <i class="me-1">ℹ️</i> Los datos se guardarán y el cliente se seleccionará automáticamente.
                    </div>

                    <div class="card border-0 shadow-sm p-3 rounded-3 bg-white">
                        {{-- Cédula --}}
                        <div class="mb-3">
                            <label class="form-label fw-bold small text-muted text-uppercase">Cédula / RIF *</label>
                            <input type="text" id="new_cedula" class="form-control bg-light-subtle border-0 shadow-sm" required placeholder="Ej: V-12345678">
                        </div>

                        {{-- Nombres y Apellidos --}}
                        <div class="row g-3 mb-3">
                            <div class="col-6">
                                <label class="form-label fw-bold small text-muted text-uppercase">Nombres *</label>
                                <input type="text" id="new_nombres" class="form-control bg-light-subtle border-0 shadow-sm" required placeholder="Ej: Juan">
                            </div>
                            <div class="col-6">
                                <label class="form-label fw-bold small text-muted text-uppercase">Apellidos *</label>
                                <input type="text" id="new_apellidos" class="form-control bg-light-subtle border-0 shadow-sm" required placeholder="Ej: Pérez">
                            </div>
                        </div>

                        {{-- Teléfono (Opcional) --}}
                        <div class="mb-0">
                            <label class="form-label fw-bold small text-muted text-uppercase">Teléfono</label>
                            <input type="text" id="new_telefono" class="form-control bg-light-subtle border-0 shadow-sm" placeholder="Ej: 0412-1234567">
                        </div>
                    </div>

                    {{-- Mensaje de Error (Oculto por defecto) --}}
                    <div id="errorMsg" class="alert alert-danger mt-3 d-none small shadow-sm border-0"></div>
                </div>

                <div class="modal-footer border-0 bg-light rounded-bottom-4">
                    <button type="button" class="btn btn-link text-secondary text-decoration-none fw-bold" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary px-4 rounded-3 shadow-sm fw-bold">
                        💾 Guardar y Usar
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>