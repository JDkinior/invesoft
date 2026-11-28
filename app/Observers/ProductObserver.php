<?php

namespace App\Observers;

use App\Models\Product;
use App\Models\AuditLog;

class ProductObserver
{
    public function created(Product $product): void
    {
        AuditLog::create([
            'company_id' => $product->company_id,
            'user_id' => auth()->id() ?? null,
            'action' => 'Creación de Producto',
            'ip_address' => request()->ip(),
            'old_value' => null,
            'new_value' => null,
            'reason' => null,
            'details' => json_encode([ 'product_id' => $product->id, 'product_name' => $product->name ])
        ]);
    }

    public function updated(Product $product): void
    {
        $original = $product->getOriginal();
        $changes = $product->getChanges();

        AuditLog::create([
            'company_id' => $product->company_id,
            'user_id' => auth()->id() ?? null,
            'action' => 'Actualización de Producto',
            'ip_address' => request()->ip(),
            'old_value' => json_encode($original),
            'new_value' => json_encode($product->getAttributes()),
            'reason' => null,
            'details' => json_encode([ 'product_id' => $product->id, 'changes' => $changes ])
        ]);
    }

    public function deleted(Product $product): void
    {
        AuditLog::create([
            'company_id' => $product->company_id,
            'user_id' => auth()->id() ?? null,
            'action' => 'Eliminación de Producto',
            'ip_address' => request()->ip(),
            'old_value' => json_encode($product->getAttributes()),
            'new_value' => null,
            'reason' => null,
            'details' => json_encode([ 'product_id' => $product->id, 'product_name' => $product->name ])
        ]);
    }
}
