<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Quote;
use App\Models\Patient;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class QuoteManageController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $status = $request->input('status', 'all');

        $query = Quote::with(['patient', 'createdBy']);

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->whereHas('patient', function ($pq) use ($search) {
                    $pq->where('full_name', 'like', "%{$search}%")
                       ->orWhere('nid', 'like', "%{$search}%");
                })->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($status !== 'all') {
            $query->where('status', $status);
        }

        $quotes = $query->orderByDesc('created_at')->paginate(15)->withQueryString();

        // ESTATÍSTICAS COMPLETAS (Todas as chaves que a View pode precisar)
        $stats = [
            'total' => Quote::count(),
            'pendentes' => Quote::where('status', 'pendente')->count(),
            'aprovadas' => Quote::where('status', 'aprovada')->count(),
            'recusadas' => Quote::where('status', 'recusada')->count(),
            'rascunhos' => Quote::where('status', 'rascunho')->count(), // <-- CHAVE ADICIONADA
        ];

        ActivityLog::log('VIEW', 'Visualizou a lista de cotações');

        return view('admin.quotes.index', compact('quotes', 'stats', 'search', 'status'));
    }


    public function store(Request $request)
    {
        $validated = $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'description' => 'required|string',
            'total_amount' => 'required|numeric|min:0',
            'valid_until' => 'required|date|after:today',
            'status' => 'nullable|in:rascunho,pendente,aprovada,recusada',
        ]);

        $validated['created_by'] = Auth::id();
        $validated['status'] = $validated['status'] ?? 'rascunho';

        $quote = Quote::create($validated);

        ActivityLog::log('CREATE', 'Criou cotação ID: ' . $quote->id, $quote, [], $quote->toArray());

        return redirect()->route('quotes.index')->with('success', '✅ Cotação criada com sucesso!');
    }

    public function show($id)
    {
        $quote = Quote::with(['patient', 'createdBy'])->findOrFail($id);
        ActivityLog::log('VIEW', 'Visualizou detalhes da cotação ID: ' . $quote->id, $quote);
        return view('admin.quotes.show', compact('quote'));
    }

        /**
     * Formulário de criação
     */
    public function create()
    {
        $patients = \App\Models\Patient::where('is_active', true)->orderBy('full_name')->get();
        
        // Adicionamos as seguradoras ativas para o formulário
        $insurances = \App\Models\Insurance::where('is_active', true)->orderBy('name')->get();

        return view('admin.quotes.form', compact('patients', 'insurances'));
    }

    /**
     * Formulário de edição (caso exista no seu sistema)
     */
    public function edit($id)
    {
        $quote = \App\Models\Quote::findOrFail($id);
        $patients = \App\Models\Patient::where('is_active', true)->orderBy('full_name')->get();
        $insurances = \App\Models\Insurance::where('is_active', true)->orderBy('name')->get();

        return view('admin.quotes.form', compact('quote', 'patients', 'insurances'));
    }

    public function approve($id)
    {
        $quote = Quote::findOrFail($id);
        $oldValues = $quote->toArray();
        $quote->update(['status' => 'aprovada']);
        ActivityLog::log('APPROVE', 'Aprovou cotação ID: ' . $quote->id, $quote, $oldValues, $quote->fresh()->toArray());
        return back()->with('success', '✅ Cotação aprovada!');
    }

    public function reject($id)
    {
        $quote = Quote::findOrFail($id);
        $oldValues = $quote->toArray();
        $quote->update(['status' => 'recusada']);
        ActivityLog::log('REJECT', 'Recusou cotação ID: ' . $quote->id, $quote, $oldValues, $quote->fresh()->toArray());
        return back()->with('success', '✅ Cotação recusada.');
    }

    public function destroy($id)
    {
        $quote = Quote::findOrFail($id);
        $quote->delete();
        ActivityLog::log('DELETE', 'Eliminou cotação ID: ' . $id);
        return back()->with('success', '✅ Cotação eliminada.');
    }
}