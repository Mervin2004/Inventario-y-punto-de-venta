<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use App\Models\Bitacora;

class BackupController extends Controller
{
    // Generar un nuevo respaldo
    public function create()
    {
        try {
            // Llamamos al comando. Artisan::call devuelve el código de salida.
            // 0 = Éxito, cualquier otro número = Error
            $exitCode = Artisan::call('backup:run');
            
            // Opcional: Obtener la salida de texto para ver errores
            $output = Artisan::output();

            if ($exitCode === 0) {
                return redirect()->back()->with('success', '✅ Copia de seguridad generada correctamente.');
            } else {
                return redirect()->back()->with('error', '❌ Falló el respaldo. Revisa la bitácora para más detalles.');
            }
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Error crítico: ' . $e->getMessage());
        }
    }

    // Descargar un archivo
    public function download($filename)
    {
        // Buscamos el archivo FÍSICAMENTE en el disco
        $path = storage_path("app/backups/{$filename}");
        
        if (file_exists($path)) {
            Bitacora::registrar('Descargar Backup', "Se descargó el archivo: $filename");
            // Usamos la descarga nativa de Laravel para rutas absolutas
            return response()->download($path);
        }

        return redirect()->back()->with('error', 'El archivo físico no existe en el servidor.');
    }

    // Eliminar un archivo
    public function delete($filename)
    {
        // Buscamos el archivo FÍSICAMENTE
        $path = storage_path("app/backups/{$filename}");
        
        if (file_exists($path)) {
            // unlink es la función nativa de PHP para borrar archivos
            unlink($path);
            
            Bitacora::registrar('Eliminar Backup', "Se eliminó el archivo: $filename");
            return redirect()->back()->with('success', 'Archivo eliminado del disco correctamente.');
        }

        return redirect()->back()->with('error', 'El archivo no existe, tal vez ya fue borrado.');
    }
}