@extends('layouts.app')

@section('title', 'Configuración')
@section('header-title', 'Configuración del Sistema')
@section('header-subtitle', 'Ajustes y preferencias')

@section('content')
<div class="row">
    <div class="col-lg-6 mb-4">
        <div class="card border-0 shadow-sm" data-aos="fade-up">
            <div class="card-header bg-transparent border-bottom">
                <h5 class="mb-0"><i class="fas fa-database me-2 text-warning"></i> Respaldos</h5>
            </div>
            <div class="card-body">
                <div class="alert alert-info mb-3">
                    <i class="fas fa-info-circle me-2"></i> Exporta tu base de datos a un archivo CSV para respaldo.
                </div>
                <div class="d-grid gap-2">
                    <button onclick="exportarRespaldo()" class="btn btn-primary">
                        <i class="fas fa-download me-2"></i> Exportar Respaldo CSV
                    </button>
                    <button onclick="alert('Programar respaldo automático en desarrollo')" class="btn btn-outline-secondary">
                        <i class="fas fa-clock me-2"></i> Programar Respaldos Automáticos
                    </button>
                </div>
            </div>
        </div>
        
        <div class="card border-0 shadow-sm mt-4" data-aos="fade-up" data-aos-delay="100">
            <div class="card-header bg-transparent border-bottom">
                <h5 class="mb-0"><i class="fas fa-chart-line me-2 text-warning"></i> Preferencias</h5>
            </div>
            <div class="card-body">
                <form id="preferencesForm">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Elementos por página</label>
                        <select id="itemsPerPage" class="form-select">
                            <option value="15">15</option>
                            <option value="25">25</option>
                            <option value="50">50</option>
                            <option value="100">100</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Tema</label>
                        <select id="theme" class="form-select">
                            <option value="default">Default (Vino y Dorado)</option>
                            <option value="dark">Oscuro</option>
                            <option value="light">Claro</option>
                        </select>
                    </div>
                    <div class="form-check form-switch mb-3">
                        <input class="form-check-input" type="checkbox" id="autosave" checked>
                        <label class="form-check-label fw-semibold">Activar autoguardado (cada 30 segundos)</label>
                    </div>
                    <button type="button" onclick="guardarPreferencias()" class="btn btn-primary">Guardar Preferencias</button>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-lg-6 mb-4">
        <div class="card border-0 shadow-sm" data-aos="fade-up" data-aos-delay="200">
            <div class="card-header bg-transparent border-bottom">
                <h5 class="mb-0"><i class="fas fa-chart-simple me-2 text-warning"></i> Estadísticas del Sistema</h5>
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-6 mb-3">
                        <div class="p-3 bg-light rounded-3">
                            <i class="fas fa-users fa-2x text-warning mb-2"></i>
                            <h4 class="mb-0" id="totalClientes">0</h4>
                            <small class="text-muted">Clientes</small>
                        </div>
                    </div>
                    <div class="col-6 mb-3">
                        <div class="p-3 bg-light rounded-3">
                            <i class="fas fa-ring fa-2x text-warning mb-2"></i>
                            <h4 class="mb-0" id="totalPedidos">0</h4>
                            <small class="text-muted">Pedidos</small>
                        </div>
                    </div>
                    <div class="col-6 mb-3">
                        <div class="p-3 bg-light rounded-3">
                            <i class="fas fa-chart-line fa-2x text-warning mb-2"></i>
                            <h4 class="mb-0" id="totalVentas">0</h4>
                            <small class="text-muted">Ventas</small>
                        </div>
                    </div>
                    <div class="col-6 mb-3">
                        <div class="p-3 bg-light rounded-3">
                            <i class="fas fa-users fa-2x text-warning mb-2"></i>
                            <h4 class="mb-0" id="totalUsuarios">0</h4>
                            <small class="text-muted">Usuarios</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="card border-0 shadow-sm mt-4" data-aos="fade-up" data-aos-delay="300">
            <div class="card-header bg-transparent border-bottom">
                <h5 class="mb-0"><i class="fas fa-info-circle me-2 text-warning"></i> Información del Sistema</h5>
            </div>
            <div class="card-body">
                <div class="row mb-2">
                    <div class="col-5"><strong>Versión del Sistema</strong></div>
                    <div class="col-7">1.0.0</div>
                </div>
                <div class="row mb-2">
                    <div class="col-5"><strong>Laravel Version</strong></div>
                    <div class="col-7">{{ app()->version() }}</div>
                </div>
                <div class="row mb-2">
                    <div class="col-5"><strong>PHP Version</strong></div>
                    <div class="col-7">{{ phpversion() }}</div>
                </div>
                <div class="row mb-2">
                    <div class="col-5"><strong>Base de Datos</strong></div>
                    <div class="col-7">MySQL</div>
                </div>
                <div class="row mb-2">
                    <div class="col-5"><strong>Último Respaldo</strong></div>
                    <div class="col-7" id="lastBackup">No disponible</div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function exportarRespaldo() {
    window.location.href = '/configuracion/exportar';
}

function guardarPreferencias() {
    const itemsPerPage = document.getElementById('itemsPerPage').value;
    const theme = document.getElementById('theme').value;
    const autosave = document.getElementById('autosave').checked;
    
    localStorage.setItem('itemsPerPage', itemsPerPage);
    localStorage.setItem('theme', theme);
    localStorage.setItem('autosave', autosave);
    
    alert('Preferencias guardadas correctamente');
    
    if (theme !== 'default') {
        alert('El tema cambiará al recargar la página');
    }
}

fetch('/api/configuracion/stats')
    .then(response => response.json())
    .then(data => {
        document.getElementById('totalClientes').innerText = data.totalClientes || 0;
        document.getElementById('totalPedidos').innerText = data.totalPedidos || 0;
        document.getElementById('totalVentas').innerText = data.totalVentas || 0;
        document.getElementById('totalUsuarios').innerText = data.totalUsuarios || 0;
    })
    .catch(error => console.error('Error:', error));

const savedItemsPerPage = localStorage.getItem('itemsPerPage');
const savedTheme = localStorage.getItem('theme');
const savedAutosave = localStorage.getItem('autosave');

if (savedItemsPerPage) document.getElementById('itemsPerPage').value = savedItemsPerPage;
if (savedTheme) document.getElementById('theme').value = savedTheme;
if (savedAutosave) document.getElementById('autosave').checked = savedAutosave === 'true';
</script>
@endsection