<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Company;
use App\Models\Category;
use App\Models\Product;
use App\Models\Movement;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $company = Company::firstOrCreate(
            ['email' => 'contacto@logistics.os'],
            ['name' => 'Logistics OS', 'company_type' => 'industrial', 'is_active' => true]
        );

        $admin = User::firstOrCreate(
            ['email' => 'admin@logistics.os'],
            ['name' => 'Admin User', 'password' => bcrypt('123'), 'role' => 'Admin', 'company_id' => $company->id]
        );

        if (!$admin->company_id) {
            $admin->update(['company_id' => $company->id]);
        }
        foreach (Company::defaultCategoriesForType($company->company_type) as $categoryData) {
            Category::firstOrCreate(
                ['company_id' => $company->id, 'name' => $categoryData['name']],
                ['description' => $categoryData['description'] ?? null]
            );
        }

        $repuestos = Category::where('company_id', $company->id)->where('name', 'Repuestos')->first();
        $mantenimiento = Category::where('company_id', $company->id)->where('name', 'Mantenimiento')->first();
        $prod1 = Product::create(['company_id' => $company->id, 'category_id' => $repuestos->id, 'name' => 'Industrial Bearings AX-9', 'stock_minimo' => 15, 'precio_compra' => 45]);
        $prod2 = Product::create(['company_id' => $company->id, 'category_id' => $mantenimiento->id, 'name' => 'Hydraulic Fluid 50L', 'stock_minimo' => 5, 'precio_compra' => 120]);

        // Entradas iniciales hace 30 días
        $this->seedMovement($prod1->id, $admin->id, 'entrada', 100, 'Inventario Inicial', 30);
        $this->seedMovement($prod2->id, $admin->id, 'entrada', 200, 'Inventario Inicial', 30);

        // Simulamos un alto nivel de 'salidas' del prod1 para disparar la alerta Naranja Neón (Riesgo Predictivo)
        $this->seedMovement($prod1->id, $admin->id, 'salida', 30, 'Despacho Planta', 20);
        $this->seedMovement($prod1->id, $admin->id, 'salida', 40, 'Despacho Planta', 10);
        $this->seedMovement($prod1->id, $admin->id, 'salida', 18, 'Despacho Extra', 2);
        
        // Prod 2 tiene stock sano
        $this->seedMovement($prod2->id, $admin->id, 'salida', 20, 'Venta regular', 5);
    }

    private function seedMovement($productId, $userId, $type, $qty, $reason, $daysAgo) {
        $date = Carbon::now()->subDays($daysAgo);
        $mov = Movement::create(['product_id' => $productId, 'user_id' => $userId, 'type' => $type, 'quantity' => $qty, 'reason' => $reason]);
        
        // Retrasamos la fecha en la BD para que el algoritmo histórico funcione
        DB::table('movements')->where('id', $mov->id)->update(['created_at' => $date]);
        DB::table('audit_logs')->orderByDesc('id')->take(1)->update(['created_at' => $date]);
    }
}
