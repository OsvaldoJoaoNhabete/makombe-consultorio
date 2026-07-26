<x-layouts.admin title="{{ isset($quote) ? 'Editar Cotação' : 'Nova Cotação' }}">

    <!-- Cabeçalho -->
    <div class="mb-6 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <h1 class="text-3xl font-bold text-gray-900 mb-2">
                {{ isset($quote) ? '✏️ Editar Cotação' : '➕ Nova Cotação' }}
            </h1>
            <p class="text-gray-600">
                {{ isset($quote) ? 'Atualizar informações da cotação' : 'Preencha os dados para gerar uma nova cotação para o paciente.' }}
            </p>
        </div>
        <a href="{{ route('quotes.index') }}" 
           class="inline-flex items-center gap-2 px-6 py-3 bg-gray-600 hover:bg-gray-700 text-white font-bold rounded-xl shadow-lg transition">
            <i class="fas fa-arrow-left"></i> Voltar à lista
        </a>
    </div>

    @if ($errors->any())
        <div class="mb-6 bg-red-50 border-l-4 border-red-500 p-4 rounded-r-lg shadow-sm">
            <div class="flex">
                <div class="flex-shrink-0"><i class="fas fa-exclamation-circle text-red-500 text-xl"></i></div>
                <div class="ml-3">
                    <h3 class="text-sm font-bold text-red-800">Por favor, corrija os seguintes erros:</h3>
                    <ul class="mt-2 text-sm text-red-700 list-disc pl-5 space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    @endif

    <!-- Formulário -->
    <form method="POST" action="{{ isset($quote) ? route('quotes.update', $quote->id) : route('quotes.store') }}" class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        @csrf
        @if(isset($quote))
            @method('PUT')
        @endif

        <div class="p-6 md:p-8 space-y-8">
            
            <!-- Dados do Paciente -->
            <div>
                <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center gap-2">
                    <i class="fas fa-user-injured text-purple-600"></i> Paciente
                </h3>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Selecionar Paciente <span class="text-red-500">*</span>
                    </label>
                    <select name="patient_id" required class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500 outline-none bg-white">
                        <option value="">Escolha um paciente...</option>
                        @foreach($patients ?? [] as $patient)
                            <option value="{{ $patient->id }}" {{ (isset($quote) && $quote->patient_id == $patient->id) ? 'selected' : '' }}>
                                {{ $patient->full_name }} (NID: {{ $patient->nid }})
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <hr class="border-gray-100">

            <!-- Detalhes da Cotação -->
            <div>
                <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center gap-2">
                    <i class="fas fa-file-invoice-dollar text-purple-600"></i> Detalhes Financeiros
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Descrição dos Serviços <span class="text-red-500">*</span>
                        </label>
                        <textarea name="description" rows="3" required 
                                  class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500 outline-none" 
                                  placeholder="Ex: Consulta de Cardiologia + Ecocardiograma">{{ old('description', $quote->description ?? '') }}</textarea>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Valor Total (MT) <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <input type="number" name="total_amount" step="0.01" min="0" required 
                                   value="{{ old('total_amount', $quote->total_amount ?? '') }}" 
                                   class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500 outline-none" 
                                   placeholder="0.00">
                            <span class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 font-semibold">MT</span>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Validade da Cotação <span class="text-red-500">*</span>
                        </label>
                        <input type="date" name="valid_until" required 
                               value="{{ old('valid_until', isset($quote) ? \Carbon\Carbon::parse($quote->valid_until)->format('Y-m-d') : '') }}" 
                               class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500 outline-none">
                    </div>

                    <!-- Campo de Seguradora (O que causava o erro) -->
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Seguradora / Convênio <span class="text-gray-400 text-xs">(Opcional)</span>
                        </label>
                        <select name="insurance_id" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500 outline-none bg-white">
                            <option value="">Nenhum (Pagamento Particular)</option>
                            @foreach($insurances ?? [] as $insurance)
                                <option value="{{ $insurance->id }}" {{ (isset($quote) && $quote->insurance_id == $insurance->id) ? 'selected' : '' }}>
                                    {{ $insurance->name }}
                                </option>
                            @endforeach
                        </select>
                        <p class="text-xs text-gray-500 mt-1">Selecione se esta cotação for destinada a um seguro de saúde.</p>
                    </div>

                    @if(isset($quote))
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Estado</label>
                            <select name="status" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500 outline-none bg-white">
                                <option value="rascunho" {{ old('status', $quote->status) == 'rascunho' ? 'selected' : '' }}>Rascunho</option>
                                <option value="pendente" {{ old('status', $quote->status) == 'pendente' ? 'selected' : '' }}>Pendente de Aprovação</option>
                                <option value="aprovada" {{ old('status', $quote->status) == 'aprovada' ? 'selected' : '' }}>Aprovada</option>
                                <option value="recusada" {{ old('status', $quote->status) == 'recusada' ? 'selected' : '' }}>Recusada</option>
                            </select>
                        </div>
                    @endif
                </div>
            </div>

        </div>

        <!-- Botões de Ação -->
        <div class="bg-gray-50 px-6 md:px-8 py-5 flex items-center justify-end gap-4 border-t border-gray-100">
            <a href="{{ route('quotes.index') }}" class="px-6 py-2.5 border border-gray-300 text-gray-700 font-medium rounded-lg hover:bg-gray-100 transition-colors">
                Cancelar
            </a>
            <button type="submit" class="px-8 py-2.5 bg-purple-600 text-white font-bold rounded-lg hover:bg-purple-700 shadow-md transition-all transform hover:scale-105 flex items-center gap-2">
                <i class="fas fa-save"></i> {{ isset($quote) ? 'Guardar Alterações' : 'Criar Cotação' }}
            </button>
        </div>
    </form>

</x-layouts.admin>