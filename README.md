# Invesoft — Plataforma Web de Control de Inventarios y Auditoría

Sistema web empresarial desarrollado con **Laravel 12 (PHP 8.2)** bajo arquitectura **MVC**, diseñado para gestionar inventarios, órdenes de compra (*procurement*), control de usuarios por roles (RBAC) y trazabilidad completa mediante auditoría de operaciones.

---

## Módulos Principales

- **Gestión de Inventario (`/inventory`):** Registro, edición, búsqueda, filtros por categoría, control de stock en tiempo real y eliminación auditada de productos.
- **Órdenes de Compra / Procurement (`/procurement`):** Creación y edición de órdenes con cálculo automático de totales, flujo de estados (*Pendiente, Recibida, Cancelada*) y actualización automática del stock al marcar como recibida.
- **Gestión de Usuarios y Roles (`/users`):** Administración exclusiva para administradores de empresa: creación de cuentas, asignación de roles (Administrador / Usuario regular), activación/desactivación e invitaciones por correo.
- **Auditoría y Trazabilidad (`/audits`):** Registro automático de cada acción en el sistema (usuario, fecha/hora, operación, objeto afectado y valores antes/después) con filtros avanzados y exportación a **CSV / Excel**.
- **Analítica Operativa (`/analytics`):** Indicadores clave de rendimiento de inventario, gastos en compras, rotación de productos y alertas de bajo stock.

---

## Seguridad Implementada

- Autenticación de usuarios con **verificación obligatoria de correo electrónico**.
- Autorización y control de acceso basado en roles (**RBAC**) mediante *middlewares* de protección en rutas administrativas.
- Validación de datos en backend con Eloquent ORM y migraciones versionadas.
- Registro inmutable de auditoría para cumplimiento y control interno.

---

## Stack Tecnológico

- **Backend:** Laravel 12 · PHP 8.2
- **Frontend:** Plantillas Blade · JavaScript · Vite
- **Base de datos:** MySQL / SQLite
- **Reportes:** `barryvdh/laravel-dompdf` (PDF) · Exportación CSV/Excel

---

## Instalación Local

```bash
git clone https://github.com/JDkinior/invesoft.git
cd invesoft
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
npm install && npm run build
php artisan serve
```

---

## Autor

**Jorge Eliecer Delgado Cortés**  
GitHub: [@JDkinior](https://github.com/JDkinior) · Portafolio: [jdkinior.github.io](https://jdkinior.github.io/)
