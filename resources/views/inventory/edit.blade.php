@extends('layouts.app')

@section('content')
<div class="top-navbar">
    <div class="d-flex align-items-center gap-3">
        <a href="{{ route('inventory.index') }}" style="color: var(--text-muted); text-decoration: none;">
            <i data-lucide="chevron-left" width="20"></i>
        </a>
        <h2 class="m-0">Editar Producto</h2>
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
    <div class="col-md-6">
        <div class="card-custom">
            <h5 class="mb-3">Información del Producto</h5>

            <form method="POST" action="{{ route('inventory.update', $product) }}">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label for="name">Nombre del Producto</label>
                    <input type="text" name="name" class="form-control" required
                           value="{{ $product->name }}" placeholder="Nombre del producto">
                </div>

                <div class="form-group">
                    <label for="category_id">Categoría</label>
                    <select name="category_id" class="form-select" required>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ $product->category_id == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="stock">Stock Actual</label>
                            <input type="number" name="stock" class="form-control" required min="0"
                                   value="{{ $product->stock }}" placeholder="0">
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="stock_minimo">Stock Mínimo</label>
                            <input type="number" name="stock_minimo" class="form-control" required min="0"
                                   value="{{ $product->stock_minimo }}" placeholder="10">
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label for="precio_compra">Precio de Compra ($)</label>
                    <input type="number" name="precio_compra" class="form-control" required min="0" step="0.01"
                           value="{{ $product->precio_compra }}" placeholder="0.00">
                </div>

                <div class="d-flex gap-3 mt-4">
                    <button type="submit" class="btn btn-primary">Guardar Cambios</button>
                    <a href="{{ route('inventory.index') }}" class="btn btn-outline-primary">Cancelar</a>
                </div>
            </form>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card-custom">
            <h5 class="mb-3">Movimientos Recientes</h5>

            @if($recentMovements->count() > 0)
                <div class="timeline-container">
                    @foreach($recentMovements as $movement)
                    <div class="timeline-item">
                        <div class="timeline-time">{{ $movement->created_at->diffForHumans() }}</div>
                        <div class="timeline-title">{{ ucfirst($movement->type) }}</div>
                        <div class="timeline-desc">
                            {{ $movement->quantity }}x {{ $product->name }}<br>
                            <small>Razón: {{ $movement->reason }}</small>
                        </div>
                    </div>
                    @endforeach
                </div>
            @else
                <p class="text-muted text-center" style="padding: 20px;">No hay movimientos registrados.</p>
            @endif
        </div>
    </div>
</div>
@endsection
