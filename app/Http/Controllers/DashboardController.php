<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\DashboardService;
use App\Models\AuditLog;
use App\Models\Product;
use App\Models\PurchaseOrder;
use Carbon\Carbon;

class DashboardController extends Controller
{
    protected $dashboardService;

    public function __construct(DashboardService $dashboardService)
    {
        $this->dashboardService = $dashboardService;
    }

    public function index(Request $request)
    {
        $company = auth()->user()->company;
        $user = auth()->user();
        $roles = $user->roles()->pluck('name')->toArray();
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

        $pendingProductsCount = PurchaseOrder::query()
            ->where('status', 'pending')
            ->whereHas('product', function ($query) use ($companyId) {
                $query->where('company_id', $companyId);
            })
            ->distinct('product_id')
            ->count('product_id');

        $flowContext = $this->buildFlowChartContext($request, $company);
        $productGrowth = $this->dashboardService->getProductGrowthFromPreviousMonth($companyId);

        // Datos para Admin (acceso completo)
        if (in_array('admin_empresa', $roles)) {
            $inventoryValue = $this->dashboardService->getInventoryValue($company->id);
            $predictiveAlerts = collect($this->dashboardService->getPredictiveAlerts($company->id));
            $totalProducts = Product::where('company_id', $company->id)->count();
            $criticalCount = $predictiveAlerts->count();
            $recentMovements = AuditLog::where('company_id', $company->id)
                ->with('user')
                ->orderBy('created_at', 'desc')
                ->take(4)
                ->get();
            $criticalInventory = Product::where('company_id', $company->id)
                ->with('category')
                ->whereColumn('stock', '<=', 'stock_minimo')
                ->take(4)
                ->get();

            return view('dashboard', array_merge(
                [
                    'inventoryValue' => $inventoryValue,
                    'predictiveAlerts' => $predictiveAlerts,
                    'totalProducts' => $totalProducts,
                    'productGrowth' => $productGrowth,
                    'criticalCount' => $criticalCount,
                    'pendingProductsCount' => $pendingProductsCount,
                    'recentMovements' => $recentMovements,
                    'criticalInventory' => $criticalInventory,
                    'roles' => $roles,
                ],
                $flowContext
            ));
        }

        // Datos para Supervisor (inventario y órdenes)
        if (in_array('supervisor', $roles)) {
            $inventoryValue = $this->dashboardService->getInventoryValue($company->id);
            $predictiveAlerts = collect($this->dashboardService->getPredictiveAlerts($company->id));
            $totalProducts = Product::where('company_id', $company->id)->count();
            $criticalCount = $predictiveAlerts->count();
            $criticalInventory = Product::where('company_id', $company->id)
                ->with('category')
                ->whereColumn('stock', '<=', 'stock_minimo')
                ->take(4)
                ->get();
            $recentMovements = collect([]); // Colección vacía en lugar de null

            return view('dashboard', array_merge(
                [
                    'inventoryValue' => $inventoryValue,
                    'predictiveAlerts' => $predictiveAlerts,
                    'totalProducts' => $totalProducts,
                    'productGrowth' => $productGrowth,
                    'criticalCount' => $criticalCount,
                    'pendingProductsCount' => $pendingProductsCount,
                    'recentMovements' => $recentMovements,
                    'criticalInventory' => $criticalInventory,
                    'roles' => $roles,
                ],
                $flowContext
            ));
        }

        // Datos para Almacenista (solo información de inventario)
        if (in_array('almacenista', $roles)) {
            $totalProducts = Product::where('company_id', $company->id)->count();
            $inventoryValue = $this->dashboardService->getInventoryValue($company->id);
            $criticalInventory = Product::where('company_id', $company->id)
                ->with('category')
                ->whereColumn('stock', '<=', 'stock_minimo')
                ->take(4)
                ->get();
            $predictiveAlerts = collect([]);
            $criticalCount = 0;
            $recentMovements = collect([]); // Colección vacía en lugar de null

            return view('dashboard', array_merge(
                [
                    'inventoryValue' => $inventoryValue,
                    'predictiveAlerts' => $predictiveAlerts,
                    'totalProducts' => $totalProducts,
                    'productGrowth' => $productGrowth,
                    'criticalCount' => $criticalCount,
                    'pendingProductsCount' => $pendingProductsCount,
                    'recentMovements' => $recentMovements,
                    'criticalInventory' => $criticalInventory,
                    'roles' => $roles,
                ],
                $flowContext
            ));
        }

        // Datos para Viewer (solo lectura, sin alertas críticas)
        $totalProducts = Product::where('company_id', $company->id)->count();
        $inventoryValue = $this->dashboardService->getInventoryValue($company->id);
        $criticalInventory = Product::where('company_id', $company->id)
            ->with('category')
            ->take(4)
            ->get();
        $predictiveAlerts = collect([]);
        $criticalCount = 0;
        $recentMovements = collect([]); // Colección vacía en lugar de null

        return view('dashboard', array_merge(
            [
                'inventoryValue' => $inventoryValue,
                'predictiveAlerts' => $predictiveAlerts,
                'totalProducts' => $totalProducts,
            'productGrowth' => $productGrowth,
            'criticalCount' => $criticalCount,
            'pendingProductsCount' => $pendingProductsCount,
            'recentMovements' => $recentMovements,
            'criticalInventory' => $criticalInventory,
            'roles' => $roles,
        ],
            $flowContext
        ));
    }

    public function flowData(Request $request)
    {
        $company = auth()->user()->company;
        $flowContext = $this->buildFlowChartContext($request, $company);

        return response()->json([
            'labels' => $flowContext['chartLabels'],
            'data' => $flowContext['chartData'],
            'flowRange' => $flowContext['flowRange'],
            'flowRangeLabel' => $flowContext['flowRangeLabel'],
        ]);
    }

    public function searchSuggestions(Request $request)
    {
        $company = auth()->user()->company;
        $user = auth()->user();
        $roles = $user->roles()->pluck('name')->toArray();
        $search = trim((string) $request->get('query', ''));

        if (mb_strlen($search) < 2) {
            return response()->json([
                'sections' => [],
                'products' => [],
            ]);
        }

        $sections = [
            ['label' => 'Dashboard', 'route' => route('dashboard'), 'keywords' => ['dashboard', 'inicio', 'resumen', 'panel']],
            ['label' => 'Inventario', 'route' => route('inventory.index'), 'keywords' => ['inventario', 'productos', 'stock', 'mercancia', 'mercancía', 'productos']],
            ['label' => 'Procurement', 'route' => route('procurement.index'), 'keywords' => ['compras', 'procurement', 'ordenes', 'órdenes', 'abastecimiento']],
        ];

        if (in_array('admin_empresa', $roles) || in_array('supervisor', $roles)) {
            $sections[] = ['label' => 'Auditoría Rápida', 'route' => route('quick-audit.preview'), 'keywords' => ['auditoria', 'auditoría', 'revision', 'revisión', 'quick audit', 'rapida', 'rápida']];
        }

        if (in_array('admin_empresa', $roles)) {
            $sections[] = ['label' => 'Gestión de Usuarios', 'route' => route('users.index'), 'keywords' => ['usuarios', 'user', 'users', 'gestión', 'gestion', 'roles']];
            $sections[] = ['label' => 'Auditoría', 'route' => route('audits.index'), 'keywords' => ['auditoria', 'auditoría', 'log', 'audits', 'auditorias', 'auditorías']];
            $sections[] = ['label' => 'Analítica', 'route' => route('analytics'), 'keywords' => ['analitica', 'analítica', 'metricas', 'métricas', 'reportes', 'analytics']];
        }

        $normalizedSearch = $this->normalizeSearchTerm($search);
        $mapSection = fn (array $section) => [
            'type' => 'section',
            'label' => $section['label'],
            'subtitle' => 'Ir a la sección',
            'url' => $section['route'],
        ];

        $sectionMatches = collect($sections)
            ->filter(function (array $section) use ($normalizedSearch) {
                $normalizedLabel = $this->normalizeSearchTerm($section['label']);
                if (str_contains($normalizedLabel, $normalizedSearch)) {
                    return true;
                }

                foreach ($section['keywords'] as $keyword) {
                    if (str_contains($this->normalizeSearchTerm($keyword), $normalizedSearch)) {
                        return true;
                    }
                }

                return false;
            })
            ->take(5)
            ->values()
            ->map($mapSection);

        $productMatches = Product::with('category')
            ->where('company_id', $company->id)
            ->where(function ($query) use ($search) {
                $query->where('name', 'like', '%' . $search . '%')
                    ->orWhere('id', 'like', '%' . $search . '%');
            })
            ->orderBy('name')
            ->limit(5)
            ->get()
            ->map(fn (Product $product) => [
                'type' => 'product',
                'label' => $product->name,
                'subtitle' => 'SKU: ' . $product->id . ' · ' . ($product->category->name ?? 'Sin categoría'),
                'url' => route('inventory.show', $product),
            ]);

        if ($productMatches->isNotEmpty() && !$sectionMatches->contains(fn (array $section) => ($section['label'] ?? '') === 'Inventario')) {
            $inventorySection = collect($sections)->firstWhere('label', 'Inventario');
            if ($inventorySection) {
                $sectionMatches = $sectionMatches->prepend($mapSection($inventorySection))->take(5)->values();
            }
        }

        return response()->json([
            'sections' => $sectionMatches,
            'products' => $productMatches,
        ]);
    }

    private function buildFlowChartContext(Request $request, $company): array
    {
        $flowRanges = [
            '1d' => ['label' => 'Del día', 'unit' => 'hour', 'count' => 24],
            '7d' => ['label' => 'Últimos 7 días', 'unit' => 'day', 'count' => 7],
            '30d' => ['label' => 'Últimos 30 días', 'unit' => 'day', 'count' => 30],
            '90d' => ['label' => 'Últimos 90 días', 'unit' => 'week', 'count' => 13],
            '180d' => ['label' => 'Últimos 6 meses', 'unit' => 'month', 'count' => 6],
        ];
        $flowRange = strtolower($request->get('flow_range', '30d'));
        if (!isset($flowRanges[$flowRange])) {
            $flowRange = '30d';
        }
        $flowRangeLabel = $flowRanges[$flowRange]['label'];
        $flowRangeOptions = [];
        foreach ($flowRanges as $key => $config) {
            $flowRangeOptions[$key] = $config['label'];
        }

        $chartData = [];
        $chartLabels = [];
        $now = Carbon::now();
        $unit = $flowRanges[$flowRange]['unit'];
        $count = $flowRanges[$flowRange]['count'];

        for ($i = $count - 1; $i >= 0; $i--) {
            if ($unit === 'hour') {
                $start = $now->copy()->subHours($i)->startOfHour();
                $end = $now->copy()->subHours($i)->endOfHour();
                $chartLabels[] = $start->format('H:i');
            } elseif ($unit === 'day') {
                $start = $now->copy()->subDays($i)->startOfDay();
                $end = $now->copy()->subDays($i)->endOfDay();
                $chartLabels[] = $start->format('d M');
            } elseif ($unit === 'week') {
                $start = $now->copy()->subWeeks($i)->startOfWeek();
                $end = $now->copy()->subWeeks($i)->endOfWeek();
                $chartLabels[] = $start->format('d M') . ' - ' . $end->format('d M');
            } else {
                $start = $now->copy()->subMonths($i)->startOfMonth();
                $end = $now->copy()->subMonths($i)->endOfMonth();
                $chartLabels[] = $start->format('M Y');
            }

            $sum = \App\Models\Movement::whereHas('product', function ($q) use ($company) {
                $q->where('company_id', $company->id);
            })
                ->where('type', 'salida')
                ->whereBetween('created_at', [$start, $end])
                ->sum('quantity');
            $chartData[] = (int) $sum;
        }

        return [
            'chartData' => $chartData,
            'chartLabels' => $chartLabels,
            'flowRange' => $flowRange,
            'flowRangeLabel' => $flowRangeLabel,
            'flowRangeOptions' => $flowRangeOptions,
        ];
    }

    private function normalizeSearchTerm(string $value): string
    {
        $normalized = mb_strtolower($value);
        $normalized = str_replace(['á', 'é', 'í', 'ó', 'ú', 'ü', 'ñ'], ['a', 'e', 'i', 'o', 'u', 'u', 'n'], $normalized);

        return preg_replace('/\s+/', ' ', trim($normalized)) ?? '';
    }
}
