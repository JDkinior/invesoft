<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'Invesoft') }} | Panel</title>
    <!-- Usamos los CDN de Bootstrap 5 ya que no tenemos vite compilando de fondo -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- Chart.js CDN -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700&display=swap');

        :root {
            /* Paleta de colores mejorada */
            --bg-main: #0a0a0a;
            --bg-card: #161615;
            --bg-sidebar: #0a0a0a;
            --accent: #FF6B00;
            --accent-10: rgba(255, 107, 0, 0.1);
            --accent-20: rgba(255, 107, 0, 0.2);
            --text-main: #FFFFFF;
            --text-muted: #8A92A6;
            --border-color: #3E3E3A;
            --border-radius-sm: 8px;
            --border-radius-md: 12px;
            --border-radius-lg: 20px;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        
        @keyframes slideDown {
            from { transform: translateY(-10px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }
        
        @keyframes slideUp {
            from { transform: translateY(10px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }
        
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-5px); }
        }
        
        body { 
            background-color: var(--bg-main); 
            color: var(--text-main); 
            font-family: 'Instrument Sans', 'Inter', sans-serif; 
            margin: 0;
            padding: 0;
            overflow-x: hidden;
            animation: fadeIn 0.6s ease-in-out;
        }
        
        .min-vh-100 { min-height: 100vh; }
        
        /* Sidebar Genérica */
        .sidebar { 
            background-color: var(--bg-sidebar);
            height: 100vh; 
            border-right: 1px solid var(--border-color);
            position: fixed;
            width: 250px;
            display: flex;
            flex-direction: column;
            overflow-y: auto;
            animation: slideDown 0.5s ease-in-out;
        }
        
        .sidebar-brand {
            padding: 24px 20px;
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--accent);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            border-bottom: 1px solid var(--border-color);
            animation: fadeIn 0.6s ease-in-out 0.1s both;
        }

        .sidebar-brand-link {
            display: flex;
            align-items: center;
            gap: 12px;
            color: inherit;
            text-decoration: none;
            min-width: 0;
        }

        .sidebar-brand-text {
            color: var(--text-main);
        }

        .sidebar-brand-link:hover {
            color: inherit;
        }

        .sidebar-brand > div {
            min-width: 0;
        }

        .sidebar-toggle-btn {
            display: none;
            align-items: center;
            justify-content: center;
            width: 42px;
            height: 42px;
            border-radius: 12px;
            border: 1px solid rgba(255, 107, 0, 0.35);
            background: rgba(255, 107, 0, 0.12);
            color: var(--accent);
            flex: 0 0 auto;
            transition: all 0.2s ease;
        }

        .sidebar-toggle-btn:hover {
            background: rgba(255, 107, 0, 0.2);
            border-color: var(--accent);
            transform: translateY(-1px);
        }

        .sidebar-body {
            display: grid;
            flex: 1;
            grid-template-rows: 0fr;
            opacity: 0;
            transform: translateY(-6px);
            pointer-events: none;
            visibility: hidden;
            overflow: hidden;
            will-change: grid-template-rows, opacity, transform;
        }

        .sidebar-body.is-opening,
        .sidebar-body.is-closing {
            animation-fill-mode: forwards;
        }

        .sidebar-body.is-opening {
            animation: sidebar-panel-enter 0.34s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .sidebar-body.is-closing {
            animation: sidebar-panel-enter 0.28s cubic-bezier(0.4, 0, 0.2, 1) reverse;
        }

        .sidebar-body-inner {
            min-height: 0;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            gap: 0;
        }

        .sidebar-body.is-open {
            pointer-events: auto;
            visibility: visible;
            grid-template-rows: 1fr;
            opacity: 1;
            transform: translateY(0);
        }

        @keyframes sidebar-panel-enter {
            from {
                grid-template-rows: 0fr;
                opacity: 0;
                transform: translateY(-6px);
            }
            to {
                grid-template-rows: 1fr;
                opacity: 1;
                transform: translateY(0);
            }
        }

        .main-content {
            margin-left: 250px;
        }
        
        .sidebar-brand-subtitle {
            font-size: 0.75rem;
            color: var(--text-muted);
            font-weight: 500;
            display: block;
        }
        
        .nav-link-custom { 
            color: var(--text-muted); 
            padding: 14px 20px; 
            display: flex; 
            align-items: center; 
            gap: 12px; 
            border-left: 3px solid transparent; 
            text-decoration: none;
            transition: all 0.25s ease;
            margin: 0 8px;
            border-radius: 0 var(--border-radius-md) var(--border-radius-md) 0;
        }
        
        .nav-link-custom:hover, .nav-link-custom.active { 
            color: var(--accent);
            background: var(--accent-10);
            border-left-color: var(--accent);
            transform: translateX(4px);
        }
        
        /* Contenedor Principal */
        .main-content {
            margin-left: 250px;
            padding: 30px;
            flex: 1;
            animation: slideUp 0.5s ease-in-out;
        }

        .app-shell {
            min-height: 100vh;
        }
        
        /* Navbar Superior */
        .top-navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            gap: 20px;
            flex-wrap: wrap;
            row-gap: 12px;
        }

        .top-navbar > .d-flex:first-child {
            flex: 1 1 320px;
            min-width: 220px;
        }

        .top-navbar > .d-flex:last-child {
            flex: 0 1 auto;
            flex-wrap: wrap;
            justify-content: flex-end;
            row-gap: 8px;
        }

        .top-navbar .btn {
            white-space: nowrap;
        }
        
        .search-bar {
            background-color: var(--bg-card);
            border: 1px solid var(--border-color);
            border-radius: var(--border-radius-sm);
            padding: 10px 16px;
            color: var(--text-main);
            position: relative;
            z-index: 1;
            width: clamp(220px, 45vw, 420px);
            max-width: 100%;
            transition: all 0.25s ease;
            backdrop-filter: blur(4px);
        }

        .search-icon {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-muted);
            pointer-events: none;
            z-index: 2;
        }

        .search-bar::placeholder { color: var(--text-muted); }
        
        .search-bar:focus { 
            outline: none; 
            border-color: var(--accent);
            background-color: rgba(26, 22, 21, 0.8);
            box-shadow: 0 0 0 3px rgba(255, 107, 0, 0.1);
        }
        
        /* Utilidades Typográficas */
        .text-accent { color: var(--accent) !important; }
        .text-muted-custom { color: var(--text-muted) !important; }
        
        /* Botones */
        .btn-accent { 
            background-color: var(--accent); 
            color: #fff; 
            border: none; 
            border-radius: var(--border-radius-sm);
            padding: 10px 20px;
            font-weight: 600;
            transition: all 0.25s ease;
            cursor: pointer;
        }
        
        .btn-accent:hover { 
            background-color: #e65c00;
            color: #fff;
            transform: translateY(-2px);
            box-shadow: 0 8px 16px rgba(255, 107, 0, 0.3);
        }
        
        .btn-outline-custom {
            background-color: transparent;
            color: var(--text-main);
            border: 1px solid var(--border-color);
            border-radius: var(--border-radius-sm);
            padding: 10px 20px;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.25s ease;
            cursor: pointer;
        }
        
        .btn-outline-custom:hover { 
            background-color: var(--accent-10);
            border-color: var(--accent);
            color: var(--accent);
            transform: translateY(-2px);
        }
        
        /* Cards de KPI y Generales */
        .card-custom { 
            background-color: var(--bg-card); 
            border-radius: var(--border-radius-md); 
            border: 1px solid var(--border-color); 
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.4);
            padding: 24px; 
            height: auto;
            transition: all 0.3s ease;
            animation: slideUp 0.5s ease-in-out;
        }
        
        .card-custom:hover {
            border-color: var(--accent-20);
            transform: translateY(-4px);
            box-shadow: 0 12px 32px rgba(255, 107, 0, 0.15);
        }
        
        .kpi-title { 
            font-size: 0.85rem; 
            text-transform: uppercase; 
            color: var(--text-muted); 
            font-weight: 600; 
            letter-spacing: 1px;
        }
        
        .kpi-value { 
            font-size: clamp(1.2rem, 3.5vw, 2.5rem); 
            font-weight: 700; 
            margin: 12px 0;
            background: linear-gradient(135deg, var(--text-main) 0%, var(--text-muted) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            display: inline-block;
            max-width: 100%;
            white-space: nowrap;
            overflow: hidden;
        }

        /* Allow flex children inside cards to shrink so large numbers don't overflow */
        .card-custom .d-flex > div {
            min-width: 0;
        }
        
        .kpi-trend { 
            font-size: 0.85rem; 
            color: #2ecc71;
            font-weight: 500;
        }
        
        .alert-card {
            background-color: var(--accent-10);
            border: 1px solid var(--accent-20);
        }
        
        .alert-card .kpi-title { color: var(--accent); }
        
        /* Módulo Auditoría "Recent Movements" Timeline (Línea de Tiempo inmutable) */
        .timeline-container { 
            position: relative; 
            margin-top: 20px;
        }
        
        .timeline-container::before {
            content: '';
            position: absolute;
            left: 11px;
            top: 0;
            height: 100%;
            width: 2px;
            background: linear-gradient(180deg, var(--border-color) 0%, rgba(255, 107, 0, 0.3) 100%);
        }
        
        .timeline-item { 
            position: relative; 
            padding-left: 40px; 
            margin-bottom: 25px;
            animation: slideUp 0.5s ease-in-out;
        }
        
        .timeline-item::before { 
            content: ''; 
            position: absolute; 
            left: 7px;
            top: 5px; 
            width: 10px; 
            height: 10px; 
            border-radius: 50%; 
            background: var(--text-muted); 
            border: 2px solid var(--bg-card); 
            z-index: 1;
            transition: all 0.3s ease;
        }
        
        .timeline-item.critical::before, 
        .timeline-item:first-child::before { 
            background: var(--accent);
            box-shadow: 0 0 16px rgba(255, 107, 0, 0.6);
            width: 14px;
            height: 14px;
            left: 5px;
        }
        
        .timeline-time { 
            font-size: 0.75rem; 
            color: var(--text-muted); 
            font-weight: 600; 
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .timeline-title { 
            font-weight: 600; 
            margin: 6px 0 2px 0; 
            font-size: 0.95rem;
        }
        
        .timeline-desc { 
            font-size: 0.85rem; 
            color: var(--text-muted); 
            line-height: 1.5;
        }
        
        /* Tabla Custom */
        .table-custom { 
            width: 100%; 
            color: var(--text-main); 
            border-collapse: separate; 
            border-spacing: 0;
            animation: slideUp 0.5s ease-in-out 0.1s both;
        }
        
        .table-custom th { 
            color: var(--text-muted); 
            font-size: 0.75rem; 
            text-transform: uppercase; 
            font-weight: 700; 
            padding: 14px 0;
            border-bottom: 1px solid var(--border-color);
            letter-spacing: 0.5px;
        }
        
        .table-custom td { 
            padding: 16px 0; 
            border-bottom: 1px solid var(--border-color); 
            font-size: 0.9rem;
            transition: all 0.25s ease;
        }
        
        .table-custom tbody tr:hover td {
            background-color: rgba(255, 107, 0, 0.05);
        }
        
        .table-custom tr:last-child td { border-bottom: none; }

        .table-responsive-wrapper {
            width: 100%;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }
        
        .badge-low-stock { 
            background-color: var(--accent-10);
            color: var(--accent); 
            border: 1px solid var(--accent-20); 
            padding: 6px 12px; 
            border-radius: var(--border-radius-lg); 
            font-size: 0.75rem; 
            font-weight: 600;
        }
        
        .badge-normal-stock { 
            background-color: rgba(255, 255, 255, 0.05); 
            color: var(--text-muted); 
            border: 1px solid var(--border-color); 
            padding: 6px 12px; 
            border-radius: var(--border-radius-lg); 
            font-size: 0.75rem; 
            font-weight: 600;
        }

        
        /* Unificación visual para componentes Bootstrap dentro del panel oscuro */
        .main-content .card:not(.card-custom) {
            background-color: var(--bg-card);
            color: var(--text-main);
            border: 1px solid var(--border-color) !important;
            border-radius: var(--border-radius-md);
            transition: all 0.3s ease;
        }
        
        .main-content .card:not(.card-custom):hover {
            border-color: var(--accent-20);
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.3);
        }
        
        .main-content .card-header {
            background-color: rgba(255, 255, 255, 0.02) !important;
            color: var(--text-main);
            border-bottom: 1px solid var(--border-color) !important;
            border-radius: var(--border-radius-md) var(--border-radius-md) 0 0;
        }
        
        .main-content .table:not(.table-custom) {
            --bs-table-bg: transparent;
            --bs-table-color: var(--text-main);
            --bs-table-border-color: var(--border-color);
            --bs-table-hover-bg: rgba(255, 107, 0, 0.05);
        }
        
        .main-content .table:not(.table-custom) > :not(caption) > * > * {
            background-color: transparent;
            color: inherit;
            border-bottom-color: var(--border-color);
            transition: all 0.25s ease;
        }
        
        .main-content .table-light,
        .main-content .table-light > th,
        .main-content .table-light > td {
            background-color: rgba(255, 255, 255, 0.03) !important;
            color: var(--text-muted) !important;
            border-color: var(--border-color) !important;
        }
        
        .main-content .form-control:not(.form-control-dark),
        .main-content .form-select:not(.form-select-dark) {
            background-color: var(--bg-main);
            color: var(--text-main);
            border: 1px solid var(--border-color);
            border-radius: var(--border-radius-sm);
            transition: all 0.25s ease;
        }
        
        .main-content .form-control:not(.form-control-dark)::placeholder {
            color: var(--text-muted);
        }
        
        .main-content .form-control:not(.form-control-dark):focus,
        .main-content .form-select:not(.form-select-dark):focus {
            background-color: rgba(26, 22, 21, 0.8);
            color: var(--text-main);
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(255, 107, 0, 0.1);
        }
        
        .main-content .btn-outline-secondary {
            color: var(--text-main);
            border-color: var(--border-color);
            transition: all 0.25s ease;
        }
        
        .main-content .btn-outline-secondary:hover {
            color: #fff;
            background-color: rgba(255, 255, 255, 0.05);
            border-color: var(--accent);
        }
        
        .main-content .btn-primary {
            background-color: var(--accent);
            border-color: var(--accent);
            border-radius: var(--border-radius-sm);
            transition: all 0.25s ease;
        }
        
        .main-content .btn-primary:hover,
        .main-content .btn-primary:focus {
            background-color: #e65c00;
            border-color: #e65c00;
            transform: translateY(-2px);
            box-shadow: 0 8px 16px rgba(255, 107, 0, 0.3);
        }
        
        .main-content .btn-outline-primary {
            color: var(--accent);
            border-color: var(--accent-20);
            transition: all 0.25s ease;
        }
        
        .main-content .btn-outline-primary:hover,
        .main-content .btn-outline-primary:focus {
            color: #fff;
            background-color: var(--accent-10);
            border-color: var(--accent);
        }
        
        .main-content .alert-success {
            background-color: rgba(46, 204, 113, 0.12);
            border-color: rgba(46, 204, 113, 0.35);
            color: #94f3bf;
            border-radius: var(--border-radius-md);
        }
        
        .main-content .alert-danger {
            background-color: rgba(220, 53, 69, 0.12);
            border-color: rgba(220, 53, 69, 0.35);
            color: #ffb2bc;
            border-radius: var(--border-radius-md);
        }
        
        .main-content .text-dark {
            color: var(--text-main) !important;
        }
        
        .main-content .text-muted {
            color: var(--text-muted) !important;
        }
        
        .main-content .text-primary {
            color: var(--accent) !important;
        }
        
        .main-content .bg-light {
            background-color: rgba(255, 255, 255, 0.03) !important;
        }
        
        .main-content .border-primary {
            border-color: var(--accent-20) !important;
        }
        
        .main-content .badge.bg-primary {
            background-color: var(--accent-10) !important;
            color: var(--accent) !important;
            border: 1px solid var(--accent-20);
        }
        
        .main-content .border-top,
        .main-content .border-bottom {
            border-color: var(--border-color) !important;
        }
        
        .main-content .btn-close {
            filter: invert(1) grayscale(1) brightness(1.2);
        }
        
        .main-content .page-link {
            background-color: var(--bg-card);
            color: var(--text-main);
            border-color: var(--border-color);
            border-radius: var(--border-radius-sm);
            transition: all 0.25s ease;
        }
        
        .main-content .page-item.active .page-link {
            background-color: var(--accent);
            border-color: var(--accent);
            color: #fff;
        }
        
        .main-content .page-link:hover {
            background-color: var(--accent-10);
            color: var(--accent);
            border-color: var(--accent);
        }

        [data-async-section].is-loading {
            opacity: 0.65;
            pointer-events: none;
        }
        
        /* Responsive */
        @media (max-width: 1200px) {
            .sidebar {
                width: 220px;
            }

            .main-content {
                margin-left: 220px;
                padding: 24px;
            }
        }

        @media (max-width: 768px) {
            .app-shell {
                flex-direction: column;
            }

            .sidebar-toggle-btn {
                display: inline-flex;
            }

            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
                flex: 0 0 auto;
                border-right: none;
                border-bottom: 1px solid var(--border-color);
            }

            .app-shell.sidebar-collapsed .main-content {
                margin-left: 0;
            }

            .app-shell.sidebar-collapsed .sidebar {
                width: 100%;
            }

            .app-shell.sidebar-collapsed .sidebar-brand {
                justify-content: space-between;
                align-items: center;
                flex-wrap: nowrap;
            }

            .app-shell.sidebar-collapsed .sidebar-brand-link {
                flex: 1 1 auto;
                min-width: 0;
            }

            .app-shell.sidebar-collapsed .sidebar-footer {
                display: none;
            }

            .app-shell.sidebar-collapsed .sidebar-body {
                grid-template-rows: 0fr;
            }

            .app-shell.sidebar-collapsed .sidebar-toggle-btn {
                margin-left: auto;
                flex: 0 0 auto;
            }

            .app-shell.sidebar-collapsed .nav-link-custom {
                justify-content: flex-start;
                padding-left: 0;
                padding-right: 0;
                margin-left: 12px;
                margin-right: 12px;
                font-size: 0;
            }

            .app-shell.sidebar-collapsed .nav-link-custom i {
                flex: 0 0 auto;
                font-size: 1rem;
            }
            
            .main-content {
                margin-left: 0;
                padding: 20px;
                width: 100%;
            }

            .sidebar-footer {
                position: static !important;
                bottom: auto !important;
                width: 100% !important;
                margin-top: 20px;
            }

            .top-navbar {
                flex-direction: column;
                align-items: stretch;
            }

            .top-navbar > div {
                width: 100%;
            }

            .top-navbar .d-flex {
                width: 100%;
            }

            .top-navbar .d-flex:last-child {
                justify-content: flex-start;
            }
            
            .search-bar {
                max-width: 100%;
            }

            .card-custom {
                padding: 18px;
            }

            .table-custom th,
            .table-custom td {
                white-space: nowrap;
            }
        }
    </style>
</head>
<body>

    <div class="app-shell d-flex">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="sidebar-brand">
                <a href="{{ route('dashboard') }}" class="sidebar-brand-link" aria-label="Ir al panel">
                    <i data-lucide="package-open" class="text-accent" width="28" height="28"></i>
                    <div class="sidebar-brand-text">
                        Invesoft
                        <span class="sidebar-brand-subtitle">Plataforma empresarial</span>
                    </div>
                </a>
                <button type="button" class="sidebar-toggle-btn" data-sidebar-toggle aria-label="Mostrar u ocultar navegación" aria-expanded="false" aria-controls="sidebarMenu">
                    <i data-lucide="x" width="22" height="22"></i>
                </button>
            </div>
            <div class="sidebar-body" id="sidebarMenu" data-sidebar-menu>
                <div class="sidebar-body-inner">
                    <nav class="mt-4">
                        <a href="{{ route('dashboard') }}" class="nav-link-custom @if(Route::current()->getName() === 'dashboard') active @endif">
                            <i data-lucide="layout-dashboard" width="20"></i> Panel
                        </a>
                        <a href="{{ route('inventory.index') }}" class="nav-link-custom @if(str_starts_with(Route::current()->getName(), 'inventory')) active @endif">
                            <i data-lucide="box" width="20"></i> Inventario
                        </a>
                        <a href="{{ route('procurement.index') }}" class="nav-link-custom @if(str_starts_with(Route::current()->getName(), 'procurement')) active @endif">
                            <i data-lucide="shopping-cart" width="20"></i> Compras
                        </a>
                        @auth
                            @if(auth()->user()->hasRole('admin_empresa'))
                                <hr style="border-color: var(--border-color); margin: 15px 0;">
                                <a href="{{ route('users.index') }}" class="nav-link-custom @if(str_starts_with(Route::current()->getName(), 'users')) active @endif">
                                    <i data-lucide="users" width="20"></i> Gestión de Usuarios
                                </a>
                                <a href="{{ route('categories.index') }}" class="nav-link-custom @if(str_starts_with(Route::current()->getName(), 'categories')) active @endif">
                                    <i data-lucide="folder-plus" width="20"></i> Categorías
                                </a>
                                <a href="{{ route('audits.index') }}" class="nav-link-custom @if(str_starts_with(Route::current()->getName(), 'audits')) active @endif">
                                    <i data-lucide="clipboard-check" width="20"></i> Auditoría
                                </a>
                                <a href="{{ route('analytics') }}" class="nav-link-custom @if(Route::current()->getName() === 'analytics') active @endif">
                                    <i data-lucide="activity" width="20"></i> Analítica
                                </a>
                            @endif
                        @endauth
                    </nav>

                    <div class="sidebar-footer" style="position: absolute; bottom: 30px; width: 100%;">
                        @auth
                            <div style="padding: 0 20px; margin-bottom: 15px;">
                                <div style="font-size: 0.85rem; color: var(--text-muted);">{{ auth()->user()->name }}</div>
                                <div style="font-size: 0.75rem; color: var(--text-muted); margin-top: 4px;">{{ auth()->user()->company->name }}</div>
                                <div style="font-size: 0.75rem; color: var(--accent); margin-top: 4px; font-weight: 500;">
                                    @forelse (auth()->user()->roles as $role)
                                        {{ ucfirst(str_replace('_', ' ', $role->name)) }}{{ !$loop->last ? ', ' : '' }}
                                    @empty
                                        Sin rol asignado
                                    @endforelse
                                </div>
                            </div>
                            <hr style="border-color: var(--border-color); margin: 10px 0;">
                            <form method="POST" action="{{ route('logout') }}" style="padding: 0 20px;">
                                @csrf
                                <button type="submit" class="nav-link-custom w-100 text-start" style="border: none; background: none; cursor: pointer; padding-left: 20px;">
                                    <i data-lucide="log-out" width="20"></i> Cerrar sesión
                                </button>
                            </form>
                        @endauth
                    </div>
                </div>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            @yield('content')
        </main>
    </div>

    <!-- Lucide Icons Inicialización -->
    <script src="https://unpkg.com/lucide@latest"></script>
    <script>
      lucide.createIcons();

            const appShell = document.querySelector('.app-shell');
            const sidebarToggle = document.querySelector('[data-sidebar-toggle]');
            const sidebarMenu = document.querySelector('[data-sidebar-menu]');
            const sidebarStorageKey = 'invesoft-sidebar-open';
            const mobileBreakpoint = window.matchMedia('(max-width: 768px)');

            const renderSidebarState = (isOpen, animate = false) => {
                if (!sidebarToggle || !sidebarMenu || !appShell) {
                    return;
                }

                sidebarMenu.classList.remove('is-opening', 'is-closing');

                if (animate) {
                    sidebarMenu.offsetHeight;
                }

                sidebarMenu.classList.toggle('is-open', isOpen);
                appShell.classList.toggle('sidebar-collapsed', !isOpen);
                sidebarToggle.setAttribute('aria-expanded', String(isOpen));
                sidebarToggle.innerHTML = isOpen
                    ? '<i data-lucide="x" width="22" height="22"></i>'
                    : '<i data-lucide="menu" width="22" height="22"></i>';
                lucide.createIcons();

                if (animate) {
                    sidebarMenu.classList.add(isOpen ? 'is-opening' : 'is-closing');

                    const clearAnimationState = () => {
                        sidebarMenu.classList.remove('is-opening', 'is-closing');
                        sidebarMenu.removeEventListener('animationend', clearAnimationState);
                    };

                    sidebarMenu.addEventListener('animationend', clearAnimationState);
                }
            };

            const getInitialSidebarState = () => {
                if (!mobileBreakpoint.matches) {
                    return true;
                }

                const storedValue = window.localStorage.getItem(sidebarStorageKey);

                if (storedValue === null) {
                    return false;
                }

                return storedValue === 'true';
            };

            const syncSidebarForViewport = () => {
                if (!mobileBreakpoint.matches) {
                    renderSidebarState(true);
                    return;
                }

                renderSidebarState(window.localStorage.getItem(sidebarStorageKey) === 'true');
            };

            if (sidebarToggle && sidebarMenu) {
                renderSidebarState(getInitialSidebarState());

                document.querySelectorAll('.sidebar a.nav-link-custom').forEach((navLink) => {
                    navLink.addEventListener('click', () => {
                        if (!mobileBreakpoint.matches) {
                            return;
                        }

                        window.localStorage.setItem(sidebarStorageKey, 'false');
                        renderSidebarState(false, true);
                    });
                });

                sidebarToggle.addEventListener('click', () => {
                    if (!mobileBreakpoint.matches) {
                        return;
                    }

                    const isOpen = !sidebarMenu.classList.contains('is-open');
                    renderSidebarState(isOpen, true);

                    window.localStorage.setItem(sidebarStorageKey, String(isOpen));
                });

                mobileBreakpoint.addEventListener('change', syncSidebarForViewport);
                syncSidebarForViewport();
            }
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const kpis = Array.from(document.querySelectorAll('.kpi-value'));
            const MIN_FONT_PX = 12;

            const debounce = (fn, wait = 120) => {
                let t;
                return (...args) => { clearTimeout(t); t = setTimeout(() => fn(...args), wait); };
            };

            function fitOne(el) {
                const parent = el.parentElement;
                if (!parent) return;

                // start from computed font-size
                const computed = window.getComputedStyle(el);
                let fontSize = parseFloat(computed.fontSize) || 18;

                el.style.whiteSpace = 'nowrap';
                el.style.overflow = 'hidden';
                el.style.display = 'inline-block';

                let attempts = 0;
                while (el.scrollWidth > parent.clientWidth && fontSize > MIN_FONT_PX && attempts < 60) {
                    fontSize -= 1;
                    el.style.fontSize = fontSize + 'px';
                    attempts++;
                }

                // If it still doesn't fit, allow wrapping so the full number is visible
                if (el.scrollWidth > parent.clientWidth) {
                    el.style.whiteSpace = 'normal';
                    el.style.overflow = 'visible';
                    // ensure font isn't absurdly small
                    el.style.fontSize = Math.max(fontSize, MIN_FONT_PX) + 'px';
                }
            }

            function fitAll() { kpis.forEach(fitOne); }

            fitAll();
            window.addEventListener('resize', debounce(fitAll, 120));

            // Observe content changes to re-fit when numbers update
            const ro = new MutationObserver(debounce(fitAll, 120));
            kpis.forEach(k => ro.observe(k, { childList: true, characterData: true, subtree: true }));
        });
    </script>

    <script>
        (() => {
            const loadAsyncSection = async (url, sectionName, pushState = true) => {
                const currentSection = document.querySelector(`[data-async-section="${sectionName}"]`);
                if (!currentSection) {
                    window.location.href = url;
                    return;
                }

                currentSection.classList.add('is-loading');

                try {
                    const response = await fetch(url, {
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'text/html',
                        },
                    });

                    if (!response.ok) {
                        throw new Error('No se pudo actualizar la sección.');
                    }

                    const html = await response.text();
                    const nextDocument = new DOMParser().parseFromString(html, 'text/html');
                    const nextSection = nextDocument.querySelector(`[data-async-section="${sectionName}"]`);

                    if (!nextSection) {
                        throw new Error('La respuesta no contiene la sección solicitada.');
                    }

                    currentSection.replaceWith(nextSection);

                    if (pushState) {
                        window.history.pushState({ asyncSection: sectionName }, '', url);
                    }

                    if (window.lucide) {
                        window.lucide.createIcons();
                    }
                } catch (error) {
                    window.location.href = url;
                }
            };

            document.addEventListener('click', (event) => {
                const link = event.target.closest('a');
                const section = link?.closest('[data-async-section]');

                if (!link || !section) {
                    return;
                }

                const isAsyncLink = link.hasAttribute('data-async-link')
                    || link.classList.contains('sortable-heading')
                    || link.closest('.pagination');

                if (!isAsyncLink || link.origin !== window.location.origin) {
                    return;
                }

                event.preventDefault();
                loadAsyncSection(link.href, section.dataset.asyncSection);
            });

            document.addEventListener('submit', (event) => {
                const form = event.target.closest('form[data-async-form]');
                const section = form?.closest('[data-async-section]');

                if (!form || !section || form.method.toLowerCase() !== 'get') {
                    return;
                }

                event.preventDefault();

                const formData = new FormData(form);
                const params = new URLSearchParams();

                formData.forEach((value, key) => {
                    if (value !== '') {
                        params.append(key, value);
                    }
                });

                const url = `${form.action}?${params.toString()}`;
                loadAsyncSection(url, section.dataset.asyncSection);
            });

            window.addEventListener('popstate', () => {
                document.querySelectorAll('[data-async-section]').forEach((section) => {
                    loadAsyncSection(window.location.href, section.dataset.asyncSection, false);
                });
            });
        })();
    </script>

    <!-- Sección inyectable para scripts específicos -->
    @stack('scripts')
</body>
</html>
