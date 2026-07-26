<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('consultation_types', function (Blueprint $table) {
            // Adiciona a coluna sem depender de outras colunas existirem
            if (!Schema::hasColumn('consultation_types', 'is_active')) {
                $table->boolean('is_active')->default(true);
            }
        });
    }

    public function down(): void
    {
        Schema::table('consultation_types', function (Blueprint $table) {
            $table->dropColumn('is_active');
        });
    }
};