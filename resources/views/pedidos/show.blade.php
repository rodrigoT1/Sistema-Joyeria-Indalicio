@extends('layouts.app')

@section('title', 'Detalle del Pedido')
@section('header-title', 'Detalle del Pedido')
@section('header-subtitle', 'Pedido #' . $pedido->id_pedido)

@section('content')
<div class="row">
    <div class="col-lg-8">
        <div class="card table-card border-0 shadow-sm mb-4" data-aos="fade-up">
            <div class="card-header bg-transparent border-bottom">
                <h5 class="mb-0"><i class="fas fa-info-circle me-2 text-warning"></i> Informacion del Pedido</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="text-muted small">Cliente</label>
                        <p class="fw-semibold mb-0">{{ $pedido->cliente->nombres ?? 'N/A' }} {{ $pedido->cliente->apellidos ?? '' }}</p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="text-muted small">Tipo de Joya</label>
                        <p class="fw-semibold mb-0">{{ $pedido->tipoJoya->nombre_tipo ?? '-' }}</p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="text-muted small">Complejidad</label>
                        <p class="fw-semibold mb-0">{{ ucfirst($pedido->complejidad->nombre_complejidad ?? '-') }}</p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="text-muted small">Medidas</label>
                        <p class="fw-semibold mb-0">{{ $pedido->medidas ?? '-' }}</p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="text-muted small">Fecha Cotizacion</label>
                        <p class="fw-semibold mb-0">{{ $pedido->fecha_cotizacion ? date('d/m/Y H:i', strtotime($pedido->fecha_cotizacion)) : '-' }}</p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="text-muted small">Fecha Entrega</label>
                        <p class="fw-semibold mb-0">{{ $pedido->fecha_entrega_prometida ? date('d/m/Y', strtotime($pedido->fecha_entrega_prometida)) : '-' }}</p>
                    </div>
                    <div class="col-12 mb-3">
                        <label class="text-muted small">Observaciones</label>
                        <p class="fw-semibold mb-0">{{ $pedido->observaciones ?? '-' }}</p>
                    </div>
                    <div class="col-12">
                        <label class="text-muted small">Estado</label>
                        <div>
                            <span class="badge 
                                @if($pedido->estado == 'cotizado') bg-warning
                                @elseif($pedido->estado == 'aprobado') bg-info
                                @elseif($pedido->estado == 'en_produccion') bg-danger
                                @elseif($pedido->estado == 'terminado') bg-success
                                @else bg-secondary @endif mt-1">
                                {{ $pedido->getEstadoNombreAttribute() }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        @if($pedido->aleaciones && $pedido->aleaciones->count() > 0)
        <div class="card table-card border-0 shadow-sm mb-4" data-aos="fade-up" data-aos-delay="100">
            <div class="card-header bg-transparent border-bottom">
                <h5 class="mb-0"><i class="fas fa-flask me-2 text-warning"></i> Composicion de Aleacion</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr><th>Mineral</th><th>Porcentaje</th><th>Valor Estimado</th></tr>
                        </thead>
                        <tbody>
                            @foreach($pedido->aleaciones as $aleacion)
                            <tr>
                                <td>{{ $aleacion->mineral->nombre_mineral ?? '-' }}</td>
                                <td>{{ $aleacion->porcentaje }}%</td>
                                <td>Bs {{ number_format(($aleacion->porcentaje / 100) * ($pedido->precio_estimado_ml ?? 0), 2) }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        @endif
        
        @if($pedido->piedras && $pedido->piedras->count() > 0)
        <div class="card table-card border-0 shadow-sm mb-4" data-aos="fade-up" data-aos-delay="200">
            <div class="card-header bg-transparent border-bottom">
                <h5 class="mb-0"><i class="fas fa-gem me-2 text-warning"></i> Piedras Preciosas</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr><th>Piedra</th><th>Peso (quilates)</th><th>Precio Estimado</th></tr>
                        </thead>
                        <tbody>
                            @foreach($pedido->piedras as $piedra)
                            <tr>
                                <td>{{ $piedra->piedra->nombre_piedra ?? '-' }}</td>
                                <td>{{ $piedra->peso_quilates }} ct</td>
                                <td>Bs {{ number_format($piedra->precio_estimado, 2) }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        @endif
    </div>
    
    <div class="col-lg-4">
        <div class="card table-card border-0 shadow-sm mb-4" data-aos="fade-left">
            <div class="card-header bg-transparent border-bottom">
                <h5 class="mb-0"><i class="fas fa-chart-line me-2 text-warning"></i> Informacion de Precios</h5>
            </div>
            <div class="card-body">
                <div class="mb-3 text-center p-3 bg-light rounded-3">
                    <label class="text-muted small">Precio Estimado por IA</label>
                    <h3 class="text-primary mb-0">Bs {{ number_format($pedido->precio_estimado_ml ?? 0, 2) }}</h3>
                </div>
                <div class="mb-3 text-center p-3 bg-light rounded-3">
                    <label class="text-muted small">Precio Final Aprobado</label>
                    <h3 class="text-success mb-0">Bs {{ number_format($pedido->precio_final_aprobado ?? 0, 2) }}</h3>
                </div>
                @if($pedido->costoReal)
                <div class="mb-3 text-center p-3 bg-{{ $pedido->costoReal->rentabilidad >= 0 ? 'success' : 'danger' }} bg-opacity-10 rounded-3">
                    <label class="text-muted small">Rentabilidad</label>
                    <h3 class="{{ $pedido->costoReal->rentabilidad >= 0 ? 'text-success' : 'text-danger' }} mb-0">
                        {{ $pedido->costoReal->rentabilidad >= 0 ? '+' : '' }}Bs {{ number_format($pedido->costoReal->rentabilidad ?? 0, 2) }}
                    </h3>
                </div>
                @endif
            </div>
        </div>
        
        @if($pedido->estado != 'entregado' && $pedido->estado != 'cancelado')
        <div class="card table-card border-0 shadow-sm mb-4">
            <div class="card-header bg-transparent border-bottom">
                <h5 class="mb-0"><i class="fas fa-cog me-2 text-warning"></i> Cambiar Estado</h5>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    @if($pedido->estado == 'cotizado')
                    <form action="{{ url('/pedidos/' . $pedido->id_pedido . '/estado') }}" method="POST" onsubmit="return confirm('¿Aprobar este pedido?');">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="estado" value="aprobado">
                        <button type="submit" class="btn btn-outline-info w-100">
                            <i class="fas fa-check me-1"></i> Aprobar Pedido
                        </button>
                    </form>
                    @endif
                    
                    @if($pedido->estado == 'aprobado')
                    <form action="{{ url('/pedidos/' . $pedido->id_pedido . '/estado') }}" method="POST" onsubmit="return confirm('¿Iniciar produccion?');">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="estado" value="en_produccion">
                        <button type="submit" class="btn btn-outline-warning w-100">
                            <i class="fas fa-play me-1"></i> Iniciar Produccion
                        </button>
                    </form>
                    @endif
                    
                    @if($pedido->estado == 'en_produccion')
                    <form action="{{ url('/pedidos/' . $pedido->id_pedido . '/estado') }}" method="POST" onsubmit="return confirm('¿Marcar como terminado?');">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="estado" value="terminado">
                        <button type="submit" class="btn btn-outline-success w-100">
                            <i class="fas fa-check-double me-1"></i> Marcar como Terminado
                        </button>
                    </form>
                    @endif
                    
                    @if($pedido->estado == 'terminado')
                    <form action="{{ url('/pedidos/' . $pedido->id_pedido . '/estado') }}" method="POST" onsubmit="return confirm('¿Marcar como entregado?');">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="estado" value="entregado">
                        <button type="submit" class="btn btn-outline-primary w-100">
                            <i class="fas fa-truck me-1"></i> Marcar como Entregado
                        </button>
                    </form>
                    @endif
                </div>
            </div>
        </div>
        @endif
        
        @if($pedido->estado == 'entregado' && $pedido->precio_final_aprobado > 0)
        <div class="card table-card border-0 shadow-sm mb-4">
            <div class="card-header bg-transparent border-bottom">
                <h5 class="mb-0"><i class="fas fa-brain me-2 text-warning"></i> Machine Learning</h5>
            </div>
            <div class="card-body">
                <button onclick="aprenderPedido({{ $pedido->id_pedido }})" class="btn btn-info w-100">
                    <i class="fas fa-graduation-cap me-1"></i> Ensenar al Modelo ML
                </button>
                <small class="text-muted d-block mt-2">El modelo aprendera de este pedido para futuras predicciones</small>
            </div>
        </div>
        @endif
        
        @if($pedido->imagen)
        <div class="card table-card border-0 shadow-sm mb-4">
            <div class="card-header bg-transparent border-bottom">
                <h5 class="mb-0"><i class="fas fa-image me-2 text-warning"></i> Fotografia del Diseno</h5>
            </div>
            <div class="card-body text-center">
                <img src="{{ asset('storage/' . $pedido->imagen) }}" 
                     alt="Diseno de la joya" 
                     class="img-fluid rounded" 
                     style="max-width: 100%; max-height: 300px; border: 1px solid #ddd; cursor: pointer;"
                     onclick="window.open(this.src)" 
                     title="Haz clic para ampliar">
            </div>
        </div>
        @endif
        
        <div class="d-grid gap-2">
            <a href="{{ route('pedidos.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-1"></i> Volver
            </a>
            <a href="{{ route('pedidos.edit', $pedido->id_pedido) }}" class="btn btn-primary">
                <i class="fas fa-edit me-1"></i> Editar Precio
            </a>
            <a href="{{ route('produccion.pesosReales', $pedido->id_pedido) }}" class="btn btn-info">
                <i class="fas fa-weight-hanging me-1"></i> Registrar Costos
            </a>
        </div>
    </div>
</div>

<script>
function aprenderPedido(id) {
    if(!confirm('¿Ensenar este pedido al modelo de Machine Learning? El modelo mejorara sus predicciones.')) {
        return;
    }
    
    fetch('/produccion/' + id + '/aprender', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json'
        },
        body: JSON.stringify({})
    })
    .then(response => response.json())
    .then(data => {
        alert(data.message);
        if(data.success) {
            location.reload();
        }
    })
    .catch(error => {
        alert('Error de conexion: ' + error);
    });
}
</script>
@endsection