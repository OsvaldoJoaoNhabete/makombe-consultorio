<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Consultation;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ManagerialReportsController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        // Query base - Filtra por médico se for Médico/Enfermeiro
        $query = Consultation::query();
        if ($user->hasRole('Medico|Enfermeiro')) {
            $query->where('doctor_id', $user->id);
        }

        // Dados gerais
        $totalConsultas = (int) $query->count();
        $totalPacientes = (int) (clone $query)->distinct('patient_id')->count('patient_id');
        $receitaTotal = (float) (clone $query)->where('payment_confirmed', true)->sum('total_amount');
        
        // Consultas por estado
        $consultasPorEstado = (clone $query)
            ->select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->get();

        // Consultas por tipo (presencial, teleconsulta, domicilio)
        $consultasPorTipo = (clone $query)
            ->select('type', DB::raw('count(*) as total'))
            ->groupBy('type')
            ->get();

        // Consultas por médico (apenas para Admin/Gerente)
        $consultasPorMedico = [];
        if ($user->hasRole('Administrador|Gerente')) {
            $consultasPorMedico = Consultation::query()
                ->select('doctor_id', DB::raw('count(*) as total'))
                ->groupBy('doctor_id')
                ->with('doctor')
                ->get();
        }

        // Receita mensal dos últimos 12 meses
        $receitaMensal = [];
        for ($i = 11; $i >= 0; $i--) {
            $mes = Carbon::now()->subMonths($i);
            $mesQuery = (clone $query)
                ->where('payment_confirmed', true)
                ->whereMonth('scheduled_at', $mes->month)
                ->whereYear('scheduled_at', $mes->year);
            
            $receitaMensal[] = [
                'mes' => $mes->format('M/Y'),
                'mes_numero' => $mes->month,
                'ano' => $mes->year,
                'receita' => (float) $mesQuery->sum('total_amount'),
                'consultas' => (int) $mesQuery->count(),
            ];
        }

        // Top 10 pacientes mais atendidos
        $topPacientes = (clone $query)
            ->select('patient_id', DB::raw('count(*) as total'), DB::raw('SUM(total_amount) as valor_total'))
            ->groupBy('patient_id')
            ->orderByDesc('total')
            ->limit(10)
            ->with(['patient'])
            ->get();

        // Top 5 especialidades mais procuradas
        $topEspecialidades = (clone $query)
            ->select('specialty_id', DB::raw('count(*) as total'))
            ->groupBy('specialty_id')
            ->orderByDesc('total')
            ->limit(5)
            ->with('specialty')
            ->get();

        // Taxa de conversão (concluídas vs agendadas/confirmadas)
        $totalAgendadas = (int) (clone $query)->whereIn('status', ['agendada', 'confirmada'])->count();
        $totalConcluidas = (int) (clone $query)->where('status', 'concluida')->count();
        $taxaConclusao = $totalAgendadas > 0 ? round(($totalConcluidas / $totalAgendadas) * 100, 2) : 0;

        // Médicos ativos com contagem de consultas do mês (USANDO QUERY DIRETA)
        $medicosAtivos = [];
        if ($user->hasRole('Administrador|Gerente')) {
            $medicosAtivos = User::role('Medico')
                ->where('is_active', true)
                ->orderBy('name')
                ->get()
                ->map(function ($medico) {
                    // Query direta em vez de withCount para evitar erro de relacionamento
                    $count = Consultation::where('doctor_id', $medico->id)
                        ->whereMonth('scheduled_at', now()->month)
                        ->whereYear('scheduled_at', now()->year)
                        ->count();
                    
                    $medico->consultations_count = $count;
                    return $medico;
                })
                ->sortByDesc('consultations_count')
                ->values();
        }

        // Estatísticas de urgência
        $consultasUrgentes = (int) (clone $query)->where('is_urgent', true)->count();
        $taxaUrgencia = $totalConsultas > 0 ? round(($consultasUrgentes / $totalConsultas) * 100, 2) : 0;

        // Receita por método de pagamento
        $receitaPorMetodo = (clone $query)
            ->where('payment_confirmed', true)
            ->select('payment_method', 
                DB::raw('SUM(total_amount) as total_receita'),
                DB::raw('COUNT(*) as total_consultas')
            )
            ->groupBy('payment_method')
            ->get();

        // Lista de médicos para filtros
        $doctors = User::role('Medico')->where('is_active', true)->orderBy('name')->get();

        return view('admin.reports.index', compact(
            'totalConsultas',
            'totalPacientes',
            'receitaTotal',
            'consultasPorEstado',
            'consultasPorTipo',
            'consultasPorMedico',
            'receitaMensal',
            'topPacientes',
            'topEspecialidades',
            'taxaConclusao',
            'medicosAtivos',
            'consultasUrgentes',
            'taxaUrgencia',
            'receitaPorMetodo',
            'doctors'
        ));
    }

    public function generateConsultationReport(Request $request)
    {
        $user = Auth::user();
        
        $validated = $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'doctor_id' => 'nullable|exists:users,id',
            'status' => 'nullable|string',
        ]);

        $query = Consultation::query()->with(['patient', 'doctor.specialty']);

        if ($user->hasRole('Medico|Enfermeiro')) {
            $query->where('doctor_id', $user->id);
        } elseif (!empty($validated['doctor_id'])) {
            $query->where('doctor_id', $validated['doctor_id']);
        }

        $query->whereBetween('scheduled_at', [
            $validated['start_date'] . ' 00:00:00',
            $validated['end_date'] . ' 23:59:59'
        ]);

        if (!empty($validated['status']) && $validated['status'] !== 'all') {
            $query->where('status', $validated['status']);
        }

        $consultations = $query->orderBy('scheduled_at', 'desc')->get();

        $totalConsultas = $consultations->count();
        $totalReceita = (float) $consultations->where('payment_confirmed', true)->sum('total_amount');
        $consultasConfirmadas = (int) $consultations->where('payment_confirmed', true)->count();
        $consultasPendentes = (int) $consultations->where('payment_confirmed', false)->count();

        $doctorName = 'Todos os Médicos';
        if (!empty($validated['doctor_id'])) {
            $doctor = User::find($validated['doctor_id']);
            $doctorName = $doctor ? 'Dr(a). ' . $doctor->name : 'Todos os Médicos';
        } elseif ($user->hasRole('Medico|Enfermeiro')) {
            $doctorName = 'Dr(a). ' . $user->name;
        }

        $statusLabel = !empty($validated['status']) && $validated['status'] !== 'all' 
            ? ucfirst($validated['status']) 
            : 'Todos os Estados';

        return view('admin.reports.consultations-print', compact(
            'consultations',
            'validated',
            'totalConsultas',
            'totalReceita',
            'consultasConfirmadas',
            'consultasPendentes',
            'doctorName',
            'statusLabel'
        ));
    }
}