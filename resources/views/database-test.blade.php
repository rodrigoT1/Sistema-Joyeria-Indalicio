<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prueba de Conexión - Joyería Indalicio</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }
        
        .container {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            overflow: hidden;
            max-width: 800px;
            width: 100%;
        }
        
        .header {
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }
        
        .header h1 {
            font-size: 28px;
            margin-bottom: 10px;
        }
        
        .header p {
            opacity: 0.9;
            font-size: 14px;
        }
        
        .content {
            padding: 30px;
        }
        
        .status-card {
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 25px;
            text-align: center;
        }
        
        .status-card.success {
            background: linear-gradient(135deg, #84fab0 0%, #8fd3f4 100%);
            border: 2px solid #11998e;
        }
        
        .status-card.error {
            background: linear-gradient(135deg, #ff9a9e 0%, #fecfef 100%);
            border: 2px solid #e74c3c;
        }
        
        .status-icon {
            font-size: 60px;
            margin-bottom: 10px;
        }
        
        .status-title {
            font-size: 24px;
            font-weight: bold;
            margin-bottom: 10px;
        }
        
        .info-section {
            background: #f8f9fa;
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 20px;
        }
        
        .info-section h3 {
            color: #333;
            margin-bottom: 15px;
            border-left: 4px solid #667eea;
            padding-left: 15px;
        }
        
        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
        }
        
        .info-item {
            background: white;
            padding: 12px;
            border-radius: 10px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        
        .info-label {
            font-weight: bold;
            color: #667eea;
            font-size: 12px;
            text-transform: uppercase;
            margin-bottom: 5px;
        }
        
        .info-value {
            color: #333;
            font-size: 16px;
            word-break: break-all;
        }
        
        .table-list {
            background: white;
            border-radius: 10px;
            padding: 15px;
        }
        
        .table-item {
            display: inline-block;
            background: #667eea;
            color: white;
            padding: 5px 12px;
            border-radius: 20px;
            margin: 5px;
            font-size: 13px;
        }
        
        .count-badge {
            display: inline-block;
            background: #11998e;
            color: white;
            padding: 3px 10px;
            border-radius: 15px;
            font-size: 12px;
            margin-left: 10px;
        }
        
        .footer {
            background: #f8f9fa;
            padding: 20px;
            text-align: center;
            border-top: 1px solid #e0e0e0;
        }
        
        .btn {
            display: inline-block;
            padding: 10px 25px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            text-decoration: none;
            border-radius: 25px;
            margin: 5px;
            transition: transform 0.3s;
        }
        
        .btn:hover {
            transform: translateY(-2px);
        }
        
        .error-detail {
            background: #fff3f3;
            border-left: 4px solid #e74c3c;
            padding: 15px;
            margin-top: 15px;
            border-radius: 8px;
            font-family: monospace;
            font-size: 12px;
            overflow-x: auto;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🏪 Joyería Indalicio</h1>
            <p>Sistema de Gestión de Inventarios y Ventas</p>
        </div>
        
        <div class="content">
            @if($success)
                <div class="status-card success">
                    <div class="status-icon">✅</div>
                    <div class="status-title">¡Conexión Exitosa!</div>
                    <p>{{ $mensaje }}</p>
                </div>
            @else
                <div class="status-card error">
                    <div class="status-icon">❌</div>
                    <div class="status-title">Error de Conexión</div>
                    <p>{{ $mensaje }}</p>
                </div>
            @endif
            
            <div class="info-section">
                <h3>📊 Información de la Conexión</h3>
                <div class="info-grid">
                    <div class="info-item">
                        <div class="info-label">Estado</div>
                        <div class="info-value">{{ $conexion['estado'] }}</div>
                    </div>
                    @if($success)
                        <div class="info-item">
                            <div class="info-label">Base de Datos</div>
                            <div class="info-value">{{ $conexion['base_datos'] }}</div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">Host</div>
                            <div class="info-value">{{ $conexion['host'] }}:{{ $conexion['puerto'] }}</div>
                        </div>
                    @endif
                </div>
                
                @if(!$success && isset($conexion['error']))
                    <div class="error-detail">
                        <strong>Detalle del error:</strong><br>
                        {{ $conexion['error'] }}
                    </div>
                @endif
            </div>
            
            @if($success)
                <div class="info-section">
                    <h3>📋 Tablas en la Base de Datos</h3>
                    <div class="table-list">
                        <div class="info-item" style="margin-bottom: 15px;">
                            <div class="info-label">Total de Tablas</div>
                            <div class="info-value">{{ $tablas['total'] }} tablas</div>
                        </div>
                        <div>
                            @foreach($tablas['lista'] as $tabla)
                                <span class="table-item">{{ $tabla }}</span>
                            @endforeach
                        </div>
                    </div>
                </div>
                
                <div class="info-section">
                    <h3>📈 Registros en Tablas Clave</h3>
                    <div class="info-grid">
                        <div class="info-item">
                            <div class="info-label">Roles</div>
                            <div class="info-value">{{ $roles_count ?? 0 }} registros</div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">Usuarios</div>
                            <div class="info-value">{{ $usuarios_count ?? 0 }} registros</div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">Clientes</div>
                            <div class="info-value">{{ $clientes_count ?? 0 }} registros</div>
                        </div>
                    </div>
                </div>
            @endif
        </div>
        
        <div class="footer">
            <a href="/test-db" class="btn">🔄 Probar de Nuevo</a>
            <a href="/" class="btn">🏠 Ir al Inicio</a>
        </div>
    </div>
</body>
</html>