<?php

namespace App\Http\Controllers;

use App\Models\Ajuste;
use App\Models\Producto;
use App\Models\Bitacora; // <-- Importante
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class AjusteController extends Controller
{
    public function index()
    {
        $productos = Producto::orderBy('nombre')->get(); 
        
        $ajustes = Ajuste::with(['producto', 'usuario'])
                         ->orderBy('id', 'desc')
                         ->paginate(20);

        return view('ajustes.index', compact('productos', 'ajustes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'producto_id' => 'required|exists:productos,id',
            'tipo' => 'required|in:ENTRADA,SALIDA',
            'cantidad' => 'required|integer|min:1',
            'motivo' => 'required|string|max:255',
        ]);

        try {
            DB::transaction(function () use ($request) {
                
                $producto = Producto::findOrFail($request->producto_id);

                if ($request->tipo === 'SALIDA' && $producto->stock < $request->cantidad) {
                    throw new \Exception("Error: No puedes sacar {$request->cantidad} unidades. Solo hay {$producto->stock} en stock.");
                }

                Ajuste::create([
                    'producto_id' => $request->producto_id,
                    'user_id' => Auth::id(),
                    'tipo' => $request->tipo,
                    'cantidad' => $request->cantidad,
                    'motivo' => $request->motivo
                ]);

                if ($request->tipo === 'ENTRADA') {
                    $producto->increment('stock', $request->cantidad);
                } else {
                    $producto->decrement('stock', $request->cantidad);
                }

                // --- 🕵️ AUDITORÍA ---
                Bitacora::registrar('Ajuste Inventario', 
                    "Producto: {$producto->nombre} | Tipo: {$request->tipo} | Cantidad: {$request->cantidad} | Motivo: {$request->motivo}"
                );
            });

            return redirect()->route('ajustes.index')->with('success', 'Ajuste de inventario aplicado correctamente.');

        } catch (\Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }
}