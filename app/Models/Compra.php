<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Compra extends Model
{
    use HasFactory;

    protected $table = 'compras';

    protected $fillable = [
        'proveedor_id',
        'numero_factura',
        'fecha_compra',
        'total_compra',
        'monto_pagado',
        'notas'
    ];

    public function proveedor() {
        return $this->belongsTo(Proveedor::class);
    }

    public function detalles() {
        return $this->hasMany(DetalleCompra::class);
    }

    // 🟢 NUEVA RELACIÓN: Historial de Pagos (Ordenados del más reciente al más antiguo)
    public function pagos() {
        return $this->hasMany(PagoCompra::class)->orderBy('fecha_pago', 'desc');
    }

    // --- Atributos Virtuales ---
    public function getDeudaAttribute() {
        return $this->total_compra - $this->monto_pagado;
    }

    public function getEstadoPagoAttribute() {
        if ($this->deuda < 0.01) {
            return ['texto' => 'PAGADO', 'color' => 'success'];
        } elseif ($this->monto_pagado == 0) {
            return ['texto' => 'CRÉDITO', 'color' => 'danger'];
        } else {
            return ['texto' => 'PARCIAL', 'color' => 'warning'];
        }
    }
}