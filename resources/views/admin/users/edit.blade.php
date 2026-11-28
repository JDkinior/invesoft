@extends('layouts.app')

@section('content')
<div class="top-navbar">
    <div class="d-flex align-items-center gap-3">
        <h1 style="font-size: 1.5rem; font-weight: 700; color: var(--text-main);">
            <i data-lucide="user-edit" width="24" style="margin-right: 12px; display: inline;"></i>Editar Usuario
        </h1>
    </div>
    <a href="{{ route('users.index') }}" class="btn btn-outline-primary">
        <i data-lucide="arrow-left" width="16"></i> Volver
    </a>
</div>

<div style="margin-bottom: 16px; font-size: 13px; color: var(--text-muted);">
    {{ $user->name }} ({{ $user->email }})
</div>

@if ($errors->any())
    <div class="alert alert-danger">
        <h6 style="margin: 0 0 12px 0; font-weight: 600;"><i data-lucide="alert-circle" width="16" style="margin-right: 8px; display: inline;"></i>Error en el formulario</h6>
        @foreach ($errors->all() as $error)
            <div style="margin-bottom: 6px;">{{ $error }}</div>
        @endforeach
    </div>
@endif

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card-custom">
            <h5 style="margin-bottom: 20px; font-weight: 600;"><i data-lucide="user-circle" width="18" style="margin-right: 8px; display: inline; color: var(--accent);"></i>Información del Usuario</h5>

            <form id="userEditForm" method="POST" action="{{ route('users.update', $user) }}">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label for="name">Nombre Completo</label>
                    <input type="text" class="form-control @error('name') is-invalid @enderror"
                           id="name" name="name" value="{{ old('name', $user->name) }}" required>
                    @error('name')
                        <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="email">Correo electrónico</label>
                    <input type="email" class="form-control @error('email') is-invalid @enderror"
                           id="email" name="email" value="{{ old('email', $user->email) }}" required>
                    @error('email')
                        <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="password">Nueva Contraseña</label>
                            <input type="password" class="form-control @error('password') is-invalid @enderror"
                                   id="password" name="password" placeholder="••••••••">
                            @error('password')
                                <span class="error-message">{{ $message }}</span>
                            @enderror
                            <small style="color: var(--text-muted); font-size: 12px; margin-top: 6px; display: block;">Déjalo vacío para mantener la contraseña actual</small>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="password_confirmation">Confirmar Contraseña</label>
                            <input type="password" class="form-control @error('password_confirmation') is-invalid @enderror"
                                   id="password_confirmation" name="password_confirmation" placeholder="••••••••">
                            @error('password_confirmation')
                                <span class="error-message">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary" style="margin-top: 20px;">
                    <i data-lucide="save" width="16" style="margin-right: 8px; display: inline;"></i>Guardar Cambios
                </button>
            </form>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card-custom" style="margin-bottom: 20px;">
            <h5 style="margin-bottom: 20px; font-weight: 600;"><i data-lucide="lock" width="18" style="margin-right: 8px; display: inline; color: var(--accent);"></i>Roles y Permisos</h5>

            <p style="color: var(--text-muted); font-size: 13px; margin-bottom: 16px;">Gestiona los roles asignados a este usuario.</p>

            @foreach ($roles as $role)
                <div class="role-option" style="background-color: rgba(26, 22, 21, 0.6); border: 1px solid var(--border-color); padding: 12px; border-radius: 8px; margin-bottom: 12px; cursor: pointer;">
                    <div class="form-check" style="display: flex; align-items: center; gap: 8px; margin-bottom: 8px;">
                        <input class="form-check-input" type="checkbox" id="role_{{ $role->id }}"
                               name="roles[]" value="{{ $role->id }}"
                               @checked(in_array($role->id, old('roles', $userRoles)))
                               onchange="updateRoleStyle(this)">
                        <label class="form-check-label" style="font-weight: 600; color: var(--text-main); margin: 0; cursor: pointer;" for="role_{{ $role->id }}">
                            {{ ucfirst(str_replace('_', ' ', $role->name)) }}
                        </label>
                    </div>
                    <small style="color: var(--text-muted); display: block; margin-bottom: 8px; font-size: 12px;">{{ $role->description }}</small>
                    <div style="margin-top: 8px; padding-top: 8px; border-top: 1px solid rgba(62, 62, 58, 0.3);">
                        <small style="color: var(--text-muted); font-weight: 600; display: block; font-size: 11px; margin-bottom: 4px;">PERMISOS:</small>
                        <div>
                            @forelse($role->permissions as $permission)
                                <span class="badge" style="background-color: rgba(255, 255, 255, 0.08); color: var(--text-main); border: 1px solid rgba(62, 62, 58, 0.3); font-size: 11px; padding: 3px 8px; display: inline-block; margin-right: 4px; margin-bottom: 4px;">
                                    {{ ucfirst(str_replace('_', ' ', $permission)) }}
                                </span>
                            @empty
                                <span style="color: var(--text-muted); font-size: 12px;">Sin permisos específicos</span>
                            @endforelse
                        </div>
                    </div>
                </div>
            @endforeach

            @error('roles')
                <div class="alert alert-danger" style="margin-top: 12px; margin-bottom: 0;">
                    <small><i data-lucide="alert-circle" width="14" style="margin-right: 6px; display: inline;"></i>{{ $message }}</small>
                </div>
            @enderror
        </div>

        <div class="card-custom" style="background: rgba(255, 107, 0, 0.05); border: 1px solid rgba(255, 107, 0, 0.3); margin-bottom: 20px;">
            <h6 style="font-weight: 600; margin-bottom: 12px; color: var(--text-main);"><i data-lucide="info" width="16" style="margin-right: 8px; display: inline; color: var(--accent);"></i>Información del Usuario</h6>
            <ul style="list-style: none; padding: 0; margin: 0; font-size: 13px; color: var(--text-muted);">
                <li style="margin-bottom: 8px;"><strong>ID:</strong> {{ $user->id }}</li>
                <li style="margin-bottom: 8px;"><strong>Correo verificado:</strong> {{ $user->email_verified_at ? '✓ Sí' : '✗ No' }}</li>
                <li style="margin-bottom: 0;"><strong>Creado:</strong> {{ $user->created_at->format('d/m/Y H:i') }}</li>
            </ul>
        </div>

        @if ($user->id !== auth()->user()->id)
            <div class="card-custom" style="background: rgba(220, 53, 69, 0.05); border: 1px solid rgba(220, 53, 69, 0.3);">
                <h6 style="font-weight: 600; margin-bottom: 12px; color: #ffb2bc;"><i data-lucide="trash" width="16" style="margin-right: 8px; display: inline;"></i>Zona de Peligro</h6>
                <p style="font-size: 13px; color: var(--text-muted); margin-bottom: 12px;">Esta acción no se puede deshacer.</p>
                <form method="POST" action="{{ route('users.destroy', $user) }}" onsubmit="return confirm('¿Estás seguro de que deseas eliminar este usuario?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm" style="background-color: rgba(220, 53, 69, 0.15); color: #ffb2bc; border: 1px solid rgba(220, 53, 69, 0.3); padding: 8px 16px; border-radius: 8px; width: 100%; font-weight: 600;">
                        <i data-lucide="trash" width="14" style="margin-right: 6px; display: inline;"></i>Eliminar Usuario
                    </button>
                </form>
            </div>
        @endif
    </div>
</div>

<script>
function updateRoleStyle(checkbox) {
    const roleOption = checkbox.closest('.role-option');
    if (checkbox.checked) {
        roleOption.style.backgroundColor = 'rgba(255, 107, 0, 0.1)';
        roleOption.style.borderColor = 'rgba(255, 107, 0, 0.3)';
    } else {
        roleOption.style.backgroundColor = 'rgba(26, 22, 21, 0.6)';
        roleOption.style.borderColor = 'var(--border-color)';
    }
}

document.querySelectorAll('.role-option input[type="checkbox"]').forEach(checkbox => {
    if (checkbox.checked) {
        updateRoleStyle(checkbox);
    }
});
</script>
@endsection
