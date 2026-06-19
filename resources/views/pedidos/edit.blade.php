@extends('layouts.app')

@section('title', 'Editar Pedido')
@section('header-title', 'Editar Pedido')
@section('header-subtitle', 'Modifica los datos del pedido y asigna el precio')

@section('content')
<div class="card table-card border-0 shadow-sm">
    <div class="card-header bg-transparent border-bottom">
        <h5 class="mb-0"><i class="fas fa-edit me-2 text-warning"></i> Formulario de Edicion</h5>
    </div>
    <div class="card-body">
        @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <form method="POST" action="{{ route('pedidos.update', $pedido->id_pedido) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Cliente</label>
                    <select name="id_cliente" class="form-select" required>
                        @foreach($clientes as $cliente)
                        <option value="{{ $cliente->id_cliente }}" {{ $pedido->id_cliente == $cliente->id_cliente ? 'selected' : '' }}>
                            {{ $cliente->nombres }} {{ $cliente->apellidos }}
                        </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Tipo de Joya</label>
                    <select name="id_tipo_joya" class="form-select" required>
                        @foreach($tiposJoyas as $tipo)
                        <option value="{{ $tipo->id_tipo_joya }}" {{ $pedido->id_tipo_joya == $tipo->id_tipo_joya ? 'selected' : '' }}>
                            {{ $tipo->nombre_tipo }}
                        </option>
                        @endforeach
                    </select>
                </div>
            </div>
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Nivel de Complejidad</label>
                    <select name="id_complejidad" class="form-select" required>
                        @foreach($nivelesComplejidad as $nivel)
                        <option value="{{ $nivel->id_complejidad }}" {{ $pedido->id_complejidad == $nivel->id_complejidad ? 'selected' : '' }}>
                            {{ ucfirst($nivel->nombre_complejidad) }}
                        </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Fecha Entrega Prometida</label>
                    <input type="date" name="fecha_entrega_prometida" class="form-control" value="{{ $pedido->fecha_entrega_prometida }}">
                </div>
            </div>
            
            <div class="mb-3">
                <label class="form-label fw-semibold">Medidas</label>
                <input type="text" name="medidas" class="form-control" value="{{ $pedido->medidas }}">
            </div>
            
            <div class="mb-3">
                <label class="form-label fw-semibold">Observaciones</label>
                <textarea name="observaciones" class="form-control" rows="3">{{ $pedido->observaciones }}</textarea>
            </div>
            
            <div class="alert alert-info">
                <i class="fas fa-info-circle me-2"></i>
                <strong>Para asignar el precio:</strong> Ingrese el monto acordado con el cliente en el campo "Precio Final".
            </div>
            
            <div class="mb-3">
                <label class="form-label fw-semibold">Precio Final Aprobado (Bs)</label>
                <input type="number" step="0.01" name="precio_final_aprobado" class="form-control" value="{{ $pedido->precio_final_aprobado ?? $pedido->precio_estimado_ml ?? 0 }}">
                <small class="text-muted">Ingrese el precio acordado con el cliente</small>
            </div>
            
            @if($pedido->imagen)
            <div class="mb-3">
                <label class="form-label fw-semibold">Imagen Actual</label>
                <div class="mt-2 mb-2">
                    <img src="{{ asset('storage/' . $pedido->imagen) }}" 
                         alt="Imagen del pedido" 
                         style="max-width: 150px; max-height: 150px; border-radius: 8px;">
                </div>
            </div>
            @endif

            <div class="mb-3">
                <label class="form-label fw-semibold">
                    <i class="fas fa-camera me-2 text-warning"></i>Nueva Fotografia (Opcional)
                </label>
                <input type="file" name="imagen" id="imagen" class="form-control" accept="image/jpeg,image/png,image/jpg">
                <small class="text-muted">Dejar vacio para mantener la imagen actual. Formatos: JPG, PNG. Maximo: 2MB</small>
                <div id="vista-previa" class="mt-2" style="display: none;">
                    <img id="preview-img" src="#" alt="Vista previa" style="max-width: 150px; max-height: 150px; border-radius: 8px;">
                </div>
            </div>
            
            <div class="d-flex gap-2 mt-4">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save me-1"></i> Guardar Cambios
                </button>
                <a href="{{ route('pedidos.show', $pedido->id_pedido) }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left me-1"></i> Cancelar
                </a>
            </div>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm mt-4">
    <div class="card-header bg-transparent border-bottom">
        <h5 class="mb-0"><i class="fas fa-info-circle me-2 text-warning"></i> Informacion Actual</h5>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <p><strong>Precio Estimado por IA:</strong> Bs {{ number_format($pedido->precio_estimado_ml ?? 0, 2) }}</p>
                <p><strong>Estado Actual:</strong> {{ $pedido->getEstadoNombreAttribute() }}</p>
            </div>
            <div class="col-md-6">
                <p><strong>Fecha Cotizacion:</strong> {{ $pedido->fecha_cotizacion ? date('d/m/Y', strtotime($pedido->fecha_cotizacion)) : '-' }}</p>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('imagen').addEventListener('change', function(e) {
    const file = e.target.files[0];
    const previewDiv = document.getElementById('vista-previa');
    const previewImg = document.getElementById('preview-img');
    
    if (file) {
        const reader = new FileReader();
        reader.onload = function(event) {
            previewImg.src = event.target.result;
            previewDiv.style.display = 'block';
        };
        reader.readAsDataURL(file);
    } else {
        previewDiv.style.display = 'none';
        previewImg.src = '#';
    }
});
</script>
@endsection