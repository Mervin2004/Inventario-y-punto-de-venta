<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use App\Models\Bitacora; // <-- Importante
use Illuminate\Http\Request;

class ClienteController extends Controller
{
    public function index(Request $request)
    {
        $busqueda = $request->input('buscar');
        $query = Cliente::query();

        if ($busqueda) {
            $query->where('cedula', 'LIKE', "%{$busqueda}%")
                  ->orWhere('nombres', 'LIKE', "%{$busqueda}%")
                  ->orWhere('apellidos', 'LIKE', "%{$busqueda}%");
        }

        $clientes = $query->orderBy('id', 'desc')->paginate(10);
        return view('clientes.clientes', compact('clientes'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombres' => 'required|string|max:255',
            'apellidos' => 'required|string|max:255',
            'cedula' => 'required|string|unique:clientes,cedula',
            'telefono' => 'nullable|string',
        ]);

        $cliente = Cliente::create($validated);

        // --- 🕵️ AUDITORÍA ---
        Bitacora::registrar('Nuevo Cliente', "{$cliente->nombres} {$cliente->apellidos} (CI: {$cliente->cedula})");

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Cliente registrado correctamente',
                'cliente' => $cliente 
            ]);
        }

        return redirect()->route('clientes.index')->with('success', 'Cliente registrado correctamente.');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nombres' => 'required|string|max:255',
            'apellidos' => 'required|string|max:255',
            'cedula' => 'required|string|unique:clientes,cedula,'.$id,
            'telefono' => 'nullable|string',
        ]);

        $cliente = Cliente::findOrFail($id);
        $cliente->update($request->all());

        // --- 🕵️ AUDITORÍA ---
        Bitacora::registrar('Editar Cliente', "Se actualizaron datos de: {$cliente->nombres} {$cliente->apellidos}");

        return redirect()->route('clientes.index')->with('success', 'Cliente actualizado.');
    }

    public function destroy($id)
    {
        $cliente = Cliente::findOrFail($id);
        
        if($cliente->ventas()->count() > 0) {
            return back()->with('error', 'No se puede eliminar: El cliente tiene historial de compras.');
        }

        $nombre = "{$cliente->nombres} {$cliente->apellidos}";
        $cliente->delete();

        // --- 🕵️ AUDITORÍA ---
        Bitacora::registrar('Eliminar Cliente', "Se eliminó al cliente: $nombre");

        return redirect()->route('clientes.index')->with('success', 'Cliente eliminado.');
    }
}