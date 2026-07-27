<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Consultation;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class FinanceController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $search = $request->input('search');
        $status = $request->input('status', 'all');
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');
        $period = $request->input('period', 'month');
        $paymentMethod = $request->input('payment_method', 'all');

        $query = Consultation::query()->with(['patient', 'doctor']);
        if ($user->hasRole('Medico|Enfermeiro')) {
            $query->where('doctor_id', $user->id);
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->whereHas('patient', function ($pq) use ($search) {
                    $pq->where('full_name', 'like', "%{$search}%")->orWhere('nid', 'like', "%{$search}%");
                })->orWhere('payment_reference', 'like', "%{$search}%");
            });
        }

        if ($status !== 'all') {
            $query->where('payment_confirmed', $status === 'confirmado');
        }
        if ($paymentMethod !== 'all') {
            $query->where('payment_method', $paymentMethod);
        }

        if ($period !== 'custom') {
            if ($period === 'today') $query->whereDate('scheduled_at', today());
            elseif ($period === 'week') $query->whereBetween('scheduled_at', [now()->startOfWeek(), now()->endOfWeek()]);
            elseif ($period === 'month') $query->whereMonth('scheduled_at', now()->month)->whereYear('scheduled_at', now()->year);
            elseif ($period === 'year') $query->whereYear('scheduled_at', now()->year);
        } elseif ($startDate && $endDate) {
            $query->whereBetween('scheduled_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59']);
        }

        $consultations = $query->orderByDesc('scheduled_at')->paginate(15)->withQueryString();

        $statsQuery = Consultation::query();
        if ($user->hasRole('Medico|Enfermeiro')) $statsQuery->where('doctor_id', $user->id);
        
        if ($period !== 'custom') {
            if ($period === 'today') $statsQuery->whereDate('scheduled_at', today());
            elseif ($period === 'week') $statsQuery->whereBetween('scheduled_at', [now()->startOfWeek(), now()->endOfWeek()]);
            elseif ($period === 'month') $statsQuery->whereMonth('scheduled_at', now()->month)->whereYear('scheduled_at', now()->year);
            elseif ($period === 'year') $statsQuery->whereYear('scheduled_at', now()->year);
        } elseif ($startDate && $endDate) {
            $statsQuery->whereBetween('scheduled_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59']);
        }

        $totalReceita = (float) $statsQuery->where('payment_confirmed', true)->sum('total_amount');
        $totalPendente = (float) $statsQuery->where('payment_confirmed', false)->sum('total_amount');
        $totalPagamentos = (int) $statsQuery->where('payment_confirmed', true)->count();

        $stats = [
            'total_receita' => $totalReceita,
            'total_pendente' => $totalPendente,
            'total_pagamentos' => $totalPagamentos,
            'media_por_consulta' => $totalPagamentos > 0 ? ($totalReceita / $totalPagamentos) : 0,
            'media_pagamento' => $totalPagamentos > 0 ? ($totalReceita / $totalPagamentos) : 0,
        ];

        $paymentsQuery = Consultation::query()->with(['patient'])->where('payment_confirmed', true);
        if ($user->hasRole('Medico|Enfermeiro')) $paymentsQuery->where('doctor_id', $user->id);
        
        $recentConsultations = $paymentsQuery->orderByDesc('payment_confirmed_at')->limit(10)->get();
        $payments = $recentConsultations->map(function ($c) {
            return (object) [
                'id' => $c->id, 'patient_id' => $c->patient_id, 'patient' => $c->patient,
                'amount' => $c->total_amount, 'method' => $c->payment_method,
                'status' => 'confirmado', 'created_at' => $c->payment_confirmed_at ?? $c->created_at,
            ];
        });

        $last7Days = []; $revenue7Days = [];
        for ($i = 6; $i >= 0; $i--) {
            $data = now()->subDays($i);
            $diaQuery = Consultation::query()->whereDate('scheduled_at', $data)->where('payment_confirmed', true);
            if ($user->hasRole('Medico|Enfermeiro')) $diaQuery->where('doctor_id', $user->id);
            $last7Days[] = $data->format('d/m');
            $revenue7Days[] = (float) $diaQuery->sum('total_amount');
        }

        $metodoQuery = Consultation::query()->where('payment_confirmed', true);
        if ($user->hasRole('Medico|Enfermeiro')) $metodoQuery->where('doctor_id', $user->id);
        
        $paymentsByMethod = $metodoQuery->select('payment_method as method', DB::raw('SUM(total_amount) as total'))
            ->groupBy('payment_method')->get()->map(function ($item) {
                return (object) ['method' => $item->method, 'total' => (float) $item->total];
            })->values();

        return view('admin.finance.index', compact(
            'consultations', 'stats', 'search', 'status', 'startDate', 'endDate', 
            'period', 'paymentMethod', 'payments', 'last7Days', 'revenue7Days', 'paymentsByMethod'
        ));
    }

    // --- MÉTODOS ADICIONAIS PARA EVITAR ERROS DE ROTAS ---

    public function reports()
    {
        // Envia as variáveis que a view reports.blade.php espera
        $dateFrom = now()->startOfMonth()->format('Y-m-d');
        $dateTo = now()->endOfMonth()->format('Y-m-d');
        
        return view('admin.finance.reports', compact('dateFrom', 'dateTo'));
    }

    public function payments()
    {
        $user = Auth::user();
        $query = Consultation::query()->with(['patient', 'doctor'])->where('payment_confirmed', true);
        if ($user->hasRole('Medico|Enfermeiro')) $query->where('doctor_id', $user->id);
        
        $payments = $query->orderByDesc('payment_confirmed_at')->paginate(15);
        return view('admin.finance.payments', compact('payments'));
    }

    public function createPayment()
    {
        // Redireciona para a criação de consulta, pois os pagamentos são registados lá
        return redirect()->route('consultations.create')->with('info', 'Os pagamentos são registados no momento do agendamento da consulta.');
    }

    public function storePayment(Request $request)
    {
        return redirect()->route('financeiro.index')->with('error', 'Utilize o formulário de agendamento de consultas para registar pagamentos.');
    }

    public function showPayment($id)
    {
        $consultation = Consultation::with(['patient', 'doctor'])->findOrFail($id);
        return view('admin.finance.payment-show', compact('consultation'));
    }

    public function confirmPayment($id)
    {
        $consultation = Consultation::findOrFail($id);
        $consultation->update([
            'payment_confirmed' => true,
            'payment_confirmed_at' => now(),
            'payment_confirmed_by' => Auth::id(),
            'status' => 'confirmada'
        ]);
        return back()->with('success', 'Pagamento confirmado com sucesso!');
    }

    public function cancelPayment($id)
    {
        $consultation = Consultation::findOrFail($id);
        $consultation->update([
            'payment_confirmed' => false,
            'payment_confirmed_at' => null,
            'payment_confirmed_by' => null,
            'status' => 'agendada'
        ]);
        return back()->with('success', 'Pagamento cancelado.');
    }
}