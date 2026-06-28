<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Venta extends Model
{
    use HasFactory;

    protected $fillable = [
        'cliente_id', 
        'codigo_factura', 
        'fecha', 
        'total', 
        'estado',
        'metodo_pago',
        'referencia'
    ];

    protected $casts = [
        'fecha' => 'datetime',
    ];

    // --- RELACIONES ---

    public function cliente()
    {
        return $this->belongsTo(Cliente::class);
    }

    public function detalles()
    {
        return $this->hasMany(DetalleVenta::class);
    }

    // NUEVA: Relación con los pagos/abonos
    public function pagos()
    {
        return $this->hasMany(Pago::class);
    }

    // --- CÁLCULOS AUTOMÁTICOS (Accessors) ---

    // Calcula la suma de todos los abonos registrados
    public function getTotalPagadoAttribute()
    {
        return $this->pagos->sum('monto');
    }

    // Calcula cuánto falta por pagar
    public function getDeudaRestanteAttribute()
    {
        // Si el estado ya es 'pagada' forzamos 0, sino calculamos
        if ($this->estado === 'pagada') {
            return 0;
        }
        return max(0, $this->total - $this->total_pagado);
    }
}