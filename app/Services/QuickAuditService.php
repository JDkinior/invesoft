<?php

namespace App\Services;

use App\Models\Product;
use App\Models\Movement;
use App\Models\PurchaseOrder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class QuickAuditService
{
    public function buildPlan(int $companyId): array
    {
        $products = Product::where('company_id', $companyId)->get();

        if ($products->isEmpty()) {
            return [
                'actions' => [],
                'skipped' => [],
                'totals' => [
                    'actions' => 0,
                    'quantity' => 0,
                ],
            ];
        }

        $pendingOrders = PurchaseOrder::whereIn('product_id', $products->pluck('id'))
            ->where('status', 'pending')
            ->pluck('product_id')
            ->all();

        $pendingMap = array_flip($pendingOrders);
        $thirtyDaysAgo = Carbon::now()->subDays(30);
        $actions = [];
        $skipped = [];
        $totalQuantity = 0;

        foreach ($products as $product) {
            if (isset($pendingMap[$product->id])) {
                $skipped[] = [
                    'product' => $product,
                    'reason' => 'Orden pendiente existente',
                ];
                continue;
            }

            $plan = $this->evaluateProduct($product, $thirtyDaysAgo);

            if (!$plan) {
                continue;
            }

            $actions[] = $plan;
            $totalQuantity += $plan['quantity'];
        }

        return [
            'actions' => $actions,
            'skipped' => $skipped,
            'totals' => [
                'actions' => count($actions),
                'quantity' => $totalQuantity,
            ],
        ];
    }

    public function execute(int $companyId, int $userId): array
    {
        $plan = $this->buildPlan($companyId);

        if (empty($plan['actions'])) {
            return [
                'created' => 0,
                'quantity' => 0,
            ];
        }

        $created = 0;
        $dueDate = Carbon::now()->addDays(7);

        DB::transaction(function () use ($plan, $userId, $dueDate, &$created) {
            foreach ($plan['actions'] as $action) {
                PurchaseOrder::create([
                    'product_id' => $action['product']->id,
                    'company_id' => $companyId,
                    'quantity' => $action['quantity'],
                    'due_date' => $dueDate,
                    'status' => 'pending',
                    'created_by' => $userId,
                    'notes' => 'Generada por Auditoría Rápida. Motivo: ' . $action['reason'],
                ]);
                $created++;
            }
        });

        return [
            'created' => $created,
            'quantity' => $plan['totals']['quantity'],
        ];
    }

    public function executePlanActions(array $actions, int $companyId, int $userId, string $source = 'IA'): array
    {
        if (empty($actions)) {
            return [
                'created' => 0,
                'quantity' => 0,
                'skipped' => 0,
            ];
        }

        $productIds = array_values(array_unique(array_map(function ($action) {
            return (int) ($action['product_id'] ?? 0);
        }, $actions)));

        $products = Product::where('company_id', $companyId)
            ->whereIn('id', $productIds)
            ->get()
            ->keyBy('id');

        $pendingOrders = PurchaseOrder::whereIn('product_id', $productIds)
            ->where('status', 'pending')
            ->pluck('product_id')
            ->all();

        $pendingMap = array_flip($pendingOrders);
        $created = 0;
        $quantity = 0;
        $skipped = 0;
        $dueDate = Carbon::now()->addDays(7);

        DB::transaction(function () use ($actions, $products, $pendingMap, $userId, $dueDate, $source, &$created, &$quantity, &$skipped) {
            foreach ($actions as $action) {
                $productId = (int) ($action['product_id'] ?? 0);
                $qty = (int) ($action['quantity'] ?? 0);

                if ($productId <= 0 || $qty <= 0) {
                    $skipped++;
                    continue;
                }

                if (isset($pendingMap[$productId])) {
                    $skipped++;
                    continue;
                }

                $product = $products->get($productId);
                if (!$product) {
                    $skipped++;
                    continue;
                }

                PurchaseOrder::create([
                    'product_id' => $productId,
                    'company_id' => $companyId,
                    'quantity' => $qty,
                    'due_date' => $dueDate,
                    'status' => 'pending',
                    'created_by' => $userId,
                    'notes' => 'Generada por ' . $source . '. Motivo: ' . ($action['reason'] ?? 'Plan IA'),
                ]);
                $created++;
                $quantity += $qty;
            }
        });

        return [
            'created' => $created,
            'quantity' => $quantity,
            'skipped' => $skipped,
        ];
    }

    public function executeAiActions(array $actions, int $companyId, int $userId, string $source = 'IA'): array
    {
        if (empty($actions)) {
            return [
                'success' => 0,
                'failed' => 0,
                'skipped' => 0,
                'summary' => [],
            ];
        }

        $success = 0;
        $failed = 0;
        $skipped = 0;
        $summary = [];
        $dueDate = Carbon::now()->addDays(7);

        $productIds = [];
        $orderIds = [];
        foreach ($actions as $action) {
            if (!empty($action['product_id'])) {
                $productIds[] = (int) $action['product_id'];
            }
            if (!empty($action['purchase_order_id'])) {
                $orderIds[] = (int) $action['purchase_order_id'];
            }
        }

        $productIds = array_values(array_unique($productIds));
        $orderIds = array_values(array_unique($orderIds));

        $products = $productIds
            ? Product::where('company_id', $companyId)->whereIn('id', $productIds)->get()->keyBy('id')
            : collect();

        $orders = $orderIds
            ? PurchaseOrder::with('product:id,name,company_id,stock')
                ->whereIn('id', $orderIds)
                ->get()
                ->keyBy('id')
            : collect();

        $pendingOrders = $productIds
            ? PurchaseOrder::whereIn('product_id', $productIds)
                ->where('status', 'pending')
                ->pluck('product_id')
                ->all()
            : [];

        $pendingMap = array_flip($pendingOrders);

        DB::transaction(function () use ($actions, $products, $orders, $pendingMap, $companyId, $userId, $dueDate, $source, &$success, &$failed, &$skipped, &$summary) {
            foreach ($actions as $action) {
                $type = (string) ($action['type'] ?? '');

                try {
                    switch ($type) {
                        case 'create_purchase_order':
                            $productId = (int) ($action['product_id'] ?? 0);
                            $quantity = (int) ($action['quantity'] ?? 0);

                            if ($productId <= 0 || $quantity <= 0 || isset($pendingMap[$productId])) {
                                $skipped++;
                                break;
                            }

                            $product = $products->get($productId);
                            if (!$product) {
                                $skipped++;
                                break;
                            }

                            PurchaseOrder::create([
                                'product_id' => $productId,
                                'company_id' => $companyId,
                                'quantity' => $quantity,
                                'due_date' => $dueDate,
                                'status' => 'pending',
                                'created_by' => $userId,
                                'notes' => 'Generada por ' . $source . '. Motivo: ' . ($action['reason'] ?? 'Plan IA'),
                            ]);

                            $success++;
                            $summary[] = 'Orden de compra creada para ' . $product->name . ' (' . $quantity . ' unidades).';
                            break;

                        case 'update_minimum_stock':
                            $productId = (int) ($action['product_id'] ?? 0);
                            $newMin = (int) ($action['new_minimum_stock'] ?? -1);

                            if ($productId <= 0 || $newMin < 0) {
                                $skipped++;
                                break;
                            }

                            $product = $products->get($productId);
                            if (!$product) {
                                $skipped++;
                                break;
                            }

                            if ((int) $product->stock_minimo === $newMin) {
                                $skipped++;
                                break;
                            }

                            $product->update(['stock_minimo' => $newMin]);
                            $success++;
                            $summary[] = 'Stock mínimo de ' . $product->name . ' actualizado a ' . $newMin . '.';
                            break;

                        case 'create_movement':
                            $productId = (int) ($action['product_id'] ?? 0);
                            $quantity = (int) ($action['quantity'] ?? 0);
                            $movementType = (string) ($action['movement_type'] ?? '');

                            if ($productId <= 0 || $quantity <= 0 || !in_array($movementType, ['entrada', 'salida', 'ajuste'], true)) {
                                $skipped++;
                                break;
                            }

                            $product = $products->get($productId);
                            if (!$product) {
                                $skipped++;
                                break;
                            }

                            if (in_array($movementType, ['salida', 'ajuste'], true) && ($product->stock - $quantity) < 0) {
                                $skipped++;
                                break;
                            }

                            Movement::create([
                                'product_id' => $productId,
                                'company_id' => $companyId,
                                'type' => $movementType,
                                'quantity' => $quantity,
                                'user_id' => $userId,
                                'reason' => $action['reason'] ?? ('Generado por ' . $source),
                            ]);

                            $success++;
                            $summary[] = ucfirst($movementType) . ' de ' . $quantity . ' unidades de ' . $product->name . '.';
                            break;

                        case 'cancel_purchase_order':
                            $orderId = (int) ($action['purchase_order_id'] ?? 0);
                            if ($orderId <= 0) {
                                $skipped++;
                                break;
                            }

                            $order = $orders->get($orderId);
                            if (!$order || $order->status !== 'pending') {
                                $skipped++;
                                break;
                            }

                            if (($order->product->company_id ?? null) !== $companyId) {
                                $skipped++;
                                break;
                            }

                            $order->update(['status' => 'cancelled']);
                            $success++;
                            $summary[] = 'Orden #' . $order->id . ' cancelada.';
                            break;

                        case 'mark_purchase_order_received':
                            $orderId = (int) ($action['purchase_order_id'] ?? 0);
                            if ($orderId <= 0) {
                                $skipped++;
                                break;
                            }

                            $order = $orders->get($orderId);
                            if (!$order || $order->status !== 'pending') {
                                $skipped++;
                                break;
                            }

                            if (($order->product->company_id ?? null) !== $companyId) {
                                $skipped++;
                                break;
                            }

                            $order->update(['status' => 'received']);
                            Movement::create([
                                'product_id' => $order->product_id,
                                'company_id' => $companyId,
                                'type' => 'entrada',
                                'quantity' => $order->quantity,
                                'user_id' => $userId,
                                'reason' => 'Recepción Orden #' . $order->id . ' (' . $source . ')',
                            ]);

                            $success++;
                            $summary[] = 'Orden #' . $order->id . ' marcada como recibida.';
                            break;

                        default:
                            $skipped++;
                    }
                } catch (\Exception $exception) {
                    $failed++;
                }
            }
        });

        return [
            'success' => $success,
            'failed' => $failed,
            'skipped' => $skipped,
            'summary' => $summary,
        ];
    }

    protected function evaluateProduct(Product $product, Carbon $thirtyDaysAgo): ?array
    {
        $stock = (int) $product->stock;
        $min = (int) $product->stock_minimo;
        $reason = null;
        $daysRemaining = null;
        $targetStock = null;

        if ($min > 0 && $stock <= $min) {
            $reason = $stock <= 0 ? 'Agotado' : 'Bajo Stock';
            $targetStock = max($min * 2, $min + 1);
        } else {
            $outflowLast30Days = Movement::where('product_id', $product->id)
                ->where('type', 'salida')
                ->where('created_at', '>=', $thirtyDaysAgo)
                ->sum('quantity');

            $dailyBurnRate = $outflowLast30Days / 30;

            if ($dailyBurnRate > 0) {
                $daysRemaining = $stock / $dailyBurnRate;

                if ($daysRemaining <= 7) {
                    $reason = 'Predictivo: Riesgo en ' . round($daysRemaining, 1) . ' días';
                    $targetStock = max((int) ceil($dailyBurnRate * 14), $min * 2);
                }
            }
        }

        if (!$reason || $targetStock === null) {
            return null;
        }

        $quantity = $targetStock - $stock;

        if ($quantity <= 0) {
            return null;
        }

        return [
            'product' => $product,
            'reason' => $reason,
            'target_stock' => (int) $targetStock,
            'quantity' => (int) ceil($quantity),
            'days_remaining' => $daysRemaining,
        ];
    }
}
