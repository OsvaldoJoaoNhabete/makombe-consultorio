<x-layouts.admin title="Painel do Médico">

    <!-- Cabeçalho com Saudação e Foto -->
    <div class="mb-8 bg-gradient-to-r from-violet-600 to-indigo-700 rounded-2xl p-6 md:p-8 text-white shadow-lg">
        <div class="flex flex-col md:flex-row items-center md:items-start gap-6">
            <div class="h-20 w-20 rounded-full bg-white/20 flex items-center justify-center text-3xl font-bold border-4 border-white/30 overflow-hidden flex-shrink-0">
                @if($user->photo)
                    <img src="{{ asset('storage/' . $user->photo) }}" alt="Foto" class="w-full h-full object-cover">
                @else
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                @endif
            </div>
            
            <div class="text-center md:text-left flex-1">
                <h1 class="text-3xl font-bold mb-2">Olá, Dr(a). {{ $user->name }}! 👋</h1>
                <p class="text-violet-100 text-lg">
                    {{ $user->specialty ? 'Especialista em ' . $user->specialty->name : 'Profissional de Saúde' }}
                </p>
                <p class="text-sm text-violet-200 mt-2">
                    <i class="far fa-calendar-alt mr-1"></i> {{ now()->isoFormat('dddd, D [de] MMMM [de] YYYY') }}
                </p>
            </div>
        </div>
    </div>

    <!-- Resumo Inteligente (BLOCOS CLICÁVEIS) -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
        
        <a href="{{ route('consultations.index') }}?date={{ now()->format('Y-m-d') }}" 
           class="bg-white p-5 rounded-xl shadow-sm border border-gray-100 hover:shadow-lg transition transform hover:scale-105 cursor-pointer block">
            <div class="flex items-center justify-between mb-3">
                <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-calendar-day text-blue-600 text-xl"></i>
                </div>
                <span class="text-3xl font-bold text-gray-900">{{ $stats['consultas_hoje'] ?? 0 }}</span>
            </div>
            <p class="text-sm font-medium text-gray-500">Consultas Hoje</p>
        </a>

        <a href="{{ route('consultations.index') }}" 
           class="bg-white p-5 rounded-xl shadow-sm border border-gray-100 hover:shadow-lg transition transform hover:scale-105 cursor-pointer block">
            <div class="flex items-center justify-between mb-3">
                <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-clipboard-list text-purple-600 text-xl"></i>
                </div>
                <span class="text-3xl font-bold text-gray-900">{{ $stats['total_consultas'] ?? 0 }}</span>
            </div>
            <p class="text-sm font-medium text-gray-500">Todas as Minhas Consultas</p>
        </a>

        <a href="{{ route('patients.index') }}" 
           class="bg-white p-5 rounded-xl shadow-sm border border-gray-100 hover:shadow-lg transition transform hover:scale-105 cursor-pointer block">
            <div class="flex items-center justify-between mb-3">
                <div class="w-12 h-12 bg-emerald-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-users text-emerald-600 text-xl"></i>
                </div>
                <span class="text-3xl font-bold text-gray-900">{{ $stats['meus_pacientes'] ?? 0 }}</span>
            </div>
            <p class="text-sm font-medium text-gray-500">Meus Pacientes Atendidos</p>
        </a>

        <a href="{{ route('financeiro.index') }}" 
           class="bg-white p-5 rounded-xl shadow-sm border border-gray-100 hover:shadow-lg transition transform hover:scale-105 cursor-pointer block">
            <div class="flex items-center justify-between mb-3">
                <div class="w-12 h-12 bg-amber-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-coins text-amber-600 text-xl"></i>
                </div>
                <span class="text-2xl font-bold text-gray-900">{{ number_format($stats['receita_mensal'] ?? 0, 2, ',', '.') }} <span class="text-sm font-normal text-gray-500">MT</span></span>
            </div>
            <p class="text-sm font-medium text-gray-500">Minha Receita Mensal</p>
        </a>
    </div>

    <!-- Grid: Próximas Consultas + Disponibilidade Semanal -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
        
        <!-- Próximas Consultas -->
        <div class="lg:col-span-2 bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="p-6 border-b border-gray-100 flex items-center justify-between">
                <h2 class="text-lg font-bold text-gray-800 flex items-center gap-2">
                    <i class="fas fa-clock text-violet-600"></i> Próximas Consultas
                </h2>
                <a href="{{ route('consultations.index') }}" class="text-sm text-violet-600 hover:text-violet-800 font-medium hover:underline">
                    Ver todas <i class="fas fa-arrow-right ml-1"></i>
                </a>
            </div>

            <div class="overflow-x-auto">
                @if($upcomingConsultations->count() > 0)
                    <table class="w-full text-left">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Data/Hora</th>
                                <th class="px-6 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Paciente</th>
                                <th class="px-6 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Tipo</th>
                                <th class="px-6 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider text-right">Ação</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach($upcomingConsultations as $consultation)
                                <tr class="hover:bg-gray-50 transition">
                                    <td class="px-6 py-4 text-sm text-gray-900 font-medium">
                                        {{ \Carbon\Carbon::parse($consultation->scheduled_at)->format('d/m/Y H:i') }}
                                    </td>
                                    <td class="px-6 py-4">
                                        <p class="text-sm font-semibold text-gray-900">{{ $consultation->patient->full_name }}</p>
                                        <p class="text-xs text-gray-500">{{ $consultation->specialty->name ?? 'Clínica Geral' }}</p>
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-600 capitalize">
                                        {{ str_replace('_', ' ', $consultation->type) }}
                                    </td>
                                    <td class="px-6 py-4 text-right">
                                        <a href="{{ route('doctor.show', $consultation->id) }}" class="inline-flex items-center gap-1 px-3 py-1.5 bg-violet-50 hover:bg-violet-100 text-violet-700 text-xs font-bold rounded-lg transition">
                                            <i class="fas fa-eye"></i> Detalhes
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @else
                    <div class="text-center py-12">
                        <i class="fas fa-calendar-check text-5xl text-gray-200 mb-4"></i>
                        <p class="text-gray-500 font-medium">Não tem consultas agendadas para os próximos dias.</p>
                    </div>
                @endif
            </div>
        </div>

        <!-- Disponibilidade Semanal (APENAS VISUALIZAÇÃO - Sem botão de editar) -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="p-6 border-b border-gray-100">
                <h2 class="text-lg font-bold text-gray-800 flex items-center gap-2">
                    <i class="fas fa-calendar-week text-violet-600"></i> Minha Disponibilidade
                </h2>
                <p class="text-xs text-gray-500 mt-1">Horário definido pela administração</p>
            </div>
            
            <div class="p-6 space-y-3">
                @foreach($availability as $day => $hours)
                    <div class="flex items-center justify-between py-2 border-b border-gray-50 last:border-0">
                        <span class="text-sm font-medium text-gray-700">{{ $day }}</span>
                        @if($hours === 'Fechado' || $hours === 'Não definido')
                            <span class="text-xs px-2 py-1 bg-gray-100 text-gray-500 rounded-full">
                                {{ $hours }}
                            </span>
                        @else
                            <span class="text-xs px-2 py-1 bg-emerald-100 text-emerald-700 rounded-full font-medium">
                                {{ $hours }}
                            </span>
                        @endif
                    </div>
                @endforeach

                @if(!$user->availability)
                    <div class="mt-4 p-3 bg-blue-50 border border-blue-200 rounded-lg">
                        <p class="text-xs text-blue-800">
                            <i class="fas fa-info-circle mr-1"></i>
                            A administração ainda não definiu sua disponibilidade.
                        </p>
                    </div>
                @endif
            </div>
        </div>
    </div>

</x-layouts.admin>