<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Venta;
use App\Models\DetalleVenta;
use App\Models\Producto;
use App\Models\Cliente;
use App\Models\Pago; 
use App\Models\Bitacora; 
use App\Models\Configuracion; 
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class VentaController extends Controller
{
    // ==========================================
    // PANTALLA DE CUENTAS POR COBRAR
    // ==========================================
    public function indexCreditos(Request $request)
    {
        $query = Venta::with(['cliente', 'pagos'])->where('estado', 'pendiente');
        $clientes = Cliente::orderBy('nombres')->get();
        
        $clienteSeleccionado = null;
        $totalDeudaCliente = 0;

        if ($request->filled('cliente_id')) {
            $query->where('cliente_id', $request->cliente_id);
            $clienteSeleccionado = Cliente::find($request->cliente_id);
            
            if ($clienteSeleccionado) {
                $ventasDelCliente = Venta::with('pagos')
                                         ->where('cliente_id', $request->cliente_id)
                                         ->where('estado', 'pendiente')
                                         ->get();
                
                foreach($ventasDelCliente as $v) {
                    $pagado = $v->pagos->sum('monto');
                    $saldo = round($v->total - $pagado, 2);
                    if ($saldo > 0) {
                        $totalDeudaCliente += $saldo;
                    }
                }
            }
        }

        if ($request->filled('buscar')) {
            $busqueda = $request->input('buscar');
            $query->where(function($q) use ($busqueda) {
                $q->where('codigo_factura', 'LIKE', "%{$busqueda}%")
                  ->orWhereHas('cliente', function($subQ) use ($busqueda) {
                      $subQ->where('nombres', 'LIKE', "%{$busqueda}%")
                           ->orWhere('cedula', 'LIKE', "%{$busqueda}%");
                  });
            });
        }

        $ventasPendientes = $query->orderBy('created_at', 'asc')->paginate(10); 

        return view('ventas.creditos', compact('ventasPendientes', 'clientes', 'clienteSeleccionado', 'totalDeudaCliente'));
    }

    // ==========================================
    // ABONO GENERAL (CORREGIDO PARA JSON)
    // ==========================================
    public function abonoGeneral(Request $request)
    {
        $request->validate([
            'cliente_id' => 'required|exists:clientes,id',
            'monto_abono' => 'required|numeric|min:0.01',
            'metodo_pago' => 'required|string',
            'referencia' => 'nullable|string'
        ]);

        try {
            DB::beginTransaction();

            $cliente = Cliente::find($request->cliente_id); 
            $montoDisponible = $request->monto_abono;
            $montoInicial = $montoDisponible;
            
            $facturas = Venta::with('pagos')
                             ->where('cliente_id', $request->cliente_id)
                             ->where('estado', 'pendiente')
                             ->orderBy('created_at', 'asc')
                             ->get();

            // Calcular deuda total real
            $deudaTotal = 0;
            foreach ($facturas as $f) {
                $deudaTotal += round($f->total - $f->pagos->sum('monto'), 2);
            }

            if ($facturas->isEmpty()) {
                return response()->json(['message' => 'Este cliente no tiene deuda pendiente.'], 422);
            }

            // Validar que no pague más de lo que debe
            if ($montoDisponible > $deudaTotal + 0.01) {
                return response()->json([
                    'errors' => ['monto_abono' => ['El monto supera la deuda total ($' . number_format($deudaTotal, 2) . ').']]
                ], 422);
            }

            $countPagadas = 0;

            foreach ($facturas as $venta) {
                if ($montoDisponible <= 0.00) break;

                $pagado = $venta->pagos->sum('monto');
                $deudaActual = round($venta->total - $pagado, 2);

                if ($deudaActual <= 0) continue;

                $montoAPagar = min($montoDisponible, $deudaActual);

                Pago::create([
                    'venta_id' => $venta->id,
                    'monto' => $montoAPagar,
                    'fecha_pago' => now(),
                    'metodo_pago' => $request->metodo_pago,
                    'referencia' => ($request->referencia ? $request->referencia . " - " : "") . "Abono General"
                ]);

                $montoDisponible -= $montoAPagar;
                $montoDisponible = round($montoDisponible, 2);

                if (round($deudaActual - $montoAPagar, 2) <= 0) {
                    $venta->estado = 'pagada';
                    $venta->save();
                    $countPagadas++;
                }
            }

            DB::commit();

            Bitacora::registrar(
                'Abono General', 
                "Cliente: {$cliente->nombres} {$cliente->apellidos} | Monto: $" . number_format($montoInicial, 2) . " | Saldadas: $countPagadas"
            );

            // 🟢 RESPUESTA JSON EXITOSA
            return response()->json(['success' => true, 'message' => "Abono de $$montoInicial registrado correctamente."]);

        } catch (\Exception $e) {
            DB::rollback();
            return response()->json(['message' => 'Error del servidor: ' . $e->getMessage()], 500);
        }
    }

    // ==========================================
    // ABONO INDIVIDUAL (CORREGIDO PARA JSON)
    // ==========================================
    public function registrarAbono(Request $request, $id)
    {
        $request->validate([
            'monto' => 'required|numeric|min:0.01',
            'metodo_pago' => 'required|string',
            'referencia' => 'nullable|string'
        ]);

        $venta = Venta::findOrFail($id);
        
        $pagado = $venta->pagos->sum('monto');
        $deuda = round($venta->total - $pagado, 2);

        // 🟢 VALIDACIÓN DE MONTO EXCEDIDO (JSON 422)
        if (round($request->monto, 2) > $deuda + 0.01) {
            return response()->json([
                'errors' => ['monto' => ['El monto supera la deuda actual ($' . number_format($deuda, 2) . ').']]
            ], 422);
        }

        try {
            DB::beginTransaction();

            Pago::create([
                'venta_id' => $venta->id,
                'monto' => $request->monto,
                'fecha_pago' => now(),
                'metodo_pago' => $request->metodo_pago,
                'referencia' => $request->referencia
            ]);

            if (round($deuda - $request->monto, 2) <= 0) {
                $venta->estado = 'pagada';
                $venta->save();
                Bitacora::registrar('Factura Saldada', "Factura: {$venta->codigo_factura} Pagada.");
            } else {
                Bitacora::registrar('Abono Parcial', "Factura: {$venta->codigo_factura} Abono: $" . $request->monto);
            }

            DB::commit();
            
            // 🟢 RESPUESTA JSON EXITOSA
            return response()->json(['success' => true, 'message' => 'Abono registrado correctamente.']);

        } catch (\Exception $e) {
            DB::rollback();
            return response()->json(['message' => 'Error del servidor: ' . $e->getMessage()], 500);
        }
    }

    // ==========================================
    // MÉTODOS EXISTENTES (SIN CAMBIOS)
    // ==========================================
    public function index(Request $request)
    {
        $busqueda = $request->input('buscar');
        $query = Venta::with(['cliente', 'pagos']); 

        if ($busqueda) {
            $query->where('codigo_factura', 'LIKE', "%{$busqueda}%")
                  ->orWhereHas('cliente', function($q) use ($busqueda) {
                      $q->where('nombres', 'LIKE', "%{$busqueda}%")
                        ->orWhere('cedula', 'LIKE', "%{$busqueda}%");
                  });
        }

        $ventas = $query->orderBy('created_at', 'desc')->paginate(10);
        return view('ventas.historial_facturas', compact('ventas'));
    }

    public function create()
    {
        $productos = Producto::where('stock', '>', 0)->get();
        $clientes = Cliente::all();
        return view('ventas.punto_de_venta', compact('productos', 'clientes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'cliente_id' => 'required|exists:clientes,id',
            'productos_array' => 'required',
            'total_venta' => 'required|numeric|min:0',
            'pagos_array' => 'nullable|string' 
        ]);

        try {
            DB::beginTransaction();

            $config = Configuracion::first(); 
            $tasaDelDia = $config->tasa_cambio ?? 1.00;

            $cliente = Cliente::findOrFail($request->cliente_id);
            $totalVenta = $request->total_venta;
            $listaPagos = json_decode($request->pagos_array, true) ?? [];
            
            $totalPagado = 0;
            foreach ($listaPagos as $pago) { $totalPagado += $pago['monto']; }

            $estado = ($totalPagado >= ($totalVenta - 0.01)) ? 'pagada' : 'pendiente';

            $metodoCabecera = 'Sin Pago';
            if (count($listaPagos) == 1) { $metodoCabecera = $listaPagos[0]['metodo']; }
            elseif (count($listaPagos) > 1) { $metodoCabecera = 'Múltiple'; }
            elseif ($estado == 'pendiente') { $metodoCabecera = 'Crédito'; }

            $venta = Venta::create([
                'cliente_id' => $request->cliente_id,
                'fecha' => now(),
                'total' => $totalVenta,
                'tasa_cambio' => $tasaDelDia,
                'estado' => $estado,
                'metodo_pago' => $metodoCabecera
            ]);

            $codigo = 'FAC-' . str_pad($venta->id, 5, '0', STR_PAD_LEFT);
            $venta->codigo_factura = $codigo;
            $venta->save();

            foreach ($listaPagos as $pagoData) {
                Pago::create([
                    'venta_id' => $venta->id,
                    'monto' => $pagoData['monto'],
                    'fecha_pago' => now(),
                    'metodo_pago' => $pagoData['metodo'],
                    'referencia' => $pagoData['referencia'] ?? null
                ]);
            }

            $items = json_decode($request->productos_array, true);

            foreach ($items as $item) {
                $producto = Producto::findOrFail($item['id']);

                if ($producto->stock < $item['cantidad']) {
                    throw new \Exception("Stock insuficiente: " . $producto->nombre);
                }

                $subtotalReal = round($item['precio'] * $item['cantidad'], 2);

                DetalleVenta::create([
                    'venta_id' => $venta->id,
                    'producto_id' => $producto->id,
                    'cantidad' => $item['cantidad'],
                    'precio_unitario' => $item['precio'],
                    'subtotal' => $subtotalReal
                ]);

                $producto->decrement('stock', $item['cantidad']);
            }

            DB::commit();

            Bitacora::registrar('Nueva Venta', "Factura: $codigo | Total: $" . number_format($totalVenta, 2) . " | Cliente: {$cliente->nombres}");

            return redirect()->route('ventas.create')
                             ->with('success', "¡Venta registrada! Código: $codigo")
                             ->with('id_venta', $venta->id);

        } catch (\Exception $e) {
            DB::rollback();
            return back()->with('error', 'Error: ' . $e->getMessage());
        }
    }

    public function show($id)
    {
        $venta = Venta::with(['detalles.producto', 'cliente', 'pagos'])->findOrFail($id);
        
        // 🟢 AGREGADO: Obtenemos la configuración para enviarla a la vista
        $configuracion = Configuracion::first(); 
        
        return view('ventas.show', compact('venta', 'configuracion'));
    }

    public function ticket($id)
    {
        $venta = Venta::with(['detalles.producto', 'cliente'])->findOrFail($id);
        
        // 🟢 AGREGADO: Aseguramos que el ticket también reciba la config
        $configuracion = Configuracion::first();

        return view('ventas.ticket', compact('venta', 'configuracion'));
    }
}