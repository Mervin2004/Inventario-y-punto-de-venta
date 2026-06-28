<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Categoria extends Model
{
    use HasFactory;

    // Campos que permitimos llenar masivamente
    protected $fillable = ['nombre', 'descripcion'];

    // Relación: Una Categoría tiene muchos Productos
    public function productos()
    {
        return $this->hasMany(Producto::class);
    }
}