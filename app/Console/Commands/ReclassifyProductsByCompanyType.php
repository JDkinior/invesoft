<?php

namespace App\Console\Commands;

use App\Models\Category;
use App\Models\Company;
use App\Models\Product;
use Illuminate\Console\Command;

class ReclassifyProductsByCompanyType extends Command
{
    protected $signature = 'inventory:reclassify-products {--company=* : Company IDs to process} {--dry-run : Preview changes without saving them}';

    protected $description = 'Create missing default categories and reclassify existing products by company type.';

    public function handle(): int
    {
        $companyIds = array_filter(array_map('intval', (array) $this->option('company')));

        $companiesQuery = Company::query();
        if (!empty($companyIds)) {
            $companiesQuery->whereIn('id', $companyIds);
        }

        $companies = $companiesQuery->orderBy('id')->get();
        if ($companies->isEmpty()) {
            $this->warn('No se encontraron empresas para procesar.');
            return self::SUCCESS;
        }

        $dryRun = (bool) $this->option('dry-run');
        $totalCategoriesCreated = 0;
        $totalProductsUpdated = 0;

        foreach ($companies as $company) {
            $type = $company->company_type ?: 'general';
            $defaultCategories = Company::defaultCategoriesForType($type);

            $this->line("Procesando empresa #{$company->id} {$company->name} ({$type})");

            $categoryMap = $this->ensureDefaultCategories($company, $defaultCategories, $dryRun, $totalCategoriesCreated);
            $products = Product::where('company_id', $company->id)->with('category')->orderBy('id')->get();

            foreach ($products as $product) {
                $targetCategory = $this->resolveTargetCategory($product, $categoryMap, $defaultCategories, $type);

                if (!$targetCategory || (int) $product->category_id === (int) $targetCategory->id) {
                    continue;
                }

                $oldCategoryName = $product->category->name ?? 'Sin categoría';
                $newCategoryName = $targetCategory->name;
                $this->line("  - {$product->name}: {$oldCategoryName} -> {$newCategoryName}");

                if (!$dryRun) {
                    $product->update(['category_id' => $targetCategory->id]);
                }

                $totalProductsUpdated++;
            }
        }

        $mode = $dryRun ? 'vista previa' : 'aplicado';
        $this->info("Proceso {$mode}. Categorías creadas: {$totalCategoriesCreated}. Productos reclasificados: {$totalProductsUpdated}.");

        return self::SUCCESS;
    }

    private function ensureDefaultCategories(Company $company, array $defaultCategories, bool $dryRun, int &$createdCount): array
    {
        $categoryMap = [];

        foreach ($defaultCategories as $categoryData) {
            $category = Category::where('company_id', $company->id)
                ->where('name', $categoryData['name'])
                ->first();

            if (!$category && !$dryRun) {
                $category = Category::create([
                    'company_id' => $company->id,
                    'name' => $categoryData['name'],
                    'description' => $categoryData['description'] ?? null,
                ]);
                $createdCount++;
            }

            if ($category) {
                $categoryMap[$this->normalize($category->name)] = $category;
            }
        }

        return $categoryMap;
    }

    private function resolveTargetCategory(Product $product, array $categoryMap, array $defaultCategories, string $companyType): ?Category
    {
        if ($product->category && $product->category->company_id === $product->company_id) {
            return $product->category;
        }

        $currentCategoryName = $product->category?->name;
        if ($currentCategoryName) {
            $currentCategoryKey = $this->normalize($currentCategoryName);
            if (isset($categoryMap[$currentCategoryKey])) {
                return $categoryMap[$currentCategoryKey];
            }
        }

        $matchedCategoryName = $this->matchCategoryName($product->name, $companyType) ?? ($defaultCategories[0]['name'] ?? null);
        if (!$matchedCategoryName) {
            return null;
        }

        $matchedKey = $this->normalize($matchedCategoryName);
        return $categoryMap[$matchedKey] ?? null;
    }

    private function matchCategoryName(string $productName, string $companyType): ?string
    {
        $text = $this->normalize($productName);

        $rules = match ($companyType) {
            'industrial' => [
                'Mantenimiento' => ['fluid', 'oil', 'lubric', 'hydraulic', 'mantenimiento'],
                'Repuestos' => ['bearing', 'repuesto', 'spare', 'gear', 'piece', 'rod'],
                'Embalaje' => ['pack', 'box', 'carton', 'embal', 'bag', 'empaque'],
                'Herramientas' => ['tool', 'herramient', 'drill', 'wrench', 'screwdriver'],
                'Producto Terminado' => ['finished', 'terminado', 'producto terminado'],
            ],
            'servicios' => [
                'Licencias' => ['license', 'licencia', 'software', 'saas', 'subscription', 'suscripcion'],
                'Equipos' => ['server', 'laptop', 'computer', 'pc', 'router', 'switch', 'equipo'],
                'Repuestos' => ['spare', 'repuesto', 'component', 'part'],
                'Consumibles' => ['paper', 'toner', 'ink', 'consum', 'insumo'],
            ],
            'alimentos' => [
                'Bebidas' => ['drink', 'water', 'juice', 'soda', 'bebida'],
                'Congelados' => ['frozen', 'ice', 'congel'],
                'Limpieza' => ['clean', 'soap', 'sanit', 'limpieza'],
                'Empaque' => ['pack', 'box', 'bag', 'envase', 'empaque'],
                'Perecederos' => ['meat', 'milk', 'fruit', 'veget', 'fresh', 'pereced'],
            ],
            'tecnologia' => [
                'Licencias' => ['license', 'licencia', 'software', 'key', 'subscription'],
                'Periféricos' => ['mouse', 'keyboard', 'monitor', 'headset', 'perifer'],
                'Redes' => ['router', 'switch', 'access point', 'network', 'red'],
                'Hardware' => ['cpu', 'laptop', 'pc', 'server', 'gpu', 'ram', 'ssd', 'motherboard', 'disk'],
                'Accesorios' => ['charger', 'cable', 'adapter', 'case', 'accesor'],
            ],
            default => [
                'Productos Generales' => ['product', 'item', 'general'],
                'Insumos' => ['insumo', 'supply', 'material'],
                'Repuestos' => ['repuesto', 'spare', 'part'],
                'Herramientas' => ['tool', 'herramient', 'equipment'],
                'Despacho' => ['pack', 'shipping', 'dispatch', 'envio', 'despacho'],
            ],
        };

        foreach ($rules as $categoryName => $keywords) {
            foreach ($keywords as $keyword) {
                if (str_contains($text, $this->normalize($keyword))) {
                    return $categoryName;
                }
            }
        }

        return null;
    }

    private function normalize(string $value): string
    {
        $value = mb_strtolower($value);
        $value = str_replace(['á', 'é', 'í', 'ó', 'ú', 'ü', 'ñ'], ['a', 'e', 'i', 'o', 'u', 'u', 'n'], $value);

        return preg_replace('/\s+/', ' ', trim($value)) ?? '';
    }
}
