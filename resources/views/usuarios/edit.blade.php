@extends('layouts.app')

@section('title', 'Editar Usuario')
@section('header-title', 'Editar Usuario')
@section('header-subtitle', 'Modifica los datos del usuario')

@section('content')
<div class="card table-card border-0 shadow-sm" data-aos="fade-up">
    <div class="card-header bg-transparent border-bottom">
        <h5 class="mb-0"><i class="fas fa-user-edit me-2 text-warning"></i> Formulario de Edicion</h5>
    </div>
    <div class="card-body">
        @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <form method="POST" action="{{ route('usuarios.update', $usuario->id_usuario) }}" id="formUsuario">
            @csrf
            @method('PUT')
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Nombre de Usuario</label>
                    <input type="text" class="form-control" value="{{ $usuario->nombre_usuario }}" disabled>
                    <small class="text-muted">No se puede modificar</small>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Rol <span class="text-danger">*</span></label>
                    <select name="id_rol" class="form-select @error('id_rol') is-invalid @enderror" required>
                        @foreach($roles as $rol)
                        <option value="{{ $rol->id_rol }}" {{ $usuario->id_rol == $rol->id_rol ? 'selected' : '' }}>
                            {{ $rol->nombre_rol }}
                        </option>
                        @endforeach
                    </select>
                    @error('id_rol')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Nombres <span class="text-danger">*</span></label>
                    <input type="text" name="nombres" class="form-control @error('nombres') is-invalid @enderror" value="{{ old('nombres', $usuario->nombres) }}" required>
                    @error('nombres')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Apellidos <span class="text-danger">*</span></label>
                    <input type="text" name="apellidos" class="form-control @error('apellidos') is-invalid @enderror" value="{{ old('apellidos', $usuario->apellidos) }}" required>
                    @error('apellidos')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Email</label>
                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $usuario->email) }}">
                    <small class="text-muted">Opcional</small>
                    @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Estado</label>
                    <select name="activo" class="form-select">
                        <option value="1" {{ $usuario->activo ? 'selected' : '' }}>Activo</option>
                        <option value="0" {{ !$usuario->activo ? 'selected' : '' }}>Inactivo</option>
                    </select>
                </div>
            </div>
            
            <hr>
            <h6 class="fw-bold mb-3"><i class="fas fa-lock me-2 text-warning"></i> Cambiar Contraseña (Opcional)</h6>
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Nueva Contraseña</label>
                    <input type="password" name="password" id="password" class="form-control" placeholder="Dejar en blanco para mantener">
                    <small class="text-muted">Minimo 6 caracteres</small>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Confirmar Contraseña</label>
                    <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" placeholder="Confirme la nueva contraseña">
                </div>
            </div>
            
            <div class="alert alert-info small mt-2">
                <i class="fas fa-info-circle me-1"></i> La contraseña debe tener al menos 6 caracteres. Solo complete si desea cambiarla.
            </div>
            
            <div class="d-flex gap-2 mt-4">
                <button type="submit" class="btn btn-primary" id="btnSubmit">
                    <i class="fas fa-save me-1"></i> Actualizar Usuario
                </button>
                <a href="{{ route('usuarios.index') }}" class="btn btn-secondary">Cancelar</a>
            </div>
        </form>
    </div>
</div>

<script>
document.getElementById('formUsuario').addEventListener('submit', function(e) {
    var password = document.getElementById('password').value;
    var passwordConfirmation = document.getElementById('password_confirmation').value;
    
    if (password !== '' || passwordConfirmation !== '') {
        if (password.length < 6 && password !== '') {
            e.preventDefault();
            alert('La contraseña debe tener al menos 6 caracteres');
            return false;
        }
        if (password !== passwordConfirmation) {
            e.preventDefault();
            alert('Las contraseñas no coinciden');
            return false;
        }
    }
});
</script>
@endsection