<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AuditLog extends Model
{
    protected $fillable = ['company_id', 'user_id', 'action', 'ip_address', 'old_value', 'new_value', 'reason', 'details'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getDetailsDataAttribute(): array
    {
        $decoded = json_decode((string) $this->details, true);

        return is_array($decoded) ? $decoded : [];
    }

    public function getDetailsSummaryAttribute(): string
    {
        $details = $this->details_data;
        $action = strtolower((string) $this->action);

        if (str_contains($action, 'creación de producto')) {
            $productName = $details['product_name'] ?? 'Producto';
            $productId = $details['product_id'] ?? 'N/A';

            return "Producto creado: {$productName} (SKU {$productId})";
        }

        if (str_contains($action, 'actualización de producto')) {
            $changes = $details['changes'] ?? [];
            $changedFields = is_array($changes) ? array_values(array_diff(array_keys($changes), ['updated_at'])) : [];
            $fieldLabel = $changedFields ? implode(', ', $changedFields) : 'sin cambios detectados';
            $productId = $details['product_id'] ?? 'N/A';

            return "Producto actualizado: SKU {$productId} · Campos: {$fieldLabel}";
        }

        if (str_contains($action, 'eliminación de producto')) {
            $productName = $details['product_name'] ?? 'Producto';
            $productId = $details['product_id'] ?? 'N/A';

            return "Producto eliminado: {$productName} (SKU {$productId})";
        }

        if (isset($details['quantity_moved'], $details['product_name'])) {
            return $details['quantity_moved'] . 'x ' . $details['product_name'];
        }

        if ($this->reason) {
            return $this->reason;
        }

        return $this->details ?: 'Sin detalles';
    }
}
