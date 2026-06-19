@extends('layouts.app')

@section('title', 'Reporte de Rentabilidad')
@section('header-title', 'Reporte de Rentabilidad')
@section('header-subtitle', 'Analisis de ganancias y perdidas por pedido')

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
                    <a href="{{ route('reportes.exportar', ['tipo' => 'rentabilidad', 'fecha_inicio' => $fechaInicio->format('Y-m-d'), 'fecha_fin' => $fechaFin->format('Y-m-d')]) }}" class="btn btn-success"><i class="fas fa-file-excel me-1"></i> Exportar CSV</a>
                    <a href="{{ route('reportes.rentabilidad') }}" class="btn btn-secondary">Limpiar</a>
                    <a href="{{ route('reportes.exportarPDF', ['tipo' => 'rentabilidad', 'fecha_inicio' => $fechaInicio->format('Y-m-d'), 'fecha_fin' => $fechaFin->format('Y-m-d')]) }}" class="btn btn-danger"><i class="fas fa-file-pdf me-1"></i> Exportar PDF</a>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-3">
        <div class="card stat-card border-0 shadow-sm text-center" data-aos="fade-up" data-aos-delay="100">
            <div class="card-body">
                <h3 class="{{ $totalRentabilidad >= 0 ? 'text-success' : 'text-danger' }} mb-0">
                    {{ $totalRentabilidad >= 0 ? '+' : '' }}Bs {{ number_format($totalRentabilidad, 2) }}
                </h3>
                <p class="text-muted mb-0">Rentabilidad Total</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card border-0 shadow-sm text-center" data-aos="fade-up" data-aos-delay="200">
            <div class="card-body">
                <h3 class="{{ $promedioRentabilidad >= 0 ? 'text-success' : 'text-warning' }} mb-0">
                    {{ $promedioRentabilidad >= 0 ? '+' : '' }}Bs {{ number_format($promedioRentabilidad, 2) }}
                </h3>
                <p class="text-muted mb-0">Rentabilidad Promedio</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card border-0 shadow-sm text-center" data-aos="fade-up" data-aos-delay="300">
            <div class="card-body">
                <h3 class="text-success mb-0">{{ $pedidosGanancia }}</h3>
                <p class="text-muted mb-0">Pedidos con Ganancia</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card border-0 shadow-sm text-center" data-aos="fade-up" data-aos-delay="400">
            <div class="card-body">
                <h3 class="text-danger mb-0">{{ $pedidosPerdida }}</h3>
                <p class="text-muted mb-0">Pedidos con Perdida</p>
            </div>
        </div>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-6">
        <div class="card stat-card border-0 shadow-sm text-center">
            <div class="card-body">
                <h4 class="text-primary mb-0">Bs {{ number_format($totalIngresos, 2) }}</h4>
                <p class="text-muted mb-0">Total Ingresos (Ventas)</p>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card stat-card border-0 shadow-sm text-center">
            <div class="card-body">
                <h4 class="text-danger mb-0">Bs {{ number_format($totalCostos, 2) }}</h4>
                <p class="text-muted mb-0">Total Costos</p>
            </div>
        </div>
    </div>
</div>

<div class="card table-card border-0 shadow-sm" data-aos="fade-up">
    <div class="card-header bg-transparent border-bottom">
        <h5 class="mb-0"><i class="fas fa-list me-2 text-warning"></i> Detalle de Rentabilidad por Pedido</h5>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Pedido</th>
                        <th>Cliente</th>
                        <th>Costo Materiales</th>
                        <th>Costo Piedras</th>
                        <th>Costo Mano Obra</th>
                        <th>Costo Total</th>
                        <th>Precio Venta</th>
                        <th>Rentabilidad</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($rentabilidad as $item)
                    <tr>
                        <td>#{{ $item->id_pedido }}</td>
                        <td class="fw-semibold">{{ $item->pedido->cliente->nombre_completo ?? 'N/A' }}</td>
                        <td>Bs {{ number_format($item->costo_real_materiales, 2) }}</td>
                        <td>Bs {{ number_format($item->costo_real_piedras, 2) }}</td>
                        <td>Bs {{ number_format($item->costo_real_mano_obra, 2) }}</td>
                        <td class="fw-bold">Bs {{ number_format($item->costo_total_real, 2) }}</td>
                        <td>Bs {{ number_format($item->pedido->precio_final_aprobado ?? 0, 2) }}</td>
                        <td class="fw-bold {{ $item->rentabilidad >= 0 ? 'text-success' : 'text-danger' }}">
                            {{ $item->rentabilidad >= 0 ? '+' : '' }}Bs {{ number_format($item->rentabilidad, 2) }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center py-5">No hay datos en el periodo seleccionado</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection