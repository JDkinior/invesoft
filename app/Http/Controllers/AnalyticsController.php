<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Movement;
use App\Models\Product;
use App\Models\PurchaseOrder;
use App\Services\InventoryInsightsService;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class AnalyticsController extends Controller
{
    protected InventoryInsightsService $inventoryInsightsService;

    public function __construct(InventoryInsightsService $inventoryInsightsService)
    {
        $this->inventoryInsightsService = $inventoryInsightsService;
    }

    public function index()
    {
        $company = auth()->user()->company;
        $companyId = $company->id;

        if (!Product::where('company_id', $companyId)->exists() && Product::whereNull('company_id')->exists()) {
            Product::whereNull('company_id')->update(['company_id' => $companyId]);
        }

        if (!AuditLog::where('company_id', $companyId)->exists()) {
            $companyUserIds = $company->users()->pluck('id');
            AuditLog::whereNull('company_id')
                ->whereIn('user_id', $companyUserIds)
                ->update(['company_id' => $companyId]);
        }

        $context = $this->inventoryInsightsService->buildContext($companyId);
        $pendingOrders = $context['ordenes_compra']['pending_orders'] ?? [];
        $criticalProducts = $context['inventario']['critical_products'] ?? [];
        $predictiveAlerts = $context['alertas_predictivas'] ?? [];

        $pendingOrdersCount = count($pendingOrders);
        $pendingOrdersUnits = array_sum(array_map(
            fn ($order) => (int) ($order['quantity'] ?? 0),
            $pendingOrders
        ));
        $pendingOrdersValue = (float) PurchaseOrder::query()
            ->where('status', 'pending')
            ->whereHas('product', function ($query) use ($companyId) {
                $query->where('company_id', $companyId);
            })
            ->with('product:id,precio_compra')
            ->get()
            ->sum(function ($order) {
                return $order->quantity * ($order->product->precio_compra ?? 0);
            });

        $totalProducts = (int) ($context['inventario']['total_products'] ?? 0);
        $totalStock = (int) ($context['inventario']['total_stock'] ?? 0);
        $inventoryValue = (float) ($context['inventario']['inventory_value'] ?? 0);
        $salesLast30Days = (int) ($context['ventas']['sales_last_30_days_units'] ?? 0);
        $criticalCount = count($criticalProducts);
        $predictiveCount = count($predictiveAlerts);

        $movementLabels = [];
        $movementIn = [];
        $movementOut = [];

        for ($i = 7; $i >= 0; $i--) {
            $start = Carbon::now()->subWeeks($i)->startOfWeek();
            $end = Carbon::now()->subWeeks($i)->endOfWeek();
            $movementLabels[] = 'Sem ' . $start->format('W');
            $movementIn[] = (int) Movement::whereBetween('created_at', [$start, $end])
                ->where('type', 'entrada')
                ->whereHas('product', function ($query) use ($companyId) {
                    $query->where('company_id', $companyId);
                })
                ->sum('quantity');
            $movementOut[] = (int) Movement::whereBetween('created_at', [$start, $end])
                ->where('type', 'salida')
                ->whereHas('product', function ($query) use ($companyId) {
                    $query->where('company_id', $companyId);
                })
                ->sum('quantity');
        }

        $orderLabels = [];
        $orderCounts = [];
        $orderUnits = [];
        $orderCosts = [];

        for ($i = 5; $i >= 0; $i--) {
            $start = Carbon::now()->subMonths($i)->startOfMonth();
            $end = Carbon::now()->subMonths($i)->endOfMonth();
            $orders = PurchaseOrder::query()
                ->whereBetween('created_at', [$start, $end])
                ->whereHas('product', function ($query) use ($companyId) {
                    $query->where('company_id', $companyId);
                })
                ->with('product:id,precio_compra')
                ->get();

            $orderLabels[] = $start->format('M Y');
            $orderCounts[] = (int) $orders->count();
            $orderUnits[] = (int) $orders->sum('quantity');
            $orderCosts[] = (float) $orders->sum(function ($order) {
                return $order->quantity * ($order->product->precio_compra ?? 0);
            });
        }

        $orderStatusCounts = PurchaseOrder::query()
            ->select('status', DB::raw('COUNT(*) as total'))
            ->whereHas('product', function ($query) use ($companyId) {
                $query->where('company_id', $companyId);
            })
            ->groupBy('status')
            ->pluck('total', 'status');

        $orderStatusData = [
            'pending' => (int) ($orderStatusCounts['pending'] ?? 0),
            'received' => (int) ($orderStatusCounts['received'] ?? 0),
            'cancelled' => (int) ($orderStatusCounts['cancelled'] ?? 0),
        ];

        $categorySummary = Product::query()
            ->leftJoin('categories', 'products.category_id', '=', 'categories.id')
            ->where('products.company_id', $companyId)
            ->selectRaw("COALESCE(categories.name, 'Sin categoria') as category")
            ->selectRaw('COUNT(*) as total_products')
            ->selectRaw('SUM(products.stock) as total_stock')
            ->selectRaw('SUM(products.stock * products.precio_compra) as inventory_value')
            ->groupBy('category')
            ->orderByDesc('inventory_value')
            ->limit(8)
            ->get();

        return view('analytics', [
            'generatedAt' => $context['generated_at'] ?? now()->toDateTimeString(),
            'totalProducts' => $totalProducts,
            'totalStock' => $totalStock,
            'inventoryValue' => $inventoryValue,
            'salesLast30Days' => $salesLast30Days,
            'pendingOrdersCount' => $pendingOrdersCount,
            'pendingOrdersUnits' => $pendingOrdersUnits,
            'pendingOrdersValue' => $pendingOrdersValue,
            'criticalCount' => $criticalCount,
            'predictiveCount' => $predictiveCount,
            'movementLabels' => $movementLabels,
            'movementIn' => $movementIn,
            'movementOut' => $movementOut,
            'orderLabels' => $orderLabels,
            'orderCounts' => $orderCounts,
            'orderUnits' => $orderUnits,
            'orderCosts' => $orderCosts,
            'orderStatusData' => $orderStatusData,
            'categorySummary' => $categorySummary,
            'context' => $context,
        ]);
    }
}
