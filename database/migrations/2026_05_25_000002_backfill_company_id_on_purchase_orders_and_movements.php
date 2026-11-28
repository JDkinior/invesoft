<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Backfill purchase_orders from products
        if (Schema::hasTable('purchase_orders') && Schema::hasTable('products')) {
            // Use raw SQL for cross-table update (works on MySQL). If using other DB, fallback to query builder loop.
            try {
                DB::statement(<<<'SQL'
                    UPDATE purchase_orders p
                    JOIN products pr ON p.product_id = pr.id
                    SET p.company_id = pr.company_id
                    WHERE p.company_id IS NULL
                SQL
                );
            } catch (\Exception $e) {
                // Fallback: iterate in PHP
                $rows = DB::table('purchase_orders')->whereNull('company_id')->select('id','product_id')->get();
                foreach ($rows as $r) {
                    $company = DB::table('products')->where('id', $r->product_id)->value('company_id');
                    if ($company) {
                        DB::table('purchase_orders')->where('id', $r->id)->update(['company_id' => $company]);
                    }
                }
            }
        }

        // Backfill movements from products
        if (Schema::hasTable('movements') && Schema::hasTable('products')) {
            try {
                DB::statement(<<<'SQL'
                    UPDATE movements m
                    JOIN products pr ON m.product_id = pr.id
                    SET m.company_id = pr.company_id
                    WHERE m.company_id IS NULL
                SQL
                );
            } catch (\Exception $e) {
                $rows = DB::table('movements')->whereNull('company_id')->select('id','product_id')->get();
                foreach ($rows as $r) {
                    $company = DB::table('products')->where('id', $r->product_id)->value('company_id');
                    if ($company) {
                        DB::table('movements')->where('id', $r->id)->update(['company_id' => $company]);
                    }
                }
            }
        }
    }

    public function down(): void
    {
        // noop: don't remove backfilled data
    }
};
