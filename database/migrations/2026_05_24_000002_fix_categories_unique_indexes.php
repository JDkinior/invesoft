<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        try {
            DB::statement('DROP INDEX IF EXISTS categories_name_unique');
        } catch (\Throwable $e) {
            // Ignore if the index is already gone.
        }

        try {
            DB::statement('CREATE UNIQUE INDEX IF NOT EXISTS categories_company_id_name_unique ON categories (company_id, name)');
        } catch (\Throwable $e) {
            // Ignore if the composite index already exists.
        }
    }

    public function down(): void
    {
        try {
            DB::statement('DROP INDEX IF EXISTS categories_company_id_name_unique');
        } catch (\Throwable $e) {
            // Ignore if the index is already gone.
        }

        try {
            DB::statement('CREATE UNIQUE INDEX IF NOT EXISTS categories_name_unique ON categories (name)');
        } catch (\Throwable $e) {
            // Ignore if the original index already exists.
        }
    }
};
