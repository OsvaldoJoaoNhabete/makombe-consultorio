<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('consultations', function (Blueprint $table) {
            // 1. Remover a coluna ENUM antiga que está a causar o erro
            $table->dropColumn('payment_method');
            
            // 2. Adicionar a coluna novamente como STRING (VARCHAR), que aceita 'numerario', 'mobile_money', etc.
            $table->string('payment_method', 50)->default('numerario')->after('payment_status');
        });
    }

    public function down(): void
    {
        Schema::table('consultations', function (Blueprint $table) {
            // Reverter para o estado anterior (caso seja necessário)
            $table->dropColumn('payment_method');
            $table->enum('payment_method', ['dinheiro', 'tpv_multicaixa', 'transferencia', 'seguro'])
                  ->default('dinheiro')
                  ->after('payment_status');
        });
    }
};