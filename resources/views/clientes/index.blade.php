@extends('layouts.app')

@section('title', 'Clientes')
@section('header-title', 'Gestion de Clientes')
@section('header-subtitle', 'Administra tus clientes y contactos')

@section('content')
<div class="row">
    <div class="col-md-4 mb-4">
        <div class="card stat-card border-0 shadow-sm">
            <div class="card-body d-flex align-items-center">
                <div class="stat-icon bg-warning bg-opacity-10 rounded-3 p-3 me-3">
                    <i class="fas fa-users fa-2x text-warning"></i>
                </div>
                <div>
                    <h3 class="mb-0 fw-bold">{{ $clientes->total() }}</h3>
                    <p class="text-muted mb-0">Total Clientes</p>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card table-card border-0 shadow-sm">
    <div class="card-header bg-transparent border-bottom d-flex justify-content-between align-items-center flex-wrap">
        <h5 class="mb-0"><i class="fas fa-list me-2 text-warning"></i> Lista de Clientes</h5>
        <div class="d-flex gap-2">
            <form method="GET" action="{{ route('clientes.index') }}" class="d-flex gap-2">
                <input type="text" name="search" placeholder="Buscar cliente..." value="{{ $search ?? '' }}" class="form-control form-control-sm" style="width: 250px;">
                <button type="submit" class="btn btn-sm btn-warning"><i class="fas fa-search"></i> Buscar</button>
                @if($search ?? '')
                <a href="{{ route('clientes.index') }}" class="btn btn-sm btn-secondary">Limpiar</a>
                @endif
            </form>
            <a href="{{ route('clientes.create') }}" class="btn btn-sm btn-primary"><i class="fas fa-plus"></i> Nuevo Cliente</a>
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr><th>ID</th><th>Nombre Completo</th><th>Telefono</th><th>Email</th><th>Direccion</th><th>Acciones</th></tr>
                </thead>
                <tbody>
                    @forelse($clientes as $cliente)
                    <tr>
                        <td>#{{ $cliente->id_cliente }}</td>
                        <td class="fw-semibold">{{ $cliente->nombres }} {{ $cliente->apellidos }}</td>
                        <td>{{ $cliente->telefono }}</td>
                        <td>{{ $cliente->email ?? '-' }}</td>
                        <td>{{ $cliente->direccion ?? '-' }}</td>
                        <td>
                            <a href="{{ route('clientes.edit', $cliente->id_cliente) }}" class="btn btn-sm btn-outline-primary me-1">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('clientes.destroy', $cliente->id_cliente) }}" method="POST" style="display: inline-block;" onsubmit="return confirm('¿Eliminar este cliente?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="text-center py-5">No hay clientes registrados</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="card-footer bg-transparent">
        {{ $clientes->links() }}
    </div>
</div>
@endsection