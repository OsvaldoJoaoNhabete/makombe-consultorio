<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\Consultation;
use App\Models\ConsultationRating;
use App\Models\Patient;
use App\Models\Quote;
use App\Models\Payment;
use App\Models\Insurance;
use App\Models\Specialty;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class PatientPortalController extends Controller
{
    private function getPatient()
    {
        $user = Auth::user();
        return Patient::where('email', $user->email)
                      ->orWhere('phone', $user->phone)
                      ->first();
    }

    public function dashboard()
    {
        $patient = $this->getPatient();
        
        // ✅ INICIAR variáveis para evitar erro
        $stats = [
            'total_appointments' => 0,
            'completed_appointments' => 0,
            'total_prescriptions' => 0,
            'total_medical_records' => 0,
            'next_appointment' => null,
        ];
        
        $upcomingAppointments = collect();

        if ($patient) {
            // Calcular estatísticas
            $stats = [
                'total_appointments' => Consultation::where('patient_id', $patient->id)
                    ->whereIn('status', ['agendada', 'confirmada'])
                    ->count(),
                'completed_appointments' => Consultation::where('patient_id', $patient->id)
                    ->where('status', 'concluida')
                    ->count(),
                'total_prescriptions' => 0,
                'total_medical_records' => 0,
                'next_appointment' => Consultation::where('patient_id', $patient->id)
                    ->whereIn('status', ['agendada', 'confirmada'])
                    ->where('scheduled_at', '>=', now())
                    ->orderBy('scheduled_at', 'asc')
                    ->first(),
            ];

            $upcomingAppointments = Consultation::where('patient_id', $patient->id)
                ->whereIn('status', ['agendada', 'confirmada'])
                ->where('scheduled_at', '>=', now())
                ->orderBy('scheduled_at', 'asc')
                ->take(5)
                ->get();
        }

        return view('portal.dashboard', compact('patient', 'stats', 'upcomingAppointments'));
    }

    public function showSchedule()
    {
        $patient = $this->getPatient();
        $specialties = Specialty::where('is_active', true)->get();
        $doctors = User::where('type', 'Medico')->where('is_active', true)->get();
        $insurances = Insurance::where('is_active', true)->get();

        return view('portal.schedule', compact('patient', 'specialties', 'doctors', 'insurances'));
    }

    public function schedule(Request $request)
    {
        $patient = $this->getPatient();
        if (!$patient) {
            return back()->with('error', 'Perfil de paciente não encontrado.');
        }

        $validated = $request->validate([
            'doctor_id' => ['required', 'exists:users,id'],
            'scheduled_at' => ['required', 'date', 'after:now'],
            'type' => ['required', 'in:presencial,teleconsulta,domicilio'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $location = $validated['type'] === 'teleconsulta' ? 'https://meet.jit.si/makombe-' . $patient->id . '-' . time() : null;

        Consultation::create([
            'patient_id' => $patient->id,
            'doctor_id' => $validated['doctor_id'],
            'scheduled_at' => $validated['scheduled_at'],
            'type' => $validated['type'],
            'notes' => $validated['notes'] ?? null,
            'location' => $location,
            'status' => 'agendada',
            'payment_status' => 'pendente',
            'created_by' => Auth::id(),
        ]);

        return redirect()->route('patient.consultations')
            ->with('success', '✅ Consulta agendada com sucesso!');
    }

    public function consultations()
    {
        $patient = $this->getPatient();
        $consultations = Consultation::where('patient_id', $patient->id)
            ->with(['doctor', 'rating'])
            ->orderByDesc('scheduled_at')
            ->paginate(10);

        return view('portal.consultations', compact('consultations'));
    }

    public function quotes()
    {
        $patient = $this->getPatient();
        $quotes = Quote::where('patient_id', $patient->id)
            ->orderByDesc('created_at')
            ->paginate(10);
        
        return view('portal.quotes', compact('quotes'));
    }

    public function payments()
    {
        $patient = $this->getPatient();
        $payments = Payment::whereHas('consultation', function($q) use ($patient) {
                $q->where('patient_id', $patient->id);
            })
            ->orderByDesc('created_at')
            ->paginate(10);
        
        return view('portal.payments', compact('payments'));
    }

    public function insurances()
    {
        $patient = $this->getPatient();
        $insurances = $patient->insurances ?? collect();
        return view('portal.insurances', compact('insurances'));
    }

    public function profile()
    {
        $patient = $this->getPatient();
        return view('portal.profile', compact('patient'));
    }

    public function updateProfile(Request $request)
    {
        $patient = $this->getPatient();
        
        $validated = $request->validate([
            'address' => ['nullable', 'string', 'max:500'],
            'medical_history' => ['nullable', 'string', 'max:2000'],
            'emergency_contact_name' => ['nullable', 'string', 'max:150'],
            'emergency_contact_phone' => ['nullable', 'string', 'max:20'],
        ]);

        $patient->update($validated);

        return back()->with('success', 'Perfil atualizado com sucesso!');
    }
}