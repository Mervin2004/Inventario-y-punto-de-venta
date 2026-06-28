<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DetalleVenta extends Model
{
    use HasFactory;

    protected $table = 'detalle_ventas'; // Aseguramos el nombre correcto

    protected $fillable = [
        'venta_id', 
        'producto_id', 
        'cantidad', 
        'precio_unitario', 
        'subtotal'
    ];

    // ✅ ESTA ES LA FUNCIÓN NUEVA QUE SOLUCIONA EL ERROR
    // Permite que el Dashboard filtre por fecha de venta
    public function venta()
    {
        return $this->belongsTo(Venta::class, 'venta_id');
    }

    public function producto()
    {
        return $this->belongsTo(Producto::class);
    }
}