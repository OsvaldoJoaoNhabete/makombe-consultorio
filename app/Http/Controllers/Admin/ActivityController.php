<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Consultation;
use App\Models\Patient;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ActivityController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $search = $request->input('search');
        $action = $request->input('action', 'all');
        $modelType = $request->input('model_type', 'all');
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');

        // Query base - Médicos veem apenas suas atividades, Admin vê tudo
        $query = ActivityLog::query()->with('user');

        if ($user->hasRole('Medico|Enfermeiro')) {
            // Médico vê: 1) Atividades que ele fez, 2) Atividades sobre suas consultas
            $query->where(function ($q) use ($user) {
                $q->where('user_id', $user->id)
                  ->orWhere(function ($subQ) use ($user) {
                      $subQ->where('model_type', 'App\Models\Consultation')
                           ->whereIn('model_id', function ($subSubQ) use ($user) {
                               $subSubQ->select('id')
                                       ->from('consultations')
                                       ->where('doctor_id', $user->id);
                           });
                  });
            });
        }

        // Filtros
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('description', 'like', "%{$search}%")
                  ->orWhereHas('user', function ($uq) use ($search) {
                      $uq->where('name', 'like', "%{$search}%");
                  });
            });
        }

        if ($action !== 'all') {
            $query->where('action', strtoupper($action));
        }

        if ($modelType !== 'all') {
            $query->where('model_type', $modelType);
        }

        if ($startDate && $endDate) {
            $query->whereBetween('created_at', [
                $startDate . ' 00:00:00',
                $endDate . ' 23:59:59'
            ]);
        }

        $activities = $query->orderByDesc('created_at')->paginate(20)->withQueryString();

        // Estatísticas
        $statsQuery = ActivityLog::query();
        if ($user->hasRole('Medico|Enfermeiro')) {
            $statsQuery->where(function ($q) use ($user) {
                $q->where('user_id', $user->id)
                  ->orWhere(function ($subQ) use ($user) {
                      $subQ->where('model_type', 'App\Models\Consultation')
                           ->whereIn('model_id', function ($subSubQ) use ($user) {
                               $subSubQ->select('id')->from('consultations')->where('doctor_id', $user->id);
                           });
                  });
            });
        }

        $stats = [
            'total' => $statsQuery->count(),
            'hoje' => (clone $statsQuery)->whereDate('created_at', today())->count(),
            'esta_semana' => (clone $statsQuery)->whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()])->count(),
            'este_mes' => (clone $statsQuery)->whereMonth('created_at', now()->month)->whereYear('created_at', now()->year)->count(),
        ];

        // Tipos de ações disponíveis (traduzidas)
        $actionTypes = [
            'CREATE' => 'Criação',
            'UPDATE' => 'Atualização',
            'DELETE' => 'Exclusão',
            'VIEW' => 'Visualização',
            'LOGIN' => 'Login',
            'LOGOUT' => 'Logout',
            'APPROVE' => 'Aprovação',
            'REJECT' => 'Rejeição',
            'CONFIRM' => 'Confirmação',
            'CANCEL' => 'Cancelamento',
            'COMPLETE' => 'Conclusão',
            'PRINT' => 'Impressão',
            'EXPORT' => 'Exportação',
        ];

        // Tipos de modelos (traduzidos)
        $modelTypes = [
            'App\Models\Consultation' => 'Consulta',
            'App\Models\Patient' => 'Paciente',
            'App\Models\User' => 'Utilizador',
            'App\Models\Quote' => 'Cotação',
            'App\Models\Payment' => 'Pagamento',
        ];

        return view('admin.activities.index', compact(
            'activities',
            'stats',
            'search',
            'action',
            'modelType',
            'startDate',
            'endDate',
            'actionTypes',
            'modelTypes'
        ));
    }

    public function show($id)
    {
        $activity = ActivityLog::with('user')->findOrFail($id);
        $user = Auth::user();

        // Verificar permissões
        $canView = false;
        
        if ($user->hasRole('Administrador|Gerente')) {
            $canView = true;
        } elseif ($user->hasRole('Medico|Enfermeiro')) {
            // Médico pode ver se: 1) Ele fez a ação, 2) É sobre uma consulta dele
            if ($activity->user_id === $user->id) {
                $canView = true;
            } elseif ($activity->model_type === 'App\Models\Consultation') {
                $canView = Consultation::where('doctor_id', $user->id)
                    ->where('id', $activity->model_id)
                    ->exists();
            }
        }

        if (!$canView) {
            abort(403, 'Não tem permissão para visualizar esta atividade.');
        }

        return view('admin.activities.show', compact('activity'));
    }

    /**
     * Traduzir ação para português
     */
    private function translateAction($action)
    {
        $translations = [
            'CREATE' => 'Criou',
            'UPDATE' => 'Atualizou',
            'DELETE' => 'Eliminou',
            'VIEW' => 'Visualizou',
            'LOGIN' => 'Iniciou sessão',
            'LOGOUT' => 'Terminou sessão',
            'APPROVE' => 'Aprovou',
            'REJECT' => 'Rejeitou',
            'CONFIRM' => 'Confirmou',
            'CANCEL' => 'Cancelou',
            'COMPLETE' => 'Concluiu',
            'PRINT' => 'Imprimiu',
            'EXPORT' => 'Exportou',
            'TELE_AUTH' => 'Autorizou teleconsulta',
            'TELE_START' => 'Iniciou teleconsulta',
            'TELE_END' => 'Terminou teleconsulta',
            'NOSHOW' => 'Marcou como falta',
        ];

        return $translations[$action] ?? $action;
    }

    /**
     * Traduzir tipo de modelo para português
     */
    private function translateModelType($modelType)
    {
        $translations = [
            'App\Models\Consultation' => 'consulta',
            'App\Models\Patient' => 'paciente',
            'App\Models\User' => 'utilizador',
            'App\Models\Quote' => 'cotação',
            'App\Models\Payment' => 'pagamento',
            'App\Models\Specialty' => 'especialidade',
            'App\Models\Insurance' => 'seguradora',
        ];

        return $translations[$modelType] ?? 'registro';
    }
}