<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Login - Joyería Indalicio</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <style>
        :root {
            --vino: #6B1D2F;
            --vino-oscuro: #4a1420;
            --dorado: #D4AF37;
            --dorado-oscuro: #B8960C;
            --azul-oscuro: #0A1628;
        }
        
        * { margin: 0; padding: 0; box-sizing: border-box; }
        
        body {
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            background: linear-gradient(135deg, var(--azul-oscuro) 0%, #1a1a2e 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            position: relative;
            overflow: hidden;
        }
        
        body::before {
            content: '';
            position: absolute;
            width: 300px;
            height: 300px;
            background: radial-gradient(circle, rgba(212,175,55,0.1) 0%, transparent 70%);
            top: -150px;
            right: -150px;
            border-radius: 50%;
        }
        
        body::after {
            content: '';
            position: absolute;
            width: 400px;
            height: 400px;
            background: radial-gradient(circle, rgba(107,29,47,0.1) 0%, transparent 70%);
            bottom: -200px;
            left: -200px;
            border-radius: 50%;
        }
        
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        @keyframes pulse {
            0%, 100% { transform: scale(1); box-shadow: 0 0 0 0 rgba(212,175,55,0.4); }
            50% { transform: scale(1.05); box-shadow: 0 0 0 15px rgba(212,175,55,0); }
        }
        
        .login-card {
            background: rgba(255,255,255,0.98);
            border-radius: 32px;
            width: 100%;
            max-width: 450px;
            overflow: hidden;
            box-shadow: 0 25px 50px -12px rgba(0,0,0,0.3);
            animation: fadeInUp 0.6s ease;
            position: relative;
            z-index: 1;
        }
        
        .login-header {
            background: linear-gradient(135deg, var(--vino) 0%, var(--vino-oscuro) 100%);
            padding: 40px 30px;
            text-align: center;
        }
        
        .logo-icon {
            width: 80px;
            height: 80px;
            background: var(--dorado);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            animation: pulse 2s infinite;
        }
        
        .logo-icon i { font-size: 45px; color: var(--vino); }
        .login-header h1 { color: white; font-size: 28px; font-weight: 800; margin-bottom: 8px; }
        .login-header p { color: rgba(255,255,255,0.8); font-size: 14px; }
        
        .login-body { padding: 40px 35px; }
        
        .input-group { margin-bottom: 25px; }
        .input-group label {
            display: block;
            margin-bottom: 10px;
            font-weight: 600;
            color: #333;
            font-size: 14px;
        }
        .input-group label i { margin-right: 8px; color: var(--dorado); }
        
        .input-field {
            position: relative;
        }
        .input-field i {
            position: absolute;
            left: 18px;
            top: 50%;
            transform: translateY(-50%);
            color: #9ca3af;
            font-size: 18px;
        }
        .input-field input {
            width: 100%;
            padding: 16px 20px 16px 50px;
            border: 2px solid #e5e7eb;
            border-radius: 16px;
            font-size: 15px;
            transition: all 0.3s;
        }
        .input-field input:focus {
            outline: none;
            border-color: var(--dorado);
            box-shadow: 0 0 0 4px rgba(212,175,55,0.1);
        }
        
        .btn-login {
            width: 100%;
            background: linear-gradient(135deg, var(--dorado), var(--dorado-oscuro));
            border: none;
            padding: 16px;
            border-radius: 16px;
            color: var(--vino);
            font-weight: 800;
            font-size: 16px;
            cursor: pointer;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }
        
        .btn-login:hover { transform: translateY(-3px); box-shadow: 0 10px 25px rgba(212,175,55,0.3); }
        
        .demo-credentials {
            background: var(--gris-claro);
            border-radius: 16px;
            padding: 15px;
            margin-top: 20px;
            text-align: center;
        }
        
        .demo-credentials strong { color: var(--dorado); }
        
        .login-footer {
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #e5e7eb;
            text-align: center;
            font-size: 12px;
            color: #6c757d;
        }
    </style>
</head>
<body>

<div class="login-card">
    <div class="login-header">
        <div class="logo-icon"><i class="fas fa-gem"></i></div>
        <h1>Joyería Indalicio</h1>
        <p>Sistema de Gestión de Inventarios y Ventas</p>
    </div>
    <div class="login-body">
        @if(session('success'))
        <div class="alert alert-success mb-3">{{ session('success') }}</div>
        @endif
        @if($errors->any())
        <div class="alert alert-danger mb-3">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ url('/login') }}">
            @csrf
            <div class="input-group">
                <label><i class="fas fa-user-circle"></i> Nombre de Usuario</label>
                <div class="input-field">
                    <i class="fas fa-user"></i>
                    <input type="text" name="nombre_usuario" placeholder="Ingrese su usuario" value="{{ old('nombre_usuario') }}" required autofocus>
                </div>
            </div>
            <div class="input-group">
                <label><i class="fas fa-lock"></i> Contraseña</label>
                <div class="input-field">
                    <i class="fas fa-key"></i>
                    <input type="password" name="password" placeholder="Ingrese su contraseña" required>
                </div>
            </div>
            <button type="submit" class="btn-login"><i class="fas fa-sign-in-alt"></i> Iniciar Sesión</button>
        </form>

        <div class="demo-credentials">
            <strong><i class="fas fa-info-circle"></i> Credenciales de Prueba</strong>
            <p class="mb-0 mt-2"><i class="fas fa-user"></i> Usuario: <strong>admin</strong></p>
            <p class="mb-0"><i class="fas fa-key"></i> Contraseña: <strong>admin123</strong></p>
        </div>
        <div class="login-footer">
            <i class="fas fa-copyright"></i> 2025 Joyería Indalicio - El Alto, Bolivia
        </div>
    </div>
</div>

<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>AOS.init();</script>
</body>
</html>