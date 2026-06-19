@extends('layouts.app')

@section('title', 'Mi Perfil')
@section('header-title', 'Mi Perfil')
@section('header-subtitle', 'Administra tu información personal')

@section('content')
<div class="row">
    <div class="col-lg-4 mb-4">
        <div class="card border-0 shadow-sm" data-aos="fade-up">
            <div class="card-body text-center">
                <div class="position-relative d-inline-block mb-3">
                    <img src="https://ui-avatars.com/api/?background=6B1D2F&color=fff&bold=true&name={{ Auth::user()->nombres }}+{{ Auth::user()->apellidos }}" 
                         class="rounded-circle" width="120" height="120" style="border: 3px solid #D4AF37;">
                    <button class="btn btn-sm btn-warning rounded-circle position-absolute bottom-0 end-0" 
                            style="width: 35px; height: 35px;" onclick="alert('Funcionalidad en desarrollo')">
                        <i class="fas fa-camera"></i>
                    </button>
                </div>
                <h4 class="fw-bold mb-1">{{ Auth::user()->nombres }} {{ Auth::user()->apellidos }}</h4>
                <p class="text-muted mb-2">
                    <i class="fas fa-envelope me-1"></i> {{ Auth::user()->email ?? 'No registrado' }}
                </p>
                <span class="badge bg-warning">{{ Auth::user()->rol->nombre_rol ?? 'Usuario' }}</span>
                <p class="text-muted small mt-3">
                    <i class="fas fa-calendar-alt me-1"></i> Miembro desde: {{ Auth::user()->fecha_creacion ? date('d/m/Y', strtotime(Auth::user()->fecha_creacion)) : '-' }}
                </p>
            </div>
        </div>
        
        <div class="card border-0 shadow-sm mt-4" data-aos="fade-up" data-aos-delay="100">
            <div class="card-header bg-transparent border-bottom">
                <h5 class="mb-0"><i class="fas fa-chart-bar me-2 text-warning"></i> Estadísticas</h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="text-muted small">Pedidos registrados</label>
                    <h5 class="fw-bold mb-0">{{ \App\Models\Pedido::where('id_usuario_registro', Auth::id())->count() }}</h5>
                </div>
                <div class="mb-3">
                    <label class="text-muted small">Ventas realizadas</label>
                    <h5 class="fw-bold mb-0">{{ \App\Models\Venta::where('id_usuario_venta', Auth::id())->count() }}</h5>
                </div>
                <div>
                    <label class="text-muted small">Último acceso</label>
                    <h5 class="fw-bold mb-0">{{ Auth::user()->ultimo_acceso ? date('d/m/Y H:i', strtotime(Auth::user()->ultimo_acceso)) : '-' }}</h5>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm" data-aos="fade-up" data-aos-delay="200">
            <div class="card-header bg-transparent border-bottom">
                <h5 class="mb-0"><i class="fas fa-user-edit me-2 text-warning"></i> Editar Perfil</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('profile.update') }}">
                    @csrf
                    @method('PUT')
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Nombres <span class="text-danger">*</span></label>
                            <input type="text" name="nombres" class="form-control" value="{{ Auth::user()->nombres }}" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Apellidos <span class="text-danger">*</span></label>
                            <input type="text" name="apellidos" class="form-control" value="{{ Auth::user()->apellidos }}" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Email</label>
                        <input type="email" name="email" class="form-control" value="{{ Auth::user()->email }}">
                        <small class="text-muted">El email es opcional</small>
                    </div>
                    <hr>
                    <h6 class="fw-bold mb-3"><i class="fas fa-lock me-2 text-warning"></i> Cambiar Contraseña</h6>
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-semibold">Contraseña actual</label>
                            <input type="password" name="current_password" class="form-control" placeholder="Ingrese su contraseña actual">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-semibold">Nueva contraseña</label>
                            <input type="password" name="new_password" class="form-control" placeholder="Ingrese nueva contraseña">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-semibold">Confirmar contraseña</label>
                            <input type="password" name="new_password_confirmation" class="form-control" placeholder="Confirme nueva contraseña">
                        </div>
                    </div>
                    <div class="alert alert-info small mt-2">
                        <i class="fas fa-info-circle me-1"></i> La contraseña debe tener al menos 6 caracteres.
                    </div>
                    <div class="d-flex gap-2 mt-3">
                        <button type="submit" class="btn btn-primary"><i class="fas fa-save me-1"></i> Guardar Cambios</button>
                        <a href="{{ route('dashboard') }}" class="btn btn-secondary">Cancelar</a>
                    </div>
                </form>
            </div>
        </div>
        
        <div class="card border-0 shadow-sm mt-4" data-aos="fade-up" data-aos-delay="300">
            <div class="card-header bg-transparent border-bottom">
                <h5 class="mb-0"><i class="fas fa-history me-2 text-warning"></i> Actividad Reciente</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr><th>Fecha</th><th>Acción</th><th>Detalle</th></tr>
                        </thead>
                        <tbody>
                            @php
                                $actividades = \App\Models\Pedido::where('id_usuario_registro', Auth::id())
                                    ->orderBy('created_at', 'desc')
                                    ->limit(5)
                                    ->get();
                            @endphp
                            @forelse($actividades as $actividad)
                            <tr>
                                <td>{{ $actividad->created_at ? date('d/m/Y H:i', strtotime($actividad->created_at)) : '-' }}</td>
                                <td><i class="fas fa-ring text-warning me-1"></i> Pedido registrado</td>
                                <td>Pedido #{{ $actividad->id_pedido }} - {{ $actividad->cliente->nombres ?? 'N/A' }} {{ $actividad->cliente->apellidos ?? '' }}</td>
                            </tr>
                            @empty
                            <tr><td colspan="3" class="text-center py-4">No hay actividad reciente</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection