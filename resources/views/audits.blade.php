@extends('layouts.app')

@section('content')
<div class="top-navbar">
    <div class="d-flex align-items-center gap-3">
        <h2 class="m-0">Auditoría y registros</h2>
    </div>
    <div class="d-flex align-items-center gap-4">
        @php
            $exportQuery = request()->query();
        @endphp
        @if(config('groq.api_key'))
            <a href="{{ route('audits.export', array_merge($exportQuery, ['format' => 'pdf', 'ai' => 1])) }}" class="btn btn-primary">
                <i data-lucide="sparkles" width="16"></i> Generar reporte con IA
            </a>
        @endif
        <div class="position-relative" data-export-menu>
            <button type="button" class="btn btn-outline-primary" data-export-toggle>
                <i data-lucide="download" width="16"></i> Exportar
            </button>
            <div class="card-custom" data-export-options hidden style="position: absolute; right: 0; top: calc(100% + 8px); padding: 12px; min-width: 220px; z-index: 1000;">
                <div style="font-size: 0.85rem; color: var(--text-muted); margin-bottom: 8px;">¿En qué formato?</div>
                <div class="d-flex flex-column gap-2">
                    <a href="{{ route('audits.export', array_merge($exportQuery, ['format' => 'csv'])) }}" class="btn btn-outline-primary btn-sm">CSV</a>
                    <a href="{{ route('audits.export', array_merge($exportQuery, ['format' => 'excel'])) }}" class="btn btn-outline-primary btn-sm">Excel (.xls)</a>
                    <a href="{{ route('audits.export', array_merge($exportQuery, ['format' => 'pdf'])) }}" class="btn btn-outline-primary btn-sm">PDF</a>
                </div>
            </div>
        </div>
    </div>
</div>

<div data-async-section="audits-history">
<div class="card-custom mb-4">
    <h5 class="mb-3">Filtros</h5>
    <form method="GET" action="{{ route('audits.index') }}" class="row g-3" data-async-form>
        <input type="hidden" name="sort" value="{{ $sort }}">
        <input type="hidden" name="direction" value="{{ $direction }}">
        <div class="col-md-3">
            <label class="form-label">Desde</label>
            <input type="date" name="date_from" class="form-control" value="{{ request('date_from') }}">
        </div>
        <div class="col-md-3">
            <label class="form-label">Hasta</label>
            <input type="date" name="date_to" class="form-control" value="{{ request('date_to') }}">
        </div>
        <div class="col-md-3">
            <label class="form-label">Acción</label>
            <select name="action" class="form-select">
                <option value="">-- Todas --</option>
                @foreach($actions as $action)
                    <option value="{{ $action }}" {{ request('action') == $action ? 'selected' : '' }}>
                        {{ $action }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label">Usuario</label>
            <select name="user_id" class="form-select">
                <option value="">-- Todos --</option>
                @foreach($users as $user)
                    <option value="{{ $user->id }}" {{ request('user_id') == $user->id ? 'selected' : '' }}>
                        {{ $user->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-12">
            <button type="submit" class="btn btn-primary">Filtrar</button>
            <a href="{{ route('audits.index') }}" class="btn btn-outline-primary" data-async-link>Limpiar</a>
        </div>
    </form>
</div>

<div class="card-custom">
    <h5 class="mb-3">Historial de Movimientos</h5>
    @php
        $sortUrl = function (string $column) use ($sort, $direction) {
            $nextDirection = request()->filled('sort') && $sort === $column && $direction === 'asc' ? 'desc' : 'asc';

            return route('audits.index', array_merge(request()->query(), [
                'sort' => $column,
                'direction' => $nextDirection,
            ]));
        };
    @endphp
    <div style="overflow-x: auto;">
        <table class="table-custom">
            <thead>
                <tr>
                    <th>
                        <a href="{{ $sortUrl('created_at') }}" class="sortable-heading {{ $sort === 'created_at' ? 'active' : '' }}">
                            FECHA
                            @if($sort === 'created_at')
                                <i data-lucide="{{ $direction === 'asc' ? 'chevron-up' : 'chevron-down' }}" width="14"></i>
                            @endif
                        </a>
                    </th>
                    <th>
                        <a href="{{ $sortUrl('action') }}" class="sortable-heading {{ $sort === 'action' ? 'active' : '' }}">
                            ACCIÓN
                            @if($sort === 'action')
                                <i data-lucide="{{ $direction === 'asc' ? 'chevron-up' : 'chevron-down' }}" width="14"></i>
                            @endif
                        </a>
                    </th>
                    <th>
                        <a href="{{ $sortUrl('user') }}" class="sortable-heading {{ $sort === 'user' ? 'active' : '' }}">
                            USUARIO
                            @if($sort === 'user')
                                <i data-lucide="{{ $direction === 'asc' ? 'chevron-up' : 'chevron-down' }}" width="14"></i>
                            @endif
                        </a>
                    </th>
                    <th>DETALLES</th>
                </tr>
            </thead>
            <tbody>
                @forelse($logs as $log)
                <tr>
                    <td style="font-size: 0.9rem;">{{ $log->created_at->format('Y-m-d H:i:s') }}</td>
                    <td style="font-weight: 500;">{{ $log->action }}</td>
                    <td style="color: var(--text-muted);">{{ $log->user->name ?? 'Sistema' }}</td>
                    <td style="color: var(--text-muted); font-size: 0.85rem;">
                        <div style="font-weight: 600; color: var(--text-main);">{{ $log->details_summary }}</div>
                        @if($log->details_data && count($log->details_data) > 0)
                            <div style="margin-top: 4px; color: var(--text-muted);">
                                @if(isset($log->details_data['changes']) && is_array($log->details_data['changes']))
                                    Cambios: {{ implode(', ', array_diff(array_keys($log->details_data['changes']), ['updated_at'])) ?: 'sin cambios detectados' }}
                                @elseif(isset($log->details_data['product_id']))
                                    SKU: {{ $log->details_data['product_id'] }}
                                @endif
                            </div>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="text-center text-muted" style="padding: 20px;">
                        No hay registros de auditoría.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $logs->links() }}
    </div>
</div>
<style>
    .sortable-heading {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        color: inherit;
        text-decoration: none;
        white-space: nowrap;
        transition: color 0.2s ease;
    }
    .sortable-heading:hover,
    .sortable-heading.active {
        color: var(--accent);
    }
</style>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('click', (event) => {
        const toggle = event.target.closest('[data-export-toggle]');
        const menu = toggle?.closest('[data-export-menu]');
        const allMenus = document.querySelectorAll('[data-export-options]');

        if (toggle && menu) {
            event.preventDefault();
            const options = menu.querySelector('[data-export-options]');
            const willOpen = options.hasAttribute('hidden');
            allMenus.forEach((el) => el.setAttribute('hidden', ''));
            if (willOpen) {
                options.removeAttribute('hidden');
            }
            return;
        }

        if (!event.target.closest('[data-export-menu]')) {
            allMenus.forEach((el) => el.setAttribute('hidden', ''));
        }
    });
</script>
@endpush
