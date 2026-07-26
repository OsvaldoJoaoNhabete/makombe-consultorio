<x-layouts.admin title="Detalhes da Consulta">

    <div class="mb-6 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <h1 class="text-3xl font-bold text-gray-900 mb-2">Detalhes da Consulta</h1>
            <p class="text-gray-600">Informações completas do atendimento</p>
        </div>
        <div class="flex gap-3">
            <a href="{{ route('consultations.index') }}" class="inline-flex items-center gap-2 px-6 py-3 bg-gray-600 hover:bg-gray-700 text-white font-bold rounded-xl shadow-lg transition">
                <i class="fas fa-arrow-left"></i> Voltar
            </a>
            @if(Auth::user()->hasRole('Administrador|Gerente'))
                <a href="{{ route('consultations.edit', $consultation->id) }}" class="inline-flex items-center gap-2 px-6 py-3 bg-purple-600 hover:bg-purple-700 text-white font-bold rounded-xl shadow-lg transition">
                    <i class="fas fa-edit"></i> Editar
                </a>
            @endif
        </div>
    </div>

    @if (session('success'))
        <div class="mb-6 bg-green-50 border-l-4 border-green-500 p-4 rounded-r-lg shadow-sm">
            <p class="text-sm text-green-700 font-medium"><i class="fas fa-check-circle mr-2"></i>{{ session('success') }}</p>
        </div>
    @endif

    @if (session('error'))
        <div class="mb-6 bg-red-50 border-l-4 border-red-500 p-4 rounded-r-lg shadow-sm">
            <p class="text-sm text-red-700 font-medium"><i class="fas fa-exclamation-circle mr-2"></i>{{ session('error') }}</p>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <!-- Coluna Esquerda: Informações Principais -->
        <div class="lg:col-span-2 space-y-6">
            
            <!-- Dados da Consulta -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center gap-2">
                    <i class="fas fa-calendar-check text-purple-600"></i> Informações da Consulta
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <p class="text-xs text-gray-500 uppercase font-semibold">Paciente</p>
                        <p class="text-gray-900 font-medium">{{ $consultation->patient->full_name ?? 'N/A' }}</p>
                        <p class="text-xs text-gray-500">NID: {{ $consultation->patient->nid ?? 'N/A' }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500 uppercase font-semibold">Médico</p>
                        <p class="text-gray-900 font-medium">Dr(a). {{ $consultation->doctor->name ?? 'N/A' }}</p>
                        <p class="text-xs text-gray-500">{{ $consultation->doctor->specialty->name ?? 'Clínica Geral' }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500 uppercase font-semibold">Tipo de Consulta</p>
                        <p class="text-gray-900 font-medium">
                            @if($consultation->consultationType)
                                <span class="inline-flex items-center gap-1 px-2 py-1 rounded-lg" style="background-color: {{ $consultation->consultationType->color }}20; color: {{ $consultation->consultationType->color }};">
                                    <i class="fas fa-tag"></i> {{ $consultation->consultationType->code }} - {{ $consultation->consultationType->name }}
                                </span>
                            @else
                                <span class="text-gray-500">Não definido</span>
                            @endif
                        </p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500 uppercase font-semibold">Data e Hora</p>
                        <p class="text-gray-900 font-medium">
                            {{ \Carbon\Carbon::parse($consultation->scheduled_at)->format('d/m/Y H:i') }}
                        </p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500 uppercase font-semibold">Tipo de Atendimento</p>
                        <p class="text-gray-900 font-medium">
                            @if($consultation->type === 'presencial')
                                <i class="fas fa-hospital text-blue-600"></i> Presencial
                            @elseif($consultation->type === 'teleconsulta')
                                <i class="fas fa-video text-green-600"></i> Teleconsulta
                            @else
                                <i class="fas fa-home text-amber-600"></i> Domicílio
                            @endif
                        </p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500 uppercase font-semibold">Estado</p>
                        <span class="inline-flex items-center gap-1 px-2.5 py-1 text-xs font-semibold rounded-full 
                            {{ $consultation->status === 'agendada' ? 'bg-blue-100 text-blue-800' : 
                               ($consultation->status === 'confirmada' ? 'bg-green-100 text-green-800' : 
                               ($consultation->status === 'concluida' ? 'bg-purple-100 text-purple-800' : 
                               ($consultation->status === 'cancelada' ? 'bg-red-100 text-red-800' : 'bg-gray-100 text-gray-800'))) }}">
                            {{ ucfirst(str_replace('_', ' ', $consultation->status)) }}
                        </span>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500 uppercase font-semibold">Urgência</p>
                        @if($consultation->is_urgent)
                            <span class="inline-flex items-center gap-1 px-2.5 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-800 animate-pulse">
                                <i class="fas fa-ambulance"></i> Urgente
                            </span>
                        @else
                            <span class="text-gray-600">Normal</span>
                        @endif
                    </div>
                </div>

                @if($consultation->notes)
                    <div class="mt-4 pt-4 border-t">
                        <p class="text-xs text-gray-500 uppercase font-semibold mb-2">Observações</p>
                        <p class="text-gray-700">{{ $consultation->notes }}</p>
                    </div>
                @endif

                @if($consultation->type === 'domicilio' && $consultation->home_visit_address)
                    <div class="mt-4 pt-4 border-t">
                        <p class="text-xs text-gray-500 uppercase font-semibold mb-2">Endereço para Visita</p>
                        <p class="text-gray-700"><i class="fas fa-map-marker-alt text-amber-600 mr-2"></i>{{ $consultation->home_visit_address }}</p>
                    </div>
                @endif
            </div>

            <!-- Pagamento -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center gap-2">
                    <i class="fas fa-credit-card text-purple-600"></i> Informações de Pagamento
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <p class="text-xs text-gray-500 uppercase font-semibold">Modalidade</p>
                        <p class="text-gray-900 font-medium">
                            @php
                                $paymentMethods = [
                                    'numerario' => '💵 Dinheiro',
                                    'mobile_money' => '📱 Mobile Money',
                                    'pos_tpa' => '💳 POS/TPA',
                                    'transferencia' => '🏦 Transferência',
                                    'seguro' => '️ Seguro'
                                ];
                            @endphp
                            {{ $paymentMethods[$consultation->payment_method] ?? $consultation->payment_method }}
                        </p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500 uppercase font-semibold">Valor</p>
                        <p class="text-gray-900 font-medium text-lg font-bold">{{ number_format($consultation->total_amount, 2, ',', '.') }} MT</p>
                    </div>
                    @if($consultation->payment_provider)
                        <div>
                            <p class="text-xs text-gray-500 uppercase font-semibold">Provedor/Seguradora</p>
                            <p class="text-gray-900 font-medium">{{ $consultation->payment_provider }}</p>
                        </div>
                    @endif
                    @if($consultation->payment_reference)
                        <div>
                            <p class="text-xs text-gray-500 uppercase font-semibold">Referência/Nº Transação</p>
                            <p class="text-gray-900 font-medium">{{ $consultation->payment_reference }}</p>
                        </div>
                    @endif
                    <div>
                        <p class="text-xs text-gray-500 uppercase font-semibold">Estado do Pagamento</p>
                        @if($consultation->payment_confirmed)
                            <span class="inline-flex items-center gap-1 px-2.5 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">
                                <i class="fas fa-check-circle"></i> Confirmado
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1 px-2.5 py-1 text-xs font-semibold rounded-full bg-amber-100 text-amber-800">
                                <i class="fas fa-clock"></i> Pendente
                            </span>
                        @endif
                    </div>
                </div>

                <!-- Formulário de Registo de Pagamento -->
                @if(!$consultation->payment_confirmed && Auth::user()->hasRole('Administrador|Gerente|Atendente|Financeiro'))
                    <div class="mt-4 pt-4 border-t">
                        <h4 class="text-sm font-semibold text-gray-700 mb-3">
                            <i class="fas fa-edit text-blue-600"></i> Registar/Atualizar Detalhes do Pagamento
                        </h4>
                        
                        <form method="POST" action="{{ route('consultations.register-payment', $consultation->id) }}" class="space-y-4">
                            @csrf
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Método de Pagamento</label>
                                    <select name="payment_method" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 outline-none" required>
                                        <option value="numerario" {{ old('payment_method', $consultation->payment_method) == 'numerario' ? 'selected' : '' }}>💵 Dinheiro (Numerário)</option>
                                        <option value="mobile_money" {{ old('payment_method', $consultation->payment_method) == 'mobile_money' ? 'selected' : '' }}>📱 Carteiras Móveis (M-Pesa, e-Mola)</option>
                                        <option value="pos_tpa" {{ old('payment_method', $consultation->payment_method) == 'pos_tpa' ? 'selected' : '' }}>💳 Cartões Bancários (POS/TPA)</option>
                                        <option value="transferencia" {{ old('payment_method', $consultation->payment_method) == 'transferencia' ? 'selected' : '' }}>🏦 Transferências Bancárias</option>
                                        <option value="seguro" {{ old('payment_method', $consultation->payment_method) == 'seguro' ? 'selected' : '' }}>🛡️ Seguros de Saúde</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Provedor/Seguradora</label>
                                    <input type="text" name="payment_provider" value="{{ old('payment_provider', $consultation->payment_provider) }}" 
                                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 outline-none"
                                           placeholder="Ex: M-Pesa, AMS, BCI">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Referência/Nº Transação</label>
                                    <input type="text" name="payment_reference" value="{{ old('payment_reference', $consultation->payment_reference) }}" 
                                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 outline-none"
                                           placeholder="Ex: ID123456789">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Valor (MT) <span class="text-red-500">*</span></label>
                                    <input type="number" name="total_amount" step="0.01" min="0.01" required
                                           value="{{ old('total_amount', $consultation->total_amount) }}" 
                                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 outline-none">
                                    <p class="text-xs text-gray-500 mt-1">
                                        <i class="fas fa-info-circle"></i> O valor deve ser superior a 0 MT
                                    </p>
                                </div>
                            </div>
                            <button type="submit" class="w-full px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-lg transition flex items-center justify-center gap-2">
                                <i class="fas fa-save"></i> Registar/Atualizar Detalhes do Pagamento
                            </button>
                        </form>
                    </div>
                @endif

                <!-- Botão Confirmar Pagamento (com validação de valor) -->
                @if(!$consultation->payment_confirmed && Auth::user()->hasRole('Administrador|Gerente|Atendente|Financeiro'))
                    <div class="mt-4 pt-4 border-t">
                        @if($consultation->total_amount > 0)
                            <form method="POST" action="{{ route('consultations.confirm-payment', $consultation->id) }}" class="inline w-full" onsubmit="return confirm('Confirma o pagamento de {{ number_format($consultation->total_amount, 2) }} MT e o agendamento desta consulta?')">
                                @csrf
                                <button type="submit" class="w-full px-4 py-3 bg-green-600 hover:bg-green-700 text-white font-bold rounded-lg transition flex items-center justify-center gap-2 text-lg">
                                    <i class="fas fa-check-circle"></i> Confirmar Pagamento e Agendar Consulta
                                </button>
                            </form>
                            <p class="text-xs text-gray-500 mt-2">
                                <i class="fas fa-info-circle"></i> Ao confirmar, a consulta mudará de estado para "Confirmada"
                            </p>
                        @else
                            <div class="bg-red-50 border border-red-200 rounded-lg p-4">
                                <p class="text-sm text-red-800 font-semibold mb-2">
                                    <i class="fas fa-exclamation-circle"></i> Valor da consulta não definido
                                </p>
                                <p class="text-xs text-red-600">
                                    É necessário registar o valor do pagamento (superior a 0 MT) antes de confirmar.
                                </p>
                            </div>
                        @endif
                    </div>
                @elseif($consultation->payment_confirmed)
                    <div class="mt-4 pt-4 border-t bg-green-50 rounded-lg p-4">
                        <p class="text-sm text-green-800 font-semibold">
                            <i class="fas fa-check-circle"></i> Pagamento confirmado
                        </p>
                        @if($consultation->paymentConfirmedBy)
                            <p class="text-xs text-green-700 mt-1">
                                Por: {{ $consultation->paymentConfirmedBy->name }} em {{ $consultation->payment_confirmed_at->format('d/m/Y H:i') }}
                            </p>
                        @endif
                    </div>
                @endif
            </div>

            <!-- Teleconsulta -->
            @if($consultation->type === 'teleconsulta')
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                    <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center gap-2">
                        <i class="fas fa-video text-purple-600"></i> Gestão de Teleconsulta
                    </h3>
                    
                    <div class="space-y-3">
                        <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                            <span class="text-sm text-gray-600">Estado da Teleconsulta:</span>
                            <span class="px-3 py-1 text-xs font-semibold rounded-full 
                                {{ $consultation->teleconsultation_status === 'em_andamento' ? 'bg-green-100 text-green-800' : 
                                   ($consultation->teleconsultation_status === 'concluida' ? 'bg-purple-100 text-purple-800' : 
                                   ($consultation->teleconsultation_authorized ? 'bg-blue-100 text-blue-800' : 'bg-amber-100 text-amber-800')) }}">
                                {{ ucfirst(str_replace('_', ' ', $consultation->teleconsultation_status)) }}
                            </span>
                        </div>

                        @if($consultation->teleconsultation_duration_minutes)
                            <div class="flex items-center justify-between p-3 bg-purple-50 rounded-lg">
                                <span class="text-sm text-gray-600">Duração:</span>
                                <span class="text-sm font-bold text-purple-700">{{ $consultation->teleconsultation_duration_minutes }} minutos</span>
                            </div>
                        @endif

                        <!-- Link da Sala Jitsi -->
                        @if($consultation->location)
                            <div class="mt-4 p-4 bg-indigo-50 border border-indigo-200 rounded-xl">
                                <p class="text-sm text-indigo-800 mb-2 font-semibold">
                                    <i class="fas fa-link"></i> Link da Sala de Videochamada:
                                </p>
                                <a href="{{ $consultation->location }}" target="_blank" class="block p-3 bg-white rounded-lg text-indigo-600 hover:bg-indigo-100 transition font-medium">
                                    <i class="fas fa-external-link-alt mr-2"></i> {{ $consultation->location }}
                                </a>
                            </div>
                        @endif

                        <!-- Botões de Ação -->
                        @if(Auth::user()->hasRole('Administrador|Gerente|Atendente'))
                            <div class="mt-4 pt-4 border-t flex flex-wrap gap-3">
                                @if(!$consultation->teleconsultation_authorized)
                                    <form method="POST" action="{{ route('consultations.authorize-teleconsultation', $consultation->id) }}" class="inline">
                                        @csrf
                                        <button type="submit" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-bold rounded-lg transition">
                                            <i class="fas fa-check"></i> Autorizar Teleconsulta
                                        </button>
                                    </form>
                                @endif

                                @if($consultation->teleconsultation_authorized && $consultation->teleconsultation_status !== 'em_andamento' && $consultation->teleconsultation_status !== 'concluida')
                                    <form method="POST" action="{{ route('consultations.start-teleconsultation', $consultation->id) }}" class="inline">
                                        @csrf
                                        <button type="submit" class="px-4 py-2 bg-green-600 hover:bg-green-700 text-white text-sm font-bold rounded-lg transition">
                                            <i class="fas fa-play"></i> Iniciar Consulta
                                        </button>
                                    </form>
                                @endif

                                @if($consultation->teleconsultation_status === 'em_andamento')
                                    <form method="POST" action="{{ route('consultations.end-teleconsultation', $consultation->id) }}" class="inline">
                                        @csrf
                                        <button type="submit" class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white text-sm font-bold rounded-lg transition">
                                            <i class="fas fa-stop"></i> Terminar Consulta
                                        </button>
                                    </form>
                                    <a href="{{ $consultation->location }}" target="_blank" class="px-4 py-2 bg-purple-600 hover:bg-purple-700 text-white text-sm font-bold rounded-lg transition">
                                        <i class="fas fa-video"></i> Abrir Sala
                                    </a>
                                @endif
                            </div>
                        @endif
                    </div>
                </div>
            @endif

            <!-- Dados Clínicos (apenas se concluída) -->
            @if($consultation->status === 'concluida')
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                    <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center gap-2">
                        <i class="fas fa-file-medical text-purple-600"></i> Dados Clínicos
                    </h3>
                    
                    @if($consultation->prescription)
                        <div class="mb-4">
                            <p class="text-xs text-gray-500 uppercase font-semibold mb-2">Prescrição Médica</p>
                            <div class="p-4 bg-gray-50 rounded-lg text-gray-700 whitespace-pre-line">{{ $consultation->prescription }}</div>
                        </div>
                    @endif

                    @if($consultation->clinical_notes || $consultation->diagnosis)
                        <div class="mb-4">
                            <p class="text-xs text-gray-500 uppercase font-semibold mb-2">Diagnóstico e Exames</p>
                            <div class="p-4 bg-gray-50 rounded-lg text-gray-700 whitespace-pre-line">
                                {{ $consultation->diagnosis }}
                                {{ $consultation->clinical_notes }}
                            </div>
                        </div>
                    @endif

                    @if($consultation->observations)
                        <div>
                            <p class="text-xs text-gray-500 uppercase font-semibold mb-2">Observações</p>
                            <div class="p-4 bg-gray-50 rounded-lg text-gray-700 whitespace-pre-line">{{ $consultation->observations }}</div>
                        </div>
                    @endif

                    <div class="mt-4">
                        <a href="{{ route('consultations.print.note', $consultation->id) }}" target="_blank" class="inline-flex items-center gap-2 px-6 py-3 bg-indigo-600 hover:bg-indigo-700 text-white font-bold rounded-xl transition">
                            <i class="fas fa-print"></i> Imprimir Nota Médica
                        </a>
                    </div>
                </div>
            @endif

        </div>

        <!-- Coluna Direita: Resumo e Ações -->
        <div class="space-y-6">
            
            <!-- Resumo Rápido -->
            <div class="bg-gradient-to-br from-purple-600 to-indigo-700 rounded-xl shadow-lg p-6 text-white">
                <h3 class="text-lg font-bold mb-4">Resumo</h3>
                <div class="space-y-3 text-sm">
                    <div class="flex justify-between">
                        <span class="text-purple-200">Consulta #</span>
                        <span class="font-bold">{{ $consultation->id }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-purple-200">Criada por</span>
                        <span class="font-medium">{{ $consultation->createdBy->name ?? 'Sistema' }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-purple-200">Data de criação</span>
                        <span class="font-medium">{{ $consultation->created_at->format('d/m/Y H:i') }}</span>
                    </div>
                    @if($consultation->payment_confirmed)
                        <div class="flex justify-between">
                            <span class="text-purple-200">Confirmada por</span>
                            <span class="font-medium">{{ $consultation->paymentConfirmedBy->name ?? 'N/A' }}</span>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Ações Rápidas -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <h3 class="text-lg font-bold text-gray-800 mb-4">Ações Rápidas</h3>
                <div class="space-y-2">
                    @if(in_array($consultation->status, ['agendada', 'confirmada']))
                        <form method="POST" action="{{ route('consultations.complete', $consultation->id) }}" class="inline w-full">
                            @csrf
                            <button type="submit" class="w-full px-4 py-2.5 bg-green-600 hover:bg-green-700 text-white font-bold rounded-lg transition text-sm">
                                <i class="fas fa-check-circle"></i> Marcar como Concluída
                            </button>
                        </form>
                        
                        <form method="POST" action="{{ route('consultations.cancel', $consultation->id) }}" class="inline w-full" onsubmit="return confirm('Tem a certeza que deseja cancelar esta consulta?')">
                            @csrf
                            <button type="submit" class="w-full px-4 py-2.5 bg-red-600 hover:bg-red-700 text-white font-bold rounded-lg transition text-sm">
                                <i class="fas fa-times-circle"></i> Cancelar Consulta
                            </button>
                        </form>
                    @endif

                    @if(Auth::user()->hasRole('Administrador|Gerente'))
                        <a href="{{ route('consultations.edit', $consultation->id) }}" class="block w-full px-4 py-2.5 bg-purple-600 hover:bg-purple-700 text-white font-bold rounded-lg transition text-sm text-center">
                            <i class="fas fa-edit"></i> Editar Consulta
                        </a>
                    @endif
                </div>
            </div>

        </div>
    </div>

</x-layouts.admin>