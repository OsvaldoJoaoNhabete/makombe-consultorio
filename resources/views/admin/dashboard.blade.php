<x-layouts.admin title="Dashboard Administrativo">

    <div class="mb-6">
        <h1 class="text-3xl font-bold text-gray-900 mb-2">Dashboard Administrativo</h1>
        <p class="text-gray-600">Visão geral do consultório - {{ now()->format('d/m/Y') }}</p>
    </div>

    <!-- ALERTAS IMPORTANTES -->
    @php
        $urgentConsultations = \App\Models\Consultation::where('is_urgent', true)
            ->whereIn('status', ['agendada', 'confirmada'])
            ->whereDate('scheduled_at', '<=', today()->addDays(1))
            ->count();
        
        $pendingPayments = \App\Models\Consultation::where('payment_confirmed', false)
            ->whereIn('status', ['agendada', 'confirmada'])
            ->count();
            
        $pendingTeleconsultations = \App\Models\Consultation::where('type', 'teleconsulta')
            ->where('teleconsultation_authorized', false)
            ->count();
    @endphp

    @if($urgentConsultations > 0 || $pendingPayments > 0 || $pendingTeleconsultations > 0)
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
            @if($urgentConsultations > 0)
                <div class="bg-gradient-to-br from-red-50 to-red-100 border-l-4 border-red-500 p-5 rounded-xl shadow-sm hover:shadow-md transition">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-red-600 font-semibold mb-1">Consultas Urgentes</p>
                            <p class="text-3xl font-bold text-red-700">{{ $urgentConsultations }}</p>
                            <p class="text-xs text-red-600 mt-1">Para hoje ou amanhã</p>
                        </div>
                        <i class="fas fa-ambulance text-5xl text-red-400 opacity-50"></i>
                    </div>
                    <a href="{{ route('consultations.index') }}?urgent=true" class="mt-3 inline-flex items-center text-sm text-red-800 hover:underline font-medium">
                        Ver detalhes <i class="fas fa-arrow-right ml-2"></i>
                    </a>
                </div>
            @endif

            @if($pendingPayments > 0)
                <div class="bg-gradient-to-br from-amber-50 to-amber-100 border-l-4 border-amber-500 p-5 rounded-xl shadow-sm hover:shadow-md transition">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-amber-600 font-semibold mb-1">Pagamentos Pendentes</p>
                            <p class="text-3xl font-bold text-amber-700">{{ $pendingPayments }}</p>
                            <p class="text-xs text-amber-600 mt-1">Aguardam confirmação</p>
                        </div>
                        <i class="fas fa-exclamation-triangle text-5xl text-amber-400 opacity-50"></i>
                    </div>
                    <a href="{{ route('consultations.index') }}?payment_pending=true" class="mt-3 inline-flex items-center text-sm text-amber-800 hover:underline font-medium">
                        Ver consultas <i class="fas fa-arrow-right ml-2"></i>
                    </a>
                </div>
            @endif

            @if($pendingTeleconsultations > 0)
                <div class="bg-gradient-to-br from-blue-50 to-blue-100 border-l-4 border-blue-500 p-5 rounded-xl shadow-sm hover:shadow-md transition">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-blue-600 font-semibold mb-1">Teleconsultas Pendentes</p>
                            <p class="text-3xl font-bold text-blue-700">{{ $pendingTeleconsultations }}</p>
                            <p class="text-xs text-blue-600 mt-1">Aguardam autorização</p>
                        </div>
                        <i class="fas fa-video text-5xl text-blue-400 opacity-50"></i>
                    </div>
                    <a href="{{ route('consultations.index') }}?type=teleconsulta" class="mt-3 inline-flex items-center text-sm text-blue-800 hover:underline font-medium">
                        Autorizar <i class="fas fa-arrow-right ml-2"></i>
                    </a>
                </div>
            @endif
        </div>
    @endif

    <!-- BLOCOS CLICÁVEIS PRINCIPAIS (Melhor Organizados) -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <a href="{{ route('consultations.index') }}" class="bg-white p-6 rounded-xl shadow-sm border hover:shadow-lg transition transform hover:scale-105 cursor-pointer block">
            <div class="flex items-center justify-between mb-3">
                <div class="w-14 h-14 bg-purple-100 rounded-xl flex items-center justify-center">
                    <i class="fas fa-calendar-check text-purple-600 text-2xl"></i>
                </div>
                <span class="text-3xl font-bold text-purple-700">{{ \App\Models\Consultation::whereDate('scheduled_at', today())->count() }}</span>
            </div>
            <p class="text-sm text-gray-500 font-medium">Consultas Hoje</p>
        </a>

        <a href="{{ route('patients.index') }}" class="bg-white p-6 rounded-xl shadow-sm border hover:shadow-lg transition transform hover:scale-105 cursor-pointer block">
            <div class="flex items-center justify-between mb-3">
                <div class="w-14 h-14 bg-blue-100 rounded-xl flex items-center justify-center">
                    <i class="fas fa-users text-blue-600 text-2xl"></i>
                </div>
                <span class="text-3xl font-bold text-blue-700">{{ \App\Models\Patient::count() }}</span>
            </div>
            <p class="text-sm text-gray-500 font-medium">Total Pacientes</p>
        </a>

        <a href="{{ route('financeiro.index') }}" class="bg-white p-6 rounded-xl shadow-sm border hover:shadow-lg transition transform hover:scale-105 cursor-pointer block">
            <div class="flex items-center justify-between mb-3">
                <div class="w-14 h-14 bg-green-100 rounded-xl flex items-center justify-center">
                    <i class="fas fa-money-bill-wave text-green-600 text-2xl"></i>
                </div>
                <span class="text-2xl font-bold text-green-700">{{ number_format(\App\Models\Consultation::where('status', 'concluida')->whereMonth('scheduled_at', now()->month)->sum('total_amount'), 0, ',', '.') }} MT</span>
            </div>
            <p class="text-sm text-gray-500 font-medium">Receita do Mês</p>
        </a>

        <a href="{{ route('users.index') }}" class="bg-white p-6 rounded-xl shadow-sm border hover:shadow-lg transition transform hover:scale-105 cursor-pointer block">
            <div class="flex items-center justify-between mb-3">
                <div class="w-14 h-14 bg-amber-100 rounded-xl flex items-center justify-center">
                    <i class="fas fa-user-shield text-amber-600 text-2xl"></i>
                </div>
                <span class="text-3xl font-bold text-amber-700">{{ \App\Models\User::where('is_active', true)->where('type', 'staff')->count() }}</span>
            </div>
            <p class="text-sm text-gray-500 font-medium">Staff Ativo</p>
        </a>
    </div>

    <!-- TELECONSULTAS ATIVAS -->
    <div class="bg-white rounded-xl shadow-sm border p-6 mb-6">
        <h2 class="text-lg font-bold text-gray-800 mb-4 flex items-center gap-2">
            <i class="fas fa-video text-purple-600"></i> 
            Teleconsultas em Andamento
        </h2>
        
        @php
            $activeTeleconsultations = \App\Models\Consultation::where('type', 'teleconsulta')
                ->where('teleconsultation_status', 'em_andamento')
                ->with(['patient', 'doctor'])
                ->get();
        @endphp

        @if($activeTeleconsultations->count() > 0)
            <div class="space-y-3">
                @foreach($activeTeleconsultations as $tele)
                    @php
                        $duration = $tele->teleconsultation_started_at ? now()->diffInMinutes($tele->teleconsultation_started_at) : 0;
                    @endphp
                    <div class="flex items-center justify-between p-4 bg-green-50 border border-green-200 rounded-lg">
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 rounded-lg bg-green-100 flex items-center justify-center">
                                <i class="fas fa-video text-green-600 text-xl"></i>
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-gray-900">{{ $tele->patient->full_name }}</p>
                                <p class="text-xs text-gray-500">Dr(a). {{ $tele->doctor->name }}</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="text-sm font-bold text-green-700">{{ $duration }} min</p>
                            <p class="text-xs text-gray-500">Duração</p>
                            <a href="{{ $tele->location }}" target="_blank" class="text-xs text-purple-600 hover:underline mt-1 inline-block">
                                <i class="fas fa-external-link-alt"></i> Abrir Sala
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-8">
                <i class="fas fa-video-slash text-4xl text-gray-300 mb-3"></i>
                <p class="text-gray-500">Nenhuma teleconsulta ativa no momento.</p>
            </div>
        @endif
    </div>

</x-layouts.admin>