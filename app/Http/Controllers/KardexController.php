<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Producto;

class KardexController extends Controller
{
    public function show($id)
    {
        $producto = Producto::findOrFail($id);

        // ==========================================
        // 1. OBTENER COMPRAS (ENTRADAS)
        // ==========================================
        $compras = DB::table('detalle_compras')
            ->join('compras', 'detalle_compras.compra_id', '=', 'compras.id')
            ->where('detalle_compras.producto_id', $id)
            ->select(
                'compras.fecha_compra as fecha', // Campo real: fecha_compra
                DB::raw("'Compra' as tipo_movimiento"),
                'compras.numero_factura as referencia',
                'detalle_compras.cantidad as cantidad',
                'compras.created_at as fecha_creacion',
                DB::raw("'entrada' as direccion") // Para calcular saldo
            );

        // ==========================================
        // 2. OBTENER VENTAS (SALIDAS)
        // ==========================================
        $ventas = DB::table('detalle_ventas')
            ->join('ventas', 'detalle_ventas.venta_id', '=', 'ventas.id')
            ->where('detalle_ventas.producto_id', $id)
            // Filtramos ventas que no estén anuladas si manejas estados
            // ->where('ventas.estado', '!=', 'anulada') 
            ->select(
                'ventas.fecha as fecha', // Campo real: fecha
                DB::raw("'Venta' as tipo_movimiento"),
                // Si hay código de factura úsalo, si no el ID
                DB::raw("COALESCE(ventas.codigo_factura, CONCAT('Venta #', ventas.id)) as referencia"),
                'detalle_ventas.cantidad as cantidad',
                'ventas.created_at as fecha_creacion',
                DB::raw("'salida' as direccion")
            );

        // ==========================================
        // 3. OBTENER AJUSTES (AMBOS)
        // ==========================================
        $ajustes = DB::table('ajustes')
            ->where('producto_id', $id)
            ->select(
                DB::raw("DATE(created_at) as fecha"), // Usamos created_at porque no tienes campo 'fecha' manual
                DB::raw("'Ajuste' as tipo_movimiento"),
                'motivo as referencia',
                'cantidad',
                'created_at as fecha_creacion',
                // Tu BD usa 'ENTRADA' y 'SALIDA' en mayúsculas
                DB::raw("CASE WHEN tipo = 'ENTRADA' THEN 'entrada' ELSE 'salida' END as direccion")
            );

        // ==========================================
        // 4. UNIR, ORDENAR Y CALCULAR
        // ==========================================
        // Unimos las 3 consultas
        $movimientos = $compras
            ->union($ventas)
            ->union($ajustes)
            ->orderBy('fecha', 'asc')           // Cronológico por fecha documento
            ->orderBy('fecha_creacion', 'asc')  // Cronológico por hora de sistema
            ->get();

        // Cálculo de Saldos
        $historial = [];
        $saldo = 0;

        foreach ($movimientos as $mov) {
            if ($mov->direccion == 'entrada') {
                $saldo += $mov->cantidad;
            } else {
                $saldo -= $mov->cantidad;
            }

            $historial[] = [
                'fecha'      => $mov->fecha,
                'tipo'       => $mov->tipo_movimiento,
                'referencia' => $mov->referencia,
                'entrada'    => ($mov->direccion == 'entrada') ? $mov->cantidad : 0,
                'salida'     => ($mov->direccion == 'salida') ? $mov->cantidad : 0,
                'saldo'      => $saldo
            ];
        }

        return view('productos.kardex', compact('producto', 'historial'));
    }
}