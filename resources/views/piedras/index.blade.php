@extends('layouts.app')

@section('title', 'Piedras Preciosas')
@section('header-title', 'Piedras Preciosas')
@section('header-subtitle', 'Catalogo de piedras preciosas y semipreciosas')

@section('content')
<div class="row">
    <div class="col-md-4 mb-4">
        <div class="card stat-card border-0 shadow-sm" data-aos="fade-up" data-aos-delay="100">
            <div class="card-body d-flex align-items-center">
                <div class="stat-icon bg-warning bg-opacity-10 rounded-3 p-3 me-3">
                    <i class="fas fa-diamond fa-2x text-warning"></i>
                </div>
                <div>
                    <h3 class="mb-0 fw-bold">{{ $piedras->total() }}</h3>
                    <p class="text-muted mb-0">Total Piedras</p>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-4">
        <div class="card stat-card border-0 shadow-sm" data-aos="fade-up" data-aos-delay="200">
            <div class="card-body d-flex align-items-center">
                <div class="stat-icon bg-info bg-opacity-10 rounded-3 p-3 me-3">
                    <i class="fas fa-star fa-2x text-info"></i>
                </div>
                <div>
                    <h3 class="mb-0 fw-bold">{{ $piedras->sum('stock_unidades') }}</h3>
                    <p class="text-muted mb-0">Unidades en Stock</p>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-4">
        <div class="card stat-card border-0 shadow-sm" data-aos="fade-up" data-aos-delay="300">
            <div class="card-body d-flex align-items-center">
                <div class="stat-icon bg-success bg-opacity-10 rounded-3 p-3 me-3">
                    <i class="fas fa-chart-line fa-2x text-success"></i>
                </div>
                <div>
                    <h3 class="mb-0 fw-bold">{{ number_format($piedras->avg('precio_por_quilate_actual'), 2) }}</h3>
                    <p class="text-muted mb-0">Precio Promedio/ct</p>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card table-card border-0 shadow-sm" data-aos="fade-up">
    <div class="card-header bg-transparent border-bottom d-flex justify-content-between align-items-center flex-wrap">
        <h5 class="mb-0"><i class="fas fa-list me-2 text-warning"></i> Lista de Piedras Preciosas</h5>
        <div class="d-flex gap-2 mt-2 mt-sm-0">
            <form method="GET" action="{{ route('piedras.index') }}" class="d-flex gap-2">
                <input type="text" name="search" placeholder="Buscar piedra..." value="{{ $search ?? '' }}" class="form-control form-control-sm" style="width: 250px;">
                <button type="submit" class="btn btn-sm btn-warning"><i class="fas fa-search"></i></button>
                @if($search ?? '')
                <a href="{{ route('piedras.index') }}" class="btn btn-sm btn-secondary">Limpiar</a>
                @endif
            </form>
            <a href="{{ route('piedras.create') }}" class="btn btn-sm btn-primary"><i class="fas fa-plus"></i> Nueva Piedra</a>
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Categoria</th>
                        <th>Precio/ct</th>
                        <th>Stock</th>
                        <th>Talla</th>
                        <th>Color</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($piedras as $piedra)
                    <tr>
                        <td>#{{ $piedra->id_piedra }}</td>
                        <td class="fw-semibold">{{ $piedra->nombre_piedra }} <i class="fas fa-gem text-warning"></i></td>
                        <td>{{ $piedra->categoria->nombre_categoria ?? '-' }}</td>
                        <td>Bs {{ number_format($piedra->precio_por_quilate_actual, 2) }} /ct</td>
                        <td>{{ $piedra->stock_unidades }} uds.</td>
                        <td>{{ $piedra->talla ?? '-' }}</td>
                        <td><span class="badge" style="background: {{ $piedra->color ?? '#6c757d' }};">{{ $piedra->color ?? '-' }}</span></td>
                        <td>
                            <a href="{{ route('piedras.edit', $piedra->id_piedra) }}" class="btn btn-sm btn-outline-primary me-1">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('piedras.destroy', $piedra->id_piedra) }}" method="POST" style="display: inline-block;" onsubmit="return confirm('¿Eliminar esta piedra?');">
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
                        <td colspan="8" class="text-center py-5">
                            <i class="fas fa-diamond fa-3x text-muted mb-3 d-block"></i>
                            <p class="text-muted">No hay piedras registradas</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="card-footer bg-transparent">
        {{ $piedras->links() }}
    </div>
</div>
@endsection