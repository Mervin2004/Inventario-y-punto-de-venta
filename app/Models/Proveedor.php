<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Proveedor extends Model
{
    use HasFactory;

    protected $table = 'proveedores';

    protected $fillable = [
        'nombre',
        'rif_nit',   // Coincide con tu migración
        'telefono',
        'direccion',
    ];

    // Relación: Un proveedor nos surte muchos productos
    public function productos()
    {
        return $this->hasMany(Producto::class);
    }
}