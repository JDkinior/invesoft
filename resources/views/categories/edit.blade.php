@extends('layouts.app')

@section('content')
<div class="top-navbar">
    <div class="d-flex align-items-center gap-3">
        <a href="{{ route('categories.index') }}" style="color: var(--text-muted); text-decoration: none;">
            <i data-lucide="chevron-left" width="20"></i>
        </a>
        <h2 class="m-0">Editar Categoría</h2>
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
    <form method="POST" action="{{ route('categories.update', $category) }}">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="name">Nombre de la categoría</label>
            <input type="text" name="name" class="form-control" required value="{{ old('name', $category->name) }}" placeholder="Ej. Materias Primas">
        </div>

        <div class="form-group">
            <label for="description">Descripción</label>
            <textarea name="description" class="form-control" rows="4" placeholder="Describe el uso de esta categoría">{{ old('description', $category->description) }}</textarea>
        </div>

        <div class="d-flex gap-3 mt-4">
            <button type="submit" class="btn btn-primary">Actualizar Categoría</button>
            <a href="{{ route('categories.index') }}" class="btn btn-outline-primary">Cancelar</a>
        </div>
    </form>
</div>
@endsection
