<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Reporte de Ventas</title>
    <style>
        body { font-family: 'DejaVu Sans', sans-serif; }
        .header { text-align: center; margin-bottom: 30px; }
        .header h1 { color: #6B1D2F; }
        .header h2 { color: #D4AF37; }
        .info { margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #6B1D2F; color: white; }
        .total { margin-top: 20px; text-align: right; font-weight: bold; font-size: 14px; }
        .footer { position: fixed; bottom: 0; width: 100%; text-align: center; font-size: 10px; color: #999; }
        .text-right { text-align: right; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Joyería Indalicio</h1>
        <h2>Reporte de Ventas</h2>
        <p>Periodo: {{ $fechaInicio->format('d/m/Y') }} - {{ $fechaFin->format('d/m/Y') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>ID Venta</th>
                <th>Pedido</th>
                <th>Cliente</th>
                <th class="text-right">Monto (Bs)</th>
                <th>Metodo</th>
                <th>Fecha</th>
            </tr>
        </thead>
        <tbody>
            @foreach($ventas as $venta)
            <tr>
                <td>#{{ $venta->id_venta }}</td>
                <td>#{{ $venta->id_pedido }}</td>
                <td>{{ $venta->pedido->cliente->nombre_completo ?? 'N/A' }}</td>
                <td class="text-right">{{ number_format($venta->precio_venta_final, 2) }}</td>
                <td>{{ ucfirst($venta->metodo_pago) }}</td>
                <td>{{ $venta->fecha_venta->format('d/m/Y') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="total">
        Total Ventas: Bs {{ number_format($totalVentas, 2) }}
    </div>

    <div class="footer">
        Reporte generado el {{ now()->format('d/m/Y H:i:s') }}
    </div>
</body>
</html>