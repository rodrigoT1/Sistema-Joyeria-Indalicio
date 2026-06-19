@extends('layouts.app')

@section('title', 'Pedidos')
@section('header-title', 'Gestion de Pedidos')
@section('header-subtitle', 'Lista de pedidos personalizados')

@section('content')
<div class="row">
    <div class="col-md-4 mb-4">
        <div class="card stat-card border-0 shadow-sm">
            <div class="card-body d-flex align-items-center">
                <div class="stat-icon bg-warning bg-opacity-10 rounded-3 p-3 me-3">
                    <i class="fas fa-shopping-cart fa-2x text-warning"></i>
                </div>
                <div>
                    <h3 class="mb-0 fw-bold">{{ $pedidos->total() }}</h3>
                    <p class="text-muted mb-0">Total Pedidos</p>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-4">
        <div class="card stat-card border-0 shadow-sm">
            <div class="card-body d-flex align-items-center">
                <div class="stat-icon bg-info bg-opacity-10 rounded-3 p-3 me-3">
                    <i class="fas fa-clock fa-2x text-info"></i>
                </div>
                <div>
                    <h3 class="mb-0 fw-bold">{{ \App\Models\Pedido::where('estado', 'en_produccion')->count() }}</h3>
                    <p class="text-muted mb-0">En Produccion</p>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-4">
        <div class="card stat-card border-0 shadow-sm">
            <div class="card-body d-flex align-items-center">
                <div class="stat-icon bg-success bg-opacity-10 rounded-3 p-3 me-3">
                    <i class="fas fa-check-circle fa-2x text-success"></i>
                </div>
                <div>
                    <h3 class="mb-0 fw-bold">{{ \App\Models\Pedido::where('estado', 'entregado')->count() }}</h3>
                    <p class="text-muted mb-0">Entregados</p>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card table-card border-0 shadow-sm">
    <div class="card-header bg-transparent border-bottom d-flex justify-content-between align-items-center flex-wrap">
        <h5 class="mb-0"><i class="fas fa-list me-2 text-warning"></i> Lista de Pedidos</h5>
        <div class="d-flex gap-2 mt-2 mt-sm-0">
            <form method="GET" action="{{ route('pedidos.index') }}" class="d-flex gap-2">
                <input type="text" name="search" placeholder="Buscar por ID o cliente..." value="{{ $search ?? '' }}" class="form-control form-control-sm" style="width: 250px;">
                <button type="submit" class="btn btn-sm btn-warning"><i class="fas fa-search"></i> Buscar</button>
                @if($search ?? '')
                <a href="{{ route('pedidos.index') }}" class="btn btn-sm btn-secondary">Limpiar</a>
                @endif
            </form>
            <a href="{{ route('pedidos.create') }}" class="btn btn-sm btn-primary"><i class="fas fa-plus"></i> Nuevo Pedido</a>
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Cliente</th>
                        <th>Tipo</th>
                        <th>Estado</th>
                        <th>Precio</th>
                        <th>Fecha</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pedidos as $pedido)
                    <tr>
                        <td><span class="badge bg-dark">#{{ $pedido->id_pedido }}</span></td>
                        <td class="fw-semibold">{{ $pedido->cliente->nombres ?? 'N/A' }} {{ $pedido->cliente->apellidos ?? '' }}</td>
                        <td>{{ $pedido->tipoJoya->nombre_tipo ?? '-' }}</td>
                        <td>
                            <span class="badge 
                                @if($pedido->estado == 'cotizado') bg-warning
                                @elseif($pedido->estado == 'aprobado') bg-info
                                @elseif($pedido->estado == 'en_produccion') bg-danger
                                @elseif($pedido->estado == 'terminado') bg-success
                                @else bg-secondary @endif">
                                {{ $pedido->getEstadoNombreAttribute() }}
                            </span>
                        </td>
                        <td class="fw-bold text-success">
                            Bs {{ number_format($pedido->precio_final_aprobado ?? ($pedido->precio_estimado_ml ?? 0), 2) }}
                        </td>
                        <td>{{ $pedido->fecha_cotizacion ? date('d/m/Y', strtotime($pedido->fecha_cotizacion)) : '-' }}</td>
                        <td>
                            <div class="btn-group btn-group-sm">
                                <a href="{{ route('pedidos.show', $pedido->id_pedido) }}" class="btn btn-outline-primary" title="Ver detalle">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('pedidos.edit', $pedido->id_pedido) }}" class="btn btn-outline-warning" title="Editar precio">
                                    <i class="fas fa-edit"></i>
                                </a>
                                @if(Auth::user()->isAdmin() && !$pedido->venta)
                                <form action="{{ route('pedidos.destroy', $pedido->id_pedido) }}" method="POST" style="display: inline-block;" onsubmit="return confirm('¿Eliminar este pedido?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger" title="Eliminar">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-5">
                            <i class="fas fa-box-open fa-3x text-muted mb-3 d-block"></i>
                            <p class="text-muted">No hay pedidos registrados</p>
                            <a href="{{ route('pedidos.create') }}" class="btn btn-primary btn-sm">Crear primer pedido</a>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="card-footer bg-transparent">
        {{ $pedidos->links() }}
    </div>
</div>

<script>
function eliminarPedido(id) {
    if(confirm('¿Esta seguro de eliminar este pedido?')) {
        document.getElementById('form-delete-' + id).submit();
    }
}
</script>
@endsection