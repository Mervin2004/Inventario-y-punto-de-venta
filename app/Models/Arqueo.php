<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Arqueo extends Model
{
    use HasFactory;

    protected $fillable = [
    'user_id', 
    'fecha_cierre', 
    'total_sistema', 
    'efectivo_sistema', // Esto es SOLO ventas
    'digital_sistema',
    'base_inicial',     // <--- NUEVO
    'gastos_efectivo',  // <--- NUEVO
    'efectivo_real',
    'diferencia',
    'observaciones',
    'descripcion_gastos' // <--- NUEVO
];

    protected $casts = [
        'fecha_cierre' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class); // Asegúrate de tener modelo User, sino usa 'id' directo
    }
}