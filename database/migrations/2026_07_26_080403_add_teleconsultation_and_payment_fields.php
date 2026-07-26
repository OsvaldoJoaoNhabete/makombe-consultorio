<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('consultations', function (Blueprint $table) {
            // Confirmação de pagamento
            $table->boolean('payment_confirmed')->default(false)->after('payment_status');
            $table->timestamp('payment_confirmed_at')->nullable()->after('payment_confirmed');
            $table->foreignId('payment_confirmed_by')->nullable()->after('payment_confirmed_at');
            
            // Teleconsulta
            $table->boolean('teleconsultation_authorized')->default(false)->after('location');
            $table->timestamp('teleconsultation_authorized_at')->nullable()->after('teleconsultation_authorized');
            $table->foreignId('teleconsultation_authorized_by')->nullable()->after('teleconsultation_authorized_at');
            $table->timestamp('teleconsultation_started_at')->nullable()->after('teleconsultation_authorized_by');
            $table->timestamp('teleconsultation_ended_at')->nullable()->after('teleconsultation_started_at');
            $table->integer('teleconsultation_duration_minutes')->nullable()->after('teleconsultation_ended_at');
            $table->string('teleconsultation_status')->default('pendente')->after('teleconsultation_duration_minutes'); // pendente, autorizada, em_andamento, concluida
        });
    }

    public function down(): void
    {
        Schema::table('consultations', function (Blueprint $table) {
            $table->dropColumn([
                'payment_confirmed', 'payment_confirmed_at', 'payment_confirmed_by',
                'teleconsultation_authorized', 'teleconsultation_authorized_at', 'teleconsultation_authorized_by',
                'teleconsultation_started_at', 'teleconsultation_ended_at', 'teleconsultation_duration_minutes',
                'teleconsultation_status'
            ]);
        });
    }
};