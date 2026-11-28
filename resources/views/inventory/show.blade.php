@extends('layouts.app')

@section('content')
<div class="top-navbar">
    <div class="d-flex align-items-center gap-3">
        <a href="{{ route('inventory.index') }}" style="color: var(--text-muted); text-decoration: none;">
            <i data-lucide="chevron-left" width="20"></i>
        </a>
        <h2 class="m-0">{{ $product->name }}</h2>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('inventory.edit', $product) }}" class="btn btn-primary">
            <i data-lucide="edit" width="16"></i> Editar
        </a>
    </div>
</div>

@if ($errors->any())
<div class="alert alert-danger" role="alert">
    @foreach ($errors->all() as $error)
        <div>{{ $error }}</div>
    @endforeach
</div>
@endif

@if (session('success'))
<div class="alert alert-success" role="alert">
    {{ session('success') }}
</div>
@endif

<div class="row g-4">
    <div class="col-md-3">
        <div class="card-custom">
            <div class="kpi-title">SKU</div>
            <div class="kpi-value" style="font-size: 1.5rem;">{{ $product->id }}</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card-custom">
            <div class="kpi-title">CATEGORÍA</div>
            <div class="kpi-value" style="font-size: 1.5rem;">{{ $product->category->name ?? 'N/A' }}</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card-custom">
            <div class="kpi-title">STOCK ACTUAL</div>
            <div class="kpi-value" style="font-size: 1.5rem; color: @if($product->stock <= 0) var(--accent) @elseif($product->stock <= $product->stock_minimo) #FFC107 @else #2ecc71 @endif">
                {{ $product->stock }}
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card-custom">
            <div class="kpi-title">PRECIO UNITARIO</div>
            <div class="kpi-value" style="font-size: 1.5rem;">${{ number_format($product->precio_compra, 2) }}</div>
        </div>
    </div>
</div>

<div class="row g-4 mt-2">
    <div class="col-md-12">
        <div class="card-custom" id="sell-product">
            <h5 class="mb-3">Vender producto</h5>
            <form method="POST" action="{{ route('inventory.movements.store', $product) }}" class="row g-3">
                @csrf
                <div class="col-md-4">
                    <label class="form-label">Cantidad</label>
                    <input type="number" name="quantity" class="form-control" min="1" max="{{ $product->stock }}"
                           value="{{ old('quantity') }}" placeholder="0" required>
                    <div style="font-size: 0.8rem; color: var(--text-muted); margin-top: 4px;">
                        Stock disponible: {{ $product->stock }}
                    </div>
                </div>
                <div class="col-md-8">
                    <label class="form-label">Razón</label>
                    <select name="reason" class="form-select" required>
                        <option value="">-- Selecciona una razón --</option>
                        @foreach($reasonOptions as $reason)
                            <option value="{{ $reason }}" {{ old('reason') === $reason ? 'selected' : '' }}>{{ $reason }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12 d-flex justify-content-end">
                    <button type="submit" class="btn btn-outline-primary">Registrar venta</button>
                </div>
            </form>
        </div>
    </div>
    <div class="col-md-12">
        <div class="card-custom">
            <h5 class="mb-3">Histórico de Movimientos</h5>
            <div style="overflow-x: auto;">
                <table class="table-custom">
                    <thead>
                        <tr>
                            <th>FECHA</th>
                            <th>TIPO</th>
                            <th>CANTIDAD</th>
                            <th>RAZÓN</th>
                            <th>USUARIO</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($movements as $movement)
                        <tr>
                            <td style="font-size: 0.9rem;">{{ $movement->created_at->format('Y-m-d H:i') }}</td>
                            <td style="font-weight: 500;">
                                <span class="badge @if($movement->type === 'salida') badge-danger @elseif($movement->type === 'entrada') badge-success @else badge-warning @endif">
                                    {{ ucfirst($movement->type) }}
                                </span>
                            </td>
                            <td>{{ $movement->quantity }}</td>
                            <td style="color: var(--text-muted);">
                                <div style="font-weight: 600; color: var(--text-main);">{{ $movement->reason }}</div>
                                <div style="font-size: 0.8rem; color: var(--text-muted);">{{ ucfirst($movement->type) }} de {{ $movement->quantity }} unidades</div>
                            </td>
                            <td style="color: var(--text-muted);">{{ $movement->user->name ?? 'Sistema' }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted" style="padding: 20px;">
                                No hay movimientos registrados.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">
                {{ $movements->links() }}
            </div>
        </div>
    </div>
</div>

<style>
    .badge {
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 600;
    }
    .badge-danger {
        background-color: rgba(255, 107, 0, 0.1);
        color: var(--accent);
        border: 1px solid rgba(255, 107, 0, 0.3);
    }
    .badge-success {
        background-color: rgba(46, 204, 113, 0.1);
        color: #2ecc71;
        border: 1px solid rgba(46, 204, 113, 0.3);
    }
    .badge-warning {
        background-color: rgba(255, 193, 7, 0.1);
        color: #FFC107;
        border: 1px solid rgba(255, 193, 7, 0.3);
    }
</style>
@endsection
