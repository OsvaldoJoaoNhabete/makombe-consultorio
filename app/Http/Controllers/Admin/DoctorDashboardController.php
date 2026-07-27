<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Consultation;
use App\Models\Patient;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class DoctorDashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $today = Carbon::today();
        $currentMonth = Carbon::now()->month;
        $currentYear = Carbon::now()->year;

        // Estatísticas INDIVIDUAIS do Médico
        $stats = [
            'consultas_hoje' => Consultation::where('doctor_id', $user->id)
                ->whereDate('scheduled_at', $today)->count(),
            
            'total_consultas' => Consultation::where('doctor_id', $user->id)->count(),

            'meus_pacientes' => Consultation::where('doctor_id', $user->id)
                ->distinct('patient_id')->count('patient_id'),

            'receita_mensal' => Consultation::where('doctor_id', $user->id)
                ->where('payment_confirmed', true)
                ->whereMonth('scheduled_at', $currentMonth)
                ->whereYear('scheduled_at', $currentYear)
                ->sum('total_amount'),
        ];

        // Próximas consultas
        $upcomingConsultations = Consultation::where('doctor_id', $user->id)
            ->whereIn('status', ['agendada', 'confirmada'])
            ->whereDate('scheduled_at', '>=', $today)
            ->with(['patient', 'specialty'])
            ->orderBy('scheduled_at', 'asc')
            ->limit(5)
            ->get();

        // Disponibilidade Semanal (extraída do campo availability do user)
        $availability = $this->parseAvailability($user->availability ?? null);

        return view('admin.doctor.dashboard', compact('user', 'stats', 'upcomingConsultations', 'availability'));
    }

    /**
     * Parse da disponibilidade semanal
     * Formato esperado: "Seg-Sex: 08h-12h, 14h-17h" ou JSON
     */
    private function parseAvailability(?string $availability): array
    {
        if (!$availability) {
            return [
                'Segunda' => 'Não definido',
                'Terça' => 'Não definido',
                'Quarta' => 'Não definido',
                'Quinta' => 'Não definido',
                'Sexta' => 'Não definido',
                'Sábado' => 'Não definido',
                'Domingo' => 'Fechado',
            ];
        }

        // Se for JSON
        if (is_string($availability) && json_decode($availability, true)) {
            return json_decode($availability, true);
        }

        // Formato simples: "Seg-Sex: 08h-12h, 14h-17h"
        $days = [
            'Segunda' => 'Não definido',
            'Terça' => 'Não definido',
            'Quarta' => 'Não definido',
            'Quinta' => 'Não definido',
            'Sexta' => 'Não definido',
            'Sábado' => 'Fechado',
            'Domingo' => 'Fechado',
        ];

        // Tentar extrair horário genérico
        if (preg_match('/(\d{2}h-\d{2}h)/', $availability, $matches)) {
            $hours = $matches[1];
            return [
                'Segunda' => $hours,
                'Terça' => $hours,
                'Quarta' => $hours,
                'Quinta' => $hours,
                'Sexta' => $hours,
                'Sábado' => 'Fechado',
                'Domingo' => 'Fechado',
            ];
        }

        return $days;
    }

    public function show($id)
    {
        $consultation = Consultation::where('doctor_id', Auth::id())
            ->with(['patient', 'specialty'])
            ->findOrFail($id);
            
        return view('admin.doctor.consultation-show', compact('consultation'));
    }
}