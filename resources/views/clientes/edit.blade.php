@extends('layouts.app')

@section('title', 'Editar Cliente')
@section('header-title', 'Editar Cliente')
@section('header-subtitle', 'Modifica los datos del cliente')

@section('content')
<div class="card table-card border-0 shadow-sm" data-aos="fade-up">
    <div class="card-header bg-transparent border-bottom">
        <h5 class="mb-0"><i class="fas fa-user-edit me-2 text-warning"></i> Formulario de Edición</h5>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('clientes.update', $cliente->id_cliente) }}">
            @csrf
            @method('PUT')
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Nombres <span class="text-danger">*</span></label>
                    <input type="text" name="nombres" class="form-control" value="{{ old('nombres', $cliente->nombres) }}" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Apellidos <span class="text-danger">*</span></label>
                    <input type="text" name="apellidos" class="form-control" value="{{ old('apellidos', $cliente->apellidos) }}" required>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Teléfono <span class="text-danger">*</span></label>
                    <input type="tel" name="telefono" class="form-control" value="{{ old('telefono', $cliente->telefono) }}" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Teléfono Alternativo</label>
                    <input type="tel" name="telefono_alternativo" class="form-control" value="{{ old('telefono_alternativo', $cliente->telefono_alternativo) }}">
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Email</label>
                <input type="email" name="email" class="form-control" value="{{ old('email', $cliente->email) }}">
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Dirección</label>
                <textarea name="direccion" class="form-control" rows="2">{{ old('direccion', $cliente->direccion) }}</textarea>
            </div>
            <div class="d-flex gap-2 mt-4">
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Actualizar Cliente</button>
                <a href="{{ route('clientes.index') }}" class="btn btn-secondary">Cancelar</a>
            </div>
        </form>
    </div>
</div>
@endsection