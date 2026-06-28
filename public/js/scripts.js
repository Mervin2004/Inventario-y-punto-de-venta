// public/js/scripts.js

/**
 * Función genérica para abrir modales en modo CREAR o EDITAR
 * @param {string} tipo - 'producto', 'proveedor', 'movimiento'
 * @param {object|null} data - Objeto con los datos (null si es crear)
 * @param {string|null} urlUpdate - La ruta para actualizar (null si es crear)
 */
function abrirModal(tipo, data = null, urlUpdate = null) {
    
    // 1. Identificar elementos del DOM según el tipo
    const modalId = `modal${capitalize(tipo)}`;
    const formId = `form${capitalize(tipo)}`;
    const tituloId = `titulo${capitalize(tipo)}`;
    
    const form = document.getElementById(formId);
    const modalTitle = document.getElementById(tituloId);
    const methodField = document.getElementById(`method_${tipo}`); // Campo oculto para PUT

    // 2. Limpiar errores previos y resetear formulario
    form.reset();
    const alertas = form.querySelectorAll('.alert-danger'); // Si usas alertas dentro del modal
    alertas.forEach(el => el.remove());

    // 3. Lógica: ¿Es Crear o Editar?
    if (data) {
        // --- MODO EDITAR ---
        modalTitle.innerText = `Editar ${capitalize(tipo)}`;
        
        // Cambiar la URL del action para que apunte a Update
        form.action = urlUpdate;
        
        // Habilitar el método PUT (Laravel lo necesita para updates)
        methodField.disabled = false; 

        // Rellenar los campos (Función auxiliar abajo)
        rellenarFormulario(tipo, data);

    } else {
        // --- MODO CREAR ---
        modalTitle.innerText = `Nuevo ${capitalize(tipo)}`;
        
        // Resetear la URL al valor original (Store) guardada en un atributo data
        form.action = form.getAttribute('data-url-store');
        
        // Deshabilitar el método PUT (porque Crear es POST)
        methodField.disabled = true;
    }

    // 4. Mostrar el Modal usando Bootstrap
    const myModal = new bootstrap.Modal(document.getElementById(modalId));
    myModal.show();
}

/**
 * Rellena los inputs basándose en los nombres de los campos
 */
function rellenarFormulario(tipo, data) {
    // Recorremos las llaves del objeto data (ej: nombre, precio, stock)
    for (const key in data) {
        // Buscamos el input que tenga name="key"
        const input = document.querySelector(`#form${capitalize(tipo)} [name="${key}"]`);
        
        if (input) {
            input.value = data[key];
        }
    }
}

// Función auxiliar para poner mayúscula inicial
function capitalize(s) {
    return s.charAt(0).toUpperCase() + s.slice(1);
}