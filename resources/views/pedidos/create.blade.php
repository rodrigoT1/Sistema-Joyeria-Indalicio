@extends('layouts.app')

@section('title', 'Nuevo Pedido')
@section('header-title', 'Registrar Nuevo Pedido')
@section('header-subtitle', 'Ingresa los detalles del pedido personalizado')

@section('content')
<style>
    .form-section-card {
        transition: all 0.3s ease;
        border: none;
        border-radius: 16px;
        overflow: hidden;
    }
    .form-section-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    }
    .section-header {
        background: linear-gradient(135deg, var(--vino), var(--vino-oscuro));
        padding: 12px 20px;
        color: white;
    }
    .aleacion-item, .piedra-item {
        background: #f8f9fa;
        border-radius: 12px;
        padding: 15px;
        margin-bottom: 15px;
        position: relative;
        border: 1px solid #e9ecef;
        transition: all 0.3s;
    }
    .aleacion-item:hover, .piedra-item:hover {
        border-color: var(--dorado);
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
    }
    .btn-remove {
        position: absolute;
        top: 10px;
        right: 10px;
        background: #dc3545;
        color: white;
        border: none;
        border-radius: 50%;
        width: 28px;
        height: 28px;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.3s;
    }
    .btn-remove:hover {
        transform: scale(1.1);
        background: #c82333;
    }
    .stock-alert {
        display: none;
        background: #fff3cd;
        border-left: 4px solid #ffc107;
        padding: 12px;
        border-radius: 8px;
        margin-top: 15px;
    }
    .image-preview {
        display: none;
        margin-top: 10px;
    }
    .image-preview img {
        max-width: 150px;
        max-height: 150px;
        border-radius: 8px;
        border: 1px solid #ddd;
    }
</style>

<div class="row">
    <div class="col-lg-8">
        <form method="POST" action="{{ route('pedidos.store') }}" id="pedidoForm" enctype="multipart/form-data">
            @csrf
            
            <div class="card form-section-card mb-4 shadow-sm" data-aos="fade-up">
                <div class="section-header">
                    <h5 class="mb-0"><i class="fas fa-user me-2"></i> Datos del Cliente</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Cliente <span class="text-danger">*</span></label>
                        <select name="id_cliente" class="form-select" required>
                            <option value="">Seleccione un cliente</option>
                            @foreach($clientes as $cliente)
                            <option value="{{ $cliente->id_cliente }}">{{ $cliente->nombres }} {{ $cliente->apellidos }} - {{ $cliente->telefono }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>
            
            <div class="card form-section-card mb-4 shadow-sm" data-aos="fade-up" data-aos-delay="100">
                <div class="section-header">
                    <h5 class="mb-0"><i class="fas fa-ring me-2"></i> Datos de la Joya</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Tipo de Joya <span class="text-danger">*</span></label>
                            <select name="id_tipo_joya" class="form-select" required>
                                <option value="">Seleccione un tipo</option>
                                @foreach($tiposJoyas as $tipo)
                                <option value="{{ $tipo->id_tipo_joya }}">{{ $tipo->nombre_tipo }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Nivel de Complejidad <span class="text-danger">*</span></label>
                            <select name="id_complejidad" class="form-select" required>
                                <option value="">Seleccione nivel</option>
                                @foreach($nivelesComplejidad as $nivel)
                                <option value="{{ $nivel->id_complejidad }}">{{ ucfirst($nivel->nombre_complejidad) }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Peso Total de la Joya (gramos) <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" id="peso_total_gramos" name="peso_total_gramos" class="form-control" required placeholder="Ej: 10.00">
                            <small class="text-muted">Peso final de la joya en gramos</small>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Fecha Entrega Prometida</label>
                            <input type="date" name="fecha_entrega_prometida" class="form-control">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Medidas</label>
                        <input type="text" name="medidas" class="form-control" placeholder="Ej: Diametro 18mm, Largo 45cm">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Observaciones</label>
                        <textarea name="observaciones" class="form-control" rows="2" placeholder="Detalles adicionales..."></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            <i class="fas fa-camera me-2 text-warning"></i>Fotografia del Diseño (Opcional)
                        </label>
                        <input type="file" name="imagen" id="imagen" class="form-control" accept="image/jpeg,image/png,image/jpg">
                        <small class="text-muted">Formatos permitidos: JPG, PNG. Tamaño maximo: 2MB</small>
                        <div id="vista-previa" class="image-preview">
                            <img id="preview-img" src="#" alt="Vista previa">
                            <button type="button" class="btn btn-sm btn-danger mt-2" onclick="limpiarImagen()">Eliminar imagen</button>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="card form-section-card mb-4 shadow-sm" data-aos="fade-up" data-aos-delay="200">
                <div class="section-header">
                    <h5 class="mb-0"><i class="fas fa-flask me-2"></i> Composicion de Aleacion</h5>
                </div>
                <div class="card-body">
                    <div id="aleaciones-container"></div>
                    <button type="button" class="btn btn-outline-primary btn-sm mt-2" onclick="agregarAleacion()">
                        <i class="fas fa-plus"></i> Agregar Mineral
                    </button>
                    <div id="suma-alerta" class="alert alert-warning mt-3" style="display: none;">
                        <i class="fas fa-exclamation-triangle"></i> La suma de porcentajes debe ser 100%
                    </div>
                    <div id="stock-alerta" class="stock-alert">
                        <i class="fas fa-exclamation-triangle"></i> <strong>Stock insuficiente:</strong> Algunos minerales no tienen suficiente stock para este pedido.
                    </div>
                </div>
            </div>
            
            <div class="card form-section-card mb-4 shadow-sm" data-aos="fade-up" data-aos-delay="300">
                <div class="section-header">
                    <h5 class="mb-0"><i class="fas fa-gem me-2"></i> Piedras Preciosas</h5>
                </div>
                <div class="card-body">
                    <div id="piedras-container"></div>
                    <button type="button" class="btn btn-outline-primary btn-sm mt-2" onclick="agregarPiedra()">
                        <i class="fas fa-plus"></i> Agregar Piedra
                    </button>
                </div>
            </div>
            
            <div class="d-flex gap-2 mb-4">
                <button type="submit" class="btn btn-primary" id="btnGuardar"><i class="fas fa-save"></i> Guardar Pedido</button>
                <a href="{{ route('pedidos.index') }}" class="btn btn-secondary">Cancelar</a>
            </div>
        </form>
    </div>
    
    <div class="col-lg-4">
        <div class="card form-section-card mb-4 shadow-sm" data-aos="fade-left">
            <div class="section-header">
                <h5 class="mb-0"><i class="fas fa-info-circle me-2"></i> Informacion</h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <i class="fas fa-chart-pie text-warning me-2"></i>
                    <strong>Composicion de Aleacion:</strong>
                    <p class="text-muted small mt-1">Los porcentajes deben sumar 100%</p>
                </div>
                <div class="mb-3">
                    <i class="fas fa-weight-hanging text-warning me-2"></i>
                    <strong>Control de Stock:</strong>
                    <p class="text-muted small mt-1">El sistema verificara el stock disponible antes de guardar el pedido</p>
                </div>
                <div class="mb-3">
                    <i class="fas fa-gem text-warning me-2"></i>
                    <strong>Piedras Preciosas:</strong>
                    <p class="text-muted small mt-1">El precio se calculara automaticamente</p>
                </div>
                <div class="mb-3">
                    <i class="fas fa-camera text-warning me-2"></i>
                    <strong>Fotografia:</strong>
                    <p class="text-muted small mt-1">Puedes subir una imagen del diseno de la joya (opcional)</p>
                </div>
                <div class="alert alert-light border mt-3">
                    <i class="fas fa-lightbulb text-warning"></i>
                    <strong class="d-block">Tip:</strong>
                    <small>Ingresa el peso total de la joya primero, luego define los porcentajes de cada mineral.</small>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
let aleacionIndex = 0;
let piedraIndex = 0;

function agregarAleacion() {
    const container = document.getElementById('aleaciones-container');
    const currentIndex = aleacionIndex;
    const div = document.createElement('div');
    div.className = 'aleacion-item';
    div.id = 'aleacion-' + currentIndex;
    div.innerHTML = `
        <div class="row">
            <div class="col-md-5 mb-2">
                <select name="aleaciones[${currentIndex}][id_mineral]" class="form-select form-select-sm mineral-select" required onchange="validarStock(this, ${currentIndex})">
                    <option value="">Seleccione mineral</option>
                    @foreach($minerales as $mineral)
                    <option value="{{ $mineral->id_mineral }}" data-stock="{{ $mineral->stock_gramos }}" data-nombre="{{ $mineral->nombre_mineral }}" data-precio="{{ $mineral->precio_por_gramo_actual }}">
                        {{ $mineral->nombre_mineral }} (Stock: {{ number_format($mineral->stock_gramos, 2) }} g) - Bs {{ number_format($mineral->precio_por_gramo_actual, 2) }}/g
                    </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4 mb-2">
                <input type="number" step="0.01" name="aleaciones[${currentIndex}][porcentaje]" class="form-control form-control-sm porcentaje-input" placeholder="Porcentaje %" required oninput="calcularGramosNecesarios(${currentIndex}); validarSumaTotal()">
            </div>
            <div class="col-md-3 mb-2">
                <input type="text" readonly class="form-control form-control-sm gramos-input" id="gramos-${currentIndex}" placeholder="Gramos">
            </div>
            <div class="col-md-12 mt-1">
                <small class="text-muted" id="stock-msg-${currentIndex}"></small>
            </div>
        </div>
        <button type="button" class="btn-remove" onclick="eliminarAleacion(${currentIndex})"><i class="fas fa-times"></i></button>
    `;
    container.appendChild(div);
    aleacionIndex++;
}

function eliminarAleacion(index) {
    const element = document.getElementById('aleacion-' + index);
    if (element) {
        element.remove();
        validarSumaTotal();
    }
}

function calcularGramosNecesarios(index) {
    const pesoTotal = parseFloat(document.getElementById('peso_total_gramos').value) || 0;
    const porcentajeInput = document.querySelector(`#aleacion-${index} .porcentaje-input`);
    const porcentaje = parseFloat(porcentajeInput?.value) || 0;
    const select = document.querySelector(`#aleacion-${index} .mineral-select`);
    const gramosInput = document.getElementById(`gramos-${index}`);
    const stockMsg = document.getElementById(`stock-msg-${index}`);
    
    if (pesoTotal > 0 && porcentaje > 0) {
        const gramosNecesarios = (porcentaje / 100) * pesoTotal;
        gramosInput.value = gramosNecesarios.toFixed(2) + ' g';
        
        const selectedOption = select.options[select.selectedIndex];
        const stockDisponible = parseFloat(selectedOption?.getAttribute('data-stock')) || 0;
        const mineralNombre = selectedOption?.getAttribute('data-nombre') || '';
        
        if (selectedOption && selectedOption.value) {
            if (gramosNecesarios > stockDisponible) {
                stockMsg.innerHTML = `<span class="text-danger">⚠️ ${mineralNombre}: Necesitas ${gramosNecesarios.toFixed(2)}g pero solo hay ${stockDisponible.toFixed(2)}g disponibles</span>`;
                document.getElementById('stock-alerta').style.display = 'block';
            } else {
                stockMsg.innerHTML = `<span class="text-success">✓ ${mineralNombre}: Usaras ${gramosNecesarios.toFixed(2)}g (Stock disponible: ${stockDisponible.toFixed(2)}g)</span>`;
            }
        }
    } else {
        gramosInput.value = '';
        stockMsg.innerHTML = '';
    }
}

function validarStock(select, index) {
    const stock = parseFloat(select.options[select.selectedIndex]?.getAttribute('data-stock')) || 0;
    const mineralNombre = select.options[select.selectedIndex]?.getAttribute('data-nombre') || '';
    
    if (stock <= 0) {
        alert(`⚠️ No hay stock disponible de ${mineralNombre}. Stock actual: ${stock}g`);
        select.value = '';
    }
    
    calcularGramosNecesarios(index);
}

function validarSumaTotal() {
    let suma = 0;
    document.querySelectorAll('.porcentaje-input').forEach(input => {
        suma += parseFloat(input.value) || 0;
    });
    const alerta = document.getElementById('suma-alerta');
    const btnGuardar = document.getElementById('btnGuardar');
    
    if (Math.abs(suma - 100) > 0.01 && document.querySelectorAll('.porcentaje-input').length > 0) {
        alerta.style.display = 'block';
        btnGuardar.disabled = true;
    } else {
        alerta.style.display = 'none';
        btnGuardar.disabled = false;
    }
}

function agregarPiedra() {
    const container = document.getElementById('piedras-container');
    const div = document.createElement('div');
    div.className = 'piedra-item';
    div.innerHTML = `
        <div class="row">
            <div class="col-md-7 mb-2">
                <select name="piedras[${piedraIndex}][id_piedra]" class="form-select form-select-sm">
                    <option value="">Seleccione piedra</option>
                    @foreach($piedras as $piedra)
                    <option value="{{ $piedra->id_piedra }}">{{ $piedra->nombre_piedra }} (Stock: {{ $piedra->stock_unidades }} uds)</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-5 mb-2">
                <input type="number" step="0.01" name="piedras[${piedraIndex}][peso_quilates]" class="form-control form-control-sm" placeholder="Quilates">
            </div>
        </div>
        <button type="button" class="btn-remove" onclick="this.parentElement.remove()"><i class="fas fa-times"></i></button>
    `;
    container.appendChild(div);
    piedraIndex++;
}

document.getElementById('peso_total_gramos').addEventListener('input', function() {
    document.querySelectorAll('.aleacion-item').forEach((item, idx) => {
        const index = item.id.replace('aleacion-', '');
        calcularGramosNecesarios(index);
    });
});

document.getElementById('pedidoForm').addEventListener('submit', function(e) {
    let suma = 0;
    document.querySelectorAll('.porcentaje-input').forEach(input => {
        suma += parseFloat(input.value) || 0;
    });
    
    if (document.querySelectorAll('.porcentaje-input').length > 0 && Math.abs(suma - 100) > 0.01) {
        e.preventDefault();
        alert('⚠️ La suma de porcentajes de aleacion debe ser 100%');
        return false;
    }
    
    let stockError = false;
    document.querySelectorAll('.aleacion-item').forEach((item, idx) => {
        const stockMsg = document.getElementById(`stock-msg-${idx}`);
        if (stockMsg && stockMsg.innerHTML.includes('text-danger')) {
            stockError = true;
        }
    });
    
    if (stockError) {
        e.preventDefault();
        alert('⚠️ No hay suficiente stock de algunos minerales. Revise las alertas en rojo.');
        return false;
    }
});

function limpiarImagen() {
    const inputImagen = document.getElementById('imagen');
    const previewDiv = document.getElementById('vista-previa');
    const previewImg = document.getElementById('preview-img');
    
    inputImagen.value = '';
    previewImg.src = '#';
    previewDiv.style.display = 'none';
}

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