<?php

namespace App\Services;

use App\Models\Movement;
use App\Models\Product;
use App\Models\PurchaseOrder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class InventoryInsightsService
{
    protected DashboardService $dashboardService;

    public function __construct(DashboardService $dashboardService)
    {
        $this->dashboardService = $dashboardService;
    }

    public function buildContext(int $companyId): array
    {
        $baseQuery = Product::where('company_id', $companyId);
        $generatedAt = now()->toDateTimeString();
        $totalProducts = (clone $baseQuery)->count();
        $totalStock = (int) (clone $baseQuery)->sum('stock');
        $inventoryValue = $this->dashboardService->getInventoryValue($companyId);

        $products = (clone $baseQuery)
            ->with('category:id,name')
            ->orderBy('stock')
            ->limit(50)
            ->get()
            ->map(function ($product) {
                return [
                    'id' => $product->id,
                    'name' => $product->name,
                    'stock' => $product->stock,
                    'stock_minimo' => $product->stock_minimo,
                    'categoria' => $product->category->name ?? null,
                    'precio_compra' => $product->precio_compra,
                ];
            })
            ->all();

        $criticalProducts = (clone $baseQuery)
            ->with('category:id,name')
            ->whereColumn('stock', '<=', 'stock_minimo')
            ->orderBy('stock')
            ->limit(20)
            ->get()
            ->map(function ($product) {
                return [
                    'id' => $product->id,
                    'name' => $product->name,
                    'stock' => $product->stock,
                    'stock_minimo' => $product->stock_minimo,
                    'categoria' => $product->category->name ?? null,
                ];
            })
            ->all();

        $thirtyDaysAgo = Carbon::now()->subDays(30);
        $ventas30Dias = Movement::where('type', 'salida')
            ->where('created_at', '>=', $thirtyDaysAgo)
            ->whereHas('product', function ($query) use ($companyId) {
                $query->where('company_id', $companyId);
            })
            ->sum('quantity');

        $topOutflows = Movement::query()
            ->select('product_id', DB::raw('SUM(quantity) as total'))
            ->where('type', 'salida')
            ->where('created_at', '>=', $thirtyDaysAgo)
            ->whereHas('product', function ($query) use ($companyId) {
                $query->where('company_id', $companyId);
            })
            ->groupBy('product_id')
            ->orderByDesc('total')
            ->with('product:id,name,stock,stock_minimo')
            ->limit(5)
            ->get()
            ->map(function ($row) {
                return [
                    'product_id' => $row->product_id,
                    'product_name' => $row->product->name ?? null,
                    'total' => (int) $row->total,
                    'stock' => $row->product->stock ?? null,
                    'stock_minimo' => $row->product->stock_minimo ?? null,
                ];
            })
            ->all();

        $recentMovements = Movement::whereHas('product', function ($query) use ($companyId) {
            $query->where('company_id', $companyId);
        })
            ->with('product:id,name')
            ->orderBy('created_at', 'desc')
            ->limit(20)
            ->get()
            ->map(function ($movement) {
                return [
                    'created_at' => $movement->created_at->format('Y-m-d H:i:s'),
                    'type' => $movement->type,
                    'quantity' => $movement->quantity,
                    'reason' => $movement->reason,
                    'product_name' => $movement->product->name ?? null,
                ];
            })
            ->all();

        $pendingOrders = PurchaseOrder::where('status', 'pending')
            ->whereHas('product', function ($query) use ($companyId) {
                $query->where('company_id', $companyId);
            })
            ->with('product:id,name,stock,stock_minimo')
            ->orderBy('created_at', 'desc')
            ->limit(20)
            ->get()
            ->map(function ($order) {
                return [
                    'id' => $order->id,
                    'product_id' => $order->product_id,
                    'product' => $order->product->name ?? null,
                    'quantity' => $order->quantity,
                    'due_date' => $order->due_date->format('Y-m-d'),
                    'status' => $order->status,
                ];
            })
            ->all();

        $predictiveAlerts = collect($this->dashboardService->getPredictiveAlerts($companyId))
            ->take(10)
            ->map(function ($alert) {
                return [
                    'product' => $alert->product->name,
                    'reason' => $alert->reason,
                    'days_remaining' => $alert->days_remaining,
                ];
            })
            ->all();

        $minStockRecommendations = $this->buildMinStockRecommendations($companyId);

        return [
            'generated_at' => $generatedAt,
            'inventario' => [
                'total_products' => $totalProducts,
                'total_stock' => $totalStock,
                'inventory_value' => $inventoryValue,
                'products_limit' => 50,
                'products' => $products,
                'critical_products_limit' => 20,
                'critical_products' => $criticalProducts,
            ],
            'ventas' => [
                'sales_last_30_days_units' => (int) $ventas30Dias,
                'top_outflows_last_30_days' => $topOutflows,
            ],
            'movimientos' => [
                'recent_movements_limit' => 20,
                'recent_movements' => $recentMovements,
            ],
            'ordenes_compra' => [
                'pending_orders_limit' => 20,
                'pending_orders' => $pendingOrders,
            ],
            'alertas_predictivas' => $predictiveAlerts,
            'recomendaciones_min_stock' => $minStockRecommendations,
        ];
    }

    public function buildAssistantContext(int $companyId): array
    {
        $baseQuery = Product::where('company_id', $companyId);
        $generatedAt = now()->toDateTimeString();

        $summary = [
            'generated_at' => $generatedAt,
            'inventario' => [
                'total_products' => (clone $baseQuery)->count(),
                'total_stock' => (int) (clone $baseQuery)->sum('stock'),
                'inventory_value' => $this->dashboardService->getInventoryValue($companyId),
            ],
            'ventas' => [
                'sales_last_30_days_units' => (int) Movement::where('type', 'salida')
                    ->where('created_at', '>=', Carbon::now()->subDays(30))
                    ->whereHas('product', function ($query) use ($companyId) {
                        $query->where('company_id', $companyId);
                    })
                    ->sum('quantity'),
            ],
            'movimientos' => [
                'recent_movements_limit' => 10,
                'recent_movements' => Movement::whereHas('product', function ($query) use ($companyId) {
                    $query->where('company_id', $companyId);
                })
                    ->with('product:id,name')
                    ->orderBy('created_at', 'desc')
                    ->limit(10)
                    ->get()
                    ->map(function ($movement) {
                        return [
                            'created_at' => $movement->created_at->format('Y-m-d H:i:s'),
                            'type' => $movement->type,
                            'quantity' => $movement->quantity,
                            'reason' => $movement->reason,
                            'product_name' => $movement->product->name ?? null,
                        ];
                    })
                    ->all(),
            ],
            'ordenes_compra' => [
                'pending_orders_limit' => 10,
                'pending_orders' => PurchaseOrder::where('status', 'pending')
                    ->whereHas('product', function ($query) use ($companyId) {
                        $query->where('company_id', $companyId);
                    })
                    ->with('product:id,name,stock,stock_minimo')
                    ->orderBy('created_at', 'desc')
                    ->limit(10)
                    ->get()
                    ->map(function ($order) {
                        return [
                            'id' => $order->id,
                            'product_id' => $order->product_id,
                            'product' => $order->product->name ?? null,
                            'quantity' => $order->quantity,
                            'due_date' => $order->due_date->format('Y-m-d'),
                            'status' => $order->status,
                        ];
                    })
                    ->all(),
            ],
            'alertas_predictivas' => collect($this->dashboardService->getPredictiveAlerts($companyId))
                ->take(5)
                ->map(function ($alert) {
                    return [
                        'product' => $alert->product->name,
                        'reason' => $alert->reason,
                        'days_remaining' => $alert->days_remaining,
                    ];
                })
                ->all(),
            'recomendaciones_min_stock' => $this->buildMinStockRecommendations($companyId),
            'productos' => $baseQuery
                ->with('category:id,name')
                ->orderBy('stock')
                ->limit(20)
                ->get()
                ->map(function ($product) {
                    return [
                        'id' => $product->id,
                        'name' => $product->name,
                        'stock' => $product->stock,
                        'stock_minimo' => $product->stock_minimo,
                        'categoria' => $product->category->name ?? null,
                        'precio_compra' => $product->precio_compra,
                        'max_entrada' => max(1000, ((int) $product->stock_minimo) * 5),
                    ];
                })
                ->all(),
        ];

        return $summary;
    }

    public function buildMinStockRecommendations(int $companyId): array
    {
        $thirtyDaysAgo = Carbon::now()->subDays(30);

        $outflows = Movement::query()
            ->select('product_id', DB::raw('SUM(quantity) as total'))
            ->where('type', 'salida')
            ->where('created_at', '>=', $thirtyDaysAgo)
            ->whereHas('product', function ($query) use ($companyId) {
                $query->where('company_id', $companyId);
            })
            ->groupBy('product_id')
            ->get()
            ->keyBy('product_id');

        if ($outflows->isEmpty()) {
            return [];
        }

        $products = Product::where('company_id', $companyId)
            ->whereIn('id', $outflows->keys())
            ->get()
            ->keyBy('id');

        $recommendations = [];

        foreach ($outflows as $row) {
            $product = $products->get($row->product_id);
            if (!$product) {
                continue;
            }

            $dailyBurnRate = $row->total / 30;
            if ($dailyBurnRate <= 0) {
                continue;
            }

            $recommended = (int) ceil($dailyBurnRate * 7);
            if ($recommended <= $product->stock_minimo) {
                continue;
            }

            $recommendations[] = [
                'product_id' => $product->id,
                'name' => $product->name,
                'current_min' => (int) $product->stock_minimo,
                'recommended_min' => $recommended,
                'daily_burn_rate' => round($dailyBurnRate, 2),
            ];
        }

        usort($recommendations, function ($a, $b) {
            return ($b['recommended_min'] - $b['current_min']) <=> ($a['recommended_min'] - $a['current_min']);
        });

        return array_slice($recommendations, 0, 20);
    }
}
