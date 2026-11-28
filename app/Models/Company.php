<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class Company extends Model
{
    protected $fillable = [
        'name',
        'company_type',
        'email',
        'phone',
        'address',
        'city',
        'state',
        'postal_code',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    /**
     * Relación: una empresa tiene muchos usuarios
     */
    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    /**
     * Relación: una empresa tiene muchos roles
     */
    public function roles(): HasMany
    {
        return $this->hasMany(Role::class);
    }

    /**
     * Relación: una empresa tiene muchos productos a través de los productos
     */
    public function products(): HasManyThrough
    {
        return $this->hasManyThrough(
            Product::class,
            User::class,
            'company_id',
            'id'
        );
    }

    /**
     * Obtener el usuario admin de la empresa
     */
    public function adminUser()
    {
        return $this->users()
            ->whereHas('roles', function ($query) {
                $query->where('name', 'admin_empresa');
            })
            ->first();
    }

    /**
     * Verificar si la empresa está activa
     */
    public function isActive(): bool
    {
        return $this->is_active;
    }

    public static function companyTypes(): array
    {
        return [
            'comercial' => 'Comercial / Retail',
            'industrial' => 'Industrial / Manufactura',
            'servicios' => 'Servicios',
            'alimentos' => 'Alimentos y Bebidas',
            'tecnologia' => 'Tecnología',
        ];
    }

    public static function defaultCategoriesForType(?string $companyType): array
    {
        return match ($companyType) {
            'industrial' => [
                ['name' => 'Materias Primas', 'description' => 'Insumos base para producción.'],
                ['name' => 'Repuestos', 'description' => 'Piezas y componentes de reemplazo.'],
                ['name' => 'Mantenimiento', 'description' => 'Elementos para operación y mantenimiento.'],
                ['name' => 'Embalaje', 'description' => 'Materiales para empaque y despacho.'],
                ['name' => 'Producto Terminado', 'description' => 'Productos listos para venta o distribución.'],
                ['name' => 'Herramientas', 'description' => 'Herramientas y equipos de soporte.'],
            ],
            'servicios' => [
                ['name' => 'Consumibles', 'description' => 'Materiales de uso frecuente.'],
                ['name' => 'Equipos', 'description' => 'Equipos principales de operación.'],
                ['name' => 'Herramientas', 'description' => 'Herramientas de trabajo y soporte.'],
                ['name' => 'Licencias', 'description' => 'Licencias, suscripciones y software.'],
                ['name' => 'Repuestos', 'description' => 'Reemplazos y componentes de soporte.'],
                ['name' => 'Insumos', 'description' => 'Materiales necesarios para prestar el servicio.'],
            ],
            'alimentos' => [
                ['name' => 'Perecederos', 'description' => 'Productos con fecha de caducidad corta.'],
                ['name' => 'No Perecederos', 'description' => 'Productos de larga duración.'],
                ['name' => 'Bebidas', 'description' => 'Líquidos y bebidas listas para venta.'],
                ['name' => 'Congelados', 'description' => 'Productos refrigerados o congelados.'],
                ['name' => 'Empaque', 'description' => 'Envases, bolsas y material de despacho.'],
                ['name' => 'Limpieza', 'description' => 'Productos de aseo e higiene.'],
            ],
            'tecnologia' => [
                ['name' => 'Hardware', 'description' => 'Equipos y componentes físicos.'],
                ['name' => 'Periféricos', 'description' => 'Teclados, mouse, pantallas y accesorios.'],
                ['name' => 'Redes', 'description' => 'Equipos e insumos de conectividad.'],
                ['name' => 'Licencias', 'description' => 'Software y licenciamiento.'],
                ['name' => 'Accesorios', 'description' => 'Accesorios tecnológicos y complementos.'],
                ['name' => 'Repuestos', 'description' => 'Partes y reemplazos para equipos.'],
            ],
            default => [
                ['name' => 'Productos Generales', 'description' => 'Categoría base para productos.'],
                ['name' => 'Insumos', 'description' => 'Materiales de consumo y abastecimiento.'],
                ['name' => 'Repuestos', 'description' => 'Piezas y componentes de reposición.'],
                ['name' => 'Herramientas', 'description' => 'Herramientas de operación.'],
                ['name' => 'Despacho', 'description' => 'Materiales y productos listos para envío.'],
            ],
        };
    }
}
