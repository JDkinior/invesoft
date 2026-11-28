<?php

namespace App\Observers;

use App\Models\Movement;
use App\Models\AuditLog;
use Illuminate\Support\Facades\DB;

class MovementObserver
{
    /**
     * Handle the Movement "created" event.
     */
    public function created(Movement $movement): void
    {
        DB::transaction(function () use ($movement) {
            $product = $movement->product()->lockForUpdate()->first();
            $oldStock = $product->stock;
            $newStock = $oldStock;

            if ($movement->type === 'entrada') {
                $newStock += $movement->quantity;
            } elseif ($movement->type === 'salida') {
                $newStock -= $movement->quantity;
            } elseif ($movement->type === 'ajuste') {
                // En modo ajuste, quantity representa el stock exacto real contado, o diferencia. 
                // Asumiremos que representa la diferencia de inventario para sumarla (si es positivo o negativo)
                $newStock += $movement->quantity; 
            }

            // Actualizar stock
            $product->update(['stock' => $newStock]);

            // Crear log inmutable
            AuditLog::create([
                'company_id' => $product->company_id,
                'user_id' => $movement->user_id ?? auth()->id(),
                'action' => ucfirst($movement->type) . ' de Mercancía',
                'ip_address' => request()->ip(),
                'old_value' => $oldStock,
                'new_value' => $newStock,
                'reason' => $movement->reason,
                'details' => json_encode(['product_name' => $product->name, 'quantity_moved' => $movement->quantity])
            ]);
        });
    }

    /**
     * Handle the Movement "updated" event.
     */
    public function updated(Movement $movement): void
    {
        //
    }

    /**
     * Handle the Movement "deleted" event.
     */
    public function deleted(Movement $movement): void
    {
        //
    }

    /**
     * Handle the Movement "restored" event.
     */
    public function restored(Movement $movement): void
    {
        //
    }

    /**
     * Handle the Movement "force deleted" event.
     */
    public function forceDeleted(Movement $movement): void
    {
        //
    }
}
