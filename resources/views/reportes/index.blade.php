@extends('layouts.app')

@section('title', 'Reportes')
@section('header-title', 'Centro de Reportes')
@section('header-subtitle', 'Análisis y estadísticas del negocio')

@section('content')
<div class="row">
    <div class="col-md-3 mb-4">
        <a href="{{ route('reportes.ventas') }}" class="text-decoration-none" data-aos="fade-up" data-aos-delay="100">
            <div class="card stat-card border-0 shadow-sm text-center h-100 transition-hover">
                <div class="card-body">
                    <div class="stat-icon bg-success bg-opacity-10 rounded-circle p-3 d-inline-block mb-3">
                        <i class="fas fa-chart-line fa-2x text-success"></i>
                    </div>
                    <h5 class="fw-bold mb-1">💰 Reporte de Ventas</h5>
                    <p class="text-muted small mb-0">Análisis detallado de ingresos</p>
                </div>
            </div>
        </a>
    </div>
    <div class="col-md-3 mb-4">
        <a href="{{ route('reportes.rentabilidad') }}" class="text-decoration-none" data-aos="fade-up" data-aos-delay="200">
            <div class="card stat-card border-0 shadow-sm text-center h-100 transition-hover">
                <div class="card-body">
                    <div class="stat-icon bg-warning bg-opacity-10 rounded-circle p-3 d-inline-block mb-3">
                        <i class="fas fa-chart-pie fa-2x text-warning"></i>
                    </div>
                    <h5 class="fw-bold mb-1">📊 Rentabilidad</h5>
                    <p class="text-muted small mb-0">Ganancias y pérdidas</p>
                </div>
            </div>
        </a>
    </div>
    <div class="col-md-3 mb-4">
        <a href="{{ route('reportes.clientes') }}" class="text-decoration-none" data-aos="fade-up" data-aos-delay="300">
            <div class="card stat-card border-0 shadow-sm text-center h-100 transition-hover">
                <div class="card-body">
                    <div class="stat-icon bg-info bg-opacity-10 rounded-circle p-3 d-inline-block mb-3">
                        <i class="fas fa-trophy fa-2x text-info"></i>
                    </div>
                    <h5 class="fw-bold mb-1">🏆 Top Clientes</h5>
                    <p class="text-muted small mb-0">Ranking de clientes</p>
                </div>
            </div>
        </a>
    </div>
    <div class="col-md-3 mb-4">
        <a href="{{ route('reportes.inventario') }}" class="text-decoration-none" data-aos="fade-up" data-aos-delay="400">
            <div class="card stat-card border-0 shadow-sm text-center h-100 transition-hover">
                <div class="card-body">
                    <div class="stat-icon bg-danger bg-opacity-10 rounded-circle p-3 d-inline-block mb-3">
                        <i class="fas fa-boxes fa-2x text-danger"></i>
                    </div>
                    <h5 class="fw-bold mb-1">📦 Inventario</h5>
                    <p class="text-muted small mb-0">Control de stock</p>
                </div>
            </div>
        </a>
    </div>
</div>

<div class="card border-0 shadow-sm text-center bg-gradient" style="background: linear-gradient(135deg, var(--vino), var(--vino-oscuro));" data-aos="zoom-in">
    <div class="card-body py-5">
        <i class="fas fa-chart-simple fa-4x text-white mb-3"></i>
        <h3 class="text-white mb-2">Dashboard de Análisis</h3>
        <p class="text-white-50 mb-0">Visualice estadísticas detalladas, analice la rentabilidad y mantenga el control total de su negocio.</p>
    </div>
</div>

<style>
.transition-hover {
    transition: all 0.3s ease;
}
.transition-hover:hover {
    transform: translateY(-8px);
    box-shadow: 0 15px 30px rgba(0,0,0,0.1);
}
</style>
@endsection