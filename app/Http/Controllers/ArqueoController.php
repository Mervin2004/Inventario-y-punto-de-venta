<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pago;
use App\Models\Arqueo;
use App\Models\Venta;
use App\Models\Ajuste;
use App\Models\Configuracion;
use App\Models\Bitacora;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ArqueoController extends Controller
{
    public function index()
    {
        $arqueos = Arqueo::with('user')->orderBy('fecha_cierre', 'desc')->paginate(10);
        return view('arqueos.index', compact('arqueos'));
    }

    public function create()
    {
        $hoy = Carbon::today();
        $ultimoArqueo = Arqueo::whereDate('fecha_cierre', $hoy)->latest('fecha_cierre')->first();
        $inicioTurno = $ultimoArqueo ? $ultimoArqueo->fecha_cierre : $hoy;

        // 1. OBTENER TASA DEL DÍA (Referencia absoluta)
        $config = Configuracion::first();
        $tasaActual = $config->tasa_cambio ?? 1;

        // --- A. DATOS GENERALES ---
        $ventasTurno = Venta::where('created_at', '>=', $inicioTurno)->get();
        $totalFacturado = $ventasTurno->where('estado', '!=', 'anulada')->sum('total');

        $gananciaTurno = 0;
        foreach ($ventasTurno as $venta) {
            if($venta->estado != 'anulada') {
                foreach ($venta->detalles as $detalle) {
                    $costo = $detalle->producto->precio_compra ?? 0;
                    $gananciaTurno += ($detalle->precio_unitario - $costo) * $detalle->cantidad;
                }
            }
        }

        $mermasTurno = Ajuste::where('created_at', '>=', $inicioTurno)
            ->where('tipo', 'SALIDA')->where('motivo', 'NOT LIKE', 'Venta%')
            ->with('producto')->get();
        $totalMermas = $mermasTurno->sum(fn($a) => $a->cantidad * ($a->producto->precio_compra ?? 0));


        // --- B. DATOS DE CAJA Y DESGLOSE VISUAL (CORREGIDO) ---
        $pagosTurno = Pago::with('venta')->where('created_at', '>=', $inicioTurno)->get();
        $totalRecibido = $pagosTurno->sum('monto'); // Total contable en USD

        $ingresoVentas = 0;
        $ingresoCobros = 0;
        
        $desgloseVentasVisual = []; 
        $desgloseCobrosVisual = [];

        // 🟢 DEFINIMOS QUÉ MÉTODOS SE MUESTRAN EN BS
        $metodosBs = ['Efectivo (Bs)', 'Pago Móvil', 'Punto de Venta', 'Biopago'];

        foreach($pagosTurno as $pago) {
            $metodo = $pago->metodo_pago;
            $montoUSD = $pago->monto; // En BD siempre está en USD

            // Separar Ventas del Turno vs Cobros de Deuda vieja
            $esVentaTurno = ($pago->venta && $pago->venta->created_at >= $inicioTurno);
            
            if ($esVentaTurno) $ingresoVentas += $montoUSD;
            else $ingresoCobros += $montoUSD;

            // 🟢 CÁLCULO VISUAL
            // Si el método está en la lista de BS, multiplicamos por la tasa actual
            $esBolivares = in_array($metodo, $metodosBs);
            
            $montoMostrar = $esBolivares ? ($montoUSD * $tasaActual) : $montoUSD;
            $moneda = $esBolivares ? 'Bs' : '$';

            // Asignar al array correcto
            $targetArray = $esVentaTurno ? 'desgloseVentasVisual' : 'desgloseCobrosVisual';
            
            // Sumar acumulado
            if (!isset($$targetArray[$metodo])) {
                $$targetArray[$metodo] = ['monto' => 0, 'moneda' => $moneda];
            }
            $$targetArray[$metodo]['monto'] += $montoMostrar;
        }


        // --- C. ESPERADOS PARA ARQUEO DERECHO (CAJA FÍSICA) ---
        
        // 1. Dólares Físicos
        $esperadoUsd = $pagosTurno->where('metodo_pago', 'Efectivo (USD)')->sum('monto');

        // 2. Bolívares Físicos (Solo Efectivo Bs convertido a Tasa del Día)
        $totalBsEnUsd = $pagosTurno->where('metodo_pago', 'Efectivo (Bs)')->sum('monto');
        $esperadoBs = $totalBsEnUsd * $tasaActual;

        // Base sugerida
        $cierreAnteriorGlobal = Arqueo::latest('fecha_cierre')->first();
        $baseSugerida = $cierreAnteriorGlobal ? $cierreAnteriorGlobal->efectivo_real : 0;

        return view('arqueos.create', compact(
            'totalFacturado', 'gananciaTurno', 'totalMermas', 'totalRecibido',
            'ingresoVentas', 'ingresoCobros', 
            'desgloseVentasVisual', 'desgloseCobrosVisual',
            'baseSugerida', 
            'esperadoUsd', 'esperadoBs', 'tasaActual'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'base_inicial' => 'required|numeric|min:0',
            'efectivo_real_usd' => 'required|numeric|min:0',
            'efectivo_real_bs' => 'required|numeric|min:0'
        ]);

        try {
            DB::beginTransaction();

            $hoy = Carbon::today();
            $ultimoArqueo = Arqueo::whereDate('fecha_cierre', $hoy)->latest('fecha_cierre')->first();
            $inicioTurno = $ultimoArqueo ? $ultimoArqueo->fecha_cierre : $hoy;
            $pagos = Pago::where('created_at', '>=', $inicioTurno)->get();

            $config = Configuracion::first();
            $tasaHoy = $config->tasa_cambio ?? 1;

            // 1. SISTEMA (Valores teóricos en USD)
            $sistemaUsd = $pagos->where('metodo_pago', 'Efectivo (USD)')->sum('monto');
            $sistemaBsEnUsd = $pagos->where('metodo_pago', 'Efectivo (Bs)')->sum('monto');
            $digital = $pagos->whereNotIn('metodo_pago', ['Efectivo (USD)', 'Efectivo (Bs)'])->sum('monto');

            // 2. REAL
            $realUsd = $request->efectivo_real_usd;
            $realBs = $request->efectivo_real_bs;
            $base = $request->base_inicial;
            $gastos = $request->gastos_efectivo ?? 0;

            // 3. CÁLCULO
            $realBsEnUsd = $realBs / $tasaHoy; // Convertimos lo contado a USD para cuadrar
            $totalSistema = $sistemaUsd + $sistemaBsEnUsd + $digital;
            
            // Diferencia Total en USD
            $totalRealConvertido = $realUsd + $realBsEnUsd; // Solo efectivo
            $teoricoEfectivo = ($sistemaUsd + $sistemaBsEnUsd + $base - $gastos);
            $diferenciaTotal = $totalRealConvertido - $teoricoEfectivo;

            // Auditoría
            $detalleAuditoria = json_encode([
                'USD' => ['Esp' => $sistemaUsd, 'Real' => $realUsd],
                'BS'  => ['Esp_Bs' => ($sistemaBsEnUsd * $tasaHoy), 'Real_Bs' => $realBs, 'Tasa' => $tasaHoy]
            ]);

            $arqueo = Arqueo::create([
                'user_id' => Auth::id() ?? 1,
                'fecha_cierre' => now(),
                'base_inicial' => $base,
                'gastos_efectivo' => $gastos,
                'efectivo_sistema' => $sistemaUsd + $sistemaBsEnUsd,
                'efectivo_real' => $totalRealConvertido,
                'digital_sistema' => $digital,
                'total_sistema' => $totalSistema,
                'diferencia' => $diferenciaTotal,
                'descripcion_gastos' => $request->descripcion_gastos . " | AUDIT: " . $detalleAuditoria,
            ]);

            DB::commit();
            Bitacora::registrar('Cierre de Caja', "Cierre #{$arqueo->id} | Diff: $" . number_format($diferenciaTotal, 2));

            return redirect()->route('arqueos.index')->with('success', '✅ Caja cerrada exitosamente.');

        } catch (\Exception $e) {
            DB::rollback();
            return back()->with('error', 'Error: ' . $e->getMessage());
        }
    }
}