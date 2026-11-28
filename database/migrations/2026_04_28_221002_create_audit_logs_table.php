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
        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('action'); // Ej: Stock Dispatched, Audit Completed
            $table->string('ip_address')->nullable();
            $table->integer('old_value')->nullable();
            $table->integer('new_value')->nullable();
            $table->string('reason')->nullable();
            $table->string('details')->nullable(); // Para almacenar metadata extra
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('audit_logs');
    }
};
