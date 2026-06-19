@extends('layouts.app')

@section('title', 'Producción')
@section('header-title', 'Gestión de Producción')
@section('header-subtitle', 'Seguimiento de pedidos en fabricación')

@section('content')
<div class="row">
    <div class="col-md-3 mb-4">
        <div class="card stat-card border-0 shadow-sm text-center">
            <div class="card-body">
                <div class="stat-icon bg-info bg-opacity-10 rounded-circle p-3 d-inline-block mb-3">
                    <i class="fas fa-clock fa-2x text-info"></i>
                </div>
                <h3 class="mb-0 fw-bold">{{ $stats['aprobados'] ?? 0 }}</h3>
                <p class="text-muted mb-0">Pendientes</p>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-4">
        <div class="card stat-card border-0 shadow-sm text-center">
            <div class="card-body">
                <div class="stat-icon bg-warning bg-opacity-10 rounded-circle p-3 d-inline-block mb-3">
                    <i class="fas fa-cogs fa-2x text-warning"></i>
                </div>
                <h3 class="mb-0 fw-bold">{{ $stats['en_produccion'] ?? 0 }}</h3>
                <p class="text-muted mb-0">En Producción</p>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-4">
        <div class="card stat-card border-0 shadow-sm text-center">
            <div class="card-body">
                <div class="stat-icon bg-success bg-opacity-10 rounded-circle p-3 d-inline-block mb-3">
                    <i class="fas fa-check-double fa-2x text-success"></i>
                </div>
                <h3 class="mb-0 fw-bold">{{ $stats['terminados'] ?? 0 }}</h3>
                <p class="text-muted mb-0">Terminados</p>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-4">
        <div class="card stat-card border-0 shadow-sm text-center">
            <div class="card-body">
                <div class="stat-icon bg-primary bg-opacity-10 rounded-circle p-3 d-inline-block mb-3">
                    <i class="fas fa-truck fa-2x text-primary"></i>
                </div>
                <h3 class="mb-0 fw-bold">{{ $stats['entregados_hoy'] ?? 0 }}</h3>
                <p class="text-muted mb-0">Entregados Hoy</p>
            </div>
        </div>
    </div>
</div>

<div class="card table-card border-0 shadow-sm">
    <div class="card-header bg-transparent border-bottom">
        <h5 class="mb-0"><i class="fas fa-list me-2 text-warning"></i> Pedidos en Producción</h5>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle">
                <thead class="table-light">
                    <tr><th>ID</th><th>Cliente</th><th>Tipo</th><th>Estado</th><th>Precio</th><th>Acciones</th></tr>
                </thead>
                <tbody>
                    @forelse($pedidosProduccion as $pedido)
                    <tr id="pedido-{{ $pedido->id_pedido }}">
                        <td><span class="badge bg-dark">#{{ $pedido->id_pedido }}</span></td>
                        <td>{{ $pedido->cliente->nombres ?? 'N/A' }} {{ $pedido->cliente->apellidos ?? '' }}</td>
                        <td>{{ $pedido->tipoJoya->nombre_tipo ?? '-' }}</td>
                        <td>
                            <span class="badge estado-badge-{{ $pedido->id_pedido }} 
                                @if($pedido->estado == 'aprobado') bg-info
                                @elseif($pedido->estado == 'en_produccion') bg-warning
                                @elseif($pedido->estado == 'terminado') bg-success
                                @endif">
                                {{ $pedido->getEstadoNombreAttribute() }}
                            </span>
                        </td>
                        <td>Bs {{ number_format($pedido->precio_final_aprobado ?? 0, 2) }}</td>
                        <td>
                            @if($pedido->estado == 'aprobado')
                            <button onclick="cambiarEstado({{ $pedido->id_pedido }}, 'en_produccion')" class="btn btn-sm btn-warning">Iniciar</button>
                            @endif
                            @if($pedido->estado == 'en_produccion')
                            <button onclick="cambiarEstado({{ $pedido->id_pedido }}, 'terminado')" class="btn btn-sm btn-success">Terminar</button>
                            @endif
                            @if($pedido->estado == 'terminado')
                            <button onclick="cambiarEstado({{ $pedido->id_pedido }}, 'entregado')" class="btn btn-sm btn-primary">Entregar</button>
                            @endif
                            <a href="{{ route('produccion.pesosReales', $pedido->id_pedido) }}" class="btn btn-sm btn-secondary">Costos</a>
                            <a href="{{ route('pedidos.show', $pedido->id_pedido) }}" class="btn btn-sm btn-info">Ver</a>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="text-center py-5">No hay pedidos en producción</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
function cambiarEstado(id, estado) {
    fetch('/produccion/' + id + '/estado', {
        method: 'PUT',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json'
        },
        body: JSON.stringify({ estado: estado })
    })
    .then(response => response.json())
    .then(data => {
        if(data.success) {
            location.reload();
        } else {
            alert('Error: ' + data.message);
        }
    })
    .catch(error => {
        alert('Error de conexion');
    });
}
</script>
@endsection