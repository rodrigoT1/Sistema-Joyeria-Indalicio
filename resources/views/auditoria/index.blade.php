@extends('layouts.app')

@section('title', 'Auditoría')
@section('header-title', 'Auditoría de Cambios')
@section('header-subtitle', 'Historial de modificaciones del sistema')

@section('content')
<div class="card border-0 shadow-sm" data-aos="fade-up">
    <div class="card-header bg-transparent border-bottom">
        <h5 class="mb-0"><i class="fas fa-history me-2 text-warning"></i> Historial de Cambios</h5>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Tabla</th>
                        <th>Registro</th>
                        <th>Campo</th>
                        <th>Valor Anterior</th>
                        <th>Valor Nuevo</th>
                        <th>Usuario</th>
                        <th>Fecha</th>
                    </tr>
                </thead>
                <tbody id="auditoriaTable">
                    <tr><td colspan="8" class="text-center py-5">Cargando datos...</td></tr>
                </tbody>
            </table>
        </div>
    </div>
    <div class="card-footer bg-transparent">
        <div id="pagination" class="d-flex justify-content-center"></div>
    </div>
</div>

<script>
let currentPage = 1;
let totalPages = 1;

function cargarAuditoria(page = 1) {
    fetch(`/api/auditoria?page=${page}`)
        .then(response => response.json())
        .then(data => {
            const tbody = document.getElementById('auditoriaTable');
            totalPages = data.last_page;
            
            if (data.data.length === 0) {
                tbody.innerHTML = '<tr><td colspan="8" class="text-center py-5">No hay registros de auditoría</td></tr>';
                return;
            }
            
            tbody.innerHTML = data.data.map(item => `
                <tr>
                    <td class="text-muted">#${item.id_auditoria}</td>
                    <td><span class="badge bg-secondary">${item.tabla_afectada}</span></td>
                    <td>${item.id_registro_afectado}</td>
                    <td><code>${item.campo_modificado}</code></td>
                    <td class="text-danger">${item.valor_anterior || '-'}</td>
                    <td class="text-success">${item.valor_nuevo || '-'}</td>
                    <td><i class="fas fa-user me-1"></i> ${item.usuario?.nombre_usuario || 'Sistema'}</td>
                    <td><small>${new Date(item.fecha_cambio).toLocaleString()}</small></td>
                </tr>
            `).join('');
            
            renderPagination();
        })
        .catch(error => {
            console.error('Error:', error);
            document.getElementById('auditoriaTable').innerHTML = '<tr><td colspan="8" class="text-center py-5 text-danger">Error al cargar datos</td></tr>';
        });
}

function renderPagination() {
    let paginationHtml = '<nav><ul class="pagination">';
    
    if (currentPage > 1) {
        paginationHtml += `<li class="page-item"><button class="page-link" onclick="cargarAuditoria(${currentPage - 1})">Anterior</button></li>`;
    }
    
    for (let i = 1; i <= Math.min(totalPages, 5); i++) {
        paginationHtml += `<li class="page-item ${i === currentPage ? 'active' : ''}">
            <button class="page-link" onclick="cargarAuditoria(${i})">${i}</button>
        </li>`;
    }
    
    if (currentPage < totalPages) {
        paginationHtml += `<li class="page-item"><button class="page-link" onclick="cargarAuditoria(${currentPage + 1})">Siguiente</button></li>`;
    }
    
    paginationHtml += '</ul></nav>';
    document.getElementById('pagination').innerHTML = paginationHtml;
}

cargarAuditoria();
</script>
@endsection