<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use App\Models\Proveedor;
use App\Models\Categoria;
use App\Models\Bitacora;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class ProductoController extends Controller
{
    public function index(Request $request)
    {
        $busqueda = $request->input('buscar');
        $query = Producto::with(['proveedor', 'categoria']);

        if ($busqueda) {
            $query->where(function($q) use ($busqueda) {
                $q->where('nombre', 'LIKE', "%{$busqueda}%")
                  ->orWhere('codigo_barras', 'LIKE', "%{$busqueda}%")
                  ->orWhere('descripcion', 'LIKE', "%{$busqueda}%");
            });
        }

        $productos = $query->orderBy('id', 'desc')->paginate(10); 
        $proveedores = Proveedor::all(); 
        $categorias = Categoria::all(); 
        
        return view('productos.productos', compact('productos', 'proveedores', 'categorias'));
    }

    public function store(Request $request)
    {
        // 🟢 LIMPIEZA DE DATOS
        if ($request->has('stock')) $request->merge(['stock' => (float) str_replace(',', '.', $request->stock)]);
        if ($request->has('stock_minimo')) $request->merge(['stock_minimo' => (float) str_replace(',', '.', $request->stock_minimo)]);
        if ($request->has('precio_compra')) $request->merge(['precio_compra' => (float) str_replace(',', '.', $request->precio_compra)]);
        if ($request->has('precio_venta')) $request->merge(['precio_venta' => (float) str_replace(',', '.', $request->precio_venta)]);

        // 1. Validaciones (AJAX)
        $validator = Validator::make($request->all(), [
            'nombre' => 'required|string|max:255',
            'codigo_barras' => 'nullable|string|max:50|unique:productos,codigo_barras',
            'categoria_id' => 'nullable|exists:categorias,id',
            'proveedor_id' => 'required|exists:proveedores,id',
            'precio_compra' => 'required|numeric|min:0',
            'precio_venta' => 'required|numeric|min:0',
            'stock' => 'required|numeric', 
            'stock_minimo' => 'required|numeric|min:0',
            'tipo_unidad' => 'required|in:UNIDAD,KG',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        // 2. Crear Producto
        $producto = Producto::create($request->all());

        // 3. Kardex Inicial
        if ($producto->stock > 0) {
            DB::table('ajustes')->insert([
                'producto_id' => $producto->id,
                'user_id'     => auth()->id() ?? 1,
                'cantidad'    => $producto->stock,
                'tipo'        => 'ENTRADA',
                'motivo'      => 'Inventario Inicial',
                'created_at'  => now(),
                'updated_at'  => now()
            ]);
        }

        Bitacora::registrar('Crear Producto', "Nuevo: {$producto->nombre} | Stock: {$producto->stock}");

        return response()->json([
            'success' => true,
            'message' => '¡Producto creado exitosamente!',
            'producto' => $producto
        ]);
    }

    public function update(Request $request, $id)
    {
        // 🟢 LIMPIEZA DE DATOS (Igual que en store)
        if ($request->has('precio_compra')) $request->merge(['precio_compra' => (float) str_replace(',', '.', $request->precio_compra)]);
        if ($request->has('precio_venta')) $request->merge(['precio_venta' => (float) str_replace(',', '.', $request->precio_venta)]);
        if ($request->has('stock_minimo')) $request->merge(['stock_minimo' => (float) str_replace(',', '.', $request->stock_minimo)]);

        // 1. Validaciones (AJAX)
        $validator = Validator::make($request->all(), [
            'nombre' => 'required|string|max:255',
            'codigo_barras' => 'nullable|string|max:50|unique:productos,codigo_barras,'.$id,
            'categoria_id' => 'nullable|exists:categorias,id',
            'proveedor_id' => 'required|exists:proveedores,id',
            'precio_compra' => 'required|numeric|min:0',
            'precio_venta' => 'required|numeric|min:0',
            'stock_minimo' => 'required|numeric|min:0',
            'tipo_unidad' => 'required|in:UNIDAD,KG',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $producto = Producto::findOrFail($id);
        
        // El stock no se actualiza por aquí (está disabled en el form), pero Laravel lo ignora si no viene.
        // Usamos except(['stock']) por seguridad para no sobreescribir el inventario accidentalmente.
        $producto->update($request->except(['stock']));
        
        Bitacora::registrar('Editar Producto', "Se actualizó el producto: {$producto->nombre}");

        // 🟢 RETORNO JSON PARA ANIMACIÓN
        return response()->json([
            'success' => true,
            'message' => '¡Producto actualizado correctamente!'
        ]);
    }

    public function destroy($id)
    {
        $producto = Producto::findOrFail($id);
        
        if ($producto->ajustes()->count() > 0) {
            return redirect()->route('productos.index')->with('error', 'No se puede eliminar: El producto tiene historial en el Kardex.');
        }

        $producto->delete();
        
        return redirect()->route('productos.index')->with('success', 'Producto eliminado.');
    }

    public function pdf(Request $request)
    {
        $busqueda = $request->input('buscar');
        $query = Producto::with(['proveedor', 'categoria']);

        if ($busqueda) {
            $query->where('nombre', 'LIKE', "%{$busqueda}%")
                  ->orWhere('codigo_barras', 'LIKE', "%{$busqueda}%");
        }

        $productos = $query->get(); 
        $pdf = Pdf::loadView('productos.pdf', compact('productos'));
        
        return $pdf->stream('listado-productos.pdf');
    }
}