@extends('layouts.app')

@section('content')
<div class="top-navbar">
    <div class="d-flex align-items-center gap-3">
        <h2 class="m-0">Auditoría Rápida</h2>
    </div>
    <div class="d-flex align-items-center gap-4">
        <a href="{{ route('dashboard') }}" class="btn btn-outline-primary">
            <i data-lucide="arrow-left" width="16"></i> Volver
        </a>
    </div>
</div>

@if (session('success'))
<div class="alert alert-success" role="alert">
    {{ session('success') }}
</div>
@endif

@if (session('error'))
<div class="alert alert-danger" role="alert">
    {{ session('error') }}
</div>
@endif

@if (session('ai_execution_summary'))
<div class="alert alert-success" role="alert">
    <strong>Resumen de ejecución IA:</strong>
    <ul style="margin: 8px 0 0 16px;">
        @foreach(session('ai_execution_summary') as $line)
            <li>{{ $line }}</li>
        @endforeach
    </ul>
</div>
@endif

<div class="card-custom mb-4">
    <h5 class="mb-2">Plan de acciones</h5>
    <p style="color: var(--text-muted); margin: 0;">Estas acciones solo se ejecutan si apruebas al final.</p>
</div>

<div class="card-custom">
    <h5 class="mb-3">Acciones propuestas ({{ $totals['actions'] }})</h5>
    <div style="overflow-x: auto;">
        <table class="table-custom">
            <thead>
                <tr>
                    <th>PRODUCTO</th>
                    <th>STOCK ACTUAL</th>
                    <th>STOCK MÍNIMO</th>
                    <th>MOTIVO</th>
                    <th>OBJETIVO</th>
                    <th>CANTIDAD</th>
                </tr>
            </thead>
            <tbody>
                @forelse($actions as $action)
                <tr>
                    <td style="font-weight: 500;">{{ $action['product']->name }}</td>
                    <td>{{ $action['product']->stock }}</td>
                    <td>{{ $action['product']->stock_minimo }}</td>
                    <td style="color: var(--text-muted);">{{ $action['reason'] }}</td>
                    <td>{{ $action['target_stock'] }}</td>
                    <td style="font-weight: 600;">{{ $action['quantity'] }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center text-muted" style="padding: 20px;">
                        No hay acciones automáticas propuestas.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="d-flex align-items-center justify-content-between mt-3">
        <div style="color: var(--text-muted);">
            Total a ordenar: <strong>{{ $totals['quantity'] }}</strong> unidades.
            Fecha estimada: <strong>{{ $estimatedDueDate }}</strong>.
        </div>
        <form method="POST" action="{{ route('quick-audit.execute') }}" style="display: inline;">
            @csrf
            <button type="submit" class="btn btn-primary" {{ $totals['actions'] === 0 ? 'disabled' : '' }}>
                Aprobar y ejecutar
            </button>
        </form>
    </div>
</div>

<div class="card-custom mt-4">
    <h5 class="mb-2">Asistente IA</h5>
    <p style="color: var(--text-muted); margin: 0;">
        Pregunta sobre stock, productos, ventas o movimientos. Ejemplos: “¿Qué productos están críticos?” o “Resumen de ventas del último mes”.
    </p>

    <div class="mt-3 d-flex flex-wrap gap-2">
        <form method="POST" action="{{ route('quick-audit.assistant') }}">
            @csrf
            <button type="submit" name="preset" value="plan" class="btn btn-outline-primary btn-sm">Plan IA completo</button>
        </form>
        <form method="POST" action="{{ route('quick-audit.assistant') }}">
            @csrf
            <button type="submit" name="preset" value="diagnostico" class="btn btn-outline-primary btn-sm">Diagnóstico</button>
        </form>
        <form method="POST" action="{{ route('quick-audit.assistant') }}">
            @csrf
            <button type="submit" name="preset" value="criticos" class="btn btn-outline-primary btn-sm">Críticos</button>
        </form>
        <form method="POST" action="{{ route('quick-audit.assistant') }}">
            @csrf
            <button type="submit" name="preset" value="minimos" class="btn btn-outline-primary btn-sm">Ajustar mínimos</button>
        </form>
        <form method="POST" action="{{ route('quick-audit.assistant') }}">
            @csrf
            <button type="submit" name="preset" value="ordenes" class="btn btn-outline-primary btn-sm">Revisar órdenes</button>
        </form>
        <form method="POST" action="{{ route('quick-audit.assistant') }}">
            @csrf
            <button type="submit" name="preset" value="movimientos" class="btn btn-outline-primary btn-sm">Movimientos</button>
        </form>
        <form method="POST" action="{{ route('quick-audit.assistant') }}">
            @csrf
            <button type="submit" name="preset" value="anomalias" class="btn btn-outline-primary btn-sm">Anomalías</button>
        </form>
        <form method="POST" action="{{ route('quick-audit.assistant.clear-conversation') }}">
            @csrf
            <button type="submit" class="btn btn-outline-primary btn-sm">Limpiar conversación</button>
        </form>
    </div>

    <form method="POST" action="{{ route('quick-audit.assistant') }}" class="mt-3">
        @csrf
        <textarea name="question" class="form-control" rows="3" placeholder="Escribe tu pregunta...">{{ old('question') }}</textarea>
        <div class="d-flex justify-content-end mt-2">
            <button type="submit" class="btn btn-outline-primary">Consultar IA</button>
        </div>
    </form>

    @if (session('assistant_response'))
    <div class="mt-3" style="padding: 16px; border: 1px solid rgba(138, 146, 166, 0.2); border-radius: 12px;">
        <div style="font-weight: 600; margin-bottom: 8px;">Respuesta IA</div>
        <div style="color: var(--text-muted);">{!! nl2br(e(session('assistant_response'))) !!}</div>
    </div>
    @endif

    @php
        $aiPlan = session('ai_plan');
    @endphp

    @if ($aiPlan && !empty($aiPlan['actions']))
    <div class="mt-4" style="padding: 16px; border: 1px solid rgba(138, 146, 166, 0.2); border-radius: 12px;">
        <div class="d-flex align-items-center justify-content-between mb-2">
            <div style="font-weight: 600;">Plan IA propuesto</div>
            <div style="color: var(--text-muted); font-size: 0.85rem;">{{ $aiPlan['generated_at'] ?? '' }}</div>
        </div>
        <div style="overflow-x: auto;">
            <table class="table-custom">
                <thead>
                    <tr>
                        <th>ACCIÓN</th>
                        <th>OBJETIVO</th>
                        <th>DETALLES</th>
                        <th>CANTIDAD</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($aiPlan['actions'] as $action)
                    <tr>
                        <td style="font-weight: 600;">
                            @switch($action['type'])
                                @case('create_purchase_order') Orden de compra @break
                                @case('update_minimum_stock') Actualizar stock mínimo @break
                                @case('create_movement') Movimiento {{ ucfirst($action['movement_type'] ?? '') }} @break
                                @case('cancel_purchase_order') Cancelar orden @break
                                @case('mark_purchase_order_received') Recibir orden @break
                                @default Acción IA
                            @endswitch
                        </td>
                        <td style="font-weight: 500;">
                            @if(!empty($action['product_name']))
                                {{ $action['product_name'] }}
                            @elseif(!empty($action['purchase_order_id']))
                                Orden #{{ $action['purchase_order_id'] }}
                            @else
                                —
                            @endif
                        </td>
                        <td style="color: var(--text-muted);">
                            @if($action['type'] === 'update_minimum_stock')
                                Mínimo actual: {{ $action['stock_minimo'] ?? '-' }} → Nuevo: {{ $action['new_minimum_stock'] ?? '-' }}
                            @else
                                {{ $action['reason'] ?? '-' }}
                            @endif
                        </td>
                        <td style="font-weight: 600;">
                            @if(isset($action['quantity']))
                                {{ $action['quantity'] }}
                            @else
                                —
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="d-flex align-items-center justify-content-between mt-3">
            <div style="color: var(--text-muted);">
                Acciones: <strong>{{ $aiPlan['totals']['actions'] ?? count($aiPlan['actions']) }}</strong>.
                Órdenes: <strong>{{ $aiPlan['totals']['order_quantity'] ?? 0 }}</strong> unidades.
                Movimientos: <strong>{{ $aiPlan['totals']['movement_quantity'] ?? 0 }}</strong>.
                Mínimos: <strong>{{ $aiPlan['totals']['min_stock_updates'] ?? 0 }}</strong>.
                Canceladas: <strong>{{ $aiPlan['totals']['orders_cancelled'] ?? 0 }}</strong>.
                Recibidas: <strong>{{ $aiPlan['totals']['orders_received'] ?? 0 }}</strong>.
            </div>
            <div class="d-flex gap-2">
                <form method="POST" action="{{ route('quick-audit.assistant.clear') }}">
                    @csrf
                    <button type="submit" class="btn btn-outline-primary">Descartar plan</button>
                </form>
                <form method="POST" action="{{ route('quick-audit.assistant.execute') }}">
                    @csrf
                    <button type="submit" class="btn btn-primary">Aprobar y ejecutar IA</button>
                </form>
            </div>
        </div>
    </div>
    @endif
</div>
@endsection
