<?php

namespace App\Http\Controllers;

use App\Models\Proveedor; 
use App\Models\Bitacora; // <-- Importante
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class ProveedorController extends Controller
{
    public function index(Request $request)
    {
        $busqueda = $request->input('buscar');
        $query = Proveedor::query();

        if ($busqueda) {
            $query->where('nombre', 'LIKE', "%{$busqueda}%")
                  ->orWhere('rif_nit', 'LIKE', "%{$busqueda}%")
                  ->orWhere('telefono', 'LIKE', "%{$busqueda}%");
        }

        $proveedores = $query->orderBy('id', 'desc')->paginate(10);
        return view('proveedores.proveedores', compact('proveedores'));
    }

    public function create()
    {
        return view('proveedores.crear');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'rif_nit' => 'nullable|string|max:20',
            'telefono' => 'nullable|string|max:20',
            'direccion' => 'nullable|string|max:255',
        ]);

        $p = Proveedor::create($request->all());

        // --- 🕵️ AUDITORÍA ---
        Bitacora::registrar('Nuevo Proveedor', "{$p->nombre} (RIF: {$p->rif_nit})");

        return redirect()->route('proveedores.index')
                         ->with('success', '¡Proveedor creado exitosamente!');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'rif_nit' => 'nullable|string|max:20|unique:proveedores,rif_nit,' . $id,
            'telefono' => 'nullable|string|max:20',
            'direccion' => 'nullable|string|max:255',
        ]);

        $proveedor = Proveedor::findOrFail($id);
        $proveedor->update($request->all());

        // --- 🕵️ AUDITORÍA ---
        Bitacora::registrar('Editar Proveedor', "Se editaron datos de: {$proveedor->nombre}");

        return redirect()->route('proveedores.index')
                         ->with('success', '¡Proveedor actualizado correctamente!');
    }

    public function destroy($id)
    {
        $proveedor = Proveedor::findOrFail($id);

        if ($proveedor->productos()->count() > 0) {
            return redirect()->route('proveedores.index')
                             ->with('error', 'No se puede eliminar: Este proveedor tiene productos asociados.');
        }

        $nombre = $proveedor->nombre;
        $proveedor->delete();

        // --- 🕵️ AUDITORÍA ---
        Bitacora::registrar('Eliminar Proveedor', "Se eliminó a: $nombre");

        return redirect()->route('proveedores.index')
                         ->with('success', 'Proveedor eliminado correctamente.');
    }

    public function pdf(Request $request)
    {
        $busqueda = $request->input('buscar');
        $query = Proveedor::query();

        if ($busqueda) {
            $query->where('nombre', 'LIKE', "%{$busqueda}%")
                  ->orWhere('rif_nit', 'LIKE', "%{$busqueda}%");
        }

        $proveedores = $query->get();

        // --- 🕵️ AUDITORÍA ---
        Bitacora::registrar('Generar PDF', 'Se descargó el listado de proveedores.');

        $pdf = Pdf::loadView('proveedores.pdf', compact('proveedores'));
        return $pdf->stream('listado-proveedores.pdf');
    }
}