<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Producto extends Model
{
    use HasFactory;

    protected $fillable = [
        'nombre',
        'codigo_barras',
        'descripcion',
        'precio_compra',
        'precio_venta',
        'stock',
        'stock_minimo',
        'categoria_id',
        'proveedor_id',
        'tipo_unidad'
    ];

    // Conecta el producto con la tabla 'categorias'
    public function categoria()
    {
        return $this->belongsTo(Categoria::class);
    }

    // Relación con Proveedor
    public function proveedor()
    {
        return $this->belongsTo(Proveedor::class);
    }
    
    // Relación con Ajustes de Inventario
    public function ajustes()
    {
        return $this->hasMany(Ajuste::class);
    }
}