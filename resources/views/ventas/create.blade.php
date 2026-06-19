@extends('layouts.app')

@section('title', 'Cotizador con IA')
@section('header-title', 'Cotizador con Inteligencia Artificial')
@section('header-subtitle', 'Estima precios usando Random Forest Regressor')

@section('content')
<style>
    .predictor-card {
        background: linear-gradient(135deg, #6B1D2F, #4a1420);
        border-radius: 20px;
        padding: 30px;
        color: white;
        text-align: center;
        margin-bottom: 20px;
    }
    .result-card {
        background: linear-gradient(135deg, #D4AF37, #B8960C);
        border-radius: 20px;
        padding: 30px;
        text-align: center;
        color: #6B1D2F;
    }
    .price-display {
        font-size: 48px;
        font-weight: 800;
    }
    .form-section {
        background: white;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 20px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    }
    .form-section h5 {
        color: #6B1D2F;
        margin-bottom: 20px;
        padding-bottom: 10px;
        border-bottom: 2px solid #D4AF37;
    }
    .btn-cotizar {
        background: linear-gradient(135deg, #D4AF37, #B8960C);
        border: none;
        padding: 12px 30px;
        font-weight: bold;
        font-size: 16px;
        color: #6B1D2F;
        width: 100%;
        border-radius: 12px;
    }
    .btn-cotizar:hover {
        transform: translateY(-2px);
    }
    .loading {
        display: none;
        text-align: center;
        padding: 20px;
    }
    .spinner-border {
        width: 40px;
        height: 40px;
        color: #D4AF37;
    }
    .alert-error {
        background: #f8d7da;
        color: #721c24;
        padding: 12px 20px;
        border-radius: 12px;
        border-left: 4px solid #dc3545;
        margin-top: 15px;
        display: none;
    }
</style>

<div class="row">
    <div class="col-lg-7">
        <div class="form-section">
            <h5><i class="fas fa-sliders-h me-2 text-warning"></i> Datos de la Joya</h5>
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Tipo de Joya</label>
                    <select id="tipo_joya" class="form-select">
                        <option value="anillo">Anillo</option>
                        <option value="anillo_compromiso">Anillo de Compromiso</option>
                        <option value="cadena">Cadena</option>
                        <option value="pulsera">Pulsera</option>
                        <option value="aretes">Aretes</option>
                        <option value="dije">Dije</option>
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Peso (gramos)</label>
                    <input type="number" step="0.1" id="peso" value="10" class="form-control">
                </div>
            </div>
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Nivel de Complejidad</label>
                    <select id="complejidad" class="form-select">
                        <option value="1">1 - Simple</option>
                        <option value="2" selected>2 - Normal</option>
                        <option value="3">3 - Complejo</option>
                        <option value="4">4 - Muy Complejo</option>
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Horas de Mano de Obra</label>
                    <input type="number" step="0.5" id="horas" value="5" class="form-control">
                </div>
            </div>
        </div>
        
        <div class="form-section">
            <h5><i class="fas fa-flask me-2 text-warning"></i> Composicion de Aleacion</h5>
            <div class="row">
                <div class="col-4 mb-3">
                    <label class="form-label">Oro (%)</label>
                    <input type="number" id="porcentaje_oro" value="75" class="form-control" min="0" max="100">
                </div>
                <div class="col-4 mb-3">
                    <label class="form-label">Plata (%)</label>
                    <input type="number" id="porcentaje_plata" value="15" class="form-control" min="0" max="100">
                </div>
                <div class="col-4 mb-3">
                    <label class="form-label">Cobre (%)</label>
                    <input type="number" id="porcentaje_cobre" value="10" class="form-control" readonly>
                </div>
            </div>
            <div class="alert alert-secondary mb-0">
                <small>Suma de porcentajes: <span id="suma-porcentajes">100</span>%</small>
            </div>
        </div>
        
        <div class="form-section">
            <h5><i class="fas fa-gem me-2 text-warning"></i> Piedras Preciosas</h5>
            <div class="form-check form-switch mb-3">
                <input class="form-check-input" type="checkbox" id="tiene_piedra">
                <label class="form-check-label">Incluir piedra preciosa</label>
            </div>
            <div id="piedra_options" style="display: none;">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Tipo de Piedra</label>
                        <select id="tipo_piedra" class="form-select">
                            <option value="Ninguna">Ninguna</option>
                            <option value="Diamante">Diamante</option>
                            <option value="Rubi">Rubi</option>
                            <option value="Esmeralda">Esmeralda</option>
                            <option value="Zafiro">Zafiro</option>
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Peso (quilates)</label>
                        <input type="number" step="0.1" id="quilates" value="0.5" class="form-control">
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Precio por Quilate (Bs)</label>
                    <input type="number" step="100" id="precio_piedra" value="2500" class="form-control">
                </div>
            </div>
        </div>
        
        <button onclick="calcularPrecio()" class="btn-cotizar" id="btnCalcular">
            <i class="fas fa-chart-line me-2"></i> Calcular Precio con IA
        </button>
        
        <div class="loading" id="loading">
            <div class="spinner-border" role="status"></div>
            <p class="mt-2">Calculando precio con Random Forest...</p>
        </div>
    </div>
    
    <div class="col-lg-5">
        <div class="predictor-card">
            <i class="fas fa-brain fa-3x mb-3"></i>
            <h4>Random Forest Regressor</h4>
            <p class="mb-0">Algoritmo de Machine Learning</p>
            <small>100 árboles, profundidad 10</small>
        </div>
        
        <div class="result-card" id="resultado" style="display: none;">
            <i class="fas fa-chart-line fa-2x mb-2"></i>
            <h4>PRECIO ESTIMADO</h4>
            <div class="price-display" id="precio">Bs 0.00</div>
            <div id="costo_materiales" class="mt-2 small"></div>
            <div id="confianza" class="mt-2"></div>
            <div id="explicacion" class="mt-3 alert alert-light" style="display: none; font-size: 12px;"></div>
            <hr>
            <button onclick="usarPrecio()" class="btn btn-light w-100">
                <i class="fas fa-save me-1"></i> Usar este precio
            </button>
        </div>
        
        <div class="alert alert-danger" id="errorMsg" style="display: none;">
            <i class="fas fa-exclamation-triangle me-2"></i>
            <span id="errorText">No se pudo calcular el precio. Verifica los datos.</span>
        </div>
        
        <div class="alert alert-info mt-3">
            <i class="fas fa-info-circle me-2"></i>
            <strong>Random Forest Regressor</strong>
            <p class="small mb-0 mt-1">El modelo analiza los parametros de la joya y estima un precio basado en datos historicos de ventas reales. R² = 0.89 (89% de precisión).</p>
        </div>
    </div>
</div>

<script>
// Obtener el token CSRF
const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

function actualizarSuma() {
    let oro = parseFloat(document.getElementById('porcentaje_oro').value) || 0;
    let plata = parseFloat(document.getElementById('porcentaje_plata').value) || 0;
    let suma = oro + plata;
    let cobre = 100 - suma;
    if (cobre < 0) cobre = 0;
    document.getElementById('porcentaje_cobre').value = cobre;
    document.getElementById('suma-porcentajes').innerText = (oro + plata + cobre);
}

document.getElementById('porcentaje_oro').addEventListener('input', actualizarSuma);
document.getElementById('porcentaje_plata').addEventListener('input', actualizarSuma);
actualizarSuma();

document.getElementById('tiene_piedra').addEventListener('change', function(e) {
    document.getElementById('piedra_options').style.display = e.target.checked ? 'block' : 'none';
});

function calcularPrecio() {
    const loading = document.getElementById('loading');
    const resultado = document.getElementById('resultado');
    const errorMsg = document.getElementById('errorMsg');
    const btnCalcular = document.getElementById('btnCalcular');
    
    loading.style.display = 'block';
    resultado.style.display = 'none';
    errorMsg.style.display = 'none';
    btnCalcular.disabled = true;
    
    const tienePiedra = document.getElementById('tiene_piedra').checked;
    
    // Calcular cobre automáticamente
    const oro = parseFloat(document.getElementById('porcentaje_oro').value) || 0;
    const plata = parseFloat(document.getElementById('porcentaje_plata').value) || 0;
    const cobre = 100 - oro - plata;
    if (cobre < 0) {
        errorMsg.style.display = 'block';
        document.getElementById('errorText').innerText = 'La suma de Oro y Plata no puede superar 100%';
        loading.style.display = 'none';
        btnCalcular.disabled = false;
        return;
    }
    document.getElementById('porcentaje_cobre').value = cobre;
    
    const data = {
        tipo_joya: document.getElementById('tipo_joya').value,
        porcentaje_oro: oro,
        porcentaje_plata: plata,
        porcentaje_cobre: cobre,
        peso_gramos: parseFloat(document.getElementById('peso').value) || 0,
        tipo_piedra: tienePiedra ? document.getElementById('tipo_piedra').value : 'Ninguna',
        quilates_piedra: tienePiedra ? (parseFloat(document.getElementById('quilates').value) || 0) : 0,
        precio_piedra_por_quilate_bs: tienePiedra ? (parseFloat(document.getElementById('precio_piedra').value) || 0) : 0,
        nivel_complejidad: parseInt(document.getElementById('complejidad').value) || 1,
        horas_mano_obra: parseFloat(document.getElementById('horas').value) || 0
    };
    
    console.log('Enviando datos:', data);
    
    fetch('/ml/predict', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': token,
            'Accept': 'application/json'
        },
        body: JSON.stringify(data)
    })
    .then(response => {
        console.log('Respuesta status:', response.status);
        if (!response.ok) {
            return response.json().then(err => { throw err; });
        }
        return response.json();
    })
    .then(result => {
        loading.style.display = 'none';
        btnCalcular.disabled = false;
        console.log('Resultado:', result);
        
        if(result.success) {
            resultado.style.display = 'block';
            document.getElementById('precio').innerHTML = 'Bs ' + result.precio.toLocaleString('es-BO', {minimumFractionDigits: 2});
            document.getElementById('costo_materiales').innerHTML = '<i class="fas fa-calculator"></i> Costo materiales: Bs ' + (result.costo_materiales || 0).toLocaleString('es-BO', {minimumFractionDigits: 2});
            document.getElementById('confianza').innerHTML = '<i class="fas fa-chart-line"></i> Confianza: ' + (result.confianza || 85) + '%';
            
            if(result.mensaje) {
                const explicacion = document.getElementById('explicacion');
                explicacion.style.display = 'block';
                explicacion.innerHTML = '<i class="fas fa-chart-pie me-1"></i> ' + result.mensaje;
            }
            
            if(result.algoritmo) {
                console.log('Algoritmo usado:', result.algoritmo);
            }
        } else {
            errorMsg.style.display = 'block';
            document.getElementById('errorText').innerText = result.error || 'Error al calcular el precio';
        }
    })
    .catch(error => {
        loading.style.display = 'none';
        btnCalcular.disabled = false;
        errorMsg.style.display = 'block';
        document.getElementById('errorText').innerText = 'Error de conexión: ' + error.message;
        console.error('Error detallado:', error);
    });
}

function usarPrecio() {
    const precio = document.getElementById('precio').innerText.replace('Bs ', '').replace(/,/g, '');
    alert('Precio estimado: Bs ' + precio + '\n\nUse este valor en el campo "Precio Final" al crear o editar un pedido.');
}
</script>
@endsection