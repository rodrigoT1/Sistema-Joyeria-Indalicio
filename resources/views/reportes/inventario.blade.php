@extends('layouts.app')

@section('title', 'Reporte de Inventario')
@section('header-title', 'Reporte de Inventario')
@section('header-subtitle', 'Control de stock de minerales y piedras')

@section('content')

<div class="row mb-4">
    <div class="col-md-3">
        <div class="card stat-card border-0 shadow-sm text-center" data-aos="fade-up" data-aos-delay="100">
            <div class="card-body">
                <h3 class="text-primary mb-0">{{ number_format($stockTotal, 2) }} g</h3>
                <p class="text-muted mb-0">Stock Total Minerales</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card border-0 shadow-sm text-center" data-aos="fade-up" data-aos-delay="200">
            <div class="card-body">
                <h3 class="text-warning mb-0">{{ $mineralesBajoStock->count() }}</h3>
                <p class="text-muted mb-0">Minerales con Stock Bajo</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card border-0 shadow-sm text-center" data-aos="fade-up" data-aos-delay="300">
            <div class="card-body">
                <h3 class="text-info mb-0">{{ $stockPiedrasTotal }}</h3>
                <p class="text-muted mb-0">Unidades de Piedras</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card border-0 shadow-sm text-center" data-aos="fade-up" data-aos-delay="400">
            <div class="card-body">
                <h3 class="text-success mb-0">Bs {{ number_format($valorInventario + $valorInventarioPiedras, 2) }}</h3>
                <p class="text-muted mb-0">Valor Total Inventario</p>
            </div>
        </div>
    </div>
</div>

@if($mineralesBajoStock->count() > 0)
<div class="card border-0 shadow-sm mb-4" data-aos="fade-up">
    <div class="card-header bg-transparent border-bottom">
        <h5 class="mb-0 text-warning"><i class="fas fa-exclamation-triangle me-2"></i> Alertas de Inventario Bajo</h5>
    </div>
    <div class="card-body">
        @foreach($mineralesBajoStock as $mineral)
        <div class="alert alert-warning d-flex justify-content-between align-items-center mb-2">
            <div>
                <strong>{{ $mineral->nombre_mineral }}</strong>
                <div class="small">{{ $mineral->pureza_quilates ? $mineral->pureza_quilates . 'k' : '' }}</div>
            </div>
            <div>
                <span class="fw-bold">{{ number_format($mineral->stock_gramos, 2) }} gramos</span>
                <span class="ms-3 text-danger">Stock minimo: {{ number_format($mineral->stock_minimo ?? 50, 2) }} g</span>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endif

<div class="card table-card border-0 shadow-sm mb-4" data-aos="fade-up">
    <div class="card-header bg-transparent border-bottom">
        <h5 class="mb-0"><i class="fas fa-gem me-2 text-warning"></i> Inventario de Minerales</h5>
        <div class="mt-2">
            <a href="{{ route('reportes.exportar', ['tipo' => 'inventario']) }}" class="btn btn-sm btn-success">
                <i class="fas fa-file-excel me-1"></i> Exportar CSV
            </a>
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Mineral</th>
                        <th>Categoria</th>
                        <th>Pureza</th>
                        <th>Precio/g</th>
                        <th>Stock (g)</th>
                        <th>Valor Total</th>
                        <th>Estado</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($minerales as $mineral)
                    <tr>
                        <td class="fw-semibold">{{ $mineral->nombre_mineral }}</td>
                        <td>{{ $mineral->categoria->nombre_categoria ?? '-' }}</td>
                        <td>{{ $mineral->pureza_quilates ? $mineral->pureza_quilates . 'k' : '-' }}</td>
                        <td>Bs {{ number_format($mineral->precio_por_gramo_actual, 2) }}</td>
                        <td>
                            {{ number_format($mineral->stock_gramos, 2) }} g
                            <div class="progress mt-1" style="height: 6px;">
                                <div class="progress-bar {{ $mineral->stock_gramos < 50 ? 'bg-warning' : 'bg-success' }}" style="width: {{ min(100, ($mineral->stock_gramos / 200) * 100) }}%"></div>
                            </div>
                        </td>
                        <td>Bs {{ number_format($mineral->stock_gramos * $mineral->precio_por_gramo_actual, 2) }}</td>
                        <td>
                            @if($mineral->stock_gramos < 50)
                            <span class="badge bg-warning">Stock Bajo</span>
                            @else
                            <span class="badge bg-success">En stock</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="7" class="text-center py-5">No hay minerales registrados</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="card table-card border-0 shadow-sm" data-aos="fade-up">
    <div class="card-header bg-transparent border-bottom">
        <h5 class="mb-0"><i class="fas fa-diamond me-2 text-warning"></i> Inventario de Piedras Preciosas</h5>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Piedra</th>
                        <th>Categoria</th>
                        <th>Precio/ct</th>
                        <th>Stock</th>
                        <th>Valor Estimado</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($piedras as $piedra)
                    <tr>
                        <td class="fw-semibold">{{ $piedra->nombre_piedra }} <i class="fas fa-gem text-warning"></i></td>
                        <td>{{ $piedra->categoria->nombre_categoria ?? '-' }}</td>
                        <td>Bs {{ number_format($piedra->precio_por_quilate_actual, 2) }} /ct</td>
                        <td>{{ $piedra->stock_unidades }} unidades</td>
                        <td>Bs {{ number_format($piedra->stock_unidades * ($piedra->precio_por_quilate_actual * 0.2), 2) }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="text-center py-5">No hay piedras registradas</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection