<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Services\GroqService;
use App\Services\InventoryInsightsService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Client\RequestException;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AuditController extends Controller
{
    protected GroqService $groqService;
    protected InventoryInsightsService $inventoryInsightsService;

    public function __construct(GroqService $groqService, InventoryInsightsService $inventoryInsightsService)
    {
        $this->groqService = $groqService;
        $this->inventoryInsightsService = $inventoryInsightsService;
    }

    public function index(Request $request)
    {
        $companyId = auth()->user()->company_id;
        $validated = $request->validate([
            'date_from' => ['nullable', 'date'],
            'date_to' => ['nullable', 'date'],
            'action' => ['nullable', 'string', 'max:255'],
            'user_id' => [
                'nullable',
                Rule::exists('users', 'id')->where(fn ($query) => $query->where('company_id', $companyId)),
            ],
            'sort' => ['nullable', Rule::in(['created_at', 'action', 'user'])],
            'direction' => ['nullable', Rule::in(['asc', 'desc'])],
        ]);

        $sort = $validated['sort'] ?? 'created_at';
        $direction = $validated['direction'] ?? 'desc';
        $sortColumns = [
            'created_at' => 'audit_logs.created_at',
            'action' => 'audit_logs.action',
            'user' => 'users.name',
        ];

        $query = $this->buildAuditQuery($request)
            ->select('audit_logs.*')
            ->leftJoin('users', 'audit_logs.user_id', '=', 'users.id')
            ->where('audit_logs.company_id', $companyId)
            ->orderBy($sortColumns[$sort], $direction)
            ->orderBy('audit_logs.id', 'desc');

        $logs = $query->paginate(50)->appends($request->query());
        $actions = AuditLog::where('company_id', $companyId)->distinct()->pluck('action');
        $users = \App\Models\User::where('company_id', $companyId)->get();

        return view('audits', compact('logs', 'actions', 'users', 'sort', 'direction'));
    }

    public function aiLimit()
    {
        return view('audits.ai-limit');
    }

    public function export(Request $request)
    {
        $format = strtolower($request->get('format', 'csv'));
        $company = auth()->user()->company;
        $companyId = $company?->id ?? auth()->user()->company_id;
        if (!$companyId) {
            abort(400, 'Empresa no configurada para la auditoría.');
        }
        $logs = $this->buildAuditQuery($request)
            ->where('audit_logs.company_id', $companyId)
            ->orderBy('audit_logs.created_at', 'desc')
            ->get();
        $timestamp = now()->format('Y-m-d_His');

        if ($format === 'pdf') {
            $useAi = $request->boolean('ai');
            $analysis = null;
            $analysisMeta = null;
            $analysisContext = null;

            if ($useAi) {
                if (!config('groq.api_key')) {
                    abort(400, 'Configura GROQ_API_KEY en tu .env para generar reportes con IA.');
                }

                $auditSummary = $this->buildAuditSummary($logs);
                $analysisContext = $this->buildInventorySummary($companyId);
                try {
                    $analysisResult = $this->buildAiAnalysis($auditSummary, $analysisContext);
                } catch (RequestException $exception) {
                    if ($this->isAiLimitException($exception)) {
                        return redirect()->route('audits.ai-limit');
                    }

                    throw $exception;
                }

                $analysis = $analysisResult['analysis'];
                $analysisMeta = [
                    'generated_at' => now()->format('Y-m-d H:i'),
                    'period' => $auditSummary['date_range']['from'] && $auditSummary['date_range']['to']
                        ? $auditSummary['date_range']['from'] . ' a ' . $auditSummary['date_range']['to']
                        : 'Sin registros',
                    'total_logs' => $auditSummary['total_logs'],
                    'ai_status' => $analysisResult['status'] ?? 'fallback',
                    'ai_error' => $analysisResult['error'] ?? null,
                ];
            }

            $pdf = Pdf::loadView('audits.pdf', [
                'logs' => $logs,
                'analysis' => $analysis,
                'analysisMeta' => $analysisMeta,
                'analysisContext' => $analysisContext,
                'companyName' => $company?->name ?? 'Empresa',
            ]);

            $filename = $useAi ? "reporte_auditoria_ia_{$timestamp}.pdf" : "registros_auditoria_{$timestamp}.pdf";

            return $pdf->download($filename);
        }

        if ($format === 'excel' || $format === 'xls') {
            $html = view('audits.excel', compact('logs'))->render();
            $filename = "registros_auditoria_{$timestamp}.xls";

            return response($html)
                ->header('Content-Type', 'application/vnd.ms-excel; charset=UTF-8')
                ->header('Content-Disposition', "attachment; filename=\"{$filename}\"");
        }

        if ($format !== 'csv') {
            abort(400, 'Formato de exportación no soportado.');
        }

        $csv = $this->buildCsv($logs);

        return response($csv)
            ->header('Content-Type', 'text/csv; charset=UTF-8')
            ->header('Content-Disposition', 'attachment; filename="registros_auditoria_' . $timestamp . '.csv"');
    }

    private function buildAuditQuery(Request $request)
    {
        $query = AuditLog::with('user');

        // Filtro por fecha
        if ($request->filled('date_from')) {
            $query->whereDate('audit_logs.created_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('audit_logs.created_at', '<=', $request->date_to);
        }

        // Filtro por acción
        if ($request->filled('action')) {
            $query->where('audit_logs.action', 'like', '%' . $request->action . '%');
        }

        // Filtro por usuario
        if ($request->filled('user_id')) {
            $query->where('audit_logs.user_id', $request->user_id);
        }

        return $query;
    }

    private function buildCsv($logs)
    {
        $handle = fopen('php://temp', 'r+');
        fputcsv($handle, ['Fecha', 'Acción', 'Usuario', 'Detalles']);

        foreach ($logs as $log) {
            $details = json_decode($log->details, true);
            $detailsStr = $details ? json_encode($details) : $log->details;
            $userName = $log->user->name ?? 'Sistema';
            $createdAt = $log->created_at?->format('Y-m-d H:i:s') ?? $log->created_at;

            fputcsv($handle, [$createdAt, $log->action, $userName, $detailsStr]);
        }

        rewind($handle);
        $csv = stream_get_contents($handle);
        fclose($handle);

        return $csv;
    }

    private function buildAuditSummary($logs): array
    {
        $totalLogs = $logs->count();
        $latest = $logs->first();
        $earliest = $logs->last();
        $dateRange = [
            'from' => $earliest?->created_at?->format('Y-m-d H:i:s'),
            'to' => $latest?->created_at?->format('Y-m-d H:i:s'),
        ];

        $actionCounts = $logs
            ->groupBy('action')
            ->map(fn ($group) => $group->count())
            ->sortDesc();

        $topActions = $actionCounts
            ->take(5)
            ->map(fn ($count, $action) => ['action' => $action, 'count' => $count])
            ->values()
            ->all();

        $userCounts = $logs
            ->groupBy(function ($log) {
                return $log->user->name ?? 'Sistema';
            })
            ->map(fn ($group) => $group->count())
            ->sortDesc();

        $topUsers = $userCounts
            ->take(5)
            ->map(fn ($count, $user) => ['user' => $user, 'count' => $count])
            ->values()
            ->all();

        $actionTotals = [
            'creaciones_producto' => $logs->filter(fn ($log) => str_contains(mb_strtolower((string) $log->action), 'creación de producto'))->count(),
            'actualizaciones_producto' => $logs->filter(fn ($log) => str_contains(mb_strtolower((string) $log->action), 'actualización de producto'))->count(),
            'eliminaciones_producto' => $logs->filter(fn ($log) => str_contains(mb_strtolower((string) $log->action), 'eliminación de producto'))->count(),
            'entradas_mercancia' => $logs->filter(fn ($log) => str_contains(mb_strtolower((string) $log->action), 'entrada'))->count(),
            'salidas_mercancia' => $logs->filter(fn ($log) => str_contains(mb_strtolower((string) $log->action), 'salida'))->count(),
            'ajustes_mercancia' => $logs->filter(fn ($log) => str_contains(mb_strtolower((string) $log->action), 'ajuste'))->count(),
        ];

        $recentEvents = $logs
            ->take(8)
            ->map(fn ($log) => [
                'date' => $log->created_at?->format('Y-m-d H:i:s'),
                'action' => $log->action,
                'user' => $log->user->name ?? 'Sistema',
                'summary' => $log->details_summary,
            ])
            ->values()
            ->all();

        return [
            'total_logs' => $totalLogs,
            'date_range' => $dateRange,
            'top_actions' => $topActions,
            'top_users' => $topUsers,
            'action_totals' => $actionTotals,
            'recent_events' => $recentEvents,
        ];
    }

    private function buildInventorySummary(int $companyId): array
    {
        $context = $this->inventoryInsightsService->buildContext($companyId);

        return [
            'generated_at' => $context['generated_at'] ?? now()->toDateTimeString(),
            'inventario' => [
                'total_products' => (int) data_get($context, 'inventario.total_products', 0),
                'total_stock' => (int) data_get($context, 'inventario.total_stock', 0),
                'inventory_value' => (float) data_get($context, 'inventario.inventory_value', 0),
                'critical_products_count' => count((array) data_get($context, 'inventario.critical_products', [])),
            ],
            'ventas' => [
                'sales_last_30_days_units' => (int) data_get($context, 'ventas.sales_last_30_days_units', 0),
            ],
            'ordenes_compra' => [
                'pending_orders_count' => count((array) data_get($context, 'ordenes_compra.pending_orders', [])),
            ],
            'alertas_predictivas_count' => count((array) data_get($context, 'alertas_predictivas', [])),
        ];
    }

    private function buildAiAnalysis(array $auditSummary, array $inventorySummary): array
    {
        $fallback = [
            'status' => 'fallback',
            'error' => null,
            'analysis' => $this->buildFallbackAnalysis($auditSummary, $inventorySummary),
        ];
        $messages = [
            [
                'role' => 'system',
                'content' => 'Eres un analista corporativo de inventario y auditoría. Responde en español con tono profesional. Devuelve SOLO JSON válido (sin Markdown) con las claves: "executive_summary" (string), "highlights" (array de strings), "risks" (array de strings), "recommendations" (array de strings) y "kpi_snapshot" (array de objetos con "label","value","detail"). No inventes datos; si faltan, indícalo explícitamente.',
            ],
            [
                'role' => 'user',
                'content' => 'Resumen auditoría (JSON): ' . json_encode($auditSummary, JSON_UNESCAPED_UNICODE),
            ],
            [
                'role' => 'user',
                'content' => 'Contexto inventario (JSON): ' . json_encode($inventorySummary, JSON_UNESCAPED_UNICODE),
            ],
            [
                'role' => 'user',
                'content' => 'Genera un análisis ejecutivo para un PDF corporativo. Usa bullets breves en los arrays.',
            ],
        ];

        try {
            $rawAnswer = $this->groqService->chat($messages);
        } catch (RequestException $exception) {
            if ($this->isAiLimitException($exception)) {
                throw $exception;
            }

            $fallback['error'] = 'IA no disponible: error al consultar la API. Se generó análisis automático.';
            return $fallback;
        }

        if ($rawAnswer === '') {
            $fallback['error'] = 'IA no disponible: respuesta vacía. Se generó análisis automático.';
            return $fallback;
        }

        $cleanAnswer = trim(str_replace(['```json', '```'], '', $rawAnswer));
        $payload = json_decode($cleanAnswer, true);
        if (!is_array($payload)) {
            $start = strpos($cleanAnswer, '{');
            $end = strrpos($cleanAnswer, '}');
            if ($start !== false && $end !== false && $end > $start) {
                $payload = json_decode(substr($cleanAnswer, $start, $end - $start + 1), true);
            }
        }

        if (!is_array($payload)) {
            $fallback['error'] = 'IA no disponible: respuesta inválida. Se generó análisis automático.';
            return $fallback;
        }

        $executive = trim((string) ($payload['executive_summary'] ?? $payload['executiveSummary'] ?? $payload['resumen_ejecutivo'] ?? ''));
        $highlights = $this->normalizeAiList($payload['highlights'] ?? $payload['hallazgos'] ?? []);
        $risks = $this->normalizeAiList($payload['risks'] ?? $payload['riesgos'] ?? []);
        $recommendations = $this->normalizeAiList($payload['recommendations'] ?? $payload['recomendaciones'] ?? []);
        $kpis = $this->normalizeAiKpis($payload['kpi_snapshot'] ?? $payload['kpis'] ?? $payload['kpiSnapshot'] ?? []);

        if ($executive === '' || $kpis === []) {
            $fallback['error'] = 'IA no disponible: respuesta incompleta. Se generó análisis automático.';
            return $fallback;
        }

        return [
            'status' => 'ai',
            'error' => null,
            'analysis' => [
                'executive_summary' => $executive,
                'highlights' => $highlights,
                'risks' => $risks,
                'recommendations' => $recommendations,
                'kpi_snapshot' => $kpis,
            ],
        ];
    }

    private function normalizeAiList($items): array
    {
        if (!is_array($items)) {
            return [];
        }

        return array_values(array_filter(array_map(function ($item) {
            return trim((string) $item);
        }, $items), fn ($item) => $item !== ''));
    }

    private function normalizeAiKpis($items): array
    {
        if (!is_array($items)) {
            return [];
        }

        $normalized = [];
        foreach ($items as $item) {
            if (!is_array($item)) {
                continue;
            }
            $label = trim((string) ($item['label'] ?? ''));
            $value = trim((string) ($item['value'] ?? ''));
            $detail = trim((string) ($item['detail'] ?? ''));
            if ($label === '' || $value === '') {
                continue;
            }
            $normalized[] = [
                'label' => $label,
                'value' => $value,
                'detail' => $detail,
            ];
        }

        return $normalized;
    }

    private function buildFallbackAnalysis(array $auditSummary, array $inventorySummary): array
    {
        $totalLogs = (int) ($auditSummary['total_logs'] ?? 0);
        $dateFrom = $auditSummary['date_range']['from'] ?? null;
        $dateTo = $auditSummary['date_range']['to'] ?? null;
        $topAction = $auditSummary['top_actions'][0] ?? null;
        $topUser = $auditSummary['top_users'][0] ?? null;

        $totalProducts = (int) data_get($inventorySummary, 'inventario.total_products', 0);
        $totalStock = (int) data_get($inventorySummary, 'inventario.total_stock', 0);
        $inventoryValue = (float) data_get($inventorySummary, 'inventario.inventory_value', 0);
        $criticalCount = (int) data_get($inventorySummary, 'inventario.critical_products_count', 0);
        $sales30d = (int) data_get($inventorySummary, 'ventas.sales_last_30_days_units', 0);
        $pendingOrders = (int) data_get($inventorySummary, 'ordenes_compra.pending_orders_count', 0);
        $predictiveAlerts = (int) data_get($inventorySummary, 'alertas_predictivas_count', 0);

        $period = $dateFrom && $dateTo ? "{$dateFrom} a {$dateTo}" : 'sin registros recientes';
        $execParts = [];
        $execParts[] = "Durante el periodo {$period} se registraron {$totalLogs} eventos de auditoría.";
        if ($topAction) {
            $execParts[] = "La acción más frecuente fue {$topAction['action']} ({$topAction['count']} registros).";
        }
        $execParts[] = "El inventario reporta {$totalProducts} productos con {$totalStock} unidades y un valor estimado de $" . number_format($inventoryValue, 2) . '.';
        if ($criticalCount > 0) {
            $execParts[] = "Se identifican {$criticalCount} productos críticos.";
        }
        if ($pendingOrders > 0) {
            $execParts[] = "Hay {$pendingOrders} órdenes de compra pendientes.";
        }

        $highlights = array_values(array_filter([
            $topAction ? "Acción con mayor recurrencia: {$topAction['action']} ({$topAction['count']} registros)." : null,
            $topUser ? "Usuario con mayor actividad: {$topUser['user']} ({$topUser['count']} registros)." : null,
            "Ventas últimos 30 días: {$sales30d} unidades.",
            "Productos críticos detectados: {$criticalCount}.",
            "Órdenes de compra pendientes: {$pendingOrders}.",
        ]));

        $risks = array_values(array_filter([
            $criticalCount > 0 ? "Riesgo operativo por inventario crítico en {$criticalCount} productos." : null,
            $pendingOrders > 0 ? "Órdenes pendientes podrían afectar el abastecimiento y la continuidad." : null,
            $predictiveAlerts > 0 ? "Alertas predictivas activas requieren seguimiento para evitar rupturas." : null,
            $totalLogs === 0 ? "Sin registros recientes; se recomienda validar el monitoreo de auditoría." : null,
        ]));

        if ($risks === []) {
            $risks = ['Sin riesgos críticos detectados con la información disponible.'];
        }

        $recommendations = [
            $criticalCount > 0 ? 'Priorizar reposición para productos críticos y validar mínimos.' : 'Mantener el seguimiento de niveles de stock y mínimos.',
            $pendingOrders > 0 ? 'Revisar órdenes pendientes y confirmar fechas de entrega.' : 'Mantener el control de órdenes y tiempos de reposición.',
            'Consolidar hallazgos de auditoría y definir acciones preventivas trimestrales.',
        ];

        $kpis = [
            [
                'label' => 'Registros de auditoría',
                'value' => (string) $totalLogs,
                'detail' => $period,
            ],
            [
                'label' => 'Productos totales',
                'value' => (string) $totalProducts,
                'detail' => "Stock total {$totalStock} unidades",
            ],
            [
                'label' => 'Valor inventario',
                'value' => '$' . number_format($inventoryValue, 2),
                'detail' => 'Estimación por costo de compra',
            ],
            [
                'label' => 'Ventas 30 días',
                'value' => (string) $sales30d,
                'detail' => 'Unidades despachadas',
            ],
            [
                'label' => 'Órdenes pendientes',
                'value' => (string) $pendingOrders,
                'detail' => 'Compras en curso',
            ],
            [
                'label' => 'Alertas predictivas',
                'value' => (string) $predictiveAlerts,
                'detail' => 'Señales de riesgo activas',
            ],
        ];

        return [
            'executive_summary' => implode(' ', $execParts),
            'highlights' => $highlights,
            'risks' => $risks,
            'recommendations' => $recommendations,
            'kpi_snapshot' => $kpis,
        ];
    }

    private function isAiLimitException(RequestException $exception): bool
    {
        $response = $exception->response;
        $status = $response?->status();
        $body = mb_strtolower((string) $response?->body());

        return $status === 429
            || str_contains($body, 'rate limit')
            || str_contains($body, 'token')
            || str_contains($body, 'quota')
            || str_contains($body, 'limit');
    }
}
