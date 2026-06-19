<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Reporte de Rentabilidad</title>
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
        .text-success { color: green; }
        .text-danger { color: red; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Joyería Indalicio</h1>
        <h2>Reporte de Rentabilidad</h2>
        <p>Periodo: {{ $fechaInicio->format('d/m/Y') }} - {{ $fechaFin->format('d/m/Y') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>Pedido</th>
                <th>Cliente</th>
                <th class="text-right">Costo Total</th>
                <th class="text-right">Precio Venta</th>
                <th class="text-right">Rentabilidad</th>
            </tr>
        </thead>
        <tbody>
            @foreach($rentabilidad as $item)
            <tr>
                <td>#{{ $item->id_pedido }}</td>
                <td>{{ $item->pedido->cliente->nombre_completo ?? 'N/A' }}</td>
                <td class="text-right">Bs {{ number_format($item->costo_total_real, 2) }}</td>
                <td class="text-right">Bs {{ number_format($item->pedido->precio_final_aprobado ?? 0, 2) }}</td>
                <td class="text-right {{ $item->rentabilidad >= 0 ? 'text-success' : 'text-danger' }}">
                    {{ $item->rentabilidad >= 0 ? '+' : '' }}Bs {{ number_format($item->rentabilidad, 2) }}
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="total">
        <p>Total Ingresos: Bs {{ number_format($totalIngresos, 2) }}</p>
        <p>Total Costos: Bs {{ number_format($totalCostos, 2) }}</p>
        <p><strong>Rentabilidad Total: Bs {{ number_format($totalRentabilidad, 2) }}</strong></p>
    </div>

    <div class="footer">
        Reporte generado el {{ now()->format('d/m/Y H:i:s') }}
    </div>
</body>
</html>