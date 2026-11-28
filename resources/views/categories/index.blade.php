@extends('layouts.app')

@section('content')
<div class="top-navbar">
    <div class="d-flex align-items-center gap-3">
        <h2 class="m-0">Categorías</h2>
    </div>
    <div class="d-flex align-items-center gap-4">
        <a href="{{ route('categories.create') }}" class="btn btn-primary" style="padding: 10px 20px; display: inline-flex; align-items: center; gap: 8px;">
            <i data-lucide="plus" width="16"></i> Nueva Categoría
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

<div class="card-custom">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="m-0">Categorías de tu empresa</h5>
        <span style="color: var(--text-muted); font-size: 0.9rem;">{{ $categories->count() }} categorías</span>
    </div>

    <div class="table-responsive-wrapper">
        <table class="table-custom">
            <thead>
                <tr>
                    <th>NOMBRE</th>
                    <th>DESCRIPCIÓN</th>
                    <th>PRODUCTOS</th>
                    <th class="text-end">ACCIONES</th>
                </tr>
            </thead>
            <tbody>
                @forelse($categories as $category)
                    <tr>
                        <td style="font-weight: 500;">{{ $category->name }}</td>
                        <td style="color: var(--text-muted);">{{ $category->description ?? 'Sin descripción' }}</td>
                        <td><span class="badge-count">{{ $category->products_count }}</span></td>
                        <td class="text-end">
                            <div class="btn-group" role="group">
                                <a href="{{ route('categories.edit', $category) }}" class="btn btn-sm btn-outline-custom" style="padding: 4px 12px;">
                                    <i data-lucide="edit" width="14"></i>
                                </a>
                                <form method="POST" action="{{ route('categories.destroy', $category) }}" style="display: inline;" onsubmit="return confirm('¿Estás seguro de eliminar esta categoría?');">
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
                        <td colspan="4" class="text-center text-muted" style="padding: 20px;">No hay categorías todavía.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<style>
    .badge-count {
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 600;
        background-color: rgba(255, 107, 0, 0.1);
        color: var(--accent);
        border: 1px solid rgba(255, 107, 0, 0.3);
    }
    .btn-group {
        display: flex;
        gap: 8px;
        justify-content: flex-end;
    }
</style>
@endsection
