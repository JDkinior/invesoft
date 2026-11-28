<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * Uso: middleware(['role:admin_empresa,supervisor'])
     * Para requerir que el usuario tenga al menos uno de los roles listados
     */
    public function handle(Request $request, Closure $next, string $roles): Response
    {
        if (!auth()->check()) {
            return redirect('login');
        }

        $user = auth()->user();

        // Si no tiene empresa, rechazar
        if (!$user->company || !$user->company->is_active) {
            abort(403, 'Tu empresa no está activa.');
        }

        // Convertir los roles requeridos a array
        $requiredRoles = array_map('trim', explode(',', $roles));

        // Verificar si el usuario tiene al menos uno de los roles requeridos
        $hasRole = $user->roles()
            ->whereIn('name', $requiredRoles)
            ->where('company_id', $user->company_id)
            ->exists();

        if (!$hasRole) {
            abort(403, 'No tienes permisos para acceder a esta área. Se requiere uno de los siguientes roles: ' . implode(', ', $requiredRoles) . '.');
        }

        return $next($request);
    }
}

