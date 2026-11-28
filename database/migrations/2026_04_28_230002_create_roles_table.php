<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('roles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained()->onDelete('cascade');
            $table->string('name'); // admin_empresa, supervisor, almacenista, viewer
            $table->text('description')->nullable();
            $table->json('permissions')->default('[]'); // Permisos en formato JSON
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            // Un rol único por nombre y empresa
            $table->unique(['company_id', 'name']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('roles');
    }
};
