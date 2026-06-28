<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Bitacora; // <-- Importante
use Illuminate\Http\Request;

class CategoriaController extends Controller
{
    public function index()
    {
        $categorias = Categoria::withCount('productos')->orderBy('id', 'desc')->get();
        return view('categorias.index', compact('categorias'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:50|unique:categorias,nombre',
            'descripcion' => 'nullable|string|max:255'
        ]);

        $c = Categoria::create($request->all());

        // --- 🕵️ AUDITORÍA ---
        Bitacora::registrar('Nueva Categoría', "Nombre: {$c->nombre}");

        return redirect()->back()->with('success', '¡Categoría creada correctamente!');
    }

    public function destroy($id)
    {
        $categoria = Categoria::findOrFail($id);

        if ($categoria->productos()->count() > 0) {
            return redirect()->back()->with('error', 'No puedes eliminar esta categoría porque tiene productos asociados.');
        }

        $nombre = $categoria->nombre;
        $categoria->delete();

        // --- 🕵️ AUDITORÍA ---
        Bitacora::registrar('Eliminar Categoría', "Se eliminó: $nombre");

        return redirect()->back()->with('success', 'Categoría eliminada.');
    }
}