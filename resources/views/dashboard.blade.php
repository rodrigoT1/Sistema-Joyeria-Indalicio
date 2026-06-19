@extends('layouts.app')

@section('title', 'Dashboard')
@section('header-title', '✨ Dashboard')
@section('header-subtitle', 'Bienvenido de vuelta, ' . Auth::user()->nombres)

@section('content')
<div class="row">
    <div class="col-12 mb-4">
        <div class="card bg-gradient text-white" style="background: linear-gradient(135deg, var(--vino), var(--vino-oscuro)); border: none; border-radius: 20px;">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center flex-wrap">
                    <div>
                        <h2 class="text-white mb-2"><i class="fas fa-gem me-2"></i> {{ Auth::user()->nombres }} {{ Auth::user()->apellidos }}</h2>
                        <p class="text-white-50 mb-0">Bienvenido a su sistema de gestión inteligente</p>
                    </div>
                    <div class="mt-3 mt-sm-0">
                        <div class="bg-white bg-opacity-20 rounded-pill px-4 py-2">
                            <i class="fas fa-chart-line me-2"></i>
                            <span id="liveClock" class="fw-bold"></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="card stat-card" data-aos="fade-up" data-aos-delay="100">
            <div class="d-flex align-items-center">
                <div class="stat-icon bg-warning bg-opacity-10 me-3"><i class="fas fa-users text-warning fa-2x"></i></div>
                <div><h3 class="mb-0 fw-bold">{{ $totalClientes }}</h3><p class="text-muted mb-0">Clientes Registrados</p></div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card" data-aos="fade-up" data-aos-delay="200">
            <div class="d-flex align-items-center">
                <div class="stat-icon bg-info bg-opacity-10 me-3"><i class="fas fa-shopping-cart text-info fa-2x"></i></div>
                <div><h3 class="mb-0 fw-bold">{{ $totalPedidos }}</h3><p class="text-muted mb-0">Pedidos Totales</p></div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card" data-aos="fade-up" data-aos-delay="300">
            <div class="d-flex align-items-center">
                <div class="stat-icon bg-success bg-opacity-10 me-3"><i class="fas fa-chart-line text-success fa-2x"></i></div>
                <div><h3 class="mb-0 fw-bold">Bs {{ number_format($ventasMes, 2) }}</h3><p class="text-muted mb-0">Ventas del Mes</p></div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card" data-aos="fade-up" data-aos-delay="400">
            <div class="d-flex align-items-center">
                <div class="stat-icon bg-danger bg-opacity-10 me-3"><i class="fas fa-dollar-sign text-danger fa-2x"></i></div>
                <div><h3 class="mb-0 fw-bold">Bs {{ number_format($ingresoTotal, 2) }}</h3><p class="text-muted mb-0">Ingreso Total</p></div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-md-6">
        <div class="card table-card" data-aos="fade-right">
            <div class="card-header bg-transparent border-bottom d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="fas fa-history me-2 text-warning"></i> Últimos Pedidos</h5>
                <a href="{{ route('pedidos.index') }}" class="btn btn-sm btn-warning">Ver todos <i class="fas fa-arrow-right ms-1"></i></a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr><th>ID</th><th>Cliente</th><th>Estado</th><th>Precio</th></tr>
                        </thead>
                        <tbody>
                            @forelse($ultimosPedidos as $pedido)
                            <tr>
                                <td>#{{ $pedido->id_pedido }}</td>
                                <td>{{ $pedido->cliente->nombres ?? 'N/A' }} {{ $pedido->cliente->apellidos ?? '' }}</td>
                                <td><span class="status-badge status-{{ $pedido->estado }}">{{ $pedido->getEstadoNombreAttribute() }}</span></td>
                                <td>Bs {{ number_format($pedido->getPrecioFinalAttribute() ?? 0, 2) }}</td>
                            </tr>
                            @empty
                            <tr><td colspan="4" class="text-center py-4">No hay pedidos</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card table-card" data-aos="fade-left">
            <div class="card-header bg-transparent border-bottom">
                <h5 class="mb-0"><i class="fas fa-trophy me-2 text-warning"></i> Top Clientes</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr><th>Cliente</th><th>Pedidos</th><th>Total</th></tr>
                        </thead>
                        <tbody>
                            @forelse($topClientes as $index => $cliente)
                            <tr>
                                <td>
                                    @if($index == 0) 🥇
                                    @elseif($index == 1) 🥈
                                    @elseif($index == 2) 🥉
                                    @else #{{ $index+1 }}
                                    @endif
                                    {{ $cliente->nombres }} {{ $cliente->apellidos }}
                                </td>
                                <td>{{ $cliente->pedidos_count }} pedidos</td>
                                <td class="fw-bold text-success">Bs {{ number_format($cliente->pedidos_sum_precio_final_aprobado ?? 0, 2) }}</td>
                            </tr>
                            @empty
                            <tr><td colspan="3" class="text-center py-4">No hay datos</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-md-6">
        <div class="card table-card" data-aos="fade-right">
            <div class="card-header bg-transparent border-bottom">
                <h5 class="mb-0"><i class="fas fa-chart-pie me-2 text-warning"></i> Distribución de Pedidos</h5>
            </div>
            <div class="card-body">
                <canvas id="estadosChart" style="max-height: 300px;"></canvas>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card table-card" data-aos="fade-left">
            <div class="card-header bg-transparent border-bottom">
                <h5 class="mb-0"><i class="fas fa-chart-line me-2 text-warning"></i> Evolución de Ventas</h5>
            </div>
            <div class="card-body">
                <canvas id="ventasChart" style="max-height: 300px;"></canvas>
            </div>
        </div>
    </div>
</div>

@if(count($mineralesBajoStock) > 0)
<div class="row mt-4">
    <div class="col-12">
        <div class="card table-card border-warning" data-aos="zoom-in">
            <div class="card-header bg-transparent border-bottom">
                <h5 class="mb-0 text-warning"><i class="fas fa-exclamation-triangle me-2"></i> Alertas de Inventario</h5>
            </div>
            <div class="card-body">
                @foreach($mineralesBajoStock as $mineral)
                <div class="alert alert-warning d-flex justify-content-between align-items-center mb-2">
                    <span><strong>{{ $mineral->nombre_mineral }}</strong> - Stock: {{ number_format($mineral->stock_gramos, 2) }} gramos</span>
                    <button class="btn btn-sm btn-warning" onclick="alert('Reabastecimiento solicitado')">Reabastecer</button>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endif

<script>
function updateClock() {
    var now = new Date();
    var options = { hour: '2-digit', minute: '2-digit', second: '2-digit', day: 'numeric', month: 'short', year: 'numeric' };
    document.getElementById('liveClock').innerHTML = now.toLocaleDateString('es-ES', options);
}
setInterval(updateClock, 1000);
updateClock();

var estadosData = @json($pedidosPorEstado);
if (document.getElementById('estadosChart') && estadosData.length) {
    new Chart(document.getElementById('estadosChart'), {
        type: 'doughnut',
        data: {
            labels: estadosData.map(i => ({cotizado:'Cotizado',aprobado:'Aprobado',en_produccion:'En Producción',terminado:'Terminado',entregado:'Entregado'}[i.estado] || i.estado)),
            datasets: [{ data: estadosData.map(i => i.total), backgroundColor: ['#ff9800','#2196f3','#e91e63','#4caf50','#00bcd4'], borderWidth: 0 }]
        },
        options: { responsive: true, maintainAspectRatio: true, cutout: '60%' }
    });
}

var ventasData = @json($ventasPorMes);
if (document.getElementById('ventasChart') && ventasData.length) {
    var meses = ['Ene','Feb','Mar','Abr','May','Jun','Jul','Ago','Sep','Oct','Nov','Dic'];
    new Chart(document.getElementById('ventasChart'), {
        type: 'line',
        data: {
            labels: ventasData.map(i => { var parts = i.mes.split('-'); return meses[parseInt(parts[1])-1] + ' ' + parts[0]; }),
            datasets: [{ label: 'Ventas (Bs)', data: ventasData.map(i => i.total), borderColor: '#D4AF37', backgroundColor: 'rgba(212,175,55,0.1)', borderWidth: 3, fill: true, tension: 0.4 }]
        },
        options: { responsive: true, maintainAspectRatio: true }
    });
}
</script>
@endsection