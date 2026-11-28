@extends('layouts.app')

@section('content')
<div class="top-navbar">
    <div class="d-flex align-items-center gap-3">
        <h1 style="font-size: 1.5rem; font-weight: 700; color: var(--text-main);">
            <i data-lucide="users" width="24" style="margin-right: 12px; display: inline;"></i>Gestión de Usuarios
        </h1>
    </div>
    <div class="d-flex align-items-center gap-4">
        <a href="{{ route('users.create') }}" class="btn btn-primary">
            <i data-lucide="plus" width="16"></i> Nuevo Usuario
        </a>
    </div>
</div>

<div style="margin-bottom: 12px; font-size: 14px; color: var(--text-muted);">
    Empresa: <strong>{{ $company->name }}</strong>
</div>

@if (session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

<div class="card-custom">
    <div style="overflow-x: auto;">
        <table class="table-custom">
            <thead>
                <tr>
                    <th>Nombre</th>
                    <th>Correo electrónico</th>
                    <th>Roles</th>
                    <th>Correo verificado</th>
                    <th style="text-align: center;">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($users as $user)
                    <tr>
                        <td style="font-weight: 500;">{{ $user->name }}</td>
                        <td style="color: var(--text-muted);">{{ $user->email }}</td>
                        <td>
                            @foreach ($user->roles as $role)
                                <span class="badge role-badge">{{ ucfirst(str_replace('_', ' ', $role->name)) }}</span>
                            @endforeach
                            @if ($user->roles->isEmpty())
                                <span style="color: var(--text-muted);">Sin roles asignados</span>
                            @endif
                        </td>
                        <td>
                            @if ($user->email_verified_at)
                                <span class="badge" style="background-color: rgba(46, 204, 113, 0.1); color: #2ecc71; border: 1px solid rgba(46, 204, 113, 0.3);">Verificado</span>
                            @else
                                <span class="badge" style="background-color: rgba(255, 193, 7, 0.1); color: #FFC107; border: 1px solid rgba(255, 193, 7, 0.3);">Pendiente</span>
                            @endif
                        </td>
                        <td style="text-align: center;">
                            <div class="btn-group" role="group">
                                <a href="{{ route('users.edit', $user) }}" class="btn btn-sm btn-outline-custom">
                                    <i data-lucide="edit" width="14"></i>
                                </a>
                                @if ($user->id !== auth()->user()->id && !($user->hasRole('admin_empresa') && $user->company->users->where('roles', 'admin_empresa')->count() === 1))
                                    <form method="POST" action="{{ route('users.destroy', $user) }}" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-custom"
                                                onclick="return confirm('¿Eliminar este usuario?')">
                                            <i data-lucide="trash" width="14"></i>
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center" style="padding: 20px; color: var(--text-muted);">
                            No hay usuarios creados. <a href="{{ route('users.create') }}" style="color: var(--accent); text-decoration: none; font-weight: 600;">Crear el primero</a>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@if ($users->hasPages())
    <div style="display: flex; justify-content: center; margin-top: 20px;">
        {{ $users->links() }}
    </div>
@endif

<style>
.badge {
    padding: 4px 10px;
    border-radius: 20px;
    font-size: 0.75rem;
    font-weight: 600;
    display: inline-block;
}
.role-badge {
    background-color: rgba(255, 107, 0, 0.15);
    color: var(--accent);
    border: 1px solid rgba(255, 107, 0, 0.35);
}
.btn-group {
    display: flex;
    gap: 8px;
    justify-content: center;
}
</style>
@endsection
