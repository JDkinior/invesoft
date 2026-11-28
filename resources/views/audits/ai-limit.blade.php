@extends('layouts.app')

@section('content')
<div class="top-navbar">
    <div class="d-flex align-items-center gap-3">
        <h2 class="m-0">Plan de IA empresarial</h2>
    </div>
    <div class="d-flex align-items-center gap-4">
        <a href="{{ auth()->user()->hasRole('admin_empresa') ? route('audits.index') : route('quick-audit.preview') }}" class="btn btn-outline-primary">
            <i data-lucide="arrow-left" width="16"></i> Volver
        </a>
    </div>
</div>

<div class="card-custom mb-4" style="padding: 30px;">
    <div class="row g-4 align-items-center">
        <div class="col-lg-7">
            <div style="display: inline-flex; align-items: center; gap: 8px; padding: 8px 12px; border: 1px solid var(--accent-20); border-radius: 999px; color: var(--accent); background: var(--accent-10); font-size: 0.85rem; font-weight: 600; margin-bottom: 18px;">
                <i data-lucide="sparkles" width="16"></i>
                IA para decisiones de inventario
            </div>
            <h3 style="font-size: clamp(1.8rem, 4vw, 3rem); font-weight: 700; margin-bottom: 14px;">¿Disfrutas usar IA en tu empresa?</h3>
            <p style="color: var(--text-muted); font-size: 1.05rem; line-height: 1.7; margin: 0;">
                Has llegado a tu límite gratuito de tokens. Continúa con nuestro plan empresarial para seguir generando reportes, análisis y recomendaciones con IA sin interrumpir tu operación.
            </p>
        </div>
        <div class="col-lg-5">
            <div style="border: 1px solid var(--border-color); border-radius: var(--border-radius-md); padding: 20px; background: rgba(255, 255, 255, 0.03);">
                <div style="color: var(--text-muted); font-size: 0.85rem; margin-bottom: 6px;">Uso gratuito</div>
                <div style="font-size: 2.2rem; font-weight: 700; color: var(--accent);">Límite alcanzado</div>
                <div style="color: var(--text-muted); margin-top: 8px;">Actualiza tu plan para habilitar nuevas consultas IA.</div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-md-4">
        <div class="card-custom h-100">
            <div style="display: flex; align-items: center; justify-content: space-between; gap: 12px; margin-bottom: 16px;">
                <h5 class="m-0">Profesional</h5>
                <i data-lucide="briefcase-business" width="24" style="color: var(--accent);"></i>
            </div>
            <div style="font-size: 2rem; font-weight: 700;">$29<span style="font-size: 0.95rem; color: var(--text-muted); font-weight: 500;">/mes</span></div>
            <p style="color: var(--text-muted); margin: 12px 0 18px;">Para equipos que necesitan reportes IA recurrentes.</p>
            <ul style="color: var(--text-muted); padding-left: 18px; line-height: 1.9; margin-bottom: 20px;">
                <li>Reportes IA ampliados</li>
                <li>Historial de auditoría analizado</li>
                <li>Soporte por correo</li>
            </ul>
            <button type="button" class="btn btn-outline-primary w-100">Seleccionar plan</button>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card-custom h-100" style="border-color: var(--accent);">
            <div style="display: flex; align-items: center; justify-content: space-between; gap: 12px; margin-bottom: 16px;">
                <h5 class="m-0">Empresarial</h5>
                <i data-lucide="building-2" width="24" style="color: var(--accent);"></i>
            </div>
            <div style="font-size: 2rem; font-weight: 700;">$79<span style="font-size: 0.95rem; color: var(--text-muted); font-weight: 500;">/mes</span></div>
            <p style="color: var(--text-muted); margin: 12px 0 18px;">Para operaciones con más usuarios, auditoría y análisis continuo.</p>
            <ul style="color: var(--text-muted); padding-left: 18px; line-height: 1.9; margin-bottom: 20px;">
                <li>Tokens IA de alto volumen</li>
                <li>Reportes ejecutivos en PDF</li>
                <li>Prioridad en soporte</li>
            </ul>
            <button type="button" class="btn btn-primary w-100">Continuar con este plan</button>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card-custom h-100">
            <div style="display: flex; align-items: center; justify-content: space-between; gap: 12px; margin-bottom: 16px;">
                <h5 class="m-0">Corporativo</h5>
                <i data-lucide="landmark" width="24" style="color: var(--accent);"></i>
            </div>
            <div style="font-size: 2rem; font-weight: 700;">A medida</div>
            <p style="color: var(--text-muted); margin: 12px 0 18px;">Para compañías con necesidades avanzadas de gobierno y volumen.</p>
            <ul style="color: var(--text-muted); padding-left: 18px; line-height: 1.9; margin-bottom: 20px;">
                <li>Límites personalizados</li>
                <li>Acompañamiento dedicado</li>
                <li>Condiciones empresariales</li>
            </ul>
            <button type="button" class="btn btn-outline-primary w-100">Solicitar contacto</button>
        </div>
    </div>
</div>

<div class="card-custom">
    <h5 class="mb-3">Método de pago</h5>
    <div class="row g-3">
        <div class="col-md-6">
            <label class="form-label">Nombre del titular</label>
            <input type="text" class="form-control" placeholder="Nombre empresarial">
        </div>
        <div class="col-md-6">
            <label class="form-label">Correo de facturación</label>
            <input type="email" class="form-control" placeholder="facturacion@empresa.com">
        </div>
        <div class="col-md-6">
            <label class="form-label">Número de tarjeta</label>
            <input type="text" class="form-control" placeholder="0000 0000 0000 0000">
        </div>
        <div class="col-md-3">
            <label class="form-label">Vencimiento</label>
            <input type="text" class="form-control" placeholder="MM/AA">
        </div>
        <div class="col-md-3">
            <label class="form-label">CVC</label>
            <input type="text" class="form-control" placeholder="000">
        </div>
    </div>
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mt-4">
        <div style="color: var(--text-muted);">Muchas gracias por confiar en Invesoft para potenciar tu operación con IA.</div>
        <button type="button" class="btn btn-primary">
            <i data-lucide="credit-card" width="16"></i> Continuar pago
        </button>
    </div>
</div>
@endsection
