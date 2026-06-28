<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Producto;
use App\Models\Categoria;
use App\Models\Venta;
use App\Models\DetalleVenta; // <--- AGREGADO: Necesario para el Top 5
use App\Models\Ajuste;
use App\Models\Pago;
use App\Models\Arqueo; 
use App\Models\Bitacora; 
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ReporteController extends Controller
{
    public function balance(Request $request)
    {
        // --- 🕵️ AUDITORÍA ---
        Bitacora::registrar('Consulta Reporte', 'Visualización de Balance y Cierre.');

        // ==========================================
        // 1. INVENTARIO GENERAL
        // ==========================================
        $query = Producto::query();

        if ($request->filled('categoria_id')) {
            $query->where('categoria_id', $request->categoria_id);
        }

        if ($request->filled('producto_id')) {
            $query->where('id', $request->producto_id);
        }

        $totalCosto = (clone $query)->sum(DB::raw('stock * precio_compra'));
        $totalVenta = (clone $query)->sum(DB::raw('stock * precio_venta'));
        $totalGanancia = $totalVenta - $totalCosto;
        $totalItems = (clone $query)->sum('stock');

        // Datos para filtros
        $categorias = Categoria::all();
        
        $productosQuery = Producto::select('id', 'nombre', 'categoria_id')->orderBy('nombre');
        if ($request->filled('categoria_id')) {
            $productosQuery->where('categoria_id', $request->categoria_id);
        }
        $productos = $productosQuery->get();

        // 🟢 AQUÍ ESTABA EL ERROR: AGREGAMOS EL DESGLOSE FALTANTE
        $desgloseCategorias = Categoria::with('productos')->get()->map(function ($cat) {
            $cat->total_costo = $cat->productos->sum(fn($p) => $p->stock * $p->precio_compra);
            $cat->total_venta = $cat->productos->sum(fn($p) => $p->stock * $p->precio_venta);
            $cat->stock_total = $cat->productos->sum('stock');
            return $cat;
        });

        // ==========================================
        // 2. RESUMEN DEL DÍA (ARQUEO DE CAJA)
        // ==========================================
        $hoy = Carbon::today();
        $ultimoArqueo = Arqueo::whereDate('fecha_cierre', $hoy)->latest('fecha_cierre')->first();
        $inicioPeriodo = $ultimoArqueo ? $ultimoArqueo->fecha_cierre : $hoy;

        // VENTAS
        $ventasHoy = Venta::where('created_at', '>=', $inicioPeriodo)->get();
        $totalVendidoHoy = $ventasHoy->where('estado', '!=', 'anulada')->sum('total');

        // PAGOS (DINERO REAL)
        $pagosHoy = Pago::where('created_at', '>=', $inicioPeriodo)->get();

        // A. Efectivo (Divisa)
        $cajaDivisa = $pagosHoy->where('metodo_pago', 'Efectivo (USD)')->sum('monto');

        // B. Banco (Bolívares) - Métodos nacionales
        $cajaBolivares = $pagosHoy->whereIn('metodo_pago', ['Efectivo (Bs)', 'Pago Móvil', 'Punto de Venta', 'Biopago'])->sum('monto');

        // C. Digital (Zelle u otros)
        $cajaOtros = $pagosHoy->where('metodo_pago', 'Zelle')->sum('monto');

        // D. Créditos (Por Cobrar del día)
        $creditosHoy = $ventasHoy->where('estado', 'pendiente')->sum(function($v) {
            return $v->total - $v->pagos->sum('monto');
        });

        // Total Ingresos Reales
        $ingresoRealHoy = $pagosHoy->sum('monto');

        // CÁLCULO DE GANANCIA DEL DÍA
        $gananciaDia = 0;
        $ventasConDetalle = Venta::where('created_at', '>=', $inicioPeriodo)->with('detalles.producto')->get();
        foreach ($ventasConDetalle as $venta) {
            if($venta->estado != 'anulada') {
                foreach ($venta->detalles as $detalle) {
                    $costo = $detalle->producto->precio_compra ?? 0;
                    $gananciaDia += ($detalle->precio_unitario - $costo) * $detalle->cantidad;
                }
            }
        }

        // CÁLCULO DE MERMAS
        $mermasHoy = Ajuste::where('created_at', '>=', $inicioPeriodo)
            ->where('tipo', 'SALIDA')
            ->where('motivo', 'NOT LIKE', 'Venta%')
            ->with('producto')
            ->get();

        $totalPerdidasHoy = $mermasHoy->sum(function($ajuste) {
            return $ajuste->cantidad * ($ajuste->producto->precio_compra ?? 0);
        });

        $balanceNetoHoy = $gananciaDia - $totalPerdidasHoy;

        // ==========================================
        // 3. GRÁFICAS Y DASHBOARD
        // ==========================================
        $ventasSemana = [];
        $fechasSemana = [];
        for ($i = 6; $i >= 0; $i--) {
            $fechaObj = Carbon::now()->subDays($i);
            $totalDia = Venta::whereDate('fecha', $fechaObj->format('Y-m-d'))
                            ->where('estado', '!=', 'anulada')
                            ->sum('total');
            $ventasSemana[] = $totalDia;
            $fechasSemana[] = $fechaObj->format('d/m');
        }

        $topProductos = DetalleVenta::selectRaw('producto_id, sum(cantidad) as total_vendido')
            ->whereHas('venta', function($q) {
                $q->whereMonth('fecha', Carbon::now()->month)
                  ->where('estado', 'pagada');
            })
            ->groupBy('producto_id')
            ->orderByDesc('total_vendido')
            ->with('producto')
            ->take(5)
            ->get();

        // 🟢 SE ENVÍA $desgloseCategorias A LA VISTA
        return view('reportes.balance', compact(
            'totalCosto', 'totalVenta', 'totalGanancia', 'totalItems',
            'categorias', 'productos', 'desgloseCategorias', 
            'totalVendidoHoy', 'ingresoRealHoy', 'gananciaDia', 'totalPerdidasHoy', 'balanceNetoHoy',
            'cajaDivisa', 'cajaBolivares', 'cajaOtros', 'creditosHoy',
            'mermasHoy', 'ventasSemana', 'fechasSemana', 'topProductos'
        ));
    }

    public function historial(Request $request)
    {
        // --- 🕵️ AUDITORÍA ---
        Bitacora::registrar('Consulta Historial', 'El usuario visualizó el Historial de Cierres y Movimientos.');

        // ... lógica original del historial ...
        $fechasVentas = Venta::selectRaw('DATE(created_at) as fecha')->distinct();
        $fechasPagos = Pago::selectRaw('DATE(created_at) as fecha')->distinct(); 
        $fechasAjustes = Ajuste::selectRaw('DATE(created_at) as fecha')->distinct();

        $fechas = $fechasVentas->union($fechasPagos)
                               ->union($fechasAjustes)
                               ->orderBy('fecha', 'desc')
                               ->paginate(15);

        $historial = $fechas->getCollection()->transform(function ($registro) {
            $fecha = $registro->fecha;

            $ventas = Venta::whereDate('created_at', $fecha)->with('detalles.producto')->get();
            $totalVenta = $ventas->sum('total');
            $totalIngreso = Pago::whereDate('created_at', $fecha)->sum('monto');
            
            $ganancia = 0;
            foreach ($ventas as $venta) {
                if($venta->estado != 'anulada') {
                    foreach ($venta->detalles as $detalle) {
                        $costo = $detalle->producto->precio_compra ?? 0;
                        $ganancia += ($detalle->precio_unitario - $costo) * $detalle->cantidad;
                    }
                }
            }

            $mermas = Ajuste::whereDate('created_at', $fecha)
                            ->where('tipo', 'SALIDA')
                            ->where('motivo', 'NOT LIKE', 'Venta%')
                            ->with('producto')->get();
            $totalPerdida = $mermas->sum(fn($a) => $a->cantidad * ($a->producto->precio_compra ?? 0));

            return (object) [
                'fecha' => $fecha,
                'ventas_count' => $ventas->count(),
                'total_venta' => $totalVenta,
                'total_ingreso' => $totalIngreso,
                'ganancia_bruta' => $ganancia,
                'total_perdida' => $totalPerdida,
                'balance_neto' => $ganancia - $totalPerdida,
                'mermas_list' => $mermas
            ];
        });

        $registros = new \Illuminate\Pagination\LengthAwarePaginator(
            $historial,
            $fechas->total(),
            $fechas->perPage(),
            $fechas->currentPage(),
            ['path' => \Illuminate\Pagination\Paginator::resolveCurrentPath()]
        );

        return view('reportes.historial', compact('registros'));
    }
}