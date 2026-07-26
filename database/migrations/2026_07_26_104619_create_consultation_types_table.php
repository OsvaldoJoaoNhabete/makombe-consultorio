<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('consultation_types', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique(); // Ex: CONSESP, CONSUCGL
            $table->string('name'); // Ex: Primeira Consulta - Especialidade
            $table->string('category')->default('A'); // Localização (A, B, C...)
            $table->decimal('base_price', 10, 2); // Preço base
            $table->decimal('iva_percentage', 5, 2)->default(5.00); // IVA %
            $table->boolean('is_active')->default(true);
            $table->string('color')->nullable(); // Cor para visualização
            $table->text('description')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('consultation_types');
    }
};