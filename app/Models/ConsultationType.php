<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ConsultationType extends Model
{
    use HasFactory;

    protected $table = 'consultation_types';

    /**
     * Os atributos que podem ser atribuídos em massa.
     */
    protected $fillable = [
        'code',
        'name',
        'category',
        'base_price',
        'iva_percentage',
        'is_active',
        'color',
        'description',
    ];

    /**
     * Os atributos que devem ser convertidos para tipos nativos.
     */
    protected $casts = [
        'base_price' => 'decimal:2',
        'iva_percentage' => 'decimal:2',
        'is_active' => 'boolean',
    ];
}