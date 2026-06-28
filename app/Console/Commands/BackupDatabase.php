<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;
use App\Models\Bitacora; 
use Carbon\Carbon;

class BackupDatabase extends Command
{
    protected $signature = 'backup:run';
    protected $description = 'Genera un respaldo completo de la base de datos PostgreSQL';

    public function handle()
    {
        $this->info('⏳ Iniciando respaldo...');

        // =================================================================
        // 1. RUTA BLINDADA (ESPECÍFICA PARA TU WINDOWS EN ESPAÑOL)
        // Usamos "Archivos de programa" porque tu CMD confirmó que esa es la que funciona.
        // =================================================================
        $rutaPgDump = "C:\\Archivos de programa\\PostgreSQL\\18\\bin\\pg_dump.exe"; 

        if (!file_exists($rutaPgDump)) {
            $msg = "❌ Error: No se encuentra pg_dump.exe en: $rutaPgDump";
            $this->error($msg);
            Bitacora::registrar('Error Backup', $msg);
            return 1;
        }

        // 2. CONFIGURACIÓN
        $database = config('database.connections.pgsql.database');
        $username = config('database.connections.pgsql.username');
        $password = config('database.connections.pgsql.password');
        $host     = config('database.connections.pgsql.host');
        $port     = config('database.connections.pgsql.port');

        $filename = "backup-" . Carbon::now()->format('Y-m-d_H-i-s') . ".sql";
        
        // 3. CREACIÓN DE CARPETA (Aseguramos que exista físicamente)
        $pathDir = storage_path("app/backups");
        if (!file_exists($pathDir)) {
            mkdir($pathDir, 0777, true); // Crear carpeta si no existe
        }

        // 4. RUTA DE SALIDA CORREGIDA
        $path = "{$pathDir}\\{$filename}";
        
        // Forzamos barras invertidas para Windows
        $path = str_replace('/', '\\', $path); 

        // 5. EJECUCIÓN CON PUTENV (Más seguro para contraseñas)
        putenv("PGPASSWORD={$password}");

        // Comando exacto usando la ruta que validamos
        $command = "\"{$rutaPgDump}\" -U {$username} -h {$host} -p {$port} {$database} > \"{$path}\" 2>&1";

        $returnVar = null;
        $output = [];
        
        // Ejecutamos
        exec($command, $output, $returnVar);

        // Limpiamos contraseña
        putenv("PGPASSWORD");

        // 6. VALIDACIÓN FINAL
        if ($returnVar === 0) {
            
            if (file_exists($path) && filesize($path) > 0) {
                $this->info('✅ ¡Respaldo creado exitosamente!');
                $autor = auth()->check() ? 'Usuario Manual' : 'Sistema Automático';
                Bitacora::registrar('Backup Creado', "Respaldo generado por: $autor | Archivo: $filename");
                return 0;
            } else {
                $this->error('❌ El archivo se creó pero está vacío.');
                Bitacora::registrar('Error Backup', 'El archivo SQL tiene 0 bytes.');
                return 1;
            }

        } else {
            $errorMsg = implode(" | ", $output); 
            if (empty($errorMsg)) {
                // Si falla silenciosamente, mostramos qué intentó ejecutar
                $cmdOculto = str_replace($password, '****', $command);
                $errorMsg = "Salida vacía (Código $returnVar). Comando intentado: $cmdOculto";
            }

            $this->error("❌ Error: $errorMsg");
            Bitacora::registrar('Error Backup', "Fallo Técnico: $errorMsg");
            return 1;
        }
    }
}