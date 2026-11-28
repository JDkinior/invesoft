<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Role extends Model
{
    protected $fillable = [
        'company_id',
        'name',
        'description',
        'permissions',
        'is_active',
    ];

    protected $casts = [
        'permissions' => 'array',
        'is_active' => 'boolean',
    ];

    /**
     * Relación: un rol pertenece a una empresa
     */
    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    /**
     * Relación: un rol tiene muchos usuarios
     */
    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'user_roles');
    }

    /**
     * Verificar si el rol tiene un permiso específico
     */
    public function hasPermission(string $permission): bool
    {
        return in_array($permission, $this->permissions ?? []);
    }

    /**
     * Agregar un permiso al rol
     */
    public function addPermission(string $permission): self
    {
        $permissions = $this->permissions ?? [];
        if (!in_array($permission, $permissions)) {
            $permissions[] = $permission;
            $this->permissions = $permissions;
        }
        return $this;
    }

    /**
     * Remover un permiso del rol
     */
    public function removePermission(string $permission): self
    {
        $permissions = $this->permissions ?? [];
        $this->permissions = array_filter($permissions, fn($p) => $p !== $permission);
        return $this;
    }

    /**
     * Obtener roles por defecto para una empresa
     */
    public static function getDefaultRoles(Company $company)
    {
        return [
            [
                'name' => 'admin_empresa',
                'description' => 'Acceso total: gestión de usuarios, reportes, auditoría, inventario',
                'permissions' => [
                    'manage_users',
                    'manage_roles',
                    'view_audit',
                    'manage_inventory',
                    'manage_purchases',
                    'view_analytics',
                    'manage_dashboard',
                ],
            ],
            [
                'name' => 'supervisor',
                'description' => 'Gestión de inventario y órdenes, sin acceso a auditoría',
                'permissions' => [
                    'manage_inventory',
                    'manage_purchases',
                    'view_dashboard',
                ],
            ],
            [
                'name' => 'almacenista',
                'description' => 'Solo entrada/salida de inventario y visualización de órdenes',
                'permissions' => [
                    'create_movement',
                    'view_inventory',
                    'view_purchases',
                    'view_dashboard',
                ],
            ],
            [
                'name' => 'viewer',
                'description' => 'Solo lectura de inventario y reportes',
                'permissions' => [
                    'view_inventory',
                    'view_dashboard',
                    'view_reports',
                ],
            ],
        ];
    }
}
