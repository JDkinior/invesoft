@extends('layouts.auth')

@section('title', 'Registrar empresa - Invesoft')

@section('content')
<div class="auth-header">
    <div class="auth-header-logo">
        <i data-lucide="building" width="24"></i>
        <span>Invesoft</span>
    </div>
    <h1>Registrar Empresa</h1>
    <p>Crea una nueva cuenta para tu empresa</p>
</div>

<div class="auth-subtitle">
    Completa primero los datos de la empresa y luego los del administrador. Si el formulario crece en el futuro, se puede dividir en pasos más pequeños.
</div>

@if ($errors->any())
    <div class="alert alert-danger">
        @foreach ($errors->all() as $error)
            <div>{{ $error }}</div>
        @endforeach
    </div>
@endif

<form method="POST" action="{{ route('register') }}">
    @csrf

    <section class="section-card">
        <div class="section-header">
            <h6 class="section-title">Información de la empresa</h6>
            <span class="section-step">Paso 1</span>
        </div>

            <div class="form-grid">
                <div class="form-group full-width">
                    <label for="company_name">Nombre de la empresa</label>
                    <input type="text" class="form-control @error('company_name') is-invalid @enderror"
                           id="company_name" name="company_name" value="{{ old('company_name') }}" required
                           placeholder="Tu Empresa S.A.">
                    @error('company_name')
                        <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group full-width">
                    <label for="company_type">Tipo de empresa</label>
                    <select class="form-select @error('company_type') is-invalid @enderror" id="company_type" name="company_type" required>
                        <option value="">-- Selecciona un tipo --</option>
                        @foreach($companyTypes as $companyTypeKey => $companyTypeLabel)
                            <option value="{{ $companyTypeKey }}" {{ old('company_type') === $companyTypeKey ? 'selected' : '' }}>
                                {{ $companyTypeLabel }}
                            </option>
                        @endforeach
                    </select>
                    @error('company_type')
                        <span class="error-message">{{ $message }}</span>
                    @enderror
                    <small style="color: var(--text-muted); font-size: 12px; margin-top: 6px; display: block;">Este dato define las categorías iniciales del inventario.</small>
                </div>

                <div class="form-group">
                    <label for="company_email">Correo electrónico de la empresa</label>
                    <input type="email" class="form-control @error('company_email') is-invalid @enderror"
                           id="company_email" name="company_email" value="{{ old('company_email') }}" required
                           placeholder="contacto@empresa.com">
                    @error('company_email')
                        <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="company_phone">Teléfono (opcional)</label>
                    <input type="text" class="form-control @error('company_phone') is-invalid @enderror"
                           id="company_phone" name="company_phone" value="{{ old('company_phone') }}"
                           placeholder="+57 310 123 4567">
                    @error('company_phone')
                        <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>
            </div>
    </section>

    <section class="section-card">
        <div class="section-header">
            <h6 class="section-title">Información del administrador</h6>
            <span class="section-step">Paso 2</span>
        </div>

            <div class="form-grid">
                <div class="form-group">
                    <label for="admin_name">Nombre completo</label>
                    <input type="text" class="form-control @error('admin_name') is-invalid @enderror"
                           id="admin_name" name="admin_name" value="{{ old('admin_name') }}" required
                           placeholder="Juan García">
                    @error('admin_name')
                        <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="admin_email">Correo electrónico del administrador</label>
                    <input type="email" class="form-control @error('admin_email') is-invalid @enderror"
                           id="admin_email" name="admin_email" value="{{ old('admin_email') }}" required
                           placeholder="admin@empresa.com">
                    @error('admin_email')
                        <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="password">Contraseña</label>
                    <input type="password" class="form-control @error('password') is-invalid @enderror"
                           id="password" name="password" required placeholder="••••••••">
                    @error('password')
                        <span class="error-message">{{ $message }}</span>
                    @enderror
                    <small style="color: var(--text-muted); font-size: 12px; margin-top: 6px; display: block;">Mínimo 8 caracteres, mayúsculas y números</small>
                </div>

                <div class="form-group">
                    <label for="password_confirmation">Confirmar contraseña</label>
                    <input type="password" class="form-control @error('password_confirmation') is-invalid @enderror"
                           id="password_confirmation" name="password_confirmation" required placeholder="••••••••">
                    @error('password_confirmation')
                        <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>
            </div>
    </section>

    <button type="submit" class="btn-primary">Registrar Empresa</button>
</form>

<div class="auth-footer">
    <p>¿Ya tienes una cuenta? <a href="{{ route('login') }}">Iniciar sesión</a></p>
</div>
@endsection
