<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Consultation;
use App\Models\ConsultationType;
use App\Models\Patient;
use App\Models\User;
use App\Models\Insurance;
use App\Models\Specialty;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ConsultationManageController extends Controller
{
    public function index(Request $request)
    {
        $date = $request->input('date', today()->format('Y-m-d'));
        $status = $request->input('status', 'all');
        $type = $request->input('type', 'all');
        $paymentPending = $request->input('payment_pending', 'false');
        $urgent = $request->input('urgent', 'false');

        $query = Consultation::with(['patient', 'doctor.specialty']);

        if ($paymentPending === 'true') {
            $query->where('payment_confirmed', false)->whereIn('status', ['agendada', 'confirmada']);
        } elseif ($urgent === 'true') {
            $query->where('is_urgent', true)->whereIn('status', ['agendada', 'confirmada'])->whereDate('scheduled_at', '<=', today()->addDays(1));
        } else {
            if ($date) $query->whereDate('scheduled_at', $date);
            if ($status !== 'all') $query->where('status', $status);
            if ($type !== 'all') $query->where('type', $type);
        }

        if (Auth::user()->hasRole('Medico|Enfermeiro')) {
            $query->where('doctor_id', Auth::id());
        }

        $consultations = $query->orderByDesc('scheduled_at')->paginate(15)->withQueryString();

        $stats = [
            'total' => Consultation::whereDate('scheduled_at', $date)->count(),
            'agendadas' => Consultation::whereDate('scheduled_at', $date)->whereIn('status', ['agendada', 'confirmada'])->count(),
            'concluidas' => Consultation::whereDate('scheduled_at', $date)->where('status', 'concluida')->count(),
            'canceladas' => Consultation::whereDate('scheduled_at', $date)->where('status', 'cancelada')->count(),
        ];

        return view('admin.consultations.index', compact('consultations', 'stats', 'date', 'status', 'type'));
    }

    public function create()
    {
        $patients = Patient::where('is_active', true)->orderBy('full_name')->get();
        $doctors = User::role('Medico')->where('is_active', true)->with('specialty')->orderBy('name')->get();
        $specialties = Specialty::where('is_active', true)->orderBy('name')->get();
        $insurances = Insurance::where('is_active', true)->orderBy('name')->get();
        
        // Agora isto funciona porque a coluna 'name' existe na base de dados
        $consultationTypes = ConsultationType::where('is_active', true)->orderBy('name')->get();

        return view('admin.consultations.form', compact('patients', 'doctors', 'specialties', 'insurances', 'consultationTypes'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'patient_id' => ['required', 'exists:patients,id'],
            'doctor_id' => ['required', 'exists:users,id'],
            'consultation_type_id' => ['nullable', 'exists:consultation_types,id'],
            'specialty_id' => ['nullable', 'exists:specialties,id'],
            'scheduled_at' => ['required', 'date', 'after:now'],
            'type' => ['required', 'in:presencial,teleconsulta,domicilio'],
            'is_urgent' => ['nullable', 'boolean'],
            'payment_method' => ['required', 'in:numerario,mobile_money,pos_tpa,transferencia,seguro'],
            'payment_provider' => ['nullable', 'string', 'max:100'],
            'payment_reference' => ['nullable', 'string', 'max:100'],
            'total_amount' => ['required', 'numeric', 'min:0.01'],
            'notes' => ['nullable', 'string', 'max:2000'],
            'home_visit_address' => ['required_if:type,domicilio', 'nullable', 'string', 'max:500'],
        ]);

        if (!empty($validated['consultation_type_id'])) {
            $consultationType = ConsultationType::findOrFail($validated['consultation_type_id']);
            $validated['total_amount'] = $consultationType->base_price;
        }

        $location = null;
        $teleStatus = 'pendente';
        if ($validated['type'] === 'teleconsulta') {
            $location = 'https://meet.jit.si/makombe-' . $validated['patient_id'] . '-' . time();
            $teleStatus = 'pendente_autorizacao';
        }

        $consultation = Consultation::create([
            'patient_id' => $validated['patient_id'],
            'doctor_id' => $validated['doctor_id'],
            'consultation_type_id' => $validated['consultation_type_id'] ?? null,
            'specialty_id' => $validated['specialty_id'] ?? null,
            'scheduled_at' => $validated['scheduled_at'],
            'type' => $validated['type'],
            'is_urgent' => $request->has('is_urgent'),
            'payment_method' => $validated['payment_method'],
            'payment_provider' => $validated['payment_provider'] ?? null,
            'payment_reference' => $validated['payment_reference'] ?? null,
            'total_amount' => $validated['total_amount'],
            'notes' => $validated['notes'] ?? null,
            'home_visit_address' => $validated['home_visit_address'] ?? null,
            'location' => $location,
            'status' => 'agendada',
            'payment_status' => 'pendente',
            'payment_confirmed' => false,
            'teleconsultation_authorized' => false,
            'teleconsultation_status' => $teleStatus,
            'created_by' => Auth::id(),
        ]);

        ActivityLog::log('CREATE', 'Criou uma nova consulta para o paciente ID: ' . $consultation->patient_id, $consultation, [], $consultation->toArray());

        return redirect()->route('consultations.show', $consultation->id)
            ->with('success', '✅ Consulta registada! Aguardando confirmação de pagamento.');
    }

    public function edit($id)
    {
        $consultation = Consultation::findOrFail($id);
        
        $consultationTypes = ConsultationType::where('is_active', true)->orderBy('name')->get();
        $patients = Patient::where('is_active', true)->orderBy('full_name')->get();
        $doctors = User::role('Medico')->where('is_active', true)->with('specialty')->orderBy('name')->get();
        $specialties = Specialty::where('is_active', true)->orderBy('name')->get();
        $insurances = Insurance::where('is_active', true)->orderBy('name')->get();

        return view('admin.consultations.form', compact('consultation', 'patients', 'doctors', 'specialties', 'insurances', 'consultationTypes'));
    }

    public function update(Request $request, $id)
    {
        $consultation = Consultation::findOrFail($id);
        $oldValues = $consultation->toArray();

        $validated = $request->validate([
            'patient_id' => ['required', 'exists:patients,id'],
            'doctor_id' => ['required', 'exists:users,id'],
            'consultation_type_id' => ['nullable', 'exists:consultation_types,id'],
            'specialty_id' => ['nullable', 'exists:specialties,id'],
            'scheduled_at' => ['required', 'date'],
            'type' => ['required', 'in:presencial,teleconsulta,domicilio'],
            'is_urgent' => ['nullable', 'boolean'],
            'payment_method' => ['required', 'in:numerario,mobile_money,pos_tpa,transferencia,seguro'],
            'payment_provider' => ['nullable', 'string', 'max:100'],
            'payment_reference' => ['nullable', 'string', 'max:100'],
            'total_amount' => ['required', 'numeric', 'min:0.01'],
            'notes' => ['nullable', 'string', 'max:2000'],
            'home_visit_address' => ['required_if:type,domicilio', 'nullable', 'string', 'max:500'],
            'status' => ['required', 'in:agendada,confirmada,em_andamento,concluida,cancelada,faltou'],
        ]);

        if (!empty($validated['consultation_type_id'])) {
            $consultationType = ConsultationType::findOrFail($validated['consultation_type_id']);
            $validated['total_amount'] = $consultationType->base_price;
        }

        if ($validated['type'] === 'teleconsulta' && !$consultation->location) {
            $validated['location'] = 'https://meet.jit.si/makombe-' . $consultation->id . '-' . time();
        } elseif ($validated['type'] !== 'teleconsulta') {
            $validated['location'] = null;
        }

        $validated['is_urgent'] = $request->has('is_urgent');
        $consultation->update($validated);

        ActivityLog::log('UPDATE', 'Atualizou a consulta ID: ' . $consultation->id, $consultation, $oldValues, $consultation->fresh()->toArray());

        return redirect()->route('consultations.show', $consultation->id)->with('success', '✅ Consulta atualizada com sucesso!');
    }

    public function show($id)
    {
        $consultation = Consultation::with(['patient', 'doctor.specialty', 'createdBy', 'rating', 'consultationType', 'paymentConfirmedBy'])->findOrFail($id);
        
        ActivityLog::log('VIEW', 'Visualizou os detalhes da consulta ID: ' . $consultation->id, $consultation);

        $patientHistory = Consultation::where('patient_id', $consultation->patient_id)
            ->where('id', '!=', $consultation->id)
            ->where('status', 'concluida')
            ->with('doctor')
            ->orderByDesc('scheduled_at')
            ->limit(5)
            ->get();

        return view('admin.consultations.show', compact('consultation', 'patientHistory'));
    }

    public function registerPayment(Request $request, $id)
    {
        $consultation = Consultation::findOrFail($id);
        $oldValues = $consultation->toArray();

        $validated = $request->validate([
            'payment_method' => ['required', 'in:numerario,mobile_money,pos_tpa,transferencia,seguro'],
            'payment_provider' => ['nullable', 'string', 'max:100'],
            'payment_reference' => ['nullable', 'string', 'max:100'],
            'total_amount' => ['required', 'numeric', 'min:0.01'],
        ]);

        $consultation->update([
            'payment_method' => $validated['payment_method'],
            'payment_provider' => $validated['payment_provider'] ?? null,
            'payment_reference' => $validated['payment_reference'] ?? null,
            'total_amount' => $validated['total_amount'],
        ]);

        ActivityLog::log('UPDATE', 'Registou detalhes de pagamento para a consulta ID: ' . $consultation->id, $consultation, $oldValues, $consultation->fresh()->toArray());

        return back()->with('success', '✅ Detalhes do pagamento registados com sucesso!');
    }

    public function confirmPayment($id)
    {
        $consultation = Consultation::findOrFail($id);
        
        if ($consultation->total_amount <= 0) {
            return back()->with('error', '❌ O valor da consulta deve ser superior a 0 MT.');
        }

        $oldValues = $consultation->toArray();
        $consultation->update([
            'payment_confirmed' => true,
            'payment_confirmed_at' => now(),
            'payment_confirmed_by' => Auth::id(),
            'status' => 'confirmada',
        ]);

        ActivityLog::log('APPROVE', 'Confirmou o pagamento e agendou a consulta ID: ' . $consultation->id, $consultation, $oldValues, $consultation->fresh()->toArray());

        return back()->with('success', '✅ Pagamento confirmado! Consulta agendada.');
    }

    public function complete($id)
    {
        $consultation = Consultation::findOrFail($id);
        $oldValues = $consultation->toArray();
        $consultation->update(['status' => 'concluida']);
        
        ActivityLog::log('COMPLETE', 'Marcou a consulta ID: ' . $consultation->id . ' como concluída', $consultation, $oldValues, $consultation->fresh()->toArray());

        return back()->with('success', '✅ Consulta marcada como concluída!');
    }

    public function cancel($id)
    {
        $consultation = Consultation::findOrFail($id);
        $oldValues = $consultation->toArray();
        $consultation->update(['status' => 'cancelada']);

        ActivityLog::log('CANCEL', 'Cancelou a consulta ID: ' . $consultation->id, $consultation, $oldValues, $consultation->fresh()->toArray());

        return back()->with('success', '✅ Consulta cancelada com sucesso.');
    }

    public function destroy($id)
    {
        $consultation = Consultation::findOrFail($id);
        $consultation->delete();

        ActivityLog::log('DELETE', 'Eliminou permanentemente a consulta ID: ' . $id);

        return redirect()->route('consultations.index')->with('success', '✅ Consulta excluída do sistema.');
    }

    // --- TELECONSULTAS ---
    public function authorizeTeleconsultation($id)
    {
        $consultation = Consultation::findOrFail($id);
        $oldValues = $consultation->toArray();
        
        $consultation->update([
            'teleconsultation_authorized' => true,
            'teleconsultation_authorized_at' => now(),
            'teleconsultation_authorized_by' => Auth::id(),
            'teleconsultation_status' => 'autorizada',
        ]);

        ActivityLog::log('TELE_AUTH', 'Autorizou teleconsulta ID: ' . $consultation->id, $consultation, $oldValues, $consultation->fresh()->toArray());
        return back()->with('success', '✅ Teleconsulta autorizada!');
    }

    public function startTeleconsultation($id)
    {
        $consultation = Consultation::findOrFail($id);
        $oldValues = $consultation->toArray();
        
        $consultation->update([
            'teleconsultation_started_at' => now(),
            'teleconsultation_status' => 'em_andamento',
        ]);

        ActivityLog::log('TELE_START', 'Iniciou teleconsulta ID: ' . $consultation->id, $consultation, $oldValues, $consultation->fresh()->toArray());
        return back()->with('success', '🎥 Teleconsulta iniciada!');
    }

    public function endTeleconsultation($id)
    {
        $consultation = Consultation::findOrFail($id);
        $oldValues = $consultation->toArray();
        
        $startedAt = $consultation->teleconsultation_started_at ?? now();
        $duration = now()->diffInMinutes($startedAt);
        
        $consultation->update([
            'teleconsultation_ended_at' => now(),
            'teleconsultation_duration_minutes' => $duration,
            'teleconsultation_status' => 'concluida',
        ]);

        ActivityLog::log('TELE_END', 'Terminou teleconsulta ID: ' . $consultation->id . ' (' . $duration . ' min)', $consultation, $oldValues, $consultation->fresh()->toArray());
        return back()->with('success', "✅ Teleconsulta terminada! Duração: {$duration} minutos.");
    }

    public function startVideoCall($id)
    {
        $consultation = Consultation::findOrFail($id);
        if (!$consultation->location) {
            $consultation->update(['location' => 'https://meet.jit.si/makombe-' . $consultation->id . '-' . time()]);
        }
        return redirect()->away($consultation->location);
    }

    public function printMedicalNote($id)
    {
        $consultation = Consultation::with(['patient', 'doctor.specialty'])->findOrFail($id);
        ActivityLog::log('PRINT', 'Imprimiu nota médica da consulta ID: ' . $consultation->id, $consultation);
        return view('admin.consultations.print-note', compact('consultation'));
    }

    public function markAsNoShow($id)
    {
        $consultation = Consultation::findOrFail($id);
        if (in_array($consultation->status, ['concluida', 'cancelada', 'faltou'])) {
            return back()->with('error', 'Estado inválido para esta ação.');
        }
        $oldValues = $consultation->toArray();
        $consultation->update(['status' => 'faltou']);
        ActivityLog::log('NOSHOW', 'Marcou consulta ID: ' . $consultation->id . ' como "Faltou"', $consultation, $oldValues, $consultation->fresh()->toArray());
        return back()->with('success', '✅ Paciente marcado como "Faltou".');
    }
}