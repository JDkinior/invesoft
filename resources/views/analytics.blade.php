@extends('layouts.app')

@section('content')
@php
    $topOutflows = $context['ventas']['top_outflows_last_30_days'] ?? [];
    $criticalProducts = $context['inventario']['critical_products'] ?? [];
    $pendingOrders = $context['ordenes_compra']['pending_orders'] ?? [];
    $predictiveAlerts = $context['alertas_predictivas'] ?? [];
    $minStockRecommendations = $context['recomendaciones_min_stock'] ?? [];
    $recentMovements = $context['movimientos']['recent_movements'] ?? [];
    $orderCostTotal = array_sum($orderCosts ?? []);
@endphp

<div class="top-navbar">
    <div class="d-flex align-items-center gap-3">
        <h2 class="m-0">Analítica</h2>
    </div>
    <div class="d-flex align-items-center gap-3">
        <a href="{{ route('dashboard') }}" class="btn btn-outline-primary">
            <i data-lucide="layout-dashboard" width="16"></i> Panel
        </a>
        <a href="{{ route('audits.index') }}" class="btn btn-outline-primary">
            <i data-lucide="clipboard-check" width="16"></i> Auditoría
        </a>
    </div>
</div>

<div class="card-custom mb-4">
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
        <div>
            <h5 class="mb-1">Panorama general</h5>
            <div class="text-muted-custom" style="font-size: 0.9rem;">Actualizado: {{ $generatedAt }}</div>
        </div>
        <div class="text-muted-custom" style="font-size: 0.9rem;">
            Empresa: <strong style="color: var(--text-main);">{{ auth()->user()->company->name }}</strong>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-md-4">
        <div class="card-custom">
            <div class="d-flex align-items-center gap-3">
                <i data-lucide="boxes" width="34" class="text-muted-custom"></i>
                <div>
                    <div class="kpi-title">TOTAL PRODUCTOS</div>
                    <div class="kpi-value">{{ number_format($totalProducts) }}</div>
                    <div class="kpi-trend" style="color: var(--text-muted);">En catálogo</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card-custom">
            <div class="d-flex align-items-center gap-3">
                <i data-lucide="banknote" width="34" class="text-muted-custom"></i>
                <div>
                    <div class="kpi-title">VALOR INVENTARIO</div>
                    <div class="kpi-value">${{ number_format($inventoryValue, 2) }}</div>
                    <div class="kpi-trend" style="color: var(--text-muted);">Basado en costo promedio</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card-custom">
            <div class="d-flex align-items-center gap-3">
                <i data-lucide="trending-down" width="34" class="text-muted-custom"></i>
                <div>
                    <div class="kpi-title">VENTAS 30 DÍAS</div>
                    <div class="kpi-value">{{ number_format($salesLast30Days) }}</div>
                    <div class="kpi-trend" style="color: var(--text-muted);">Unidades despachadas</div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-md-4">
        <div class="card-custom">
            <div class="d-flex align-items-center gap-3">
                <i data-lucide="layers" width="34" class="text-muted-custom"></i>
                <div>
                    <div class="kpi-title">STOCK TOTAL</div>
                    <div class="kpi-value">{{ number_format($totalStock) }}</div>
                    <div class="kpi-trend" style="color: var(--text-muted);">Unidades disponibles</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card-custom">
            <div class="d-flex align-items-center gap-3">
                <i data-lucide="shopping-cart" width="34" class="text-muted-custom"></i>
                <div>
                    <div class="kpi-title">ÓRDENES PENDIENTES</div>
                    <div class="kpi-value">{{ number_format($pendingOrdersCount) }}</div>
                    <div class="kpi-trend" style="color: var(--text-muted);">{{ number_format($pendingOrdersUnits) }} unidades en camino</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card-custom" style="background: rgba(255, 107, 0, 0.05); border: 1px solid rgba(255, 107, 0, 0.3);">
            <div class="d-flex align-items-center gap-3">
                <div style="background: rgba(255, 107, 0, 0.1); padding: 12px; border-radius: 50%;">
                    <i data-lucide="triangle-alert" width="26" style="color: var(--accent);"></i>
                </div>
                <div>
                    <div class="kpi-title" style="color: var(--accent);">CRÍTICOS</div>
                    <div class="kpi-value" style="color: var(--accent);">{{ number_format($criticalCount) }}</div>
                    <div class="kpi-trend" style="color: var(--accent);">{{ number_format($predictiveCount) }} alertas predictivas</div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-lg-8">
        <div class="card-custom">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="m-0">Movimientos semanales</h5>
                <span class="text-muted-custom" style="font-size: 0.85rem;">Entradas vs salidas (8 semanas)</span>
            </div>
            <div style="height: 280px;">
                <canvas id="movementChart"></canvas>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card-custom">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="m-0">Órdenes por mes</h5>
                <span class="text-muted-custom" style="font-size: 0.85rem;">Últimos 6 meses</span>
            </div>
            <div style="height: 280px;">
                <canvas id="ordersChart"></canvas>
            </div>
            <div class="text-muted-custom mt-3" style="font-size: 0.85rem;">
                Gasto estimado 6 meses: <strong style="color: var(--text-main);">${{ number_format($orderCostTotal, 2) }}</strong>
            </div>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-lg-4">
        <div class="card-custom">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="m-0">Estado de órdenes</h5>
                <span class="text-muted-custom" style="font-size: 0.85rem;">Acumulado</span>
            </div>
            <div style="height: 220px;">
                <canvas id="orderStatusChart"></canvas>
            </div>
            <div class="d-flex justify-content-between mt-3 text-muted-custom" style="font-size: 0.85rem;">
                <span>Pendientes: {{ number_format($orderStatusData['pending']) }}</span>
                <span>Recibidas: {{ number_format($orderStatusData['received']) }}</span>
                <span>Canceladas: {{ number_format($orderStatusData['cancelled']) }}</span>
            </div>
            <div class="text-muted-custom mt-2" style="font-size: 0.85rem;">
                Valor pendiente estimado: <strong style="color: var(--text-main);">${{ number_format($pendingOrdersValue, 2) }}</strong>
            </div>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="card-custom">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="m-0">Categorías con mayor valor</h5>
                <span class="text-muted-custom" style="font-size: 0.85rem;">Top 8 categorías</span>
            </div>
            <div style="overflow-x: auto;">
                <table class="table-custom">
                    <thead>
                        <tr>
                            <th>CATEGORÍA</th>
                            <th>PRODUCTOS</th>
                            <th>STOCK</th>
                            <th class="text-end">VALOR</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($categorySummary as $row)
                        <tr>
                            <td style="font-weight: 500;">{{ $row->category }}</td>
                            <td>{{ number_format($row->total_products) }}</td>
                            <td>{{ number_format($row->total_stock) }}</td>
                            <td class="text-end">${{ number_format($row->inventory_value, 2) }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted" style="padding: 20px;">No hay categorías con datos.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="card-custom mb-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="m-0">Productos más movidos (30 días)</h5>
                <span class="text-muted-custom" style="font-size: 0.85rem;">Salidas acumuladas</span>
            </div>
            <div style="overflow-x: auto;">
                <table class="table-custom">
                    <thead>
                        <tr>
                            <th>PRODUCTO</th>
                            <th>SALIDAS</th>
                            <th>STOCK</th>
                            <th>MINIMO</th>
                            <th class="text-end">ACCIÓN</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($topOutflows as $row)
                        <tr>
                            <td style="font-weight: 500;">{{ $row['product_name'] ?? 'Sin nombre' }}</td>
                            <td>{{ number_format($row['total'] ?? 0) }}</td>
                            <td>{{ number_format($row['stock'] ?? 0) }}</td>
                            <td>{{ number_format($row['stock_minimo'] ?? 0) }}</td>
                            <td class="text-end">
                                @if(!empty($row['product_id']))
                                    <a href="{{ route('inventory.show', $row['product_id']) }}" class="btn btn-outline-primary btn-sm">Ver</a>
                                @else
                                    —
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted" style="padding: 20px;">Sin datos de salidas.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card-custom mb-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="m-0">Inventario crítico</h5>
                <a href="{{ route('inventory.index') }}" style="color: var(--accent); text-decoration: none; font-size: 0.9rem; font-weight: 600;">Ver todo</a>
            </div>
            <div style="overflow-x: auto;">
                <table class="table-custom">
                    <thead>
                        <tr>
                            <th>PRODUCTO</th>
                            <th>CATEGORÍA</th>
                            <th>STOCK</th>
                            <th>MINIMO</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($criticalProducts as $product)
                        <tr>
                            <td style="font-weight: 500;">{{ $product['name'] ?? 'Sin nombre' }}</td>
                            <td style="color: var(--text-muted);">{{ $product['categoria'] ?? 'Sin categoría' }}</td>
                            <td>{{ number_format($product['stock'] ?? 0) }}</td>
                            <td>{{ number_format($product['stock_minimo'] ?? 0) }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted" style="padding: 20px;">No hay inventario crítico.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card-custom">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="m-0">Recomendaciones de stock mínimo</h5>
                <span class="text-muted-custom" style="font-size: 0.85rem;">Basado en 30 días</span>
            </div>
            <div style="overflow-x: auto;">
                <table class="table-custom">
                    <thead>
                        <tr>
                            <th>PRODUCTO</th>
                            <th>MÍNIMO ACTUAL</th>
                            <th>MÍNIMO SUGERIDO</th>
                            <th class="text-end">CONSUMO DIARIO</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($minStockRecommendations as $row)
                        <tr>
                            <td style="font-weight: 500;">{{ $row['name'] ?? 'Sin nombre' }}</td>
                            <td>{{ number_format($row['current_min'] ?? 0) }}</td>
                            <td>{{ number_format($row['recommended_min'] ?? 0) }}</td>
                            <td class="text-end">{{ number_format($row['daily_burn_rate'] ?? 0, 2) }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted" style="padding: 20px;">Sin recomendaciones de ajuste.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card-custom mb-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="m-0">Órdenes pendientes</h5>
                <a href="{{ route('procurement.index') }}" style="color: var(--accent); text-decoration: none; font-size: 0.9rem; font-weight: 600;">Ver todo</a>
            </div>
            <div style="overflow-x: auto;">
                <table class="table-custom">
                    <thead>
                        <tr>
                            <th>ORDEN</th>
                            <th>PRODUCTO</th>
                            <th>CANTIDAD</th>
                            <th class="text-end">VENCE</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pendingOrders as $order)
                        <tr>
                            <td style="font-weight: 500;">#{{ $order['id'] ?? '-' }}</td>
                            <td style="color: var(--text-muted);">{{ $order['product'] ?? 'Sin producto' }}</td>
                            <td>{{ number_format($order['quantity'] ?? 0) }}</td>
                            <td class="text-end">{{ $order['due_date'] ?? '-' }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted" style="padding: 20px;">No hay órdenes pendientes.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card-custom mb-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="m-0">Alertas predictivas</h5>
                <span class="text-muted-custom" style="font-size: 0.85rem;">Top 10</span>
            </div>
            <div class="d-flex flex-column gap-2">
                @forelse($predictiveAlerts as $alert)
                <div style="padding: 12px; border: 1px solid rgba(255, 107, 0, 0.25); border-radius: 12px; background: rgba(255, 107, 0, 0.08);">
                    <div style="font-weight: 600;">{{ $alert['product'] ?? 'Producto' }}</div>
                    <div style="color: var(--text-muted); font-size: 0.85rem;">
                        {{ $alert['reason'] ?? 'Riesgo detectado' }}
                        @if(isset($alert['days_remaining']))
                            · {{ round($alert['days_remaining'], 1) }} días
                        @endif
                    </div>
                </div>
                @empty
                <div class="text-muted text-center" style="font-size: 0.85rem;">No hay alertas activas.</div>
                @endforelse
            </div>
        </div>

        <div class="card-custom">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="m-0">Movimientos recientes</h5>
                <span class="text-muted-custom" style="font-size: 0.85rem;">Últimos 20</span>
            </div>
            <div style="overflow-x: auto;">
                <table class="table-custom">
                    <thead>
                        <tr>
                            <th>FECHA</th>
                            <th>TIPO</th>
                            <th>CANTIDAD</th>
                            <th>PRODUCTO</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentMovements as $movement)
                        <tr>
                            <td style="font-size: 0.85rem;">{{ $movement['created_at'] ?? '-' }}</td>
                            <td style="text-transform: capitalize;">{{ $movement['type'] ?? '-' }}</td>
                            <td>{{ number_format($movement['quantity'] ?? 0) }}</td>
                            <td style="color: var(--text-muted);">{{ $movement['product_name'] ?? 'Sin producto' }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted" style="padding: 20px;">No hay movimientos recientes.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    document.addEventListener("DOMContentLoaded", function () {
        const movementCtx = document.getElementById('movementChart')?.getContext('2d');
        const ordersCtx = document.getElementById('ordersChart')?.getContext('2d');
        const statusCtx = document.getElementById('orderStatusChart')?.getContext('2d');
        const chartsToAnimate = [];

        if (movementCtx) {
            const movementData = {
                labels: {!! json_encode($movementLabels) !!},
                datasets: [
                    {
                        label: 'Entradas',
                        data: {!! json_encode($movementIn) !!},
                        borderColor: '#2ecc71',
                        backgroundColor: 'rgba(46, 204, 113, 0.2)',
                        borderWidth: 2,
                        pointRadius: 2,
                        pointHoverRadius: 5,
                        fill: true,
                        tension: 0.35
                    },
                    {
                        label: 'Salidas',
                        data: {!! json_encode($movementOut) !!},
                        borderColor: '#FF6B00',
                        backgroundColor: 'rgba(255, 107, 0, 0.2)',
                        borderWidth: 2,
                        pointRadius: 2,
                        pointHoverRadius: 5,
                        fill: true,
                        tension: 0.35
                    }
                ]
            };

            const movementChart = new Chart(movementCtx, {
                type: 'line',
                data: movementData,
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    animation: {
                        duration: 900,
                        easing: 'easeOutQuart'
                    },
                    plugins: {
                        legend: { display: true, labels: { color: '#8A92A6' } }
                    },
                    scales: {
                        x: { ticks: { color: '#8A92A6' }, grid: { color: 'rgba(255,255,255,0.05)' } },
                        y: { ticks: { color: '#8A92A6' }, grid: { color: 'rgba(255,255,255,0.05)' } }
                    }
                }
            });
            chartsToAnimate.push(movementChart);
        }

        if (ordersCtx) {
            const ordersData = {
                labels: {!! json_encode($orderLabels) !!},
                datasets: [
                    {
                        label: 'Unidades ordenadas',
                        data: {!! json_encode($orderUnits) !!},
                        backgroundColor: 'rgba(255, 107, 0, 0.35)',
                        borderColor: '#FF6B00',
                        borderWidth: 2
                    }
                ]
            };

            const ordersChart = new Chart(ordersCtx, {
                type: 'bar',
                data: ordersData,
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    animation: {
                        duration: 900,
                        easing: 'easeOutQuart'
                    },
                    plugins: {
                        legend: { display: false }
                    },
                    scales: {
                        x: { ticks: { color: '#8A92A6' }, grid: { color: 'rgba(255,255,255,0.05)' } },
                        y: { ticks: { color: '#8A92A6' }, grid: { color: 'rgba(255,255,255,0.05)' } }
                    }
                }
            });
            chartsToAnimate.push(ordersChart);
        }

        if (statusCtx) {
            const statusData = {
                labels: ['Pendientes', 'Recibidas', 'Canceladas'],
                datasets: [
                    {
                        data: [
                            {{ $orderStatusData['pending'] }},
                            {{ $orderStatusData['received'] }},
                            {{ $orderStatusData['cancelled'] }}
                        ],
                        backgroundColor: ['#FFC107', '#2ecc71', '#8A92A6'],
                        borderColor: '#1A1D26',
                        borderWidth: 2
                    }
                ]
            };

            const statusChart = new Chart(statusCtx, {
                type: 'doughnut',
                data: statusData,
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    animation: {
                        animateRotate: true,
                        animateScale: true,
                        duration: 900,
                        easing: 'easeOutQuart'
                    },
                    plugins: {
                        legend: { position: 'bottom', labels: { color: '#8A92A6' } }
                    }
                }
            });
            chartsToAnimate.push(statusChart);
        }

        if (chartsToAnimate.length) {
            requestAnimationFrame(() => {
                chartsToAnimate.forEach((chart) => chart.update());
            });
        }
    });
</script>
@endpush
