<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Auditoría y registros</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; }
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #333; padding: 6px; text-align: left; }
        th { background: #f2f2f2; }
    </style>
</head>
<body>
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
