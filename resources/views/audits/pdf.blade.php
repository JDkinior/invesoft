<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Auditoría y registros</title>
    <style>
        body { font-family: DejaVu Sans, Arial, sans-serif; font-size: 11px; color: #1f2937; }
        h3 { margin-bottom: 12px; }
        p { margin: 0 0 8px 0; }
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #444; padding: 6px; text-align: left; vertical-align: top; }
        th { background: #f2f2f2; }

        .cover {
            border: 1px solid #e5e7eb;
            padding: 16px;
            margin-bottom: 16px;
            background: #f8fafc;
        }
        .cover-title { font-size: 18px; font-weight: 700; margin-bottom: 4px; }
        .cover-subtitle { font-size: 12px; color: #6b7280; margin-bottom: 8px; }
        .cover-meta { font-size: 10px; color: #6b7280; }
        .section { margin-bottom: 14px; }
        .section-title { font-size: 12px; font-weight: 700; margin-bottom: 6px; text-transform: uppercase; color: #111827; }
        .kpi-grid { width: 100%; margin-bottom: 12px; }
        .kpi-card {
            display: inline-block;
            width: 31%;
            border: 1px solid #e5e7eb;
            padding: 10px;
            margin-right: 6px;
            margin-bottom: 6px;
            vertical-align: top;
            background: #ffffff;
        }
        .kpi-label { font-size: 9px; text-transform: uppercase; color: #6b7280; letter-spacing: 0.4px; }
        .kpi-value { font-size: 14px; font-weight: 700; margin: 4px 0; color: #111827; }
        .kpi-detail { font-size: 9px; color: #6b7280; }
        .two-column { width: 100%; }
        .column { display: inline-block; width: 48%; vertical-align: top; }
        .column + .column { margin-left: 10px; }
        ul { margin: 0; padding-left: 16px; }
        li { margin-bottom: 4px; }
        .divider { border: none; border-top: 1px solid #e5e7eb; margin: 12px 0; }
    </style>
</head>
<body>
    @if(!empty($analysis))
        <div class="cover">
            <div class="cover-title">Reporte corporativo de auditoría</div>
            <div class="cover-subtitle">
                {{ ($analysisMeta['ai_status'] ?? '') === 'ai' ? 'Generado con IA' : 'Generado automáticamente' }}
            </div>
            @if(!empty($analysisMeta['ai_error']))
                <div class="cover-meta">Observación: {{ $analysisMeta['ai_error'] }}</div>
            @endif
            <div class="cover-meta">
                Empresa: {{ $companyName ?? 'Empresa' }} |
                Periodo: {{ $analysisMeta['period'] ?? 'Sin registros' }} |
                Registros: {{ $analysisMeta['total_logs'] ?? 0 }} |
                Generado: {{ $analysisMeta['generated_at'] ?? now()->format('Y-m-d H:i') }}
            </div>
        </div>

        <div class="section">
            <div class="section-title">Resumen ejecutivo</div>
            <p>{{ $analysis['executive_summary'] ?? '' }}</p>
        </div>

        @if(!empty($analysis['kpi_snapshot']))
            <div class="kpi-grid">
                @foreach($analysis['kpi_snapshot'] as $kpi)
                    <div class="kpi-card">
                        <div class="kpi-label">{{ $kpi['label'] ?? '' }}</div>
                        <div class="kpi-value">{{ $kpi['value'] ?? '' }}</div>
                        @if(!empty($kpi['detail']))
                            <div class="kpi-detail">{{ $kpi['detail'] }}</div>
                        @endif
                    </div>
                @endforeach
            </div>
        @endif

        <div class="two-column section">
            <div class="column">
                <div class="section-title">Hallazgos clave</div>
                <ul>
                    @foreach(($analysis['highlights'] ?? []) as $item)
                        <li>{{ $item }}</li>
                    @endforeach
                </ul>
            </div>
            <div class="column">
                <div class="section-title">Riesgos</div>
                <ul>
                    @foreach(($analysis['risks'] ?? []) as $item)
                        <li>{{ $item }}</li>
                    @endforeach
                </ul>
            </div>
        </div>

        <div class="section">
            <div class="section-title">Recomendaciones</div>
            <ul>
                @foreach(($analysis['recommendations'] ?? []) as $item)
                    <li>{{ $item }}</li>
                @endforeach
            </ul>
        </div>

        <hr class="divider">
    @endif

    <h3>Auditoría y registros</h3>
    <table>
        <thead>
            <tr>
                <th>Fecha</th>
                <th>Acción</th>
                <th>Usuario</th>
                <th>Detalles</th>
            </tr>
        </thead>
        <tbody>
            @foreach($logs as $log)
                <tr>
                    <td>{{ $log->created_at?->format('Y-m-d H:i:s') ?? $log->created_at }}</td>
                    <td>{{ $log->action }}</td>
                    <td>{{ $log->user->name ?? 'Sistema' }}</td>
                    <td>{{ $log->details_summary }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
