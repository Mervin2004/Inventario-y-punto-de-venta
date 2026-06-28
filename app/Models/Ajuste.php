<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ajuste extends Model
{
    use HasFactory;

    protected $fillable = [
        'producto_id',
        'user_id',
        'cantidad',
        'tipo',
        'motivo'
    ];

    // Relación: Un ajuste pertenece a un Producto
    public function producto()
    {
        return $this->belongsTo(Producto::class);
    }

    // Relación: Un ajuste lo hizo un Usuario
    public function usuario()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}