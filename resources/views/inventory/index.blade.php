@extends('layouts.app')

@section('content')
<div class="top-navbar">
    <div class="d-flex align-items-center gap-3">
        <h2 class="m-0">Inventario</h2>
    </div>
    <div class="d-flex align-items-center gap-4 justify-content-start justify-content-md-end">
        <a href="{{ route('inventory.create') }}" class="btn btn-primary" style="padding: 10px 20px; display: flex; align-items: center; gap: 8px;">
            <i data-lucide="plus" width="16"></i> Agregar Producto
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

<div data-async-section="inventory-list">
<div class="card-custom mb-4">
    <h5 class="mb-3">Filtrar</h5>
    <form method="GET" action="{{ route('inventory.index') }}" class="row g-3" data-async-form>
        <input type="hidden" name="sort" value="{{ $sort }}">
        <input type="hidden" name="direction" value="{{ $direction }}">
        <div class="col-md-6">
            <input type="text" name="search" class="form-control" placeholder="Buscar por nombre o SKU..." value="{{ request('search') }}">
        </div>
        <div class="col-md-4">
            <select name="category_id" class="form-select">
                <option value="">-- Todas las categorías --</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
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
    <h5 class="mb-3">Productos ({{ $products->total() }})</h5>
    @php
        $sortUrl = function (string $column) use ($sort, $direction) {
            $nextDirection = request()->filled('sort') && $sort === $column && $direction === 'asc' ? 'desc' : 'asc';

            return route('inventory.index', array_merge(request()->query(), [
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
                        <a href="{{ $sortUrl('name') }}" class="sortable-heading {{ $sort === 'name' ? 'active' : '' }}">
                            NOMBRE
                            @if($sort === 'name')
                                <i data-lucide="{{ $direction === 'asc' ? 'chevron-up' : 'chevron-down' }}" width="14"></i>
                            @endif
                        </a>
                    </th>
                    <th>
                        <a href="{{ $sortUrl('id') }}" class="sortable-heading {{ $sort === 'id' ? 'active' : '' }}">
                            SKU
                            @if($sort === 'id')
                                <i data-lucide="{{ $direction === 'asc' ? 'chevron-up' : 'chevron-down' }}" width="14"></i>
                            @endif
                        </a>
                    </th>
                    <th>
                        <a href="{{ $sortUrl('category') }}" class="sortable-heading {{ $sort === 'category' ? 'active' : '' }}">
                            CATEGORÍA
                            @if($sort === 'category')
                                <i data-lucide="{{ $direction === 'asc' ? 'chevron-up' : 'chevron-down' }}" width="14"></i>
                            @endif
                        </a>
                    </th>
                    <th>
                        <a href="{{ $sortUrl('stock') }}" class="sortable-heading {{ $sort === 'stock' ? 'active' : '' }}">
                            STOCK
                            @if($sort === 'stock')
                                <i data-lucide="{{ $direction === 'asc' ? 'chevron-up' : 'chevron-down' }}" width="14"></i>
                            @endif
                        </a>
                    </th>
                    <th>
                        <a href="{{ $sortUrl('stock_minimo') }}" class="sortable-heading {{ $sort === 'stock_minimo' ? 'active' : '' }}">
                            STOCK MÍNIMO
                            @if($sort === 'stock_minimo')
                                <i data-lucide="{{ $direction === 'asc' ? 'chevron-up' : 'chevron-down' }}" width="14"></i>
                            @endif
                        </a>
                    </th>
                    <th>
                        <a href="{{ $sortUrl('precio_compra') }}" class="sortable-heading {{ $sort === 'precio_compra' ? 'active' : '' }}">
                            PRECIO COMPRA
                            @if($sort === 'precio_compra')
                                <i data-lucide="{{ $direction === 'asc' ? 'chevron-up' : 'chevron-down' }}" width="14"></i>
                            @endif
                        </a>
                    </th>
                    <th class="text-end">ACCIONES</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $product)
                <tr>
                    <td style="font-weight: 500;">
                        <a href="{{ route('inventory.show', $product) }}" style="color: var(--text-main); text-decoration: none;">
                            {{ $product->name }}
                        </a>
                    </td>
                    <td style="color: var(--text-muted);">{{ $product->id }}</td>
                    <td style="color: var(--text-muted);">{{ $product->category->name ?? 'Sin categoría' }}</td>
                    <td>
                        <span class="badge @if($product->stock <= 0) badge-danger @elseif($product->stock <= $product->stock_minimo) badge-warning @else badge-success @endif">
                            {{ $product->stock }}
                        </span>
                    </td>
                    <td style="color: var(--text-muted);">{{ $product->stock_minimo }}</td>
                    <td style="color: var(--text-muted);">${{ number_format($product->precio_compra, 2) }}</td>
                    <td class="text-end">
                        <div class="btn-group" role="group">
                            <a href="{{ route('inventory.show', $product) }}#sell-product"
                               class="btn btn-sm btn-outline-custom"
                               style="padding: 4px 12px;"
                               title="Vender producto">
                                <i data-lucide="shopping-cart" width="14"></i>
                            </a>
                            <a href="{{ route('inventory.edit', $product) }}" class="btn btn-sm btn-outline-custom" style="padding: 4px 12px;">
                                <i data-lucide="edit" width="14"></i>
                            </a>
                            <form method="POST" action="{{ route('inventory.destroy', $product) }}" style="display: inline;" onsubmit="return confirm('¿Estás seguro?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-custom" style="padding: 4px 12px;">
                                    <i data-lucide="trash-2" width="14"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center text-muted" style="padding: 20px;">
                        No hay productos.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $products->links() }}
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
    .badge-warning {
        background-color: rgba(255, 193, 7, 0.1);
        color: #FFC107;
        border: 1px solid rgba(255, 193, 7, 0.3);
    }
    .badge-success {
        background-color: rgba(46, 204, 113, 0.1);
        color: #2ecc71;
        border: 1px solid rgba(46, 204, 113, 0.3);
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
