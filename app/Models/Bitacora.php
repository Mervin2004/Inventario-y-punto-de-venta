<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Request;

class Bitacora extends Model
{
    use HasFactory;

    protected $table = 'bitacoras';

    protected $fillable = [
        'user_id', 
        'accion', 
        'detalles', 
        'ip_address', 
        'navegador'
    ];

    // Relación con tu tabla 'users'
    public function user()
    {
        // withTrashed() permite ver usuarios eliminados (Soft Delete)
        return $this->belongsTo(User::class)->withTrashed(); 
    }

    /**
     * Helper para registrar eventos fácilmente desde cualquier lugar.
     * Uso: Bitacora::registrar('Acción', 'Detalles opcionales');
     */
    public static function registrar($accion, $detalles = null)
    {
        // Si nos pasan un array u objeto (ej: datos viejos vs nuevos), lo convertimos a texto
        if (is_array($detalles) || is_object($detalles)) {
            $detalles = json_encode($detalles, JSON_UNESCAPED_UNICODE);
        }

        self::create([
            'user_id'    => Auth::id(), // ID del usuario actual o NULL si es tarea del sistema
            'accion'     => $accion,
            'detalles'   => $detalles,
            'ip_address' => Request::ip(),
            'navegador'  => Request::header('User-Agent'), // Guarda navegador/SO
        ]);
    }
}