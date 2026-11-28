@extends('layouts.app')

@section('content')
<div class="top-navbar">
    <div class="d-flex align-items-center gap-3">
        <h2 class="m-0">Órdenes de Compra</h2>
    </div>
    <div class="d-flex align-items-center gap-4 justify-content-start justify-content-md-end">
        <a href="{{ route('procurement.create') }}" class="btn btn-primary" style="display: flex; align-items: center; gap: 8px;">
            <i data-lucide="plus" width="16"></i> Nueva Orden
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

<div data-async-section="procurement-list">
<div class="card-custom mb-4">
    <h5 class="mb-3">Filtros</h5>
    <form method="GET" action="{{ route('procurement.index') }}" class="row g-3" data-async-form>
        <input type="hidden" name="sort" value="{{ $sort }}">
        <input type="hidden" name="direction" value="{{ $direction }}">
        <div class="col-md-4">
            <select name="status" class="form-select">
                <option value="">-- Todos los estados --</option>
                <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pendiente</option>
                <option value="received" {{ request('status') === 'received' ? 'selected' : '' }}>Recibida</option>
                <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Cancelada</option>
            </select>
        </div>
        <div class="col-md-6">
            <select name="product_id" class="form-select">
                <option value="">-- Todos los productos --</option>
                @foreach($products as $product)
                    <option value="{{ $product->id }}" {{ request('product_id') == $product->id ? 'selected' : '' }}>
                        {{ $product->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <button type="submit" class="btn btn-primary w-100">Filtrar</button>
        </div>
    </form>
</div>

<div class="card-custom">
    <h5 class="mb-3">Órdenes ({{ $orders->total() }})</h5>
    @php
        $sortableHeaders = [
            'id' => 'ORDEN ID',
            'product' => 'PRODUCTO',
            'quantity' => 'CANTIDAD',
            'due_date' => 'FECHA DE VENCIMIENTO',
            'status' => 'ESTADO',
            'creator' => 'CREADO POR',
        ];

        $sortUrl = function (string $column) use ($sort, $direction) {
            $nextDirection = request()->filled('sort') && $sort === $column && $direction === 'asc' ? 'desc' : 'asc';

            return route('procurement.index', array_merge(request()->query(), [
                'sort' => $column,
                'direction' => $nextDirection,
            ]));
        };
    @endphp
    <div class="table-responsive-wrapper">
        <table class="table-custom">
            <thead>
                <tr>
                    <th>
                        <a href="{{ $sortUrl('id') }}" class="sortable-heading {{ $sort === 'id' ? 'active' : '' }}">
                            {{ $sortableHeaders['id'] }}
                            @if($sort === 'id')
                                <i data-lucide="{{ $direction === 'asc' ? 'chevron-up' : 'chevron-down' }}" width="14"></i>
                            @endif
                        </a>
                    </th>
                    <th>
                        <a href="{{ $sortUrl('product') }}" class="sortable-heading {{ $sort === 'product' ? 'active' : '' }}">
                            {{ $sortableHeaders['product'] }}
                            @if($sort === 'product')
                                <i data-lucide="{{ $direction === 'asc' ? 'chevron-up' : 'chevron-down' }}" width="14"></i>
                            @endif
                        </a>
                    </th>
                    <th>
                        <a href="{{ $sortUrl('quantity') }}" class="sortable-heading {{ $sort === 'quantity' ? 'active' : '' }}">
                            {{ $sortableHeaders['quantity'] }}
                            @if($sort === 'quantity')
                                <i data-lucide="{{ $direction === 'asc' ? 'chevron-up' : 'chevron-down' }}" width="14"></i>
                            @endif
                        </a>
                    </th>
                    <th>
                        <a href="{{ $sortUrl('due_date') }}" class="sortable-heading {{ $sort === 'due_date' ? 'active' : '' }}">
                            {{ $sortableHeaders['due_date'] }}
                            @if($sort === 'due_date')
                                <i data-lucide="{{ $direction === 'asc' ? 'chevron-up' : 'chevron-down' }}" width="14"></i>
                            @endif
                        </a>
                    </th>
                    <th>
                        <a href="{{ $sortUrl('status') }}" class="sortable-heading {{ $sort === 'status' ? 'active' : '' }}">
                            {{ $sortableHeaders['status'] }}
                            @if($sort === 'status')
                                <i data-lucide="{{ $direction === 'asc' ? 'chevron-up' : 'chevron-down' }}" width="14"></i>
                            @endif
                        </a>
                    </th>
                    <th>
                        <a href="{{ $sortUrl('creator') }}" class="sortable-heading {{ $sort === 'creator' ? 'active' : '' }}">
                            {{ $sortableHeaders['creator'] }}
                            @if($sort === 'creator')
                                <i data-lucide="{{ $direction === 'asc' ? 'chevron-up' : 'chevron-down' }}" width="14"></i>
                            @endif
                        </a>
                    </th>
                    <th class="text-end">ACCIONES</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                <tr>
                    <td style="font-weight: 500;">#{{ $order->id }}</td>
                    <td style="color: var(--text-muted);">{{ $order->product->name }}</td>
                    <td>{{ $order->quantity }}</td>
                    <td style="color: var(--text-muted);">{{ $order->due_date->format('Y-m-d') }}</td>
                    <td>
                        @php
                            $statusLabel = match ($order->status) {
                                'pending' => 'Pendiente',
                                'received' => 'Recibida',
                                'cancelled' => 'Cancelada',
                                default => ucfirst($order->status),
                            };
                        @endphp
                        <span class="badge @if($order->status === 'pending') badge-pending @elseif($order->status === 'received') badge-success @else badge-cancelled @endif">
                            {{ $statusLabel }}
                        </span>
                    </td>
                    <td style="color: var(--text-muted);">{{ $order->creator->name ?? 'Sistema' }}</td>
                    <td class="text-end">
                        <div class="btn-group" role="group">
                            @if($order->status === 'pending')
                                <a href="{{ route('procurement.edit', $order) }}" class="btn btn-sm btn-outline-custom" style="padding: 4px 12px;">
                                    <i data-lucide="edit" width="14"></i>
                                </a>
                                <form method="POST" action="{{ route('procurement.mark-received', $order) }}" style="display: inline;">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-outline-custom" style="padding: 4px 12px;" title="Marcar como recibida">
                                        <i data-lucide="check" width="14"></i>
                                    </button>
                                </form>
                                <form method="POST" action="{{ route('procurement.cancel', $order) }}" style="display: inline;">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-outline-custom" style="padding: 4px 12px;" title="Cancelar" onclick="return confirm('¿Cancelar orden?')">
                                        <i data-lucide="x" width="14"></i>
                                    </button>
                                </form>
                            @else
                                <form method="POST" action="{{ route('procurement.destroy', $order) }}" style="display: inline;" onsubmit="return confirm('¿Eliminar orden?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-custom" style="padding: 4px 12px;">
                                        <i data-lucide="trash-2" width="14"></i>
                                    </button>
                                </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center text-muted" style="padding: 20px;">
                        No hay órdenes de compra.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $orders->links() }}
    </div>
</div>

<style>
    .badge {
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 600;
    }
    .badge-pending {
        background-color: rgba(255, 193, 7, 0.1);
        color: #FFC107;
        border: 1px solid rgba(255, 193, 7, 0.3);
    }
    .badge-success {
        background-color: rgba(46, 204, 113, 0.1);
        color: #2ecc71;
        border: 1px solid rgba(46, 204, 113, 0.3);
    }
    .badge-cancelled {
        background-color: rgba(200, 200, 200, 0.1);
        color: #999;
        border: 1px solid rgba(200, 200, 200, 0.3);
    }
    .btn-group {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
        justify-content: flex-end;
    }
    .sortable-heading {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        color: inherit;
        text-decoration: none;
        white-space: nowrap;
        transition: color 0.2s ease;
    }
    .sortable-heading:hover,
    .sortable-heading.active {
        color: var(--accent);
    }

    @media (max-width: 768px) {
        .btn-group {
            justify-content: flex-start;
        }
    }
</style>
</div>
@endsection
