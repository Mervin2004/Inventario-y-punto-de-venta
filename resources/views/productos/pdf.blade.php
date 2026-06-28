<!DOCTYPE html>
<html>
<head>
    <title>Listado de Productos</title>
    <style>
    body { font-family: sans-serif; font-size: 12px; }
    table { width: 100%; border-collapse: collapse; margin-top: 10px; }
    /* AQUÍ ESTÁ EL CAMBIO: text-align: center */
    th, td { border: 1px solid #ddd; padding: 6px; text-align: center; } 
    th { background-color: #f2f2f2; }
    .titulo { text-align: center; margin-bottom: 20px; }
</style>
</head>
<body>
    <div class="titulo">
        <h1>Inventario de Productos</h1>
        <p>Fecha: {{ now()->format('d/m/Y') }}</p>
    </div>
    <table>
        <thead>
            <tr>
                <th>Código</th>
                <th>Nombre</th>
                <th>Proveedor</th>
                <th>Precio Venta</th>
                <th>Stock</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($productos as $prod)
            <tr>
                <td>{{ $prod->codigo_barras }}</td>
                <td>{{ $prod->nombre }}</td>
                <td>{{ $prod->proveedor->nombre }}</td>
                <td>${{ number_format($prod->precio_venta, 2) }}</td>
                <td>{{ $prod->stock }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>