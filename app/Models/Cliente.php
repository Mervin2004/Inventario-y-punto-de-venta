<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cliente extends Model
{
    use HasFactory;

    protected $fillable = ['nombres', 'apellidos', 'cedula', 'telefono'];

    // Un cliente puede tener muchas compras (ventas)
    public function ventas()
    {
        return $this->hasMany(Venta::class);
    }
}