@extends('layout')

@section('content')

<style>
    /* --- ESTILOS GENERALES --- */
    .invoice-box {
        max-width: 800px;
        margin: auto;
        padding: 30px;
        border: 1px solid #eee;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.15);
        font-size: 16px;
        line-height: 24px;
        font-family: 'Helvetica Neue', 'Helvetica', Helvetica, Arial, sans-serif;
        color: #555;
        background-color: white;
    }

    .system-title {
        text-align: center;
        font-size: 24px;
        font-weight: bold;
        text-transform: uppercase;
        color: #333;
        margin-bottom: 30px;
        letter-spacing: 2px;
    }

    /* --- ESTILOS DE IMPRESIÓN --- */
    @media print {
        @page { margin: 0; size: auto; }
        body { margin: 1cm 1.5cm !important; background-color: white; }
        body * { visibility: hidden; }
        .invoice-box, .invoice-box * { visibility: visible; }
        .invoice-box {
            position: relative; left: 0; top: 0; width: 100% !important;
            border: none; box-shadow: none; padding: 0; margin: 0;
        }
        .no-print { display: none !important; }
    }

    /* --- TABLAS --- */
    .table-products { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
    .table-products th, .table-products td {
        text-align: center !important;
        vertical-align: middle;
        padding: 8px;
        border-bottom: 1px solid #eee;
    }
    .table-products th { background-color: #f8f9fa; color: #333; font-weight: bold; border-bottom: 2px solid #ddd; }
    
    .table-products .total-label {
        text-align: right !important; font-weight: bold; font-size: 16px; color: #000; border-top: 2px solid #333;
    }
    .table-products .total-amount {
        text-align: center !important; font-weight: bold; font-size: 16px; color: #000; border-top: 2px solid #333;
    }

    .header-table { width: 100%; margin-bottom: 20px; }
    .header-table td { vertical-align: top; }
    .text-end { text-align: right; }
    .company-title { font-size: 22px; line-height: 26px; color: #333; font-weight: bold; text-transform: uppercase; }
    .invoice-details { margin-bottom: 30px; }
</style>

<div class="container mt-4 mb-4">
    <div class="text-end mb-3 no-print" style="max-width: 800px; margin: auto;">
        <a href="{{ route('ventas.index') }}" class="btn btn-secondary">← Volver al Historial</a>
        <button onclick="window.print()" class="btn btn-primary">🖨️ Imprimir Factura</button>
    </div>

    <div class="invoice-box">
        
        <div class="system-title">NOTA DE ENTREGA</div>

        <table class="header-table">
            <tr>
                <td style="width: 60%;">
                    {{-- 🟢 DATOS DINÁMICOS DE LA EMPRESA --}}
                    @if($configuracion->logo)
                        <img src="{{ asset('storage/'.$configuracion->logo) }}" style="max-height: 60px; margin-bottom: 10px;">
                        <br>
                    @endif
                    <div class="company-title">{{ $configuracion->nombre_empresa }}</div>
                    <small>
                        {{ $configuracion->rif_nit ? 'RIF/NIT: ' . $configuracion->rif_nit . '<br>' : '' }}
                        {!! $configuracion->direccion ? nl2br($configuracion->direccion) . '<br>' : '' !!}
                        {{ $configuracion->telefono ? 'Tel: ' . $configuracion->telefono : '' }}
                    </small>
                </td>
                <td class="text-end">
                    <h3 style="color: #666; margin-top: 0;">FACTURA</h3>
                    <strong style="font-size: 1.2em; color: #d9534f;">N° {{ $venta->codigo_factura }}</strong><br>
                    Fecha: {{ $venta->fecha->format('d/m/Y') }}<br>
                    Hora: {{ $venta->fecha->format('h:i A') }}<br>
                    <span class="badge {{ $venta->estado == 'pagada' ? 'bg-success' : 'bg-warning text-dark' }} border no-print">
                        {{ strtoupper($venta->estado) }}
                    </span>
                </td>
            </tr>
        </table>

        <hr style="margin: 20px 0; border: 0; border-top: 1px solid #ddd;">

        <div class="invoice-details">
            <strong>Facturar a:</strong><br>
            @if($venta->cliente)
                <span style="font-size: 1.2em; color: #000; font-weight: bold;">
                    {{ $venta->cliente->nombres }} {{ $venta->cliente->apellidos }}
                </span><br>
                C.I / RIF: {{ $venta->cliente->cedula }}<br>
                {{ $venta->cliente->telefono ? 'Tel: ' . $venta->cliente->telefono : '' }}
                @if($venta->cliente->direccion) <br>{{ Str::limit($venta->cliente->direccion, 60) }} @endif
            @else
                <span class="text-danger">Cliente Eliminado</span>
            @endif
        </div>

        {{-- 🟢 LÓGICA DE MONEDA (BS Y USD) --}}
        @php
            $tasa = ($venta->tasa_cambio > 1) ? $venta->tasa_cambio : ($configuracion->tasa_cambio ?? 1);
            $mostrarBs = $tasa > 1;
        @endphp

        <table class="table-products">
            <thead>
                <tr>
                    <th style="width: 40%; text-align: left !important; padding-left: 15px;">Descripción</th>
                    <th style="width: 15%;">Cant.</th>
                    <th style="width: 20%;">Precio ($)</th>
                    <th style="width: 25%;">Total ($)</th>
                </tr>
            </thead>
            <tbody>
                @foreach($venta->detalles as $detalle)
                <tr>
                    <td style="text-align: left !important; padding-left: 15px;">
                        {{ $detalle->producto->nombre }}
                    </td>
                    <td>
                        {{ $detalle->producto->tipo_unidad == 'KG' ? number_format($detalle->cantidad, 3) . ' Kg' : number_format($detalle->cantidad, 0) }}
                    </td>
                    <td>$ {{ number_format($detalle->precio_unitario, 2) }}</td>
                    <td>$ {{ number_format($detalle->subtotal, 2) }}</td>
                </tr>
                @endforeach

                {{-- SUBTOTALES Y TOTALES --}}
                <tr>
                    <td colspan="3" class="total-label">TOTAL USD:</td>
                    <td class="total-amount">$ {{ number_format($venta->total, 2) }}</td>
                </tr>
                
                @if($mostrarBs)
                <tr>
                    <td colspan="3" class="text-end pe-3" style="font-size: 14px; color: #666; border: none;">
                        Tasa de cambio: {{ number_format($tasa, 2) }} Bs/$
                    </td>
                    <td class="text-center fw-bold text-dark" style="font-size: 14px; border: none; background-color: #fcfcfc;">
                        Bs {{ number_format($venta->total * $tasa, 2, ',', '.') }}
                    </td>
                </tr>
                @endif
            </tbody>
        </table>

        {{-- HISTORIAL DE PAGOS (Opcional, muy útil para crédito) --}}
        @if($venta->pagos->count() > 0)
        <div style="margin-top: 20px; width: 60%; margin-left: auto;">
            <div style="font-size: 12px; font-weight: bold; border-bottom: 1px solid #ccc; margin-bottom: 5px;">HISTORIAL DE PAGOS</div>
            @foreach($venta->pagos as $pago)
            <div style="display: flex; justify-content: space-between; font-size: 11px; color: #555;">
                <span>{{ $pago->fecha_pago->format('d/m/Y') }} - {{ $pago->metodo_pago }}</span>
                <span>$ {{ number_format($pago->monto, 2) }}</span>
            </div>
            @endforeach
            @if($venta->estado == 'pendiente')
                <div style="display: flex; justify-content: space-between; font-weight: bold; font-size: 12px; margin-top: 5px; border-top: 1px dashed #ccc;">
                    <span class="text-danger">RESTANTE POR PAGAR:</span>
                    <span class="text-danger">$ {{ number_format($venta->total - $venta->pagos->sum('monto'), 2) }}</span>
                </div>
            @endif
        </div>
        @endif

        <div style="margin-top: 50px;">
            <div class="row">
                <div class="col-6">
                    <p style="font-size: 12px; color: #777;">
                        <strong>Condiciones:</strong><br>
                        Emitido conforme a la providencia administrativa.<br>
                        Sin derecho a crédito fiscal.
                    </p>
                </div>
                <div class="col-6 text-end" style="margin-top: 20px;">
                    <div style="border-top: 1px solid #333; width: 200px; display: inline-block; padding-top: 5px; font-size: 14px;">
                        Recibido Conforme
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection