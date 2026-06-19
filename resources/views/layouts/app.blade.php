<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Joyería Indalicio - @yield('title', 'Sistema de Gestión')</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <!-- AOS Animations -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    
    <style>
        :root {
            --vino: #6B1D2F;
            --vino-oscuro: #4a1420;
            --vino-claro: #8B2A42;
            --dorado: #D4AF37;
            --dorado-oscuro: #B8960C;
            --dorado-claro: #E8C857;
            --azul-oscuro: #0A1628;
            --gris-claro: #F8F9FA;
            --blanco: #FFFFFF;
        }
        
        * { margin: 0; padding: 0; box-sizing: border-box; }
        
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, var(--azul-oscuro) 0%, #1a1a2e 100%);
            min-height: 100vh;
            overflow-x: hidden;
        }
        
        /* Animaciones */
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        @keyframes slideInLeft {
            from { opacity: 0; transform: translateX(-30px); }
            to { opacity: 1; transform: translateX(0); }
        }
        
        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.05); }
        }
        
        .animate-fadeInUp { animation: fadeInUp 0.6s ease; }
        .animate-slideInLeft { animation: slideInLeft 0.5s ease; }
        
        /* Sidebar */
        .sidebar {
            width: 280px;
            background: linear-gradient(180deg, var(--vino) 0%, var(--vino-oscuro) 100%);
            position: fixed;
            height: 100vh;
            overflow-y: auto;
            transition: all 0.3s;
            z-index: 1000;
            box-shadow: 5px 0 20px rgba(0,0,0,0.2);
        }
        
        .sidebar::-webkit-scrollbar { width: 5px; }
        .sidebar::-webkit-scrollbar-track { background: rgba(255,255,255,0.1); }
        .sidebar::-webkit-scrollbar-thumb { background: var(--dorado); border-radius: 5px; }
        
        .logo {
            padding: 25px 20px;
            text-align: center;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            margin-bottom: 20px;
        }
        
        .logo-icon {
            width: 60px;
            height: 60px;
            background: var(--dorado);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 15px;
            animation: pulse 2s infinite;
        }
        
        .logo-icon i { font-size: 30px; color: var(--vino); }
        .logo-text { font-size: 22px; font-weight: 800; color: var(--dorado); }
        .logo-sub { font-size: 11px; color: rgba(255,255,255,0.6); margin-top: 5px; }
        
        .nav-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 20px;
            margin: 5px 15px;
            color: rgba(255,255,255,0.8);
            text-decoration: none;
            border-radius: 12px;
            transition: all 0.3s;
            cursor: pointer;
        }
        
        .nav-item:hover, .nav-item.active {
            background: rgba(212, 175, 55, 0.2);
            color: var(--dorado);
            transform: translateX(5px);
        }
        
        .nav-item i { width: 24px; font-size: 18px; }
        
        .submenu {
            margin-left: 50px;
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.3s ease;
        }
        
        .submenu.open { max-height: 300px; }
        
        .submenu-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 16px;
            margin: 5px 0;
            color: rgba(255,255,255,0.6);
            text-decoration: none;
            border-radius: 10px;
            font-size: 13px;
            transition: all 0.3s;
        }
        
        .submenu-item:hover, .submenu-item.active {
            background: rgba(212, 175, 55, 0.15);
            color: var(--dorado);
            padding-left: 22px;
        }
        
        .nav-item .fa-chevron-down {
            margin-left: auto;
            transition: transform 0.3s;
            font-size: 12px;
        }
        
        .nav-item .fa-chevron-down.rotated { transform: rotate(180deg); }
        
        /* Main Content */
        .main-content {
            flex: 1;
            margin-left: 280px;
            padding: 20px 30px;
        }
        
        /* Header */
        .top-header {
            background: var(--blanco);
            border-radius: 20px;
            padding: 15px 25px;
            margin-bottom: 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            border-left: 4px solid var(--dorado);
        }
        
        .header-left h1 {
            font-size: 24px;
            font-weight: 700;
            color: var(--vino);
            margin-bottom: 5px;
        }
        
        .header-left p { color: #6c757d; font-size: 13px; }
        
        .user-profile {
            display: flex;
            align-items: center;
            gap: 15px;
            background: var(--gris-claro);
            padding: 8px 20px;
            border-radius: 50px;
            transition: all 0.3s;
            cursor: pointer;
        }
        
        .user-profile:hover { background: #e9ecef; transform: scale(1.02); }
        
        .user-profile img {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            border: 2px solid var(--dorado);
        }
        
        .role-badge {
            background: linear-gradient(135deg, var(--dorado), var(--dorado-oscuro));
            color: var(--vino);
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
        }
        
        /* Cards */
        .stat-card {
            background: var(--blanco);
            border-radius: 20px;
            padding: 22px;
            transition: all 0.3s;
            border: 1px solid rgba(212, 175, 55, 0.2);
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
            border-color: var(--dorado);
        }
        
        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .table-card {
            background: var(--blanco);
            border-radius: 20px;
            padding: 20px;
            margin-bottom: 25px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            border: 1px solid rgba(212, 175, 55, 0.15);
        }
        
        .table-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 2px solid rgba(212, 175, 55, 0.3);
        }
        
        .btn-primary {
            background: linear-gradient(135deg, var(--dorado), var(--dorado-oscuro));
            border: none;
            padding: 10px 24px;
            border-radius: 12px;
            font-weight: 600;
            color: var(--vino);
            transition: all 0.3s;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(212, 175, 55, 0.4);
            color: var(--vino-oscuro);
        }
        
        .btn-secondary {
            background: linear-gradient(135deg, var(--vino), var(--vino-oscuro));
            border: none;
            padding: 10px 24px;
            border-radius: 12px;
            font-weight: 600;
            color: var(--blanco);
            transition: all 0.3s;
        }
        
        .btn-secondary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(107, 29, 47, 0.4);
        }
        
        .status-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
        }
        
        .status-cotizado { background: #fff3e0; color: #ff9800; }
        .status-aprobado { background: #e3f2fd; color: #2196f3; }
        .status-en_produccion { background: #fce4ec; color: #e91e63; }
        .status-terminado { background: #e8f5e9; color: #4caf50; }
        .status-entregado { background: #e0f2fe; color: #00bcd4; }
        
        .alert-success {
            background: #d4edda;
            color: #155724;
            padding: 12px 20px;
            border-radius: 12px;
            border-left: 4px solid #28a745;
            animation: slideInLeft 0.3s ease;
        }
        
        .alert-error {
            background: #f8d7da;
            color: #721c24;
            padding: 12px 20px;
            border-radius: 12px;
            border-left: 4px solid #dc3545;
            animation: slideInLeft 0.3s ease;
        }
        
        @media (max-width: 992px) {
            .sidebar { width: 80px; }
            .sidebar .logo-text, .sidebar .logo-sub, .sidebar .nav-item span, .sidebar .submenu-item span { display: none; }
            .sidebar .nav-item .fa-chevron-down { display: none; }
            .sidebar .submenu { margin-left: 0; max-height: none; }
            .main-content { margin-left: 80px; padding: 15px; }
        }
    </style>
    @stack('styles')
</head>
<body>

<div class="dashboard-container" style="display: flex; min-height: 100vh;">
    <aside class="sidebar">
        <div class="logo">
            <div class="logo-icon"><i class="fas fa-gem"></i></div>
            <div class="logo-text">Joyería Indalicio</div>
            <div class="logo-sub">Sistema de Gestión</div>
        </div>
        <nav class="nav-menu">
            @php
                $user = Auth::user();
                $isAdmin = $user && $user->isAdmin();
                $isMaestro = $user && $user->isMaestroJoyero();
            @endphp
            
            <a href="{{ route('dashboard') }}" class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="fas fa-tachometer-alt"></i> <span>Dashboard</span>
            </a>
            
            @if($isAdmin || $isMaestro)
            <div class="nav-item" onclick="toggleSubmenu('submenu-gestion')">
                <i class="fas fa-cogs"></i> <span>Gestión</span>
                <i class="fas fa-chevron-down" id="arrow-gestion"></i>
            </div>
            <div id="submenu-gestion" class="submenu">
                <a href="{{ route('clientes.index') }}" class="submenu-item"><i class="fas fa-users"></i> <span>Clientes</span></a>
                <a href="{{ route('minerales.index') }}" class="submenu-item"><i class="fas fa-gem"></i> <span>Minerales</span></a>
                <a href="{{ route('piedras.index') }}" class="submenu-item"><i class="fas fa-diamond"></i> <span>Piedras</span></a>
                @if($isAdmin)
                <a href="{{ route('usuarios.index') }}" class="submenu-item"><i class="fas fa-user-shield"></i> <span>Usuarios</span></a>
                @endif
            </div>
            @endif
            
            <div class="nav-item" onclick="toggleSubmenu('submenu-pedidos')">
                <i class="fas fa-ring"></i> <span>Pedidos</span>
                <i class="fas fa-chevron-down" id="arrow-pedidos"></i>
            </div>
            <div id="submenu-pedidos" class="submenu">
                <a href="{{ route('pedidos.index') }}" class="submenu-item"><i class="fas fa-list"></i> <span>Lista de Pedidos</span></a>
                <a href="{{ route('pedidos.create') }}" class="submenu-item"><i class="fas fa-plus"></i> <span>Nuevo Pedido</span></a>
            </div>
            
            <div class="nav-item" onclick="toggleSubmenu('submenu-ventas')">
                <i class="fas fa-chart-line"></i> <span>Ventas</span>
                <i class="fas fa-chevron-down" id="arrow-ventas"></i>
            </div>
            <div id="submenu-ventas" class="submenu">
                <a href="{{ route('ventas.index') }}" class="submenu-item"><i class="fas fa-list"></i> <span>Historial de Ventas</span></a>
                <a href="{{ route('ventas.create') }}" class="submenu-item"><i class="fas fa-calculator"></i> <span>Cotizador con IA</span></a>
            </div>
            
            <a href="{{ route('produccion.index') }}" class="nav-item {{ request()->routeIs('produccion.*') ? 'active' : '' }}">
                <i class="fas fa-industry"></i> <span>Producción</span>
            </a>
            
            @if($isAdmin || $isMaestro)
            <div class="nav-item" onclick="toggleSubmenu('submenu-reportes')">
                <i class="fas fa-chart-bar"></i> <span>Reportes</span>
                <i class="fas fa-chevron-down" id="arrow-reportes"></i>
            </div>
            <div id="submenu-reportes" class="submenu">
                <a href="{{ route('reportes.ventas') }}" class="submenu-item"><i class="fas fa-chart-line"></i> <span>Ventas</span></a>
                <a href="{{ route('reportes.rentabilidad') }}" class="submenu-item"><i class="fas fa-chart-pie"></i> <span>Rentabilidad</span></a>
                <a href="{{ route('reportes.clientes') }}" class="submenu-item"><i class="fas fa-trophy"></i> <span>Top Clientes</span></a>
                <a href="{{ route('reportes.inventario') }}" class="submenu-item"><i class="fas fa-boxes"></i> <span>Inventario</span></a>
            </div>
            @endif
        </nav>
    </aside>

    <main class="main-content">
        <header class="top-header animate-slideInLeft">
            <div class="header-left">
                <h1>@yield('header-title', 'Dashboard')</h1>
                <p>@yield('header-subtitle', 'Bienvenido de vuelta')</p>
            </div>
            <div class="user-profile">
                <img src="https://ui-avatars.com/api/?background=6B1D2F&color=fff&bold=true&name={{ Auth::user()->nombres ?? 'Admin' }}" alt="Profile">
                <span>{{ Auth::user()->nombre_completo ?? 'Administrador' }}</span>
                <span class="role-badge">
                    @if($isAdmin) Administrador
                    @elseif($isMaestro) Maestro Joyero
                    @else Vendedor @endif
                </span>
                <form method="POST" action="{{ route('logout') }}" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-link text-danger p-0">
                        <i class="fas fa-sign-out-alt"></i>
                    </button>
                </form>
            </div>
        </header>

        @if(session('success'))
        <div class="alert-success mb-3"><i class="fas fa-check-circle"></i> {{ session('success') }}</div>
        @endif
        @if(session('error'))
        <div class="alert-error mb-3"><i class="fas fa-exclamation-circle"></i> {{ session('error') }}</div>
        @endif
        @if($errors->any())
        <div class="alert-error mb-3">
            @foreach($errors->all() as $error)<div>{{ $error }}</div>@endforeach
        </div>
        @endif

        @yield('content')
    </main>
</div>

<script>
    AOS.init({ duration: 1000, once: true });
    
    function toggleSubmenu(id) {
        var submenu = document.getElementById(id);
        var arrow = document.getElementById('arrow-' + id.replace('submenu-', ''));
        if (submenu) {
            submenu.classList.toggle('open');
            if (arrow) arrow.classList.toggle('rotated');
        }
    }
    
    document.addEventListener('DOMContentLoaded', function() {
        var currentRoute = window.location.pathname;
        var gestionPaths = ['/clientes', '/minerales', '/piedras', '/usuarios'];
        if (gestionPaths.some(path => currentRoute.includes(path))) {
            var submenu = document.getElementById('submenu-gestion');
            var arrow = document.getElementById('arrow-gestion');
            if (submenu) submenu.classList.add('open');
            if (arrow) arrow.classList.add('rotated');
        }
        if (currentRoute.includes('/pedidos')) {
            var submenu = document.getElementById('submenu-pedidos');
            var arrow = document.getElementById('arrow-pedidos');
            if (submenu) submenu.classList.add('open');
            if (arrow) arrow.classList.add('rotated');
        }
        if (currentRoute.includes('/ventas')) {
            var submenu = document.getElementById('submenu-ventas');
            var arrow = document.getElementById('arrow-ventas');
            if (submenu) submenu.classList.add('open');
            if (arrow) arrow.classList.add('rotated');
        }
        if (currentRoute.includes('/reportes')) {
            var submenu = document.getElementById('submenu-reportes');
            var arrow = document.getElementById('arrow-reportes');
            if (submenu) submenu.classList.add('open');
            if (arrow) arrow.classList.add('rotated');
        }
    });
    
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;
    
    function deleteItem(url, id) {
        if (confirm('¿Estás seguro de eliminar este registro?')) {
            fetch(url + '/' + id, {
                method: 'DELETE',
                headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' }
            })
            .then(response => response.json())
            .then(data => { if (data.success) location.reload(); })
            .catch(error => console.error('Error:', error));
        }
    }
</script>
@stack('scripts')
</body>
</html>