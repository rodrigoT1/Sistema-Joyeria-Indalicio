@extends('layouts.app')

@section('title', 'Usuarios')
@section('header-title', 'Gestion de Usuarios')
@section('header-subtitle', 'Administra los usuarios del sistema')

@section('content')
<div class="row">
    <div class="col-md-4 mb-4">
        <div class="card stat-card border-0 shadow-sm">
            <div class="card-body d-flex align-items-center">
                <div class="stat-icon bg-warning bg-opacity-10 rounded-3 p-3 me-3">
                    <i class="fas fa-users fa-2x text-warning"></i>
                </div>
                <div>
                    <h3 class="mb-0 fw-bold">{{ $usuarios->total() }}</h3>
                    <p class="text-muted mb-0">Total Usuarios</p>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-4">
        <div class="card stat-card border-0 shadow-sm">
            <div class="card-body d-flex align-items-center">
                <div class="stat-icon bg-success bg-opacity-10 rounded-3 p-3 me-3">
                    <i class="fas fa-user-check fa-2x text-success"></i>
                </div>
                <div>
                    <h3 class="mb-0 fw-bold">{{ \App\Models\User::where('activo', true)->count() }}</h3>
                    <p class="text-muted mb-0">Usuarios Activos</p>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-4">
        <div class="card stat-card border-0 shadow-sm">
            <div class="card-body d-flex align-items-center">
                <div class="stat-icon bg-danger bg-opacity-10 rounded-3 p-3 me-3">
                    <i class="fas fa-user-shield fa-2x text-danger"></i>
                </div>
                <div>
                    <h3 class="mb-0 fw-bold">{{ \App\Models\User::where('id_rol', 3)->count() }}</h3>
                    <p class="text-muted mb-0">Administradores</p>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card table-card border-0 shadow-sm">
    <div class="card-header bg-transparent border-bottom d-flex justify-content-between align-items-center flex-wrap">
        <h5 class="mb-0"><i class="fas fa-list me-2 text-warning"></i> Lista de Usuarios</h5>
        <div class="d-flex gap-2 mt-2 mt-sm-0">
            <form method="GET" action="{{ route('usuarios.index') }}" class="d-flex gap-2">
                <input type="text" name="search" placeholder="Buscar usuario..." value="{{ $search ?? '' }}" class="form-control form-control-sm" style="width: 250px;">
                <button type="submit" class="btn btn-sm btn-warning"><i class="fas fa-search"></i> Buscar</button>
                @if($search ?? '')
                <a href="{{ route('usuarios.index') }}" class="btn btn-sm btn-secondary">Limpiar</a>
                @endif
            </form>
            <a href="{{ route('usuarios.create') }}" class="btn btn-sm btn-primary"><i class="fas fa-plus"></i> Nuevo Usuario</a>
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Usuario</th>
                        <th>Nombre Completo</th>
                        <th>Email</th>
                        <th>Rol</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($usuarios as $usuario)
                    <tr>
                        <td>#{{ $usuario->id_usuario }}</td>
                        <td class="fw-semibold">{{ $usuario->nombre_usuario }}</td>
                        <td>{{ $usuario->nombres }} {{ $usuario->apellidos }}</td>
                        <td>{{ $usuario->email ?? '-' }}</td>
                        <td><span class="badge bg-info">{{ $usuario->rol->nombre_rol ?? '-' }}</span></td>
                        <td>
                            @if($usuario->activo)
                            <span class="badge bg-success">Activo</span>
                            @else
                            <span class="badge bg-secondary">Inactivo</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('usuarios.edit', $usuario->id_usuario) }}" class="btn btn-sm btn-outline-primary me-1">
                                <i class="fas fa-edit"></i>
                            </a>
                            @if($usuario->id_usuario != Auth::id())
                            <form action="{{ route('usuarios.destroy', $usuario->id_usuario) }}" method="POST" style="display: inline-block;" onsubmit="return confirm('¿Eliminar este usuario?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-5">
                            <i class="fas fa-users fa-3x text-muted mb-3 d-block"></i>
                            <p class="text-muted">No hay usuarios registrados</p>
                            <a href="{{ route('usuarios.create') }}" class="btn btn-primary btn-sm">Crear primer usuario</a>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="card-footer bg-transparent">
        {{ $usuarios->links() }}
    </div>
</div>
@endsection