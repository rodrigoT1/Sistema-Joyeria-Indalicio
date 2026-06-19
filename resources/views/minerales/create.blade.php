@extends('layouts.app')

@section('title', 'Nuevo Mineral')
@section('header-title', 'Registrar Nuevo Mineral')
@section('header-subtitle', 'Ingresa los datos del mineral')

@section('content')
<div class="card table-card border-0 shadow-sm" data-aos="fade-up">
    <div class="card-header bg-transparent border-bottom">
        <h5 class="mb-0"><i class="fas fa-gem me-2 text-warning"></i> Formulario de Registro</h5>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('minerales.store') }}">
            @csrf
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Nombre del Mineral <span class="text-danger">*</span></label>
                    <input type="text" name="nombre_mineral" class="form-control" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Categoría <span class="text-danger">*</span></label>
                    <select name="id_categoria_mineral" class="form-select" required>
                        <option value="">Seleccione...</option>
                        @foreach($categorias as $categoria)
                        <option value="{{ $categoria->id_categoria_mineral }}">{{ $categoria->nombre_categoria }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Pureza (Quilates)</label>
                    <select name="pureza_quilates" class="form-select">
                        <option value="">Sin pureza</option>
                        <option value="10">10k</option>
                        <option value="14">14k</option>
                        <option value="18">18k</option>
                        <option value="24">24k</option>
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Precio por Gramo (Bs) <span class="text-danger">*</span></label>
                    <input type="number" step="0.01" name="precio_por_gramo_actual" class="form-control" required>
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Stock (gramos) <span class="text-danger">*</span></label>
                <input type="number" step="0.01" name="stock_gramos" class="form-control" required>
            </div>
            <div class="d-flex gap-2 mt-4">
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Guardar Mineral</button>
                <a href="{{ route('minerales.index') }}" class="btn btn-secondary">Cancelar</a>
            </div>
        </form>
    </div>
</div>
@endsection