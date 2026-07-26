<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Apagar a tabela corrompida/incompleta (Seguro em ambiente de desenvolvimento)
        Schema::dropIfExists('consultation_types');

        // 2. Recriar com a estrutura 100% correta e completa
        Schema::create('consultation_types', function (Blueprint $table) {
            $table->id();
            $table->string('code', 20)->unique();          // Ex: CONSESP
            $table->string('name', 255);                   // Ex: Primeira Consulta - Especialidade (A COLUNA QUE FALTAVA)
            $table->string('category', 10)->default('A');  // Ex: A, B, C
            $table->decimal('base_price', 10, 2)->default(0.00); // Preço base
            $table->decimal('iva_percentage', 5, 2)->default(5.00); // IVA
            $table->boolean('is_active')->default(true);    // Estado
            $table->string('color', 20)->nullable();        // Cor para UI
            $table->text('description')->nullable();        // Descrição
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('consultation_types');
    }
};