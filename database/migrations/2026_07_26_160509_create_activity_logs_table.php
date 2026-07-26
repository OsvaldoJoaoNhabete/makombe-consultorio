<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('activity_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('action'); // ex: CREATE, UPDATE, DELETE, VIEW, LOGIN
            $table->string('model_type')->nullable(); // ex: App\Models\Consultation
            $table->unsignedBigInteger('model_id')->nullable();
            $table->text('description'); // Descrição legível: "Atualizou a consulta #123"
            $table->json('old_values')->nullable(); // Dados antes da alteração
            $table->json('new_values')->nullable(); // Dados após a alteração
            $table->string('ip_address')->nullable();
            $table->text('user_agent')->nullable();
            $table->timestamps();
            
            $table->index(['model_type', 'model_id']);
            $table->index('user_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('activity_logs');
    }
};