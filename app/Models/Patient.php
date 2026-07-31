<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Patient extends Model
{
    use HasFactory;

    protected $fillable = [
        'full_name',  // ✅ CORRETO: full_name em vez de name
        'phone',
        'email',
        'nid',
        'birth_date',
        'gender',
        'address',
        'photo_path',
        'id_number',
        'user_id',
    ];

    protected $casts = [
        'birth_date' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function consultations()
    {
        return $this->hasMany(Consultation::class);
    }

    public function quotes()
    {
        return $this->hasMany(Quote::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function getFullNameAttribute()
    {
        return $this->attributes['full_name'] ?? 'Paciente';
    }

    public function getPhotoUrlAttribute()
    {
        return $this->photo_path 
            ? asset('storage/' . $this->photo_path)
            : 'https://ui-avatars.com/api/?name=' . urlencode($this->full_name ?? 'P') . '&background=6d28d9&color=fff';
    }
}