@extends('layouts.app')

@section('content')
<div class="top-navbar">
    <div class="d-flex align-items-center gap-3">
        <div class="position-relative" data-search-container>
            <i data-lucide="search" width="18" class="search-icon"></i>
            <input type="text" class="search-bar ps-5" placeholder="Buscar productos, SKUs o ubicaciones...">
            <div id="searchSuggestions" class="nav-dropdown search-dropdown" role="listbox" hidden>
                <div class="nav-dropdown-header">
                    <div class="nav-dropdown-title">Resultados</div>
                    <div class="nav-dropdown-subtitle" data-search-subtitle>Escribe al menos 2 caracteres.</div>
                </div>
                <div class="nav-dropdown-section" data-search-results></div>
            </div>
        </div>
    </div>
    <div class="d-flex align-items-center gap-4">
        @if(in_array('admin_empresa', $roles) || in_array('supervisor', $roles))
            <a href="{{ route('quick-audit.preview') }}" class="btn btn-outline-primary"><i data-lucide="zap" width="16"></i> Auditoría Rápida</a>
        @endif
        @php
            $predictiveCount = $predictiveAlerts->count();
            $notificationCount = $criticalCount + $predictiveCount + $pendingProductsCount;
            $latestMovement = collect($recentMovements)->first();
            $predictiveLink = in_array('admin_empresa', $roles) ? route('analytics') : route('inventory.index');
        @endphp
        <div class="nav-icon-group" data-menu-container>
            <button type="button" class="nav-icon-btn" data-menu-toggle data-menu-target="notificationsMenu" aria-label="Notificaciones" aria-expanded="false" aria-controls="notificationsMenu">
                <i data-lucide="bell" width="18"></i>
                @if($notificationCount > 0)
                    <span class="nav-icon-badge">{{ $notificationCount > 99 ? '99+' : $notificationCount }}</span>
                @endif
            </button>
            <div id="notificationsMenu" class="nav-dropdown" role="menu" hidden data-menu>
                <div class="nav-dropdown-header">
                    <div class="nav-dropdown-title">Notificaciones</div>
                    <div class="nav-dropdown-subtitle">Actualizaciones de inventario</div>
                </div>
                <div class="nav-dropdown-section">
                    @if($notificationCount > 0)
                        @if($criticalCount > 0)
                            <a href="{{ route('inventory.index') }}" class="nav-dropdown-item">
                                <i data-lucide="triangle-alert" width="16"></i>
                                <div>
                                    <div class="nav-dropdown-item-title">Productos críticos</div>
                                    <div class="nav-dropdown-item-text">{{ $criticalCount }} requieren atención inmediata.</div>
                                </div>
                            </a>
                        @endif
                        @if($predictiveCount > 0)
                            <a href="{{ $predictiveLink }}" class="nav-dropdown-item">
                                <i data-lucide="activity" width="16"></i>
                                <div>
                                    <div class="nav-dropdown-item-title">Alertas predictivas</div>
                                    <div class="nav-dropdown-item-text">{{ $predictiveCount }} señales de riesgo detectadas.</div>
                                </div>
                            </a>
                        @endif
                        @if($pendingProductsCount > 0)
                            <a href="{{ route('procurement.index') }}" class="nav-dropdown-item">
                                <i data-lucide="clock" width="16"></i>
                                <div>
                                    <div class="nav-dropdown-item-title">Productos pendientes</div>
                                    <div class="nav-dropdown-item-text">{{ $pendingProductsCount }} con orden de compra pendiente.</div>
                                </div>
                            </a>
                        @endif
                        @if($latestMovement)
                            <div class="nav-dropdown-item">
                                <i data-lucide="history" width="16"></i>
                                <div>
                                    <div class="nav-dropdown-item-title">Último movimiento</div>
                                    <div class="nav-dropdown-item-text">{{ $latestMovement->action }} · {{ $latestMovement->created_at->diffForHumans() }}</div>
                                </div>
                            </div>
                        @endif
                    @else
                        <div class="nav-dropdown-empty">
                            <i data-lucide="check" width="18"></i>
                            <span>Sin notificaciones pendientes.</span>
                        </div>
                    @endif
                </div>
                <div class="nav-dropdown-footer">
                    <a href="{{ route('audits.index') }}" class="nav-dropdown-link">Ver auditoría completa</a>
                </div>
            </div>
        </div>
        <div class="nav-icon-group" data-menu-container>
            <button type="button" class="nav-icon-btn" data-menu-toggle data-menu-target="helpMenu" aria-label="Ayuda" aria-expanded="false" aria-controls="helpMenu">
                <i data-lucide="help-circle" width="18"></i>
            </button>
            <div id="helpMenu" class="nav-dropdown" role="menu" hidden data-menu>
                <div class="nav-dropdown-header">
                    <div class="nav-dropdown-title">Ayuda rápida</div>
                    <div class="nav-dropdown-subtitle">Accesos y consejos</div>
                </div>
                <div class="nav-dropdown-section">
                    <a href="{{ route('inventory.create') }}" class="nav-dropdown-item">
                        <i data-lucide="plus-circle" width="16"></i>
                        <div>
                            <div class="nav-dropdown-item-title">Crear producto</div>
                            <div class="nav-dropdown-item-text">Agrega un nuevo artículo al inventario.</div>
                        </div>
                    </a>
                    <a href="{{ route('inventory.index') }}" class="nav-dropdown-item">
                        <i data-lucide="search" width="16"></i>
                        <div>
                            <div class="nav-dropdown-item-title">Buscar por SKU</div>
                            <div class="nav-dropdown-item-text">Usa la barra superior para filtrar productos.</div>
                        </div>
                    </a>
                    @if(in_array('admin_empresa', $roles))
                        <a href="{{ route('analytics') }}" class="nav-dropdown-item">
                            <i data-lucide="chart-line" width="16"></i>
                            <div>
                                <div class="nav-dropdown-item-title">Analítica</div>
                                <div class="nav-dropdown-item-text">Consulta tendencias y KPIs.</div>
                            </div>
                        </a>
                    @endif
                </div>
                <div class="nav-dropdown-footer">
                    <span>¿Necesitas más ayuda? Revisa la auditoría o contacta al administrador.</span>
                </div>
            </div>
        </div>
        <div class="nav-icon-group" data-menu-container>
            <button type="button" class="nav-icon-btn" data-menu-toggle data-menu-target="userMenu" aria-label="Usuario" aria-expanded="false" aria-controls="userMenu">
                <i data-lucide="user" width="18"></i>
            </button>
            <div id="userMenu" class="nav-dropdown" role="menu" hidden data-menu>
                <div class="nav-dropdown-header nav-user-header">
                    <div class="nav-user-avatar">
                        <i data-lucide="user" width="16"></i>
                    </div>
                    <div>
                        <div class="nav-user-name">{{ auth()->user()->name }}</div>
                        <div class="nav-user-email">{{ auth()->user()->email }}</div>
                        <div class="nav-user-company">{{ auth()->user()->company->name ?? 'Sin empresa' }}</div>
                    </div>
                </div>
                <div class="nav-dropdown-section">
                    <a href="{{ route('inventory.index') }}" class="nav-dropdown-item">
                        <i data-lucide="box" width="16"></i>
                        <div>
                            <div class="nav-dropdown-item-title">Ir a inventario</div>
                            <div class="nav-dropdown-item-text">Consulta productos y stock.</div>
                        </div>
                    </a>
                    <a href="{{ route('procurement.index') }}" class="nav-dropdown-item">
                        <i data-lucide="shopping-cart" width="16"></i>
                        <div>
                            <div class="nav-dropdown-item-title">Órdenes de compra</div>
                            <div class="nav-dropdown-item-text">Revisa pedidos pendientes.</div>
                        </div>
                    </a>
                    @if(in_array('admin_empresa', $roles))
                        <a href="{{ route('users.index') }}" class="nav-dropdown-item">
                            <i data-lucide="users" width="16"></i>
                            <div>
                                <div class="nav-dropdown-item-title">Gestión de usuarios</div>
                                <div class="nav-dropdown-item-text">Administra accesos y roles.</div>
                            </div>
                        </a>
                    @endif
                </div>
                <div class="nav-dropdown-footer">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="nav-dropdown-link nav-logout-btn">
                            <i data-lucide="log-out" width="16"></i> Cerrar sesión
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<div style="margin-bottom: 20px;">
    <h1 style="font-size: 2rem; font-weight: 700; color: var(--text-main); margin: 0;">Panel</h1>
    <p style="color: var(--text-muted); margin: 0; font-size: 14px;">Vista en tiempo real de métricas de inventario y alertas.</p>
</div>

<div class="d-flex gap-3" style="margin-bottom: 20px;">
    <form method="POST" action="{{ route('audits.export') }}" style="display: inline;">
        @csrf
        <button type="submit" class="btn btn-outline-primary">
            <i data-lucide="download" width="16"></i> Exportar Reporte
        </button>
    </form>
    <a href="{{ route('inventory.create') }}" class="btn btn-primary">
        <i data-lucide="plus" width="16"></i> Agregar Producto
    </a>
</div>

<!-- KPIs Row -->
<div class="row g-4 mb-4">
    <div class="col-md-4">
        <div class="card-custom">
            <div style="display: flex; align-items: center; gap: 16px;">
                <div><i data-lucide="boxes" width="40" class="text-muted-custom"></i></div>
                <div>
                    <div class="kpi-title">TOTAL PRODUCTOS</div>
                    <div class="kpi-value">{{ number_format($totalProducts) }}</div>
                    @php
                        $growth = $productGrowth ?? [];
                        $percentage = $growth['percentage'] ?? null;
                        $direction = $growth['direction'] ?? 'flat';
                        $label = $growth['label'] ?? '—';
                    @endphp
                    @if($percentage !== null)
                        @if($direction === 'up')
                            <div class="kpi-trend" style="color: #16a34a;"><i data-lucide="trending-up" width="14" style="display: inline; margin-right: 4px;"></i>+{{ $percentage }}% {{ $label }}</div>
                        @elseif($direction === 'down')
                            <div class="kpi-trend" style="color: #ef4444;"><i data-lucide="trending-down" width="14" style="display: inline; margin-right: 4px;"></i>{{ $percentage }}% {{ $label }}</div>
                        @else
                            <div class="kpi-trend" style="color: var(--text-muted);"><i data-lucide="minus" width="14" style="display: inline; margin-right: 4px;"></i>{{ $percentage }}% {{ $label }}</div>
                        @endif
                    @else
                        <div class="kpi-trend" style="color: var(--text-muted);">{{ $label }}</div>
                    @endif
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card-custom">
            <div style="display: flex; align-items: center; gap: 16px;">
                <div><i data-lucide="banknote" width="40" class="text-muted-custom"></i></div>
                <div>
                    <div class="kpi-title">VALOR INVENTARIO</div>
                    <div class="kpi-value">${{ number_format($inventoryValue / 1000, 1) }}K</div>
                    <div class="kpi-trend" style="color: var(--text-muted);">— Estable vs mes pasado</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card-custom" style="background: rgba(255, 107, 0, 0.05); border: 1px solid rgba(255, 107, 0, 0.3);">
            <div style="display: flex; align-items: center; gap: 16px;">
                <div style="background: rgba(255, 107, 0, 0.1); padding: 12px; border-radius: 50%;">
                    <i data-lucide="triangle-alert" width="30" style="color: var(--accent);"></i>
                </div>
                <div>
                    <div class="kpi-title" style="color: var(--accent);">ALERTAS CRÍTICAS</div>
                    <div class="kpi-value" style="color: var(--accent);">{{ $criticalCount }}</div>
                    <div class="kpi-trend" style="color: var(--accent);">Elementos requieren atención</div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Bottom Section -->
<div class="row g-4">
    <div class="col-md-8">
        <!-- Chart -->
        <div class="card-custom" style="position: relative; margin-bottom: 20px;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                <h5 style="margin: 0; font-weight: 600;">Flujo de Mercancía</h5>
                <select id="flowRangeSelect"
                        name="flow_range"
                        class="form-select form-select-sm"
                        style="min-width: 140px; width: auto; padding: 2px 10px; font-size: 0.78rem; height: 30px;"
                        aria-label="Rango de flujo"
                        data-flow-url="{{ route('dashboard.flow-data') }}">
                    @foreach($flowRangeOptions as $value => $label)
                        <option value="{{ $value }}" {{ $flowRange === $value ? 'selected' : '' }}>
                            {{ $label }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div style="height: 250px;">
                <canvas id="flowChart"></canvas>
            </div>
        </div>
        
        <!-- Tabla de inventario crítico -->
        <div class="card-custom">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
                <h5 style="margin: 0; font-weight: 600;">Inventario Crítico</h5>
                <a href="{{ route('inventory.index') }}" style="color: var(--accent); text-decoration: none; font-size: 0.9rem; font-weight: 600;">Ver Todo</a>
            </div>
            
            <div style="overflow-x: auto;">
                <table class="table-custom">
                    <thead>
                        <tr>
                            <th>NOMBRE PRODUCTO</th>
                            <th>CATEGORÍA</th>
                            <th>NIVEL STOCK</th>
                            <th class="text-end">ACCIONES</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($predictiveAlerts->take(4) as $alert)
                        <tr>
                            <td style="font-weight: 500;">{{ $alert->product->name }}<br><span style="color: var(--text-muted); font-size: 0.8rem; font-weight: 400;">SKU: {{ $alert->product->id }}</span></td>
                            <td style="color: var(--text-muted);">{{ $alert->product->category->name ?? 'Sin categoría' }}</td>
                            <td>
                                @if($alert->product->stock <= 0)
                                    <span style="background-color: rgba(255, 107, 0, 0.1); color: var(--accent); border: 1px solid rgba(255, 107, 0, 0.3); padding: 4px 10px; border-radius: 20px; font-size: 0.75rem; font-weight: 600;">Agotado</span>
                                @elseif($alert->product->stock <= $alert->product->stock_minimo)
                                    <span style="background-color: rgba(255, 193, 7, 0.1); color: #FFC107; border: 1px solid rgba(255, 193, 7, 0.3); padding: 4px 10px; border-radius: 20px; font-size: 0.75rem; font-weight: 600;">Stock Bajo ({{ $alert->product->stock }})</span>
                                @else
                                    <span style="background-color: rgba(255, 107, 0, 0.1); color: var(--accent); border: 1px solid rgba(255, 107, 0, 0.3); padding: 4px 10px; border-radius: 20px; font-size: 0.75rem; font-weight: 600;">Riesgo: {{ round($alert->days_remaining, 1) }} días ({{ $alert->product->stock }} restantes)</span>
                                @endif
                            </td>
                            <td class="text-end"><a href="{{ route('procurement.create', ['product_id' => $alert->product->id]) }}" class="btn btn-outline-primary" style="padding: 4px 12px; font-size: 0.85rem;">Ordenar</a></td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted" style="padding: 20px;">No hay inventario crítico actualmente.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
    <!-- Movimientos recientes -->
    <div class="col-md-4">
        <div class="card-custom" style="height: auto; min-height: 100%;">
            <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 16px;">
                <i data-lucide="history" width="20" class="text-muted-custom"></i>
                <h5 style="margin: 0; font-weight: 600;">Movimientos Recientes</h5>
            </div>
            
            <div class="timeline-container">
                @forelse($recentMovements as $log)
                @php
                    $summary = $log->details_summary;
                    $reason = $log->reason ? trim((string) $log->reason) : null;
                    $line = $summary;
                    if ($reason && !str_contains($summary, $reason)) {
                        $line .= ' · ' . $reason;
                    }
                @endphp
                <div class="timeline-item {{ str_contains(strtolower($log->action), 'salida') ? 'critical' : '' }}">
                    <div class="timeline-time">{{ strtoupper($log->created_at->diffForHumans()) }}</div>
                    <div class="timeline-title">{{ $log->action }}</div>
                    <div class="timeline-desc">{{ $line }}. por {{ $log->user->name ?? 'Sistema' }}</div>
                </div>
                @empty
                <div class="text-muted text-center" style="font-size: 0.85rem">No hay movimientos recientes.</div>
                @endforelse
            </div>
            
            <div style="margin-top: 16px;">
                <a href="{{ route('audits.index') }}" class="btn btn-outline-primary w-100" style="display: inline-flex; text-align: center; justify-content: center;">Ver registro completo</a>
            </div>
        </div>
    </div>
</div>

<style>
    .nav-icon-group {
        position: relative;
        display: inline-flex;
        align-items: center;
    }

    .nav-icon-btn {
        width: 38px;
        height: 38px;
        border-radius: 12px;
        border: 1px solid var(--border-color);
        background: rgba(255, 255, 255, 0.03);
        color: var(--text-muted);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: all 0.2s ease;
        position: relative;
    }

    .nav-icon-btn:hover,
    .nav-icon-btn:focus {
        color: var(--text-main);
        border-color: var(--accent-20);
        background: rgba(255, 107, 0, 0.08);
        box-shadow: 0 6px 16px rgba(0, 0, 0, 0.25);
    }

    .nav-icon-badge {
        position: absolute;
        top: -6px;
        right: -6px;
        background: var(--accent);
        color: #fff;
        font-size: 0.65rem;
        padding: 2px 6px;
        border-radius: 999px;
        border: 1px solid rgba(255, 255, 255, 0.2);
        min-width: 18px;
        text-align: center;
        font-weight: 600;
    }

    .nav-dropdown {
        position: absolute;
        right: 0;
        top: calc(100% + 12px);
        min-width: 280px;
        max-width: 340px;
        background: var(--bg-card);
        border: 1px solid var(--border-color);
        border-radius: var(--border-radius-md);
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.4);
        padding: 12px;
        z-index: 1200;
    }

    .search-dropdown {
        left: 0;
        right: auto;
        top: calc(100% + 10px);
        width: 100%;
        min-width: 220px;
        max-width: 420px;
    }

    .search-dropdown-section-title {
        font-size: 0.7rem;
        text-transform: uppercase;
        letter-spacing: 0.6px;
        color: var(--text-muted);
        font-weight: 700;
        padding: 4px 10px 2px 10px;
    }

    .nav-dropdown-header {
        padding: 8px 10px 10px 10px;
    }

    .nav-dropdown-title {
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 0.6px;
        color: var(--text-muted);
        font-weight: 700;
    }

    .nav-dropdown-subtitle {
        font-size: 0.85rem;
        color: var(--text-main);
        margin-top: 4px;
    }

    .nav-dropdown-section {
        padding: 6px 0;
        display: flex;
        flex-direction: column;
        gap: 6px;
    }

    .nav-dropdown-section + .nav-dropdown-section {
        border-top: 1px solid var(--border-color);
        margin-top: 8px;
        padding-top: 10px;
    }

    .nav-dropdown-item {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        padding: 8px 10px;
        border-radius: 10px;
        color: var(--text-main);
        text-decoration: none;
        transition: all 0.2s ease;
        background: transparent;
    }

    .nav-dropdown-item:hover {
        background: var(--accent-10);
        color: var(--accent);
    }

    .nav-dropdown-item-title {
        font-weight: 600;
        font-size: 0.9rem;
    }

    .nav-dropdown-item-text {
        font-size: 0.78rem;
        color: var(--text-muted);
    }

    .nav-dropdown-item:hover .nav-dropdown-item-text {
        color: var(--text-main);
    }

    .nav-dropdown-empty {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 10px;
        border-radius: 10px;
        background: rgba(46, 204, 113, 0.08);
        border: 1px solid rgba(46, 204, 113, 0.2);
        color: #94f3bf;
        font-size: 0.85rem;
    }

    .nav-dropdown-footer {
        border-top: 1px solid var(--border-color);
        margin-top: 10px;
        padding-top: 10px;
        font-size: 0.78rem;
        color: var(--text-muted);
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }

    .nav-dropdown-link {
        color: var(--accent);
        text-decoration: none;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: none;
        border: none;
        padding: 0;
    }

    .nav-user-header {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .nav-user-avatar {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: rgba(255, 107, 0, 0.12);
        border: 1px solid rgba(255, 107, 0, 0.35);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        color: var(--accent);
        flex: 0 0 auto;
    }

    .nav-user-name {
        font-weight: 600;
        color: var(--text-main);
        font-size: 0.95rem;
    }

    .nav-user-email,
    .nav-user-company {
        font-size: 0.78rem;
        color: var(--text-muted);
    }

    .nav-logout-btn {
        cursor: pointer;
    }

    @media (max-width: 768px) {
        .nav-dropdown {
            right: auto;
            left: 0;
        }
    }
</style>

@endsection

@push('scripts')
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const flowChartCanvas = document.getElementById('flowChart');
        const ctx = flowChartCanvas ? flowChartCanvas.getContext('2d') : null;

        let flowChart = null;

        if (ctx) {
            // Crear Degradado Naranja exacto al de la imagen
            const gradient = ctx.createLinearGradient(0, 0, 0, 250);
            gradient.addColorStop(0, 'rgba(255, 107, 0, 0.4)'); /* Naranja Neon base arriba */
            gradient.addColorStop(1, 'rgba(255, 107, 0, 0.0)'); /* Fade out transparente abajo */

            // Datos de flujo de mercancía
            let data = {
                labels: @json($chartLabels),
                datasets: [{
                    label: 'Flujo',
                    data: @json($chartData),
                    borderColor: '#FF6B00', /* Acento Naranja sólido */
                    backgroundColor: gradient, /* Degradado Chart.js */
                    borderWidth: 3,
                    pointRadius: 2,
                    pointHoverRadius: 5,
                    fill: true,
                    tension: 0.4 /* Curva suavizada tipo onda (Sine wave) */
                }]
            };

            const config = {
                type: 'line',
                data: data,
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    animation: {
                        duration: 900,
                        easing: 'easeOutQuart'
                    },
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            mode: 'index',
                            intersect: false,
                            backgroundColor: '#1A1D26', /* Color de Card */
                            titleColor: '#8A92A6',
                            bodyColor: '#FFF',
                            borderColor: '#2D323F',
                            borderWidth: 1
                        }
                    },
                    scales: {
                        x: {
                            grid: { display: false, drawBorder: false },
                            ticks: { color: '#8A92A6', font: { size: 11, family: 'Inter' } }
                        },
                        y: {
                            grid: {
                                color: 'rgba(45, 50, 63, 0.5)', /* Lineas de borde super suaves */
                                drawBorder: false,
                            },
                            ticks: { display: false } /* Ocultar los números Y para estilo dashboard limpio */
                        }
                    }
                }
            };

            flowChart = new Chart(ctx, config);
        }

        const flowRangeSelect = document.getElementById('flowRangeSelect');
        const refreshFlowChart = (selectedRange) => {
            const flowDataUrl = flowRangeSelect?.dataset.flowUrl;
            if (!flowDataUrl || !flowChart) {
                return;
            }

            const url = new URL(flowDataUrl, window.location.origin);
            url.searchParams.set('flow_range', selectedRange);

            fetch(url.toString(), { headers: { 'Accept': 'application/json' } })
                .then((response) => {
                    if (!response.ok) {
                        throw new Error('No se pudo cargar el flujo de mercancía.');
                    }
                    return response.json();
                })
                .then((payload) => {
                    if (!payload || !Array.isArray(payload.labels) || !Array.isArray(payload.data)) {
                        throw new Error('Respuesta inválida al actualizar el flujo de mercancía.');
                    }
                    flowChart.data.labels = payload.labels;
                    flowChart.data.datasets[0].data = payload.data;
                    flowChart.update();
                })
                .catch((error) => {
                    console.error(error);
                });
        };

        if (flowChart && flowRangeSelect) {
            const triggerFlowUpdate = () => refreshFlowChart(flowRangeSelect.value);
            flowRangeSelect.addEventListener('change', triggerFlowUpdate);
            requestAnimationFrame(triggerFlowUpdate);
        }

        // Search bar - búsqueda AJAX con sugerencias
        const searchContainer = document.querySelector('[data-search-container]');
        const searchInput = searchContainer?.querySelector('.search-bar');
        const searchDropdown = document.getElementById('searchSuggestions');
        const searchResults = searchDropdown?.querySelector('[data-search-results]');
        const searchSubtitle = searchDropdown?.querySelector('[data-search-subtitle]');
        const searchEndpoint = "{{ route('dashboard.search-suggestions') }}";
        let searchTimeout = null;
        let searchAbortController = null;

        const hideSearchDropdown = () => {
            if (searchDropdown) {
                searchDropdown.setAttribute('hidden', '');
            }
        };

        const showSearchDropdown = () => {
            if (searchDropdown) {
                searchDropdown.removeAttribute('hidden');
            }
        };

        const clearSearchResults = () => {
            if (searchResults) {
                searchResults.innerHTML = '';
            }
        };

        const renderEmptySearch = (message) => {
            if (!searchResults) {
                return;
            }
            clearSearchResults();
            const empty = document.createElement('div');
            empty.className = 'nav-dropdown-empty';
            const emptyText = document.createElement('span');
            emptyText.textContent = message;
            empty.appendChild(emptyText);
            searchResults.appendChild(empty);
        };

        const buildSearchGroup = (title, items) => {
            const fragment = document.createDocumentFragment();
            const sectionTitle = document.createElement('div');
            sectionTitle.className = 'search-dropdown-section-title';
            sectionTitle.textContent = title;
            fragment.appendChild(sectionTitle);

            items.forEach((item) => {
                if (!item || !item.url) {
                    return;
                }
                const link = document.createElement('a');
                link.className = 'nav-dropdown-item';
                link.href = item.url;
                const info = document.createElement('div');
                const itemTitle = document.createElement('div');
                itemTitle.className = 'nav-dropdown-item-title';
                itemTitle.textContent = item.label ?? 'Sin título';
                const itemText = document.createElement('div');
                itemText.className = 'nav-dropdown-item-text';
                itemText.textContent = item.subtitle ?? '';
                info.appendChild(itemTitle);
                if (itemText.textContent) {
                    info.appendChild(itemText);
                }
                link.appendChild(info);
                fragment.appendChild(link);
            });

            return fragment;
        };

        const renderSearchResults = (payload) => {
            if (!searchResults) {
                return;
            }
            const sections = Array.isArray(payload?.sections) ? payload.sections : [];
            const products = Array.isArray(payload?.products) ? payload.products : [];
            clearSearchResults();

            if (!sections.length && !products.length) {
                if (searchSubtitle) {
                    searchSubtitle.textContent = 'Sin resultados.';
                }
                renderEmptySearch('No encontramos coincidencias.');
                showSearchDropdown();
                return;
            }

            if (searchSubtitle) {
                searchSubtitle.textContent = 'Resultados encontrados.';
            }

            if (sections.length) {
                searchResults.appendChild(buildSearchGroup('Secciones', sections));
            }
            if (products.length) {
                searchResults.appendChild(buildSearchGroup('Productos', products));
            }
            showSearchDropdown();
        };

        const runSearch = (query) => {
            if (!searchEndpoint || !searchResults) {
                return;
            }
            if (searchAbortController) {
                searchAbortController.abort();
            }
            searchAbortController = new AbortController();
            const url = new URL(searchEndpoint, window.location.origin);
            url.searchParams.set('query', query);

            fetch(url.toString(), {
                headers: { 'Accept': 'application/json' },
                signal: searchAbortController.signal,
            })
                .then((response) => {
                    if (!response.ok) {
                        throw new Error('No se pudo completar la búsqueda.');
                    }
                    return response.json();
                })
                .then((payload) => {
                    renderSearchResults(payload);
                })
                .catch((error) => {
                    if (error.name === 'AbortError') {
                        return;
                    }
                    console.error(error);
                    hideSearchDropdown();
                });
        };

        if (searchInput && searchContainer && searchDropdown) {
            searchInput.addEventListener('input', (event) => {
                const query = event.target.value.trim();
                if (query.length < 2) {
                    if (searchSubtitle) {
                        searchSubtitle.textContent = 'Escribe al menos 2 caracteres.';
                    }
                    clearSearchResults();
                    hideSearchDropdown();
                    if (searchAbortController) {
                        searchAbortController.abort();
                    }
                    if (searchTimeout) {
                        clearTimeout(searchTimeout);
                    }
                    return;
                }

                if (searchTimeout) {
                    clearTimeout(searchTimeout);
                }
                searchTimeout = setTimeout(() => {
                    runSearch(query);
                }, 250);
            });

            searchInput.addEventListener('focus', () => {
                if (searchResults && searchResults.children.length > 0) {
                    showSearchDropdown();
                }
            });

            document.addEventListener('click', (event) => {
                if (!searchContainer.contains(event.target)) {
                    hideSearchDropdown();
                }
            });

            document.addEventListener('keydown', (event) => {
                if (event.key === 'Escape') {
                    hideSearchDropdown();
                }
            });
        }

        const menuToggles = document.querySelectorAll('[data-menu-toggle]');
        const menus = document.querySelectorAll('[data-menu]');

        const closeMenus = (exceptId = null) => {
            menus.forEach((menu) => {
                if (exceptId && menu.id === exceptId) {
                    return;
                }
                menu.setAttribute('hidden', '');
                const toggle = document.querySelector(`[data-menu-target="${menu.id}"]`);
                if (toggle) {
                    toggle.setAttribute('aria-expanded', 'false');
                }
            });
        };

        menuToggles.forEach((toggle) => {
            const targetId = toggle.getAttribute('data-menu-target');
            const menu = document.getElementById(targetId);
            if (!menu) {
                return;
            }

            toggle.addEventListener('click', (event) => {
                event.preventDefault();
                event.stopPropagation();
                const willOpen = menu.hasAttribute('hidden');
                closeMenus(willOpen ? targetId : null);
                if (willOpen) {
                    menu.removeAttribute('hidden');
                    toggle.setAttribute('aria-expanded', 'true');
                } else {
                    menu.setAttribute('hidden', '');
                    toggle.setAttribute('aria-expanded', 'false');
                }
            });
        });

        document.addEventListener('click', (event) => {
            if (event.target.closest('[data-menu-container]')) {
                return;
            }
            closeMenus();
        });

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') {
                closeMenus();
            }
        });
    });
</script>
@endpush
