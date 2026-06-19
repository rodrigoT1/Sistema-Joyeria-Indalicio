@extends('layouts.app')

@section('title', 'Registrar Pesos Reales')
@section('header-title', 'Registrar Pesos Reales')
@section('header-subtitle', 'Ingresa los datos reales de fabricación')

@section('content')
<div class="row">
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-transparent border-bottom">
                <h5 class="mb-0"><i class="fas fa-weight-hanging me-2 text-warning"></i> Registrar Datos Reales</h5>
            </div>
            <div class="card-body">
                <div class="alert alert-info">
                    <strong>Ejemplos:</strong><br>
                    GANANCIA: Materiales 1500, Piedras 400, Mano Obra 300<br>
                    PERDIDA: Materiales 2200, Piedras 600, Mano Obra 500
                </div>
                <form method="POST" action="{{ route('produccion.registrarPesos', $pedido->id_pedido) }}">
                    @csrf
                    <div class="mb-3">
                        <label>Peso Total Real (gramos)</label>
                        <input type="number" step="0.01" name="peso_total_real_gramos" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label>Costo Real de Materiales (Bs) *</label>
                        <input type="number" step="0.01" name="costo_real_materiales" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Costo Real de Piedras (Bs)</label>
                        <input type="number" step="0.01" name="costo_real_piedras" class="form-control" value="0">
                    </div>
                    <div class="mb-3">
                        <label>Costo Real de Mano de Obra (Bs) *</label>
                        <input type="number" step="0.01" name="costo_real_mano_obra" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Guardar Costos Reales</button>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-transparent border-bottom">
                <h5 class="mb-0"><i class="fas fa-info-circle me-2 text-warning"></i> Información del Pedido</h5>
            </div>
            <div class="card-body">
                <p><strong>Pedido #{{ $pedido->id_pedido }}</strong></p>
                <p>Cliente: {{ $pedido->cliente->nombres ?? 'N/A' }} {{ $pedido->cliente->apellidos ?? '' }}</p>
                <p>Tipo: {{ $pedido->tipoJoya->nombre_tipo ?? '-' }}</p>
                <p>Precio Venta: Bs {{ number_format($pedido->precio_final_aprobado ?? 0, 2) }}</p>
                <p>Estado: {{ $pedido->getEstadoNombreAttribute() }}</p>
            </div>
        </div>
    </div>
</div>
@endsection