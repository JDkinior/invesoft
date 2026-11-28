@extends('layouts.app')

@section('content')
<div class="top-navbar">
    <div class="d-flex align-items-center gap-3">
        <a href="{{ route('inventory.index') }}" style="color: var(--text-muted); text-decoration: none;">
            <i data-lucide="chevron-left" width="20"></i>
        </a>
        <h2 class="m-0">{{ isset($product) ? 'Editar Producto' : 'Crear Producto' }}</h2>
    </div>
</div>

@if ($errors->any())
<div class="alert alert-danger" role="alert">
    @foreach ($errors->all() as $error)
        <div>{{ $error }}</div>
    @endforeach
</div>
@endif

<div class="card-custom" style="max-width: 800px;">
    <form method="POST" action="{{ isset($product) ? route('inventory.update', $product) : route('inventory.store') }}">
        @csrf
        @if(isset($product))
            @method('PUT')
        @endif

        <div class="form-group">
            <label for="name">Nombre del Producto</label>
            <input type="text" name="name" class="form-control" required
                   value="{{ isset($product) ? $product->name : old('name') }}" placeholder="Nombre del producto">
        </div>

        <div class="form-group">
            <label for="category_id">Categoría</label>
            <select name="category_id" class="form-select" required>
                <option value="">-- Seleccionar --</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}"
                            {{ (isset($product) && $product->category_id == $category->id) || old('category_id') == $category->id ? 'selected' : '' }}>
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
                           value="{{ isset($product) ? $product->stock : old('stock', 0) }}" placeholder="0">
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-group">
                    <label for="stock_minimo">Stock Mínimo</label>
                    <input type="number" name="stock_minimo" class="form-control" required min="0"
                           value="{{ isset($product) ? $product->stock_minimo : old('stock_minimo', 10) }}" placeholder="10">
                </div>
            </div>
        </div>

        <div class="form-group">
            <label for="precio_compra">Precio de Compra ($)</label>
            <input type="number" name="precio_compra" class="form-control" required min="0" step="0.01"
                   value="{{ isset($product) ? $product->precio_compra : old('precio_compra', 0) }}" placeholder="0.00">
        </div>

        <div class="d-flex gap-3 mt-4">
            <button type="submit" class="btn btn-primary">
                {{ isset($product) ? 'Actualizar Producto' : 'Crear Producto' }}
            </button>
            <a href="{{ route('inventory.index') }}" class="btn btn-outline-primary">Cancelar</a>
        </div>
    </form>
</div>
@endsection
