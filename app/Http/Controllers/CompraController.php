<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Compra;
use App\Models\DetalleCompra;
use App\Models\Producto;
use App\Models\PagoCompra;
use App\Models\Bitacora;
use App\Models\Categoria; // 🟢 Importante: Para el select del Modal Rápido

class CompraController extends Controller
{
    // HISTORIAL
    public function index()
    {
        $compras = Compra::with(['proveedor', 'detalles.producto', 'pagos'])
                         ->orderBy('fecha_compra', 'desc')
                         ->paginate(10);

        // Deuda Total Global
        $totalDeuda = Compra::sum('total_compra') - Compra::sum('monto_pagado');

        return view('compras.index', compact('compras', 'totalDeuda'));
    }

    public function create()
    {
        $proveedores = \App\Models\Proveedor::all();
        $productos = \App\Models\Producto::all(); 
        $categorias = \App\Models\Categoria::all(); // 🟢 Cargamos categorías para el modal
        
        return view('compras.create', compact('proveedores', 'productos', 'categorias'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'proveedor_id'   => 'required|exists:proveedores,id',
            'numero_factura' => 'nullable|string|max:255',
            'fecha_compra'   => 'required|date',
            'productos'      => 'required|array|min:1',
            'productos.*.producto_id' => 'required|exists:productos,id',
            // 🟢 CAMBIO PRINCIPAL: 'numeric' permite decimales (Ej: 1.5 Kg)
            'productos.*.cantidad'    => 'required|numeric|min:0.001',
            'productos.*.costo'       => 'required|numeric|min:0',
            'monto_pagado'   => 'nullable|numeric|min:0'
        ]);

        try {
            DB::transaction(function () use ($request) {
                
                // Calcular Total
                $totalCalculado = 0;
                foreach ($request->productos as $item) {
                    $totalCalculado += ($item['cantidad'] * $item['costo']);
                }

                // Determinar pago inicial
                $montoPagado = $request->input('monto_pagado');
                if (is_null($montoPagado)) $montoPagado = $totalCalculado;
                if($montoPagado > $totalCalculado) $montoPagado = $totalCalculado; 

                // 1. Crear Compra
                $compra = Compra::create([
                    'proveedor_id'   => $request->proveedor_id,
                    'numero_factura' => $request->numero_factura,
                    'fecha_compra'   => $request->fecha_compra,
                    'total_compra'   => $totalCalculado,
                    'monto_pagado'   => $montoPagado,
                    'notas'          => $request->notas ?? null,
                ]);

                // 2. Registrar pago en historial
                if ($montoPagado > 0) {
                    PagoCompra::create([
                        'compra_id'  => $compra->id,
                        'monto'      => $montoPagado,
                        'fecha_pago' => $request->fecha_compra,
                    ]);
                }

                // 3. Procesar Productos
                foreach ($request->productos as $item) {
                    $producto = Producto::findOrFail($item['producto_id']);
                    $cantidadComprada = $item['cantidad'];
                    $costoNuevo       = $item['costo'];

                    // Cálculos de Costo Promedio
                    $valorInventarioActual = $producto->stock * $producto->precio_compra;
                    $valorLoQueEntra = $cantidadComprada * $costoNuevo;
                    $nuevoStockTotal = $producto->stock + $cantidadComprada;

                    if ($nuevoStockTotal > 0) {
                        $nuevoCostoPromedio = ($valorInventarioActual + $valorLoQueEntra) / $nuevoStockTotal;
                    } else {
                        $nuevoCostoPromedio = $costoNuevo;
                    }

                    DetalleCompra::create([
                        'compra_id'      => $compra->id,
                        'producto_id'    => $producto->id,
                        'cantidad'       => $cantidadComprada,
                        'costo_unitario' => $costoNuevo,
                    ]);

                    $producto->update([
                        'stock'         => $nuevoStockTotal,
                        'precio_compra' => $nuevoCostoPromedio
                    ]);
                }

                // --- 🕵️ AUDITORÍA ---
                $nombreProveedor = \App\Models\Proveedor::find($request->proveedor_id)->nombre;
                
                Bitacora::registrar('Registrar Compra', 
                    "Compra #{$compra->id} | Prov: {$nombreProveedor} | Total: \${$totalCalculado} | Abonado: \${$montoPagado}"
                );
            });

            return redirect()->route('compras.index')
                             ->with('success', 'Compra registrada correctamente.');

        } catch (\Exception $e) {
            return redirect()->back()
                             ->with('error', 'Error al registrar: ' . $e->getMessage())
                             ->withInput();
        }
    }

    // REGISTRAR ABONO
    public function abonar(Request $request, $id)
    {
        $compra = Compra::findOrFail($id);

        $request->validate([
            'monto_abono' => 'required|numeric|min:0.01|lte:' . $compra->deuda
        ], [
            'monto_abono.lte' => 'El abono no puede ser mayor a la deuda pendiente.'
        ]);

        DB::transaction(function () use ($request, $compra) {
            $compra->monto_pagado += $request->monto_abono;
            $compra->save();

            PagoCompra::create([
                'compra_id'  => $compra->id,
                'monto'      => $request->monto_abono,
                'fecha_pago' => now(),
            ]);

            // --- 🕵️ AUDITORÍA ---
            $deudaRestante = $compra->total_compra - $compra->monto_pagado;
            Bitacora::registrar('Abono a Compra', 
                "Abono de \${$request->monto_abono} a Compra #{$compra->id}. Deuda restante: \${$deudaRestante}"
            );
        });

        return redirect()->back()->with('success', '¡Abono registrado correctamente!');
    }
}