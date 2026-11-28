<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Company;
use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class CompanyRoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Crear empresa de prueba
        $company = Company::create([
            'name' => 'Empresa Prueba',
            'email' => 'empresa@prueba.com',
            'phone' => '+57 300 123 4567',
            'address' => 'Calle 123 #45-67',
            'city' => 'Bogotá',
            'state' => 'Cundinamarca',
            'postal_code' => '110111',
            'is_active' => true,
        ]);

        // Crear roles por defecto
        $roles = Role::getDefaultRoles($company);
        $roleObjects = [];

        foreach ($roles as $roleData) {
            $role = Role::create([
                'company_id' => $company->id,
                'name' => $roleData['name'],
                'description' => $roleData['description'],
                'permissions' => $roleData['permissions'],
                'is_active' => true,
            ]);
            $roleObjects[$roleData['name']] = $role;
        }

        // Crear usuario admin para la empresa
        $adminUser = User::create([
            'company_id' => $company->id,
            'name' => 'Admin Prueba',
            'email' => 'admin@prueba.com',
            'email_verified_at' => now(),
            'password' => Hash::make('password123'),
            'role' => 'admin_empresa',
        ]);

        // Asignar rol admin_empresa
        $adminUser->roles()->attach($roleObjects['admin_empresa']->id);

        // Crear otros usuarios de prueba
        $supervisorUser = User::create([
            'company_id' => $company->id,
            'name' => 'Supervisor Prueba',
            'email' => 'supervisor@prueba.com',
            'email_verified_at' => now(),
            'password' => Hash::make('password123'),
            'role' => 'supervisor',
        ]);
        $supervisorUser->roles()->attach($roleObjects['supervisor']->id);

        $almacenistaUser = User::create([
            'company_id' => $company->id,
            'name' => 'Almacenista Prueba',
            'email' => 'almacenista@prueba.com',
            'email_verified_at' => now(),
            'password' => Hash::make('password123'),
            'role' => 'almacenista',
        ]);
        $almacenistaUser->roles()->attach($roleObjects['almacenista']->id);

        $viewerUser = User::create([
            'company_id' => $company->id,
            'name' => 'Viewer Prueba',
            'email' => 'viewer@prueba.com',
            'email_verified_at' => now(),
            'password' => Hash::make('password123'),
            'role' => 'viewer',
        ]);
        $viewerUser->roles()->attach($roleObjects['viewer']->id);

        // Crear algunas categorías y productos de prueba
        $electronics = \App\Models\Category::create([
            'name' => 'Electrónica',
            'description' => 'Productos electrónicos'
        ]);

        $tools = \App\Models\Category::create([
            'name' => 'Herramientas',
            'description' => 'Herramientas varias'
        ]);

        // Crear productos
        \App\Models\Product::create([
            'company_id' => $company->id,
            'category_id' => $electronics->id,
            'name' => 'Laptop',
            'stock' => 5,
            'stock_minimo' => 2,
            'precio_compra' => 1200.00
        ]);

        \App\Models\Product::create([
            'company_id' => $company->id,
            'category_id' => $electronics->id,
            'name' => 'Monitor',
            'stock' => 10,
            'stock_minimo' => 3,
            'precio_compra' => 300.00
        ]);

        \App\Models\Product::create([
            'company_id' => $company->id,
            'category_id' => $tools->id,
            'name' => 'Destornillador',
            'stock' => 50,
            'stock_minimo' => 10,
            'precio_compra' => 5.00
        ]);

        echo "Empresa, roles y usuarios de prueba creados exitosamente.\n";
        echo "Empresa: {$company->name}\n";
        echo "Admin: admin@prueba.com / password123\n";
        echo "Supervisor: supervisor@prueba.com / password123\n";
        echo "Almacenista: almacenista@prueba.com / password123\n";
        echo "Viewer: viewer@prueba.com / password123\n";
    }
}
