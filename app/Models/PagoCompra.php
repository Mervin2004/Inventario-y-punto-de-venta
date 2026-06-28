<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PagoCompra extends Model
{
    use HasFactory;

    protected $table = 'pago_compras';
    
    protected $fillable = ['compra_id', 'monto', 'fecha_pago'];

    public function compra()
    {
        return $this->belongsTo(Compra::class);
    }
}