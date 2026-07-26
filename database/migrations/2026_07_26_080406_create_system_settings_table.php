<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('system_settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->text('value')->nullable();
            $table->string('type')->default('string'); // string, number, boolean, json
            $table->text('description')->nullable();
            $table->timestamps();
        });

        // Inserir configurações padrão
        DB::table('system_settings')->insert([
            ['key' => 'doctor_percentage', 'value' => '70', 'type' => 'number', 'description' => 'Percentagem do médico na consulta (%)'],
            ['key' => 'clinic_percentage', 'value' => '30', 'type' => 'number', 'description' => 'Percentagem da clínica na consulta (%)'],
            ['key' => 'default_consultation_duration', 'value' => '20', 'type' => 'number', 'description' => 'Duração padrão da consulta em minutos'],
            ['key' => 'teleconsultation_enabled', 'value' => '1', 'type' => 'boolean', 'description' => 'Ativar teleconsultas'],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('system_settings');
    }
};