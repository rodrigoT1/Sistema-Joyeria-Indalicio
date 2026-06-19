@extends('layouts.app')

@section('title', 'Minerales')
@section('header-title', 'Catalogo de Minerales')
@section('header-subtitle', 'Gestiona metales preciosos y aleaciones')

@section('content')
<div class="row">
    <div class="col-md-4 mb-4">
        <div class="card stat-card border-0 shadow-sm" data-aos="fade-up" data-aos-delay="100">
            <div class="card-body d-flex align-items-center">
                <div class="stat-icon bg-warning bg-opacity-10 rounded-3 p-3 me-3">
                    <i class="fas fa-gem fa-2x text-warning"></i>
                </div>
                <div>
                    <h3 class="mb-0 fw-bold">{{ $minerales->total() }}</h3>
                    <p class="text-muted mb-0">Total Minerales</p>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-4">
        <div class="card stat-card border-0 shadow-sm" data-aos="fade-up" data-aos-delay="200">
            <div class="card-body d-flex align-items-center">
                <div class="stat-icon bg-success bg-opacity-10 rounded-3 p-3 me-3">
                    <i class="fas fa-chart-line fa-2x text-success"></i>
                </div>
                <div>
                    <h3 class="mb-0 fw-bold">{{ number_format(\App\Models\Mineral::sum('stock_gramos'), 2) }} g</h3>
                    <p class="text-muted mb-0">Stock Total</p>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-4">
        <div class="card stat-card border-0 shadow-sm" data-aos="fade-up" data-aos-delay="300">
            <div class="card-body d-flex align-items-center">
                <div class="stat-icon bg-danger bg-opacity-10 rounded-3 p-3 me-3">
                    <i class="fas fa-exclamation-triangle fa-2x text-danger"></i>
                </div>
                <div>
                    <h3 class="mb-0 fw-bold">{{ \App\Models\Mineral::where('stock_gramos', '<', 50)->count() }}</h3>
                    <p class="text-muted mb-0">Stock bajo</p>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card table-card border-0 shadow-sm" data-aos="fade-up">
    <div class="card-header bg-transparent border-bottom d-flex justify-content-between align-items-center flex-wrap">
        <h5 class="mb-0"><i class="fas fa-list me-2 text-warning"></i> Lista de Minerales</h5>
        <div class="d-flex gap-2 mt-2 mt-sm-0">
            <form method="GET" action="{{ route('minerales.index') }}" class="d-flex gap-2">
                <input type="text" name="search" placeholder="Buscar mineral..." value="{{ $search ?? '' }}" class="form-control form-control-sm" style="width: 250px;">
                <button type="submit" class="btn btn-sm btn-warning"><i class="fas fa-search"></i></button>
                @if($search ?? '')
                <a href="{{ route('minerales.index') }}" class="btn btn-sm btn-secondary">Limpiar</a>
                @endif
            </form>
            <a href="{{ route('minerales.create') }}" class="btn btn-sm btn-primary"><i class="fas fa-plus"></i> Nuevo Mineral</a>
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Mineral</th>
                        <th>Pureza</th>
                        <th>Precio/g</th>
                        <th>Stock (g)</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($minerales as $mineral)
                    <tr>
                        <td>#{{ $mineral->id_mineral }}</td>
                        <td class="fw-semibold">{{ $mineral->nombre_mineral }}</td>
                        <td>{{ $mineral->pureza_quilates ? $mineral->pureza_quilates . 'k' : '-' }}</td>
                        <td>Bs {{ number_format($mineral->precio_por_gramo_actual, 2) }}</td>
                        <td>
                            {{ number_format($mineral->stock_gramos, 2) }} g
                            <div class="progress mt-1" style="height: 5px;">
                                <div class="progress-bar {{ $mineral->stock_gramos < 50 ? 'bg-danger' : 'bg-success' }}" style="width: {{ min(100, ($mineral->stock_gramos / 200) * 100) }}%"></div>
                            </div>
                        </td>
                        <td>
                            @if($mineral->stock_gramos < 50)
                            <span class="badge bg-warning">Stock Bajo</span>
                            @else
                            <span class="badge bg-success">En stock</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('minerales.edit', $mineral->id_mineral) }}" class="btn btn-sm btn-outline-primary me-1">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('minerales.destroy', $mineral->id_mineral) }}" method="POST" style="display: inline-block;" onsubmit="return confirm('¿Eliminar este mineral?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-5">
                            <i class="fas fa-gem fa-3x text-muted mb-3 d-block"></i>
                            <p class="text-muted">No hay minerales registrados</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="card-footer bg-transparent">
        {{ $minerales->links() }}
    </div>
</div>
@endsection