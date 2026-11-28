@extends('layouts.app')

@section('content')
<div class="top-navbar">
    <div class="d-flex align-items-center gap-3">
        <a href="{{ route('procurement.index') }}" style="color: var(--text-muted); text-decoration: none;">
            <i data-lucide="chevron-left" width="20"></i>
        </a>
        <h2 class="m-0">{{ isset($order) ? 'Editar Orden' : 'Nueva Orden de Compra' }}</h2>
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
    <form method="POST" action="{{ isset($order) ? route('procurement.update', $order) : route('procurement.store') }}">
        @csrf
        @if(isset($order))
            @method('PUT')
        @endif

        <div class="form-group">
            <label for="product_id">Producto</label>
            <select name="product_id" class="form-select" required @if($product) readonly @endif>
                <option value="">-- Seleccionar Producto --</option>
                @foreach($products as $prod)
                    <option value="{{ $prod->id }}"
                            {{ (isset($product) && $product->id == $prod->id) || (isset($order) && $order->product_id == $prod->id) ? 'selected' : '' }}>
                        {{ $prod->name }} (Stock: {{ $prod->stock }})
                    </option>
                @endforeach
            </select>
            <small style="color: var(--text-muted); display: block; margin-top: 8px;">
                @if(isset($product))
                    Stock actual: <strong>{{ $product->stock }}</strong> unidades
                @elseif(isset($order))
                    Stock actual: <strong>{{ $order->product->stock }}</strong> unidades
                @endif
            </small>
        </div>

        <div class="form-group">
            <label for="quantity">Cantidad</label>
            <input type="number" name="quantity" class="form-control" required min="1"
                   value="{{ isset($order) ? $order->quantity : old('quantity', 1) }}" placeholder="1">
        </div>

        <div class="form-group">
            <label for="due_date">Fecha de Vencimiento</label>
            <input type="date" name="due_date" class="form-control" required
                   min="{{ today()->toDateString() }}"
                   value="{{ isset($order) ? old('due_date', $order->due_date->format('Y-m-d')) : old('due_date', today()->toDateString()) }}">
        </div>

        <div class="form-group">
            <label for="notes">Notas (Opcional)</label>
            <textarea name="notes" class="form-control" rows="4" placeholder="Notas adicionales...">{{ isset($order) ? $order->notes : old('notes') }}</textarea>
        </div>

        <div class="d-flex gap-3 mt-4">
            <button type="submit" class="btn btn-primary">
                {{ isset($order) ? 'Actualizar Orden' : 'Crear Orden' }}
            </button>
            <a href="{{ route('procurement.index') }}" class="btn btn-outline-primary">Cancelar</a>
        </div>
    </form>
</div>
@endsection
