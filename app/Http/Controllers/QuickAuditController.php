<?php

namespace App\Http\Controllers;

use App\Services\GroqService;
use App\Services\InventoryInsightsService;
use App\Services\QuickAuditService;
use Illuminate\Http\Client\RequestException;
use Illuminate\Http\Request;

class QuickAuditController extends Controller
{
    protected $quickAuditService;
    protected $groqService;
    protected $inventoryInsightsService;

    public function __construct(
        QuickAuditService $quickAuditService,
        GroqService $groqService,
        InventoryInsightsService $inventoryInsightsService
    )
    {
        $this->quickAuditService = $quickAuditService;
        $this->groqService = $groqService;
        $this->inventoryInsightsService = $inventoryInsightsService;
    }

    public function preview()
    {
        $companyId = auth()->user()->company_id;
        $plan = $this->quickAuditService->buildPlan($companyId);

        return view('quick-audit', [
            'actions' => $plan['actions'],
            'skipped' => $plan['skipped'],
            'totals' => $plan['totals'],
            'estimatedDueDate' => now()->addDays(7)->format('Y-m-d'),
        ]);
    }

    public function execute(Request $request)
    {
        $companyId = auth()->user()->company_id;
        $result = $this->quickAuditService->execute($companyId, auth()->id());

        if ($result['created'] === 0) {
            return redirect()
                ->route('quick-audit.preview')
                ->with('error', 'No hay acciones automáticas pendientes.');
        }

        return redirect()
            ->route('quick-audit.preview')
            ->with('success', 'Auditoría rápida ejecutada. Se crearon ' . $result['created'] . ' órdenes por ' . $result['quantity'] . ' unidades.');
    }

    public function assistant(Request $request)
    {
        $validated = $request->validate([
            'question' => 'nullable|string|min:3|max:600',
            'preset' => 'nullable|string|in:diagnostico,plan,criticos,ordenes,minimos,movimientos,anomalias',
        ]);

        $question = $validated['question'] ?? null;
        $preset = $validated['preset'] ?? null;

        if (!$question && !$preset) {
            return back()
                ->withInput()
                ->with('error', 'Escribe una pregunta o selecciona una acción rápida.');
        }

        if (!config('groq.api_key')) {
            return back()
                ->withInput()
                ->with('error', 'Configura GROQ_API_KEY en tu .env para usar el asistente IA.');
        }

        if (!$question && $preset) {
            $question = $this->resolvePresetQuestion($preset);
        }

        $companyId = auth()->user()->company_id;
        $context = $this->inventoryInsightsService->buildAssistantContext($companyId);
        $candidatePlan = $this->quickAuditService->buildPlan($companyId);
        $candidateList = [];
        $candidateMap = [];
        $minStockRecommendations = $context['recomendaciones_min_stock'] ?? [];
        $minStockMap = [];
        $pendingOrders = $context['ordenes_compra']['pending_orders'] ?? [];
        $pendingOrderMap = [];
        $productList = $context['productos'] ?? [];
        $productMap = [];

        foreach ($candidatePlan['actions'] as $action) {
            $product = $action['product'];
            $candidate = [
                'product_id' => $product->id,
                'name' => $product->name,
                'stock' => $product->stock,
                'stock_minimo' => $product->stock_minimo,
                'target_stock' => $action['target_stock'],
                'suggested_quantity' => $action['quantity'],
                'reason' => $action['reason'],
            ];
            $candidateList[] = $candidate;
            $candidateMap[$product->id] = $candidate;
        }

        foreach ($minStockRecommendations as $recommendation) {
            $minStockMap[$recommendation['product_id']] = $recommendation;
        }

        foreach ($pendingOrders as $order) {
            if (!empty($order['id'])) {
                $pendingOrderMap[$order['id']] = $order;
            }
        }

        foreach ($productList as $product) {
            $stockMin = (int) ($product['stock_minimo'] ?? 0);
            $productMap[$product['id']] = array_merge($product, [
                'max_entrada' => max(1000, $stockMin * 5),
            ]);
        }

        $conversation = session('ai_conversation', []);
        $recentConversation = array_slice($conversation, -4);

        $assistantContext = [
            'context' => [
                'generated_at' => $context['generated_at'] ?? now()->toDateTimeString(),
                'inventario' => $context['inventario'] ?? [],
                'ventas' => $context['ventas'] ?? [],
                'movimientos' => $context['movimientos'] ?? [],
                'ordenes_compra' => $context['ordenes_compra'] ?? [],
                'alertas_predictivas' => $context['alertas_predictivas'] ?? [],
            ],
            'purchase_order_candidates' => $candidateList,
            'min_stock_candidates' => $minStockRecommendations,
            'pending_orders' => $pendingOrders,
            'movement_candidates' => array_values($productMap),
            'recent_conversation' => $recentConversation,
        ];

        $messages = [
            [
                'role' => 'system',
                'content' => 'Eres un asistente de inventario. Responde en español, conciso y con datos. Usa solo el contexto provisto. Si la información no está disponible, dilo claramente. Puedes proponer acciones, pero no ejecutes nada. Devuelve SIEMPRE un JSON válido (sin Markdown) con las claves: "answer" (string) y "proposed_actions" (array). Acciones permitidas: ' .
                    '1) {"type":"create_purchase_order","product_id":number,"quantity":number,"reason":string} solo si está en purchase_order_candidates y quantity <= suggested_quantity. ' .
                    '2) {"type":"update_minimum_stock","product_id":number,"new_minimum_stock":number,"reason":string} solo si está en min_stock_candidates y new_minimum_stock <= recommended_min. ' .
                    '3) {"type":"create_movement","product_id":number,"movement_type":"entrada|salida|ajuste","quantity":number,"reason":string} solo si está en movement_candidates; para salida/ajuste no exceder stock, para entrada no exceder max_entrada. ' .
                    '4) {"type":"cancel_purchase_order","purchase_order_id":number,"reason":string} solo si está en pending_orders. ' .
                    '5) {"type":"mark_purchase_order_received","purchase_order_id":number,"reason":string} solo si está en pending_orders. ' .
                    'Si no hay acciones, usa un array vacío.',
            ],
            [
                'role' => 'user',
                'content' => 'Paquete de contexto compacto (JSON): ' . json_encode($assistantContext, JSON_UNESCAPED_UNICODE),
            ],
        ];

        foreach ($recentConversation as $message) {
            if (!empty($message['role']) && !empty($message['content'])) {
                $messages[] = $message;
            }
        }

        $messages[] = [
            'role' => 'user',
            'content' => 'Pregunta del usuario: ' . $question,
        ];

        try {
            $rawAnswer = $this->groqService->chat($messages);
        } catch (RequestException $exception) {
            if ($this->isAiLimitException($exception)) {
                return redirect()->route('audits.ai-limit');
            }

            return back()
                ->withInput()
                ->with('error', 'Error al consultar Groq: ' . $exception->getMessage());
        }

        if ($rawAnswer === '') {
            return back()
                ->withInput()
                ->with('error', 'No se recibió respuesta del asistente IA.');
        }

        $payload = json_decode($rawAnswer, true);
        if (!is_array($payload)) {
            $start = strpos($rawAnswer, '{');
            $end = strrpos($rawAnswer, '}');
            if ($start !== false && $end !== false && $end > $start) {
                $payload = json_decode(substr($rawAnswer, $start, $end - $start + 1), true);
            }
        }

        if (!is_array($payload)) {
            return back()
                ->withInput()
                ->with('error', 'Respuesta IA inválida. Intenta nuevamente.');
        }

        $assistantText = trim((string) ($payload['answer'] ?? ''));
        $proposed = is_array($payload['proposed_actions'] ?? null) ? $payload['proposed_actions'] : [];
        $validActions = [];
        $seen = [];
        $totals = [
            'actions' => 0,
            'order_quantity' => 0,
            'movement_quantity' => 0,
            'min_stock_updates' => 0,
            'orders_cancelled' => 0,
            'orders_received' => 0,
        ];
        $maxActions = 15;

        foreach ($proposed as $action) {
            if (count($validActions) >= $maxActions) {
                break;
            }

            if (!is_array($action) || empty($action['type'])) {
                continue;
            }

            $type = (string) $action['type'];
            $actionKey = $type . ':' . (($action['product_id'] ?? $action['purchase_order_id'] ?? ''));
            if (isset($seen[$actionKey])) {
                continue;
            }

            switch ($type) {
                case 'create_purchase_order':
                    $productId = (int) ($action['product_id'] ?? 0);
                    $quantity = (int) ($action['quantity'] ?? 0);

                    if ($productId <= 0 || $quantity <= 0 || !isset($candidateMap[$productId])) {
                        continue 2;
                    }

                    $candidate = $candidateMap[$productId];
                    $suggestedQty = (int) $candidate['suggested_quantity'];
                    if ($suggestedQty <= 0) {
                        continue 2;
                    }

                    if ($quantity > $suggestedQty) {
                        $quantity = $suggestedQty;
                    }

                    $validActions[] = [
                        'type' => 'create_purchase_order',
                        'product_id' => $productId,
                        'product_name' => $candidate['name'],
                        'quantity' => $quantity,
                        'reason' => trim((string) ($action['reason'] ?? $candidate['reason'])),
                        'target_stock' => $candidate['target_stock'],
                        'stock' => $candidate['stock'],
                        'stock_minimo' => $candidate['stock_minimo'],
                    ];
                    $totals['order_quantity'] += $quantity;
                    $totals['actions']++;
                    $seen[$actionKey] = true;
                    break;

                case 'update_minimum_stock':
                    $productId = (int) ($action['product_id'] ?? 0);
                    $newMin = (int) ($action['new_minimum_stock'] ?? -1);

                    if ($productId <= 0 || $newMin < 0 || !isset($minStockMap[$productId])) {
                        continue 2;
                    }

                    $candidate = $minStockMap[$productId];
                    $currentMin = (int) $candidate['current_min'];
                    $recommendedMin = (int) $candidate['recommended_min'];

                    if ($newMin < $currentMin) {
                        $newMin = $currentMin;
                    }
                    if ($newMin > $recommendedMin) {
                        $newMin = $recommendedMin;
                    }
                    if ($newMin === $currentMin) {
                        continue 2;
                    }

                    $validActions[] = [
                        'type' => 'update_minimum_stock',
                        'product_id' => $productId,
                        'product_name' => $candidate['name'],
                        'new_minimum_stock' => $newMin,
                        'reason' => trim((string) ($action['reason'] ?? 'Ajuste de stock mínimo')),
                        'stock_minimo' => $currentMin,
                    ];
                    $totals['min_stock_updates']++;
                    $totals['actions']++;
                    $seen[$actionKey] = true;
                    break;

                case 'create_movement':
                    $productId = (int) ($action['product_id'] ?? 0);
                    $movementType = (string) ($action['movement_type'] ?? '');
                    $quantity = (int) ($action['quantity'] ?? 0);

                    if ($productId <= 0 || $quantity <= 0 || !isset($productMap[$productId])) {
                        continue 2;
                    }

                    if (!in_array($movementType, ['entrada', 'salida', 'ajuste'], true)) {
                        continue 2;
                    }

                    $product = $productMap[$productId];
                    $stock = (int) ($product['stock'] ?? 0);
                    $maxEntrada = (int) ($product['max_entrada'] ?? 1000);

                    if (in_array($movementType, ['salida', 'ajuste'], true) && $quantity > $stock) {
                        $quantity = $stock;
                    }

                    if ($movementType === 'entrada' && $quantity > $maxEntrada) {
                        $quantity = $maxEntrada;
                    }

                    if ($quantity <= 0) {
                        continue 2;
                    }

                    $validActions[] = [
                        'type' => 'create_movement',
                        'product_id' => $productId,
                        'product_name' => $product['name'] ?? ('#' . $productId),
                        'movement_type' => $movementType,
                        'quantity' => $quantity,
                        'reason' => trim((string) ($action['reason'] ?? 'Movimiento sugerido por IA')),
                        'stock' => $stock,
                    ];
                    $totals['movement_quantity'] += $quantity;
                    $totals['actions']++;
                    $seen[$actionKey] = true;
                    break;

                case 'cancel_purchase_order':
                case 'mark_purchase_order_received':
                    $orderId = (int) ($action['purchase_order_id'] ?? 0);
                    if ($orderId <= 0 || !isset($pendingOrderMap[$orderId])) {
                        continue 2;
                    }

                    $order = $pendingOrderMap[$orderId];
                    $validActions[] = [
                        'type' => $type,
                        'purchase_order_id' => $orderId,
                        'product_id' => $order['product_id'] ?? null,
                        'product_name' => $order['product'] ?? null,
                        'quantity' => $order['quantity'] ?? null,
                        'reason' => trim((string) ($action['reason'] ?? 'Acción sobre orden pendiente')),
                    ];
                    if ($type === 'cancel_purchase_order') {
                        $totals['orders_cancelled']++;
                    } else {
                        $totals['orders_received']++;
                    }
                    $totals['actions']++;
                    $seen[$actionKey] = true;
                    break;
            }
        }

        session()->forget('ai_plan');
        if (!empty($validActions)) {
            session()->put('ai_plan', [
                'actions' => $validActions,
                'totals' => $totals,
                'generated_at' => now()->format('Y-m-d H:i:s'),
            ]);
        }

        $conversation[] = [
            'role' => 'user',
            'content' => $question,
        ];
        $conversation[] = [
            'role' => 'assistant',
            'content' => $assistantText !== '' ? $assistantText : 'Respuesta recibida.',
        ];
        session()->put('ai_conversation', array_slice($conversation, -8));

        return back()
            ->withInput()
            ->with('assistant_response', $assistantText !== '' ? $assistantText : 'Respuesta recibida.');
    }

    public function executeAiPlan()
    {
        $plan = session('ai_plan');

        if (!$plan || empty($plan['actions'])) {
            return back()
                ->with('error', 'No hay un plan IA listo para ejecutar.');
        }

        $companyId = auth()->user()->company_id;
        $result = $this->quickAuditService->executeAiActions($plan['actions'], $companyId, auth()->id(), 'IA');
        session()->forget('ai_plan');

        if (($result['success'] ?? 0) === 0) {
            return back()
                ->with('error', 'No se ejecutaron acciones. Verifica los datos o las órdenes pendientes.');
        }

        return back()
            ->with('success', 'Plan IA ejecutado. Acciones exitosas: ' . ($result['success'] ?? 0) . ', fallidas: ' . ($result['failed'] ?? 0) . ', omitidas: ' . ($result['skipped'] ?? 0) . '.')
            ->with('ai_execution_summary', $result['summary'] ?? []);
    }

    public function clearAiPlan()
    {
        session()->forget('ai_plan');

        return back()
            ->with('success', 'Plan IA descartado.');
    }

    public function clearAiConversation()
    {
        session()->forget('ai_conversation');

        return back()
            ->with('success', 'Conversación IA limpiada.');
    }

    protected function resolvePresetQuestion(string $preset): string
    {
        return match ($preset) {
            'diagnostico' => 'Dame un diagnóstico general del inventario, ventas, movimientos y órdenes pendientes. Resume riesgos y oportunidades.',
            'plan' => 'Genera un plan de acción completo para optimizar stock, mínimos y órdenes pendientes. Incluye acciones.',
            'criticos' => '¿Qué productos están críticos y qué acciones recomiendas?',
            'ordenes' => 'Revisa órdenes pendientes y sugiere cancelaciones o recepciones necesarias.',
            'minimos' => 'Sugiere ajustes de stock mínimo basados en ventas recientes.',
            'movimientos' => 'Detecta movimientos recientes relevantes y sugiere ajustes si aplica.',
            'anomalias' => 'Detecta posibles anomalías en movimientos o stock y propone acciones si aplica.',
            default => 'Genera un plan de acción para mejorar el inventario y las órdenes.',
        };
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
