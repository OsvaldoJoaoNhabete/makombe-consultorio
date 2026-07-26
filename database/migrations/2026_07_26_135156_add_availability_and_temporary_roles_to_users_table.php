<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Disponibilidade (ex: "Seg-Sex: 08h-12h, 14h-17h")
            $table->text('availability')->nullable()->after('specialty_id');
            
            // Perfis temporários/adicionais (JSON array de roles, ex: ["Gerente", "Financeiro"])
            $table->json('temporary_roles')->nullable()->after('availability');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['availability', 'temporary_roles']);
        });
    }
};