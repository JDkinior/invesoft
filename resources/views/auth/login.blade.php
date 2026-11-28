@extends('layouts.auth')

@section('title', 'Iniciar sesión - Invesoft')

@section('content')
<div class="auth-header">
    <div class="auth-header-logo">
        <i data-lucide="package" width="24"></i>
        <span>Invesoft</span>
    </div>
    <h1>Iniciar Sesión</h1>
    <p>Accede a tu cuenta para gestionar el inventario</p>
</div>

@if ($errors->any())
    <div class="alert alert-danger">
        @foreach ($errors->all() as $error)
            <div>{{ $error }}</div>
        @endforeach
    </div>
@endif

<form method="POST" action="{{ route('login') }}">
    @csrf

    <div class="form-group">
        <label for="email">Correo electrónico</label>
        <input type="email" class="form-control @error('email') is-invalid @enderror"
               id="email" name="email" value="{{ old('email') }}" required autofocus 
               placeholder="tu@correo.com">
        @error('email')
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
    </div>

    <div class="form-check">
        <input type="checkbox" class="form-check-input" id="remember" name="remember">
        <label class="form-check-label" for="remember">
            Recuérdame por 30 días
        </label>
    </div>

    <button type="submit" class="btn-primary">Iniciar Sesión</button>
</form>

<div class="auth-footer">
    <p>¿Eres una nueva empresa? <a href="{{ route('register') }}">Registrarse aquí</a></p>
</div>
@endsection
