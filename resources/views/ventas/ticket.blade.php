<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Ticket #{{ $venta->codigo_factura }}</title>
    <style>
        @page { margin: 0; size: auto; }
        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            font-size: 12px;
            margin: 0;
            padding: 10px;
            width: 72mm;
            color: #000;
        }
        .text-center { text-align: center; }
        .text-end { text-align: right; }
        .bold { font-weight: bold; }
        .uppercase { text-transform: uppercase; }
        .header { margin-bottom: 15px; }
        .company-name { font-size: 16px; font-weight: 900; margin: 5px 0; line-height: 1.2; }
        .info-block { margin-bottom: 10px; padding-bottom: 10px; border-bottom: 1px dashed #000; }
        .client-name { font-size: 13px; font-weight: bold; margin: 0; }
        
        table { width: 100%; border-collapse: collapse; margin-bottom: 10px; }
        th { border-bottom: 1px solid #000; padding: 5px 0; font-size: 10px; text-transform: uppercase; }
        td { padding: 5px 0; vertical-align: top; }
        
        .col-desc { width: 40%; text-align: left; }
        .col-cant { width: 20%; text-align: center; font-size: 11px; }
        .col-price { width: 20%; text-align: right; }
        .col-total { width: 20%; text-align: right; }

        .total-section { border-top: 1px solid #000; padding-top: 5px; margin-bottom: 20px; }
        .footer { margin-top: 20px; font-size: 10px; color: #444; }
        .signature-line { margin-top: 30px; border-top: 1px solid #000; width: 80%; margin-left: auto; margin-right: auto; padding-top: 5px; }

        @media print { .no-print { display: none; } }
    </style>
</head>
<body onload="window.print()">

    <div class="header text-center">
        @if($configuracion->logo)
            <img src="{{ asset('storage/'.$configuracion->logo) }}" alt="Logo" style="max-height: 60px; max-width: 80%; margin-top: 10px;">
        @else
            <div class="uppercase bold" style="margin-top: 10px;">SISTEMA POS</div>
        @endif

        <div class="company-name">{{ $configuracion->nombre_empresa }}</div>
        
        @if($configuracion->rif_nit)
            <div>{{ $configuracion->rif_nit }}</div>
        @endif
        
        <div style="font-size: 11px; margin-top: 5px;">
            @if($configuracion->direccion)
                <div>{{ $configuracion->direccion }}</div>
            @endif
            @if($configuracion->telefono)
                <div>Tel: {{ $configuracion->telefono }}</div>
            @endif
        </div>
    </div>

    <div class="info-block text-center">
        <div class="bold">FACTURA N°: {{ $venta->codigo_factura }}</div>
        <div>Fecha: {{ $venta->fecha->format('d/m/Y h:i A') }}</div>
        <div style="margin-top: 5px;">
            <span class="bold">Condición:</span> {{ $venta->estado == 'pagada' ? 'CONTADO' : 'CRÉDITO' }}
        </div>
    </div>

    <div class="info-block text-center">
        <span style="font-size: 10px; color: #555; text-transform: uppercase;">Cliente:</span>
        <h3 class="client-name">{{ $venta->cliente->nombres }} {{ $venta->cliente->apellidos }}</h3>
        <div>C.I / RIF: {{ $venta->cliente->cedula }}</div>
    </div>

    {{-- 🟢 LÓGICA DE TASA INTELIGENTE --}}
    @php
        // Si la venta tiene tasa guardada mayor a 1, usamos esa.
        // Si es 1 (venta vieja o error), usamos la tasa ACTUAL de la configuración.
        $tasa = ($venta->tasa_cambio > 1) ? $venta->tasa_cambio : ($configuracion->tasa_cambio ?? 1);
    @endphp

    <table>
        <thead>
            <tr>
                <th class="col-desc">Descripción</th>
                <th class="col-cant">Cant.</th>
                <th class="col-price">P.Unit (Bs)</th> 
                <th class="col-total">Total (Bs)</th>
            </tr>
        </thead>
        <tbody>
            @foreach($venta->detalles as $detalle)
            
            {{-- 🟢 CÁLCULOS MATEMÁTICOS (Dólares * Tasa) --}}
            @php
                $precioUnitarioBs = $detalle->precio_unitario * $tasa;
                $subtotalBs = $detalle->subtotal * $tasa;
            @endphp

            <tr>
                <td class="col-desc">
                    {{ $detalle->producto->nombre }}
                    {{-- Opcional: Mostrar precio en $ pequeño abajo --}}
                    {{-- <br><span style="font-size:8px; color:#888;">($ {{ number_format($detalle->precio_unitario, 2) }})</span> --}}
                </td>
                <td class="col-cant">
                    {{ $detalle->producto->tipo_unidad == 'KG' ? number_format($detalle->cantidad, 3, ',', '.') : number_format($detalle->cantidad, 0, ',', '.') }}
                    {{ $detalle->producto->tipo_unidad == 'KG' ? 'Kg' : 'Und' }}
                </td>
                
                {{-- Mostramos los valores convertidos --}}
                <td class="col-price">{{ number_format($precioUnitarioBs, 2, ',', '.') }}</td>
                <td class="col-total">{{ number_format($subtotalBs, 2, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="total-section">
        @php
            $totalBs = $venta->total * $tasa;
        @endphp

        {{-- 1. TOTAL GRANDE EN BOLÍVARES --}}
        <div style="display: flex; justify-content: space-between; font-weight: 900; font-size: 16px; margin-bottom: 5px;">
            <span>TOTAL A PAGAR:</span>
            <span>Bs {{ number_format($totalBs, 2, ',', '.') }}</span>
        </div>

        {{-- 2. REFERENCIA EN DÓLARES --}}
        <div style="display: flex; justify-content: space-between; font-size: 12px; font-weight: bold; color: #444; border-bottom: 1px dashed #ccc; padding-bottom: 5px;">
            <span>Ref. Divisa ($):</span>
            <span>$ {{ number_format($venta->total, 2, ',', '.') }}</span>
        </div>

        {{-- 3. TASA DE CAMBIO --}}
        <div style="text-align: right; font-size: 10px; margin-top: 5px; color: #666;">
            Tasa de cambio: Bs {{ number_format($tasa, 2, ',', '.') }}
        </div>

        <div style="margin-top: 10px; font-size: 10px;">
            @if($venta->metodo_pago)
                <div>Método Pago: {{ $venta->metodo_pago }}</div>
            @endif
            @if($venta->referencia)
                <div>Ref: {{ $venta->referencia }}</div>
            @endif
        </div>
    </div>

    <div class="footer text-center">
        <div class="signature-line">Firma Autorizada / Sello</div>
        
        <div style="margin-top: 15px;">
            <p style="margin: 0; font-weight: bold;">¡Gracias por su compra!</p>
            <p style="margin: 0;">Conserve su factura.</p>
        </div>

        <div style="margin-top: 15px; font-size: 9px; color: #999;">
            Generado por Sistema de Inventario<br>
            {{ $configuracion->nombre_empresa }}
        </div>
    </div>

</body>
</html>