<?php

namespace Database\Seeders;

use App\Models\ConsultationType;
use Illuminate\Database\Seeder;

class ConsultationTypeSeeder extends Seeder
{
    public function run(): void
    {
        $types = [
            ['code' => 'CONSESP', 'name' => 'Primeira Consulta - Especialidade', 'category' => 'A', 'base_price' => 2500.00, 'iva_percentage' => 5.00, 'color' => '#FFD700'],
            ['code' => 'CONSUCGL', 'name' => 'Consulta de Clínica Geral', 'category' => 'A', 'base_price' => 1800.00, 'iva_percentage' => 5.00, 'color' => '#32CD32'],
            ['code' => 'CONSUR', 'name' => 'Consulta Urgente', 'category' => 'A', 'base_price' => 3500.00, 'iva_percentage' => 5.00, 'color' => '#FF6347'],
            ['code' => 'CONTFT', 'name' => 'Primeira Consulta - Terapia da Fala', 'category' => 'A', 'base_price' => 3000.00, 'iva_percentage' => 5.00, 'color' => '#FF1493'],
            ['code' => 'CONTFTST', 'name' => 'Terapia da Fala - Sessões Terapêuticas', 'category' => 'A', 'base_price' => 2000.00, 'iva_percentage' => 5.00, 'color' => '#FF69B4'],
            ['code' => 'CONTOC', 'name' => 'Primeira Consulta - Terapia Ocupacional', 'category' => 'A', 'base_price' => 3400.00, 'iva_percentage' => 5.00, 'color' => '#8A2BE2'],
            ['code' => 'CONTOCST', 'name' => 'Terapia Ocupacional - Sessões Terapêuticas', 'category' => 'A', 'base_price' => 2400.00, 'iva_percentage' => 5.00, 'color' => '#EE82EE'],
            ['code' => 'CONSOCP', 'name' => 'Medicina Ocupacional - Consulta', 'category' => 'A', 'base_price' => 2000.00, 'iva_percentage' => 5.00, 'color' => '#FFA500'],
        ];

        foreach ($types as $type) {
            ConsultationType::create($type);
        }
    }
}