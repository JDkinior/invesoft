@extends('layouts.auth')

@section('title', 'Verificar correo - Invesoft')

@section('content')
<div class="auth-card">
    <div class="auth-header">
        <div style="font-size: 40px; margin-bottom: 16px;">
            <i data-lucide="mail-check" width="40" style="color: var(--accent);"></i>
        </div>
        <h1>Verifica tu correo</h1>
        <p>Se ha enviado un enlace de verificación a: <strong>{{ $email ?? 'tu correo' }}</strong></p>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="alert" style="background: rgba(255, 107, 0, 0.15); border-color: rgba(255, 107, 0, 0.3); color: #FFB2BC; margin-bottom: 24px;">
        <small><strong>Por favor revisa tu correo</strong> (incluyendo la carpeta de spam) y haz clic en el enlace para verificar tu correo.</small>
    </div>

    <form method="POST" action="{{ route('verification.resend') }}" style="margin-bottom: 16px;">
        @csrf
        <input type="hidden" name="email" value="{{ $email ?? old('email') }}">
        <button type="submit" class="btn-primary">Reenviar Enlace</button>
    </form>

    <div class="auth-footer" style="margin-top: 16px; border-top: 1px solid rgba(62, 62, 58, 0.3); padding-top: 16px;">
        <form method="POST" action="{{ route('logout') }}" style="display:inline;">
            @csrf
            <button type="submit" class="auth-footer a" style="background: none; border: none; color: var(--accent); cursor: pointer; text-decoration: none; font-weight: 600;">Cambiar correo</button>
        </form>
    </div>
</div>
@endsection
