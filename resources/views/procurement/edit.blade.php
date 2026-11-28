@extends('layouts.app')

@section('content')
<div class="top-navbar">
    <div class="d-flex align-items-center gap-3">
        <a href="{{ route('procurement.index') }}" style="color: var(--text-muted); text-decoration: none;">
            <i data-lucide="chevron-left" width="20"></i>
        </a>
        <h2 class="m-0">Editar Orden #{{ $order->id }}</h2>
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

<div class="card-custom" style="max-width: 800px;">
    <form method="POST" action="{{ route('procurement.update', ['order' => $order->id]) }}">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="product_id">Producto</label>
            <select name="product_id" class="form-select" disabled>
                <option value="{{ $order->product_id }}" selected>{{ $order->product->name }}</option>
            </select>
            <small style="color: var(--text-muted); display: block; margin-top: 8px;">Stock actual: <strong>{{ $order->product->stock }}</strong> unidades</small>
            <input type="hidden" name="product_id" value="{{ $order->product_id }}">
        </div>

        <div class="form-group">
            <label for="quantity">Cantidad</label>
            <input type="number" name="quantity" class="form-control" required min="1"
                   value="{{ $order->quantity }}" placeholder="1">
        </div>

        <div class="form-group">
            <label for="due_date">Fecha de Vencimiento</label>
            <input type="date" name="due_date" class="form-control" required
                   min="{{ today()->toDateString() }}"
                   value="{{ old('due_date', $order->due_date->format('Y-m-d')) }}">
        </div>

        <div class="form-group">
            <label for="notes">Notas</label>
            <textarea name="notes" class="form-control" rows="4" placeholder="Notas adicionales...">{{ $order->notes }}</textarea>
        </div>

        <div style="margin-bottom: 20px; padding-bottom: 20px; border-bottom: 1px solid var(--border-color);">
            <div class="row">
                <div class="col-md-4">
                    <div style="font-size: 0.85rem; color: var(--text-muted);">ESTADO</div>
                    @php
                        $statusLabel = match ($order->status) {
                            'pending' => 'Pendiente',
                            'received' => 'Recibida',
                            'cancelled' => 'Cancelada',
                            default => ucfirst($order->status),
                        };
                    @endphp
                    <div style="font-size: 1.2rem; font-weight: 600; color: var(--text-main);">{{ $statusLabel }}</div>
                </div>
                <div class="col-md-4">
                    <div style="font-size: 0.85rem; color: var(--text-muted);">CREADO POR</div>
                    <div style="font-size: 1rem; color: var(--text-main);">{{ $order->creator->name }}</div>
                </div>
                <div class="col-md-4">
                    <div style="font-size: 0.85rem; color: var(--text-muted);">FECHA CREACIÓN</div>
                    <div style="font-size: 1rem; color: var(--text-main);">{{ $order->created_at->format('Y-m-d') }}</div>
                </div>
            </div>
        </div>

        <div class="d-flex gap-3 mt-4">
            <button type="submit" class="btn btn-primary">Guardar Cambios</button>
            <a href="{{ route('procurement.index') }}" class="btn btn-outline-primary">Cancelar</a>
        </div>
    </form>
</div>
@endsection
