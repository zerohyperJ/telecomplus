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
        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->string('service_code', 20)->unique()->nullable(); // Código único auto-generado
            $table->foreignId('contract_id')->constrained()->onDelete('cascade');
            $table->string('plan_name'); // Básico, Familiar, Premium
            $table->decimal('price', 8, 2); // Precio del plan
            $table->integer('mbps'); // Velocidad en Mbps (100, 250, 500)
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('services');
    }
};
