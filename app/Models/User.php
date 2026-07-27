<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasFactory, Notifiable, HasRoles, SoftDeletes;

    /**
     * Os atributos que podem ser atribuídos em massa.
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'photo',
        'specialty_id',
        'availability',
        'temporary_roles',
        'is_active',
        'type',
    ];

    /**
     * Os atributos que devem ser ocultados para serialização.
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Os atributos que devem ser convertidos.
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'is_active' => 'boolean',
        'temporary_roles' => 'array',
    ];

    /**
     * Relacionamento: Utilizador pertence a uma Especialidade
     */
    public function specialty()
    {
        return $this->belongsTo(Specialty::class, 'specialty_id');
    }

    /**
     * Relacionamento: Utilizador tem muitas Consultas (como médico)
     */
    public function consultations()
    {
        return $this->hasMany(Consultation::class, 'doctor_id');
    }

    /**
     * Relacionamento: Utilizador tem muitas Consultas (como paciente)
     */
    public function patientConsultations()
    {
        return $this->hasMany(Consultation::class, 'patient_id');
    }

    /**
     * Relacionamento: Utilizador tem muitos Registos de Atividade
     */
    public function activities()
    {
        return $this->hasMany(ActivityLog::class, 'user_id');
    }

    /**
     * Scope: Apenas utilizadores ativos
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}