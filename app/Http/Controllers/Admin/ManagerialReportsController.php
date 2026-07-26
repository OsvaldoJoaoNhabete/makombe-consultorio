<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Consultation;
use App\Models\Patient;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ManagerialReportsController extends Controller
{
    /**
     * Exibir o formulário de filtros do relatório
     */
    public function index()
    {
        $doctors = User::role('Medico')->where('is_active', true)->orderBy('name')->get();
        return view('admin.reports.index', compact('doctors'));
    }

    /**
     * Gerar e exibir o relatório de consultas (Versão de Impressão)
     */
    public function generateConsultationReport(Request $request)
    {
        $validated = $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'doctor_id' => 'nullable|exists:users,id',
            'status' => 'nullable|string',
        ]);

        $query = Consultation::with(['patient', 'doctor.specialty']);

        // Aplicar filtros
        $query->whereBetween('scheduled_at', [
            $validated['start_date'] . ' 00:00:00',
            $validated['end_date'] . ' 23:59:59'
        ]);

        if (!empty($validated['doctor_id'])) {
            $query->where('doctor_id', $validated['doctor_id']);
        }

        if (!empty($validated['status']) && $validated['status'] !== 'all') {
            $query->where('status', $validated['status']);
        }

        $consultations = $query->orderBy('scheduled_at', 'desc')->get();

        // Estatísticas do relatório
        $totalConsultas = $consultations->count();
        $totalReceita = $consultations->where('payment_confirmed', true)->sum('total_amount');
        $doctorName = $validated['doctor_id'] ? User::find($validated['doctor_id'])->name : 'Todos os Médicos';
        $statusLabel = $validated['status'] && $validated['status'] !== 'all' ? ucfirst($validated['status']) : 'Todos os Estados';

        return view('admin.reports.consultations-print', compact(
            'consultations',
            'validated',
            'totalConsultas',
            'totalReceita',
            'doctorName',
            'statusLabel'
        ));
    }
}