@extends('layouts.app')

@section('title', 'Reporte de Ventas')
@section('header-title', 'Reporte de Ventas')
@section('header-subtitle', 'Analisis detallado de ingresos y transacciones')

@section('content')
<div class="card table-card border-0 shadow-sm mb-4" data-aos="fade-up">
    <div class="card-header bg-transparent border-bottom">
        <h5 class="mb-0"><i class="fas fa-filter me-2 text-warning"></i> Filtros de Busqueda</h5>
    </div>
    <div class="card-body">
        <form method="GET" class="row g-3">
            <div class="col-md-4">
                <label class="form-label fw-semibold">Fecha Inicio</label>
                <input type="date" name="fecha_inicio" value="{{ $fechaInicio->format('Y-m-d') }}" class="form-control">
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold">Fecha Fin</label>
                <input type="date" name="fecha_fin" value="{{ $fechaFin->format('Y-m-d') }}" class="form-control">
            </div>
            <div class="col-md-4 d-flex align-items-end">
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary"><i class="fas fa-filter me-1"></i> Filtrar</button>
                    <a href="{{ route('reportes.exportar', ['tipo' => 'ventas', 'fecha_inicio' => $fechaInicio->format('Y-m-d'), 'fecha_fin' => $fechaFin->format('Y-m-d')]) }}" class="btn btn-success"><i class="fas fa-file-excel me-1"></i> Exportar CSV</a>
                    <a href="{{ route('reportes.ventas') }}" class="btn btn-secondary">Limpiar</a>
                    <a href="{{ route('reportes.exportarPDF', ['tipo' => 'ventas', 'fecha_inicio' => $fechaInicio->format('Y-m-d'), 'fecha_fin' => $fechaFin->format('Y-m-d')]) }}" class="btn btn-danger"><i class="fas fa-file-pdf me-1"></i> Exportar PDF</a>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-3">
        <div class="card stat-card border-0 shadow-sm text-center" data-aos="fade-up" data-aos-delay="100">
            <div class="card-body">
                <h3 class="text-success mb-0">Bs {{ number_format($totalVentas, 2) }}</h3>
                <p class="text-muted mb-0">Total Ventas</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card border-0 shadow-sm text-center" data-aos="fade-up" data-aos-delay="200">
            <div class="card-body">
                <h3 class="text-info mb-0">Bs {{ number_format($totalVentasEfectivo, 2) }}</h3>
                <p class="text-muted mb-0">Efectivo</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card border-0 shadow-sm text-center" data-aos="fade-up" data-aos-delay="300">
            <div class="card-body">
                <h3 class="text-purple mb-0">Bs {{ number_format($totalVentasTransferencia, 2) }}</h3>
                <p class="text-muted mb-0">Transferencia</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card border-0 shadow-sm text-center" data-aos="fade-up" data-aos-delay="400">
            <div class="card-body">
                <h3 class="text-orange mb-0">Bs {{ number_format($totalVentasTarjeta, 2) }}</h3>
                <p class="text-muted mb-0">Tarjeta</p>
            </div>
        </div>
    </div>
</div>

<div class="card table-card border-0 shadow-sm" data-aos="fade-up">
    <div class="card-header bg-transparent border-bottom">
        <h5 class="mb-0"><i class="fas fa-list me-2 text-warning"></i> Detalle de Ventas</h5>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Pedido</th>
                        <th>Cliente</th>
                        <th>Monto</th>
                        <th>Metodo</th>
                        <th>Fecha</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($ventas as $venta)
                    <tr>
                        <td>#{{ $venta->id_venta }}</td>
                        <td>#{{ $venta->id_pedido }}</td>
                        <td class="fw-semibold">{{ $venta->pedido->cliente->nombre_completo ?? 'N/A' }}</td>
                        <td class="fw-bold text-success">Bs {{ number_format($venta->precio_venta_final, 2) }}</td>
                        <td><span class="badge bg-info">{{ ucfirst($venta->metodo_pago) }}</span></td>
                        <td>{{ $venta->fecha_venta->format('d/m/Y H:i') }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-5">
                            <i class="fas fa-chart-line fa-3x text-muted mb-3 d-block"></i>
                            <p class="text-muted">No hay ventas en el periodo seleccionado</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<style>
.text-purple { color: #6f42c1; }
.text-orange { color: #fd7e14; }
</style>
@endsection