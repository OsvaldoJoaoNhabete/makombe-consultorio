<x-layouts.admin title="Histórico de Atividades">

    <!-- Cabeçalho -->
    <div class="mb-6 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <h1 class="text-3xl font-bold text-gray-900 mb-2">
                <i class="fas fa-history text-violet-600 mr-2"></i>
                Histórico de Atividades do Sistema
            </h1>
            <p class="text-gray-600">Registo detalhado e imutável de todas as ações realizadas no sistema</p>
        </div>
        
        <!-- Nota: Botão de eliminação removido intencionalmente para garantir a integridade da auditoria -->
    </div>

    <!-- Estatísticas -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
        <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-list text-blue-600"></i>
                </div>
                <div>
                    <p class="text-xs text-gray-500 uppercase font-semibold">Total de Registos</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $stats['total'] ?? 0 }}</p>
                </div>
            </div>
        </div>
        
        <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-calendar-day text-green-600"></i>
                </div>
                <div>
                    <p class="text-xs text-gray-500 uppercase font-semibold">Hoje</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $stats['hoje'] ?? 0 }}</p>
                </div>
            </div>
        </div>
        
        <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-purple-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-calendar-week text-purple-600"></i>
                </div>
                <div>
                    <p class="text-xs text-gray-500 uppercase font-semibold">Esta Semana</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $stats['esta_semana'] ?? 0 }}</p>
                </div>
            </div>
        </div>
        
        <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-amber-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-calendar-month text-amber-600"></i>
                </div>
                <div>
                    <p class="text-xs text-gray-500 uppercase font-semibold">Este Mês</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $stats['este_mes'] ?? 0 }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Filtros -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 mb-6">
        <form method="GET" action="{{ route('activities.index') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div class="md:col-span-2">
                <label class="block text-xs font-semibold text-gray-600 mb-1">Pesquisar</label>
                <input type="text" name="search" value="{{ $search ?? '' }}" 
                       placeholder="Utilizador, descrição..." 
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-violet-500 outline-none text-sm">
            </div>
            
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1">Ação</label>
                <select name="action" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-violet-500 outline-none text-sm">
                    <option value="all" {{ ($action ?? 'all') === 'all' ? 'selected' : '' }}>Todas as Ações</option>
                    @foreach($actionTypes ?? [] as $code => $label)
                        <option value="{{ $code }}" {{ ($action ?? '') === $code ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            
            <div class="flex items-end">
                <button type="submit" class="w-full px-4 py-2 bg-violet-600 hover:bg-violet-700 text-white font-bold rounded-lg transition text-sm">
                    <i class="fas fa-filter mr-1"></i> Filtrar
                </button>
            </div>
        </form>
    </div>

    <!-- Lista de Atividades -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="p-4 border-b border-gray-100 bg-gray-50">
            <h2 class="text-lg font-bold text-gray-800">
                <i class="fas fa-stream text-violet-600 mr-2"></i>
                Registos de Atividades
            </h2>
        </div>

        @if(isset($activities) && $activities->count() > 0)
            <div class="divide-y divide-gray-100">
                @foreach($activities as $activity)
                    <div class="p-4 hover:bg-gray-50 transition">
                        <div class="flex items-start gap-4">
                            <!-- Ícone da Ação -->
                            <div class="flex-shrink-0">
                                @php
                                    $iconColor = 'bg-gray-100 text-gray-600';
                                    $icon = 'fa-info-circle';
                                    
                                    switch($activity->action) {
                                        case 'CREATE':
                                            $iconColor = 'bg-green-100 text-green-600';
                                            $icon = 'fa-plus-circle';
                                            break;
                                        case 'UPDATE':
                                            $iconColor = 'bg-blue-100 text-blue-600';
                                            $icon = 'fa-edit';
                                            break;
                                        case 'DELETE':
                                            $iconColor = 'bg-red-100 text-red-600';
                                            $icon = 'fa-trash-alt';
                                            break;
                                        case 'VIEW':
                                            $iconColor = 'bg-purple-100 text-purple-600';
                                            $icon = 'fa-eye';
                                            break;
                                        case 'LOGIN':
                                            $iconColor = 'bg-emerald-100 text-emerald-600';
                                            $icon = 'fa-sign-in-alt';
                                            break;
                                        case 'LOGOUT':
                                            $iconColor = 'bg-orange-100 text-orange-600';
                                            $icon = 'fa-sign-out-alt';
                                            break;
                                        case 'APPROVE':
                                            $iconColor = 'bg-green-100 text-green-600';
                                            $icon = 'fa-check-circle';
                                            break;
                                        case 'REJECT':
                                            $iconColor = 'bg-red-100 text-red-600';
                                            $icon = 'fa-times-circle';
                                            break;
                                        case 'CONFIRM':
                                            $iconColor = 'bg-blue-100 text-blue-600';
                                            $icon = 'fa-check-double';
                                            break;
                                        case 'CANCEL':
                                            $iconColor = 'bg-gray-100 text-gray-600';
                                            $icon = 'fa-ban';
                                            break;
                                        case 'COMPLETE':
                                            $iconColor = 'bg-indigo-100 text-indigo-600';
                                            $icon = 'fa-flag-checkered';
                                            break;
                                        case 'PRINT':
                                            $iconColor = 'bg-pink-100 text-pink-600';
                                            $icon = 'fa-print';
                                            break;
                                    }
                                @endphp
                                
                                <div class="w-12 h-12 rounded-full {{ $iconColor }} flex items-center justify-center">
                                    <i class="fas {{ $icon }} text-xl"></i>
                                </div>
                            </div>

                            <!-- Conteúdo -->
                            <div class="flex-1 min-w-0">
                                <!-- Cabeçalho -->
                                <div class="flex items-center justify-between mb-2">
                                    <div class="flex items-center gap-2">
                                        <span class="px-2 py-1 text-xs font-bold rounded {{ $iconColor }}">
                                            {{ $actionTypes[$activity->action] ?? $activity->action }}
                                        </span>
                                        
                                        @if($activity->model_type)
                                            <span class="px-2 py-1 text-xs font-medium bg-gray-100 text-gray-700 rounded">
                                                {{ $modelTypes[$activity->model_type] ?? 'Registo' }}
                                            </span>
                                        @endif
                                    </div>
                                    
                                    <div class="text-right">
                                        <p class="text-sm text-gray-600">
                                            <i class="far fa-clock mr-1"></i>
                                            {{ \Carbon\Carbon::parse($activity->created_at)->format('d/m/Y H:i') }}
                                        </p>
                                        <p class="text-xs text-gray-400">
                                            {{ \Carbon\Carbon::parse($activity->created_at)->diffForHumans() }}
                                        </p>
                                    </div>
                                </div>

                                <!-- Descrição -->
                                <p class="text-sm text-gray-800 font-medium mb-2">
                                    {{ $activity->description }}
                                </p>

                                <!-- Detalhes Adicionais -->
                                <div class="flex flex-wrap items-center gap-4 text-xs text-gray-500">
                                    @if($activity->user)
                                        <span class="flex items-center gap-1">
                                            <i class="fas fa-user"></i>
                                            <strong>{{ $activity->user->name }}</strong>
                                        </span>
                                    @endif
                                    
                                    @if($activity->ip_address)
                                        <span class="flex items-center gap-1">
                                            <i class="fas fa-network-wired"></i>
                                            {{ $activity->ip_address }}
                                        </span>
                                    @endif

                                    @if($activity->model_id && $activity->model_type)
                                        <span class="flex items-center gap-1">
                                            <i class="fas fa-hashtag"></i>
                                            ID: {{ $activity->model_id }}
                                        </span>
                                    @endif
                                </div>

                                <!-- Dados Antigos e Novos (se existirem) -->
                                @if($activity->old_values || $activity->new_values)
                                    <div class="mt-3 pt-3 border-t border-gray-200">
                                        @if($activity->old_values)
                                            <div class="mb-2">
                                                <p class="text-xs font-semibold text-gray-600 mb-1">
                                                    <i class="fas fa-history mr-1"></i> Valores Anteriores:
                                                </p>
                                                <div class="bg-gray-50 p-2 rounded text-xs font-mono overflow-x-auto">
                                                    <pre class="text-gray-700">{{ json_encode($activity->old_values, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
                                                </div>
                                            </div>
                                        @endif
                                        
                                        @if($activity->new_values)
                                            <div>
                                                <p class="text-xs font-semibold text-gray-600 mb-1">
                                                    <i class="fas fa-arrow-right mr-1"></i> Novos Valores:
                                                </p>
                                                <div class="bg-green-50 p-2 rounded text-xs font-mono overflow-x-auto">
                                                    <pre class="text-gray-700">{{ json_encode($activity->new_values, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Paginação -->
            @if($activities->hasPages())
                <div class="p-4 border-t border-gray-100 bg-gray-50">
                    {{ $activities->links() }}
                </div>
            @endif
        @else
            <div class="text-center py-12">
                <i class="fas fa-clipboard-list text-6xl text-gray-200 mb-4"></i>
                <p class="text-gray-500 font-medium text-lg">Nenhuma atividade encontrada</p>
                <p class="text-gray-400 text-sm mt-1">As atividades realizadas aparecerão aqui</p>
            </div>
        @endif
    </div>

</x-layouts.admin>