<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProveedorController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\VentaController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CompraController;
use App\Http\Controllers\ConfiguracionController; // 🟢 IMPORTANTE
use Illuminate\Support\Facades\Auth;

// ==========================================
// 1. RUTAS PÚBLICAS
// ==========================================
Auth::routes(); 

// ==========================================
// 2. RUTAS PROTEGIDAS
// ==========================================
Route::middleware(['auth'])->group(function () {
    
    // Ruta Principal
    Route::get('/', [HomeController::class, 'index'])->name('home');
    Route::get('/home', [HomeController::class, 'index']); 

    // Módulos Básicos
    Route::resource('clientes', ClienteController::class);

    // Ventas y Cobranza
    Route::get('ventas/creditos', [VentaController::class, 'indexCreditos'])->name('ventas.creditos');
    Route::post('ventas/{id}/abonar', [VentaController::class, 'registrarAbono'])->name('ventas.abonar');
    Route::post('ventas/abono-general', [VentaController::class, 'abonoGeneral'])->name('ventas.abono_general');
    Route::get('ventas/crear', [VentaController::class, 'create'])->name('ventas.create');
    Route::post('ventas', [VentaController::class, 'store'])->name('ventas.store');
    Route::get('ventas', [VentaController::class, 'index'])->name('ventas.index');
    Route::get('ventas/{id}', [VentaController::class, 'show'])->name('ventas.show');
    Route::get('ventas/{id}/ticket', [VentaController::class, 'ticket'])->name('ventas.ticket');

    // Arqueo
    Route::get('arqueos', [App\Http\Controllers\ArqueoController::class, 'index'])->name('arqueos.index');
    Route::get('arqueos/cerrar', [App\Http\Controllers\ArqueoController::class, 'create'])->name('arqueos.create');
    Route::post('arqueos', [App\Http\Controllers\ArqueoController::class, 'store'])->name('arqueos.store');

    // ------------------------------------------
    // 🛡️ MÓDULO DE ADMINISTRACIÓN (Solo Admin)
    // ------------------------------------------
    Route::middleware(['admin'])->group(function () {

        // ⚙️ CONFIGURACIÓN GENERAL (NUEVO)
        Route::get('/configuracion', [ConfiguracionController::class, 'index'])->name('configuracion.index');
        Route::put('/configuracion', [ConfiguracionController::class, 'update'])->name('configuracion.update');

        // Auditoría
        Route::get('auditoria', [App\Http\Controllers\BitacoraController::class, 'index'])->name('bitacora.index');
        
        // Reportes y Gestión
        Route::get('productos/pdf', [ProductoController::class, 'pdf'])->name('productos.pdf');
        Route::get('proveedores/pdf', [ProveedorController::class, 'pdf'])->name('proveedores.pdf');
        Route::get('reportes/balance', [\App\Http\Controllers\ReporteController::class, 'balance'])->name('reportes.balance');
        Route::get('reportes/historial', [\App\Http\Controllers\ReporteController::class, 'historial'])->name('reportes.historial');
        
        Route::resource('categorias', \App\Http\Controllers\CategoriaController::class);
        Route::resource('proveedores', ProveedorController::class);
        Route::resource('productos', ProductoController::class);
        
        Route::get('ajustes', [App\Http\Controllers\AjusteController::class, 'index'])->name('ajustes.index');
        Route::post('ajustes', [App\Http\Controllers\AjusteController::class, 'store'])->name('ajustes.store');

        // GESTIÓN DE USUARIOS
        Route::resource('usuarios', UserController::class)->except(['create', 'show', 'edit']);

        // ACCIONES DE BACKUPS
        Route::post('backups/crear', [App\Http\Controllers\BackupController::class, 'create'])->name('backups.create');
        Route::get('backups/descargar/{filename}', [App\Http\Controllers\BackupController::class, 'download'])->name('backups.download');
        Route::delete('backups/eliminar/{filename}', [App\Http\Controllers\BackupController::class, 'delete'])->name('backups.delete');

        // GESTIÓN DE COMPRAS
        Route::get('/compras', [CompraController::class, 'index'])->name('compras.index');
        Route::get('/compras/nueva', [CompraController::class, 'create'])->name('compras.create');
        Route::post('/compras/guardar', [CompraController::class, 'store'])->name('compras.store');
        Route::put('/compras/{id}/abonar', [CompraController::class, 'abonar'])->name('compras.abonar');

        // KARDEX DE PRODUCTOS
        Route::get('productos/{id}/kardex', [App\Http\Controllers\KardexController::class, 'show'])->name('kardex.show');
    });

});