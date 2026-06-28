<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Bitacora;

class BitacoraController extends Controller
{
    public function index()
    {
        // Traemos registros ordenados por el más reciente
        // Usamos 'with' para optimizar la carga del nombre del usuario
        $bitacoras = Bitacora::with('user')
                             ->orderBy('created_at', 'desc')
                             ->paginate(20);

        return view('bitacora.index', compact('bitacoras'));
    }
}