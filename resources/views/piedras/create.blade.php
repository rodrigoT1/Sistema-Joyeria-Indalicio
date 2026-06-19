@extends('layouts.app')

@section('title', 'Nueva Piedra Preciosa')
@section('header-title', 'Registrar Nueva Piedra Preciosa')
@section('header-subtitle', 'Ingresa los datos de la piedra')

@section('content')
<div class="card table-card border-0 shadow-sm" data-aos="fade-up">
    <div class="card-header bg-transparent border-bottom">
        <h5 class="mb-0"><i class="fas fa-gem me-2 text-warning"></i> Formulario de Registro</h5>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('piedras.store') }}">
            @csrf
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Nombre de la Piedra <span class="text-danger">*</span></label>
                    <input type="text" name="nombre_piedra" class="form-control" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Categoría <span class="text-danger">*</span></label>
                    <select name="id_categoria_piedra" class="form-select" required>
                        <option value="">Seleccione...</option>
                        @foreach($categorias as $categoria)
                        <option value="{{ $categoria->id_categoria_piedra }}">{{ $categoria->nombre_categoria }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Precio por Quilate (Bs) <span class="text-danger">*</span></label>
                    <input type="number" step="0.01" name="precio_por_quilate_actual" class="form-control" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Stock (Unidades) <span class="text-danger">*</span></label>
                    <input type="number" name="stock_unidades" class="form-control" required>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Talla</label>
                    <input type="text" name="talla" class="form-control" placeholder="Ej: Redonda, Ovalada">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Color</label>
                    <input type="text" name="color" class="form-control" placeholder="Ej: Rojo, Azul">
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Claridad</label>
                <input type="text" name="claridad" class="form-control" placeholder="Ej: IF, VVS1">
            </div>
            <div class="d-flex gap-2 mt-4">
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Guardar Piedra</button>
                <a href="{{ route('piedras.index') }}" class="btn btn-secondary">Cancelar</a>
            </div>
        </form>
    </div>
</div>
@endsection