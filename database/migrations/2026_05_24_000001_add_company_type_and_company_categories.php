<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('companies', 'company_type')) {
            Schema::table('companies', function (Blueprint $table) {
                $table->string('company_type')->nullable()->after('name');
            });
        }

        if (!Schema::hasColumn('categories', 'company_id')) {
            Schema::table('categories', function (Blueprint $table) {
                $table->foreignId('company_id')->nullable()->after('id')->constrained('companies')->nullOnDelete();
            });
        }

        if (Schema::hasTable('categories')) {
            try {
                DB::statement('ALTER TABLE categories DROP INDEX categories_name_unique');
            } catch (\Throwable $e) {
                // Ignore if the index does not exist or was already removed.
            }

            try {
                DB::statement('CREATE UNIQUE INDEX categories_company_id_name_unique ON categories (company_id, name)');
            } catch (\Throwable $e) {
                // Ignore if the composite index already exists.
            }
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('categories')) {
            try {
                DB::statement('DROP INDEX categories_company_id_name_unique ON categories');
            } catch (\Throwable $e) {
                // Ignore if the index does not exist.
            }

            try {
                DB::statement('ALTER TABLE categories ADD UNIQUE categories_name_unique (name)');
            } catch (\Throwable $e) {
                // Ignore if the original index already exists.
            }

            if (Schema::hasColumn('categories', 'company_id')) {
                Schema::table('categories', function (Blueprint $table) {
                    $table->dropConstrainedForeignId('company_id');
                });
            }
        }

        if (Schema::hasColumn('companies', 'company_type')) {
            Schema::table('companies', function (Blueprint $table) {
                $table->dropColumn('company_type');
            });
        }
    }
};
