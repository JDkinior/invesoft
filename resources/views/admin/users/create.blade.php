@extends('layouts.app')

@section('content')
@php
    $companyEmailDomain = null;
    if (!empty($company?->email) && str_contains($company->email, '@')) {
        $companyEmailDomain = explode('@', $company->email, 2)[1];
    }
@endphp
<div class="top-navbar">
    <div class="d-flex align-items-center gap-3">
        <h1 style="font-size: 1.5rem; font-weight: 700; color: var(--text-main);">
            <i data-lucide="user-plus" width="24" style="margin-right: 12px; display: inline;"></i>Crear Nuevo Usuario
        </h1>
    </div>
    <a href="{{ route('users.index') }}" class="btn btn-outline-primary">
        <i data-lucide="arrow-left" width="16"></i> Volver
    </a>
</div>

<div style="margin-bottom: 16px; font-size: 13px; color: var(--text-muted);">Agrega un nuevo miembro al equipo de tu empresa</div>

@if ($errors->any())
    <div class="alert alert-danger">
        <h6 style="margin: 0 0 12px 0; font-weight: 600;"><i data-lucide="alert-circle" width="16" style="margin-right: 8px; display: inline;"></i>Error en el formulario</h6>
        @foreach ($errors->all() as $error)
            <div style="margin-bottom: 6px;">{{ $error }}</div>
        @endforeach
    </div>
@endif

<div class="row g-4">
    <form id="userCreateForm" method="POST" action="{{ route('users.store') }}" class="col-12 row g-4">
        @csrf

        <div class="col-lg-8">
            <div class="card-custom">
                <h5 style="margin-bottom: 20px; font-weight: 600;"><i data-lucide="user-circle" width="18" style="margin-right: 8px; display: inline; color: var(--accent);"></i>Información del Usuario</h5>

                <div class="form-check" style="margin-bottom: 18px; display: flex; align-items: center; gap: 10px;">
                    <input type="checkbox" class="form-check-input" id="generate_email" name="generate_email" value="1" @checked(old('generate_email', true))>
                    <label class="form-check-label" for="generate_email" style="color: var(--text-main); font-weight: 500; text-transform: none; letter-spacing: 0; margin: 0;">
                        Generar correo automáticamente desde el nombre
                    </label>
                </div>

                <div class="form-group">
                    <label for="name">Nombre Completo</label>
                    <input type="text" class="form-control @error('name') is-invalid @enderror"
                           id="name" name="name" value="{{ old('name') }}" 
                           placeholder="Ej: Juan García" required autofocus>
                    @error('name')
                        <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="email">Correo electrónico</label>
                    <input type="email" class="form-control @error('email') is-invalid @enderror"
                           id="email" name="email" value="{{ old('email') }}"
                           placeholder="usuario@empresa.com" required>
                    @error('email')
                        <span class="error-message">{{ $message }}</span>
                    @enderror
                    <small id="emailHint" style="color: var(--text-muted); font-size: 12px; margin-top: 6px; display: block;">Se generará usando el nombre y el dominio de la empresa.</small>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="password">Contraseña</label>
                            <input type="password" class="form-control @error('password') is-invalid @enderror"
                                   id="password" name="password" required placeholder="••••••••">
                            @error('password')
                                <span class="error-message">{{ $message }}</span>
                            @enderror
                            <small style="color: var(--text-muted); font-size: 12px; margin-top: 6px; display: block;">Mínimo 8 caracteres, incluye mayúsculas y números</small>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="password_confirmation">Confirmar Contraseña</label>
                            <input type="password" class="form-control @error('password_confirmation') is-invalid @enderror"
                                   id="password_confirmation" name="password_confirmation" required placeholder="••••••••">
                            @error('password_confirmation')
                                <span class="error-message">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary" style="margin-top: 20px;">
                    <i data-lucide="save" width="16" style="margin-right: 8px; display: inline;"></i>Crear Usuario
                </button>
        </div>
        </div>

        <div class="col-lg-4">
            <div class="card-custom" style="margin-bottom: 20px;">
                <h5 style="margin-bottom: 20px; font-weight: 600;"><i data-lucide="lock" width="18" style="margin-right: 8px; display: inline; color: var(--accent);"></i>Roles y Permisos</h5>

                <p style="color: var(--text-muted); font-size: 13px; margin-bottom: 16px;">Selecciona los roles que este usuario tendrá. Los permisos se asignan según el rol.</p>

                @foreach ($roles as $role)
                    <div class="role-option" style="background-color: rgba(26, 22, 21, 0.6); border: 1px solid var(--border-color); padding: 12px; border-radius: 8px; margin-bottom: 12px; cursor: pointer;">
                        <div class="form-check" style="display: flex; align-items: center; gap: 8px; margin-bottom: 8px;">
                            <input class="form-check-input" type="checkbox" id="role_{{ $role->id }}"
                                   name="roles[]" value="{{ $role->id }}"
                                   @checked(in_array($role->id, old('roles', [])))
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

            <div class="card-custom" style="background: rgba(255, 107, 0, 0.05); border: 1px solid rgba(255, 107, 0, 0.3);">
                <h6 style="font-weight: 600; margin-bottom: 12px; color: var(--text-main);"><i data-lucide="lightbulb" width="16" style="margin-right: 8px; display: inline; color: var(--accent);"></i>Sugerencia</h6>
                <p style="font-size: 13px; color: var(--text-muted); margin: 0;">Cada usuario puede tener múltiples roles. Por ejemplo, un supervisor puede ser también almacenista.</p>
            </div>
        </div>
    </form>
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

(function () {
    const nameInput = document.getElementById('name');
    const emailInput = document.getElementById('email');
    const generateEmailCheckbox = document.getElementById('generate_email');
    const emailHint = document.getElementById('emailHint');
    const companyDomain = @json($companyEmailDomain);

    const normalizeName = (value) => value
        .toLowerCase()
        .normalize('NFD')
        .replace(/[\u0300-\u036f]/g, '')
        .replace(/[^a-z0-9\s.-]/g, '')
        .trim()
        .replace(/\s+/g, '.');

    const buildEmail = () => {
        if (!companyDomain) {
            generateEmailCheckbox.checked = false;
            generateEmailCheckbox.disabled = true;
            emailInput.readOnly = false;
            emailHint.textContent = 'Tu empresa no tiene un correo definido, así que escribe el correo manualmente.';
            return;
        }

        if (!generateEmailCheckbox.checked) {
            emailInput.readOnly = false;
            emailHint.textContent = 'Puedes escribir el correo manualmente.';
            return;
        }

        const baseName = normalizeName(nameInput.value);

        if (!baseName || !companyDomain) {
            emailInput.value = '';
            emailInput.placeholder = 'usuario@empresa.com';
            emailInput.readOnly = true;
            emailHint.textContent = 'Se generará usando el nombre y el dominio de la empresa.';
            return;
        }

        emailInput.value = `${baseName}@${companyDomain}`;
        emailInput.readOnly = true;
        emailHint.textContent = `Correo generado automáticamente con dominio @${companyDomain}`;
    };

    if (nameInput && emailInput && generateEmailCheckbox) {
        buildEmail();

        nameInput.addEventListener('input', buildEmail);
        generateEmailCheckbox.addEventListener('change', buildEmail);
    }
})();
</script>
@endsection
