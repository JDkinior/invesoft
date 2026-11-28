@extends('layouts.auth')

@section('title', 'Verificar correo - Invesoft')

@section('content')
<div class="auth-card">
    <div class="auth-header">
        <div style="font-size: 40px; margin-bottom: 16px;">
            <i data-lucide="check-circle" width="40" style="color: var(--accent);"></i>
        </div>
        <h1>¡Registro Completado!</h1>
        <p>Verifica tu correo para completar el proceso</p>
    </div>

    <div class="alert" style="background: rgba(255, 107, 0, 0.15); border-color: rgba(255, 107, 0, 0.3); color: #FFB2BC; margin-bottom: 24px;">
        <p style="margin: 0; margin-bottom: 8px;"><strong>📧 Modo Desarrollo</strong></p>
        <small style="display: block;">En producción, se enviará un correo de verificación. En desarrollo, usa el enlace de abajo:</small>
    </div>

    <div style="background: rgba(26, 22, 21, 0.6); border: 1px solid var(--border-color); padding: 16px; border-radius: var(--border-radius-sm); margin-bottom: 24px;">
        <small style="color: var(--text-muted); display: block; margin-bottom: 8px;">Correo de verificación:</small>
        <p style="margin: 0; color: var(--text-main); font-family: monospace; word-break: break-all; font-size: 14px;">
            <strong>{{ $email }}</strong>
        </p>
    </div>

    <a href="{{ $verificationUrl }}" class="btn-primary" style="display: block; text-align: center; text-decoration: none;">
        <i data-lucide="check" width="16" style="margin-right: 8px;"></i>Verificar correo ahora
    </a>

    <div class="alert" style="background: rgba(255, 193, 7, 0.15); border-color: rgba(255, 193, 7, 0.3); color: #FFC900; margin-top: 20px;">
        <strong>⚠️ Nota:</strong> Si estás en producción, revisa tu correo (incluyendo la carpeta de spam) para encontrar el enlace de verificación.
    </div>

    <div class="auth-footer" style="margin-top: 20px;">
        <p style="margin: 0 0 12px 0; font-size: 13px;">¿Ya tienes el enlace?</p>
        <a href="{{ route('login') }}" style="display: inline-block; color: var(--accent); text-decoration: none; font-weight: 600; font-size: 14px;">Ir a iniciar sesión</a>
    </div>
</div>
@endsection
