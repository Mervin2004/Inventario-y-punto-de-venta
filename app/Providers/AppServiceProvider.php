<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator; 

// --- IMPORTACIONES PARA AUDITORÍA Y CONFIGURACIÓN ---
use Illuminate\Support\Facades\Event;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;
use App\Models\Bitacora;
use App\Models\Configuracion;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Schema;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // 1. Configuración de Paginación
        Paginator::useBootstrapFive(); 

        // 2. COMPARTIR CONFIGURACIÓN GLOBALMENTE (NUEVO)
        if (Schema::hasTable('configuracion')) {
            $configuracion = Configuracion::first();
            
            // Fallback en memoria si la tabla está vacía
            if (!$configuracion) {
                $configuracion = new Configuracion([
                    'nombre_empresa' => 'Sistema Inventario',
                    'moneda' => '$'
                ]);
            }
            
            View::share('configuracion', $configuracion);
        }

        // 3. DETECTOR DE EVENTOS (AUDITORÍA)
        Event::listen(Login::class, function ($event) {
            if ($event->user) {
                Bitacora::registrar('Inicio de Sesión', "El usuario {$event->user->email} ingresó al sistema.");
            }
        });

        Event::listen(Logout::class, function ($event) {
            if ($event->user) {
                Bitacora::registrar('Cierre de Sesión', "El usuario {$event->user->email} salió del sistema.");
            }
        });
    }
}