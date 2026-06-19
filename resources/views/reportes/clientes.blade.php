@extends('layouts.app')

@section('title', 'Top Clientes')
@section('header-title', 'Top Clientes')
@section('header-subtitle', 'Ranking de clientes mas frecuentes y valiosos')

@section('content')

<div class="row mb-4">
    <div class="col-md-4">
        <div class="card stat-card border-0 shadow-sm text-center">
            <div class="card-body">
                <h3 class="text-primary mb-0">{{ $totalClientes }}</h3>
                <p class="text-muted mb-0">Total Clientes</p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card stat-card border-0 shadow-sm text-center">
            <div class="card-body">
                <h3 class="text-warning mb-0">{{ $totalPedidos }}</h3>
                <p class="text-muted mb-0">Total Pedidos</p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card stat-card border-0 shadow-sm text-center">
            <div class="card-body">
                <h3 class="text-success mb-0">Bs {{ number_format($promedioGasto, 2) }}</h3>
                <p class="text-muted mb-0">Gasto Promedio Top 10</p>
            </div>
        </div>
    </div>
</div>

@if($topClientes->count() >= 3)
<div class="row mb-5" data-aos="fade-up">
    <div class="col-12">
        <div class="card border-0 shadow-sm">
            <div class="card-body py-4">
                <div class="d-flex justify-content-center align-items-end gap-4 flex-wrap">
                    @for($i = 0; $i < min(3, $topClientes->count()); $i++)
                    @php 
                        $cliente = $topClientes[$i];
                        $medalClass = $i == 0 ? 'gold' : ($i == 1 ? 'silver' : 'bronze');
                        $medalIcon = $i == 0 ? '1' : ($i == 1 ? '2' : '3');
                        $orderClass = $i == 0 ? 'order-2' : ($i == 1 ? 'order-1' : 'order-3');
                    @endphp
                    <div class="text-center {{ $orderClass }}" style="flex: 1; min-width: 150px;">
                        <div class="podium-medal {{ $medalClass }} mx-auto mb-3">
                            <span class="display-4">#{{ $medalIcon }}</span>
                        </div>
                        <h5 class="fw-bold mb-1">{{ $cliente->nombre_completo }}</h5>
                        <p class="text-muted mb-1">{{ $cliente->pedidos_count }} pedidos</p>
                        <h4 class="text-success mb-0">Bs {{ number_format($cliente->pedidos_sum_precio_final_aprobado ?? 0, 2) }}</h4>
                    </div>
                    @endfor
                </div>
            </div>
        </div>
    </div>
</div>
@endif

<div class="card table-card border-0 shadow-sm" data-aos="fade-up">
    <div class="card-header bg-transparent border-bottom">
        <h5 class="mb-0"><i class="fas fa-list me-2 text-warning"></i> Ranking Completo de Clientes</h5>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Cliente</th>
                        <th>Pedidos</th>
                        <th>Total Gastado</th>
                        <th>Promedio por Pedido</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($topClientes as $index => $cliente)
                    <tr>
                        <td>
                            @if($index == 0) 
                                <span class="badge bg-warning">1</span>
                            @elseif($index == 1) 
                                <span class="badge bg-secondary">2</span>
                            @elseif($index == 2) 
                                <span class="badge bg-danger">3</span>
                            @else 
                                #{{ $index + 1 }}
                            @endif
                        </td>
                        <td class="fw-semibold">{{ $cliente->nombre_completo }}</td>
                        <td>{{ $cliente->pedidos_count }} pedidos</td>
                        <td class="fw-bold text-success">Bs {{ number_format($cliente->pedidos_sum_precio_final_aprobado ?? 0, 2) }}</td>
                        <td>Bs {{ number_format(($cliente->pedidos_sum_precio_final_aprobado ?? 0) / ($cliente->pedidos_count ?: 1), 2) }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-5">No hay clientes registrados</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<style>
.podium-medal {
    width: 100px;
    height: 100px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.3s;
}
.podium-medal:hover { transform: scale(1.05); }
.gold { background: linear-gradient(135deg, #ffd700, #ffb300); box-shadow: 0 10px 20px rgba(255,179,0,0.3); }
.silver { background: linear-gradient(135deg, #c0c0c0, #9e9e9e); box-shadow: 0 10px 20px rgba(158,158,158,0.3); }
.bronze { background: linear-gradient(135deg, #cd7f32, #b45309); box-shadow: 0 10px 20px rgba(180,83,9,0.3); }
</style>
@endsection