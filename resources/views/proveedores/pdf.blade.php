<!DOCTYPE html>
<html>
<head>
    <title>Listado de Proveedores</title>
    <style>
    body { font-family: sans-serif; font-size: 12px; }
    table { width: 100%; border-collapse: collapse; margin-top: 10px; }
    /* AQUÍ ESTÁ EL CAMBIO */
    th, td { border: 1px solid #ddd; padding: 6px; text-align: center; }
    th { background-color: #eee; }
    h1 { text-align: center; }
</style>
</head>
<body>
    <h1>Directorio de Proveedores</h1>
    <table>
        <thead>
            <tr>
                <th>Nombre</th>
                <th>RIF / NIT</th>
                <th>Teléfono</th>
                <th>Dirección</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($proveedores as $prov)
            <tr>
                <td>{{ $prov->nombre }}</td>
                <td>{{ $prov->rif_nit }}</td>
                <td>{{ $prov->telefono }}</td>
                <td>{{ $prov->direccion }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>