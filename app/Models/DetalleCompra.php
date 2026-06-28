<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DetalleCompra extends Model
{
    use HasFactory;

    protected $table = 'detalle_compras';

    protected $fillable = [
        'compra_id',
        'producto_id',
        'cantidad',
        'costo_unitario',
    ];

    // Relación inversa: Un detalle pertenece a una Compra
    public function compra()
    {
        return $this->belongsTo(Compra::class);
    }

    // Relación: Un detalle se refiere a un Producto
    public function producto()
    {
        return $this->belongsTo(Producto::class);
    }
}