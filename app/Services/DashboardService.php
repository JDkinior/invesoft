<?php

namespace App\Services;

use App\Models\Product;
use App\Models\Movement;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardService
{
    /**
     * Calcula la variación porcentual de productos frente al mes pasado.
     */
    public function getProductGrowthFromPreviousMonth($companyId): array
    {
        $currentMonthStart = Carbon::now()->startOfMonth();

        $currentTotal = (int) Product::where('company_id', $companyId)->count();
        $previousTotal = (int) Product::where('company_id', $companyId)
            ->where('created_at', '<', $currentMonthStart)
            ->count();

        if ($previousTotal === 0) {
            return [
                'current_total' => $currentTotal,
                'previous_total' => 0,
                'percentage' => null,
                'direction' => $currentTotal > 0 ? 'up' : 'flat',
                'label' => $currentTotal > 0 ? 'Nuevos este mes' : 'Sin cambios este mes',
            ];
        }

        $difference = $currentTotal - $previousTotal;
        $percentage = round(($difference / $previousTotal) * 100, 1);

        return [
            'current_total' => $currentTotal,
            'previous_total' => $previousTotal,
            'percentage' => $percentage,
            'direction' => $difference > 0 ? 'up' : ($difference < 0 ? 'down' : 'flat'),
            'label' => $difference > 0
                ? 'desde el mes pasado'
                : ($difference < 0 ? 'desde el mes pasado' : 'sin cambios vs mes pasado'),
        ];
    }

    /**
     * Calcula el valor total del inventario.
     * SUM(stock * precio_compra)
     */
    public function getInventoryValue($companyId): float
    {
        return (float) Product::where('company_id', $companyId)
            ->select(DB::raw('SUM(stock * precio_compra) as total_value'))
            ->value('total_value') ?? 0;
    }

    /**
     * Algoritmo de Alerta de Ruptura de Stock.
     * Identifica productos agotados o aquellos que se agotarán en los próximos 7 días,
     * basándose en la tendencia de "Merchandise Flow" (promedio diario de salidas en los últimos 30 días).
     */
    public function getPredictiveAlerts($companyId)
    {
        $alerts = [];

        // Calcular quemado diario de los últimos 30 días
        $thirtyDaysAgo = Carbon::now()->subDays(30);

        foreach (Product::where('company_id', $companyId)->get() as $product) {
            // Evaluamos artículos actualmente agotados o en nivel mínimo
            if ($product->stock <= $product->stock_minimo) {
                $alerts[] = (object) [
                    'product' => $product,
                    'reason' => $product->stock <= 0 ? 'Agotado' : 'Bajo Stock',
                    'days_remaining' => 0
                ];
                continue;
            }

            // Calcular el número total de salidas de este producto en los últimos 30 días
            $outflowLast30Days = Movement::where('product_id', $product->id)
                ->where('type', 'salida')
                ->where('created_at', '>=', $thirtyDaysAgo)
                ->sum('quantity');

            // Promedio diario de salidas
            $dailyBurnRate = $outflowLast30Days / 30;

            if ($dailyBurnRate > 0) {
                $daysRemaining = $product->stock / $dailyBurnRate;

                // Si al ritmo actual se agota en 7 días o menos, disparamos alerta
                if ($daysRemaining <= 7) {
                    $alerts[] = (object) [
                        'product' => $product,
                        'reason' => 'Predictivo: Riesgo en ' . round($daysRemaining, 1) . ' días',
                        'days_remaining' => $daysRemaining
                    ];
                }
            }
        }

        // Ordenamos por los que tienen menos días restantes (más urgente)
        usort($alerts, function($a, $b) {
            return $a->days_remaining <=> $b->days_remaining;
        });

        return $alerts;
    }
}
