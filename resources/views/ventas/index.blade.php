@extends('layouts.app')

@section('title', 'Ventas')
@section('header-title', 'Historial de Ventas')
@section('header-subtitle', 'Registro de todas las transacciones')

@section('content')
<div class="row">
    <div class="col-md-4 mb-4">
        <div class="card stat-card border-0 shadow-sm">
            <div class="card-body d-flex align-items-center">
                <div class="stat-icon bg-success bg-opacity-10 rounded-3 p-3 me-3">
                    <i class="fas fa-chart-line fa-2x text-success"></i>
                </div>
                <div>
                    <h3 class="mb-0 fw-bold">Bs {{ number_format($totalVentas, 2) }}</h3>
                    <p class="text-muted mb-0">Ingreso Total</p>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-4">
        <div class="card stat-card border-0 shadow-sm">
            <div class="card-body d-flex align-items-center">
                <div class="stat-icon bg-info bg-opacity-10 rounded-3 p-3 me-3">
                    <i class="fas fa-calendar fa-2x text-info"></i>
                </div>
                <div>
                    <h3 class="mb-0 fw-bold">Bs {{ number_format($ventasMes, 2) }}</h3>
                    <p class="text-muted mb-0">Ventas del Mes</p>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-4">
        <div class="card stat-card border-0 shadow-sm">
            <div class="card-body d-flex align-items-center">
                <div class="stat-icon bg-warning bg-opacity-10 rounded-3 p-3 me-3">
                    <i class="fas fa-receipt fa-2x text-warning"></i>
                </div>
                <div>
                    <h3 class="mb-0 fw-bold">{{ $ventas->total() }}</h3>
                    <p class="text-muted mb-0">Transacciones</p>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card table-card border-0 shadow-sm">
    <div class="card-header bg-transparent border-bottom d-flex justify-content-between align-items-center flex-wrap">
        <h5 class="mb-0"><i class="fas fa-list me-2 text-warning"></i> Lista de Ventas</h5>
        <div class="d-flex gap-2">
            <a href="{{ route('pedidos.create') }}" class="btn btn-sm btn-primary">
                <i class="fas fa-plus me-1"></i> Nuevo Pedido
            </a>
        </div>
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
                        <td><span class="badge bg-dark">#{{ $venta->id_venta }}</span></td>
                        <td>#{{ $venta->id_pedido }}</td>
                        <td class="fw-semibold">{{ $venta->pedido->cliente->nombres ?? 'N/A' }} {{ $venta->pedido->cliente->apellidos ?? '' }}</td>
                        <td class="fw-bold text-success">Bs {{ number_format($venta->precio_venta_final, 2) }}</td>
                        <td><span class="badge bg-info">{{ ucfirst($venta->metodo_pago) }}</span></td>
                        <td>{{ $venta->fecha_venta->format('d/m/Y H:i') }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-5">
                            <i class="fas fa-chart-line fa-3x text-muted mb-3 d-block"></i>
                            <p class="text-muted">No hay ventas registradas</p>
                            <p class="text-muted small">Las ventas se crean automaticamente cuando un pedido se marca como "Entregado"</p>
                            <a href="{{ route('pedidos.create') }}" class="btn btn-primary btn-sm">Crear un pedido</a>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="card-footer bg-transparent">
        {{ $ventas->links() }}
    </div>
</div>

<div class="alert alert-info mt-3">
    <i class="fas fa-info-circle me-2"></i>
    <strong>¿Como registrar una venta?</strong>
    <ol class="mb-0 mt-2">
        <li>1. Cree un pedido en "Pedidos -> Nuevo Pedido"</li>
        <li>2. Edite el pedido y asigne el precio acordado</li>
        <li>3. Cambie el estado del pedido a "Aprobado" -> "En Produccion" -> "Terminado" -> "Entregado"</li>
        <li>4. Cuando el pedido cambie a "Entregado", la venta se crea automaticamente</li>
    </ol>
</div>
@endsection