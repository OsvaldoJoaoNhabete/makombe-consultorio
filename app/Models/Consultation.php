<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Consultation extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * Os atributos que podem ser atribuídos em massa.
     */
    protected $fillable = [
        'patient_id',
        'doctor_id',
        'consultation_type_id', // <-- Adicionado para o Tipo de Consulta
        'specialty_id',
        'scheduled_at',
        'type',
        'is_urgent',
        'payment_method',
        'payment_provider',
        'payment_reference',
        'total_amount',
        'notes',
        'home_visit_address',
        'location',
        'status',
        'payment_status',
        'payment_confirmed',
        'payment_confirmed_at',
        'payment_confirmed_by',
        'teleconsultation_authorized',
        'teleconsultation_authorized_at',
        'teleconsultation_authorized_by',
        'teleconsultation_started_at',
        'teleconsultation_ended_at',
        'teleconsultation_duration_minutes',
        'teleconsultation_status',
        'created_by',
        'prescription',
        'clinical_notes',
        'diagnosis',
        'observations',
    ];

    /**
     * Os atributos que devem ser convertidos para tipos nativos.
     */
    protected $casts = [
        'scheduled_at' => 'datetime',
        'is_urgent' => 'boolean',
        'payment_confirmed' => 'boolean',
        'payment_confirmed_at' => 'datetime',
        'teleconsultation_authorized' => 'boolean',
        'teleconsultation_authorized_at' => 'datetime',
        'teleconsultation_started_at' => 'datetime',
        'teleconsultation_ended_at' => 'datetime',
        'total_amount' => 'decimal:2',
    ];

    // ==========================================
    // RELACIONAMENTOS
    // ==========================================

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    public function doctor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'doctor_id');
    }

    public function specialty(): BelongsTo
    {
        return $this->belongsTo(Specialty::class);
    }

    public function insurance(): BelongsTo
    {
        return $this->belongsTo(Insurance::class);
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Relação com o Tipo de Consulta (RESOLVE O ERRO)
     */
    public function consultationType(): BelongsTo
    {
        return $this->belongsTo(ConsultationType::class, 'consultation_type_id');
    }

    /**
     * Relação com o utilizador que confirmou o pagamento
     */
    public function paymentConfirmedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'payment_confirmed_by');
    }

    /**
     * Relação com a avaliação da consulta
     */
    public function rating(): HasOne
    {
        return $this->hasOne(ConsultationRating::class, 'consultation_id');
    }
}