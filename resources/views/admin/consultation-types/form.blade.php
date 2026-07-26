<x-layouts.admin title="{{ isset($type) ? 'Editar Tipo de Consulta' : 'Novo Tipo de Consulta' }}">

    <!-- Cabeçalho -->
    <div class="mb-6 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <h1 class="text-3xl font-bold text-gray-900 mb-2">
                {{ isset($type) ? '✏️ Editar Tipo de Consulta' : '➕ Novo Tipo de Consulta' }}
            </h1>
            <p class="text-gray-600">
                {{ isset($type) ? 'Atualizar informações de ' . $type->name : 'Registar um novo tipo de consulta e o seu preço base.' }}
            </p>
        </div>
        <a href="{{ route('consultation-types.index') }}" 
           class="inline-flex items-center gap-2 px-6 py-3 bg-gray-600 hover:bg-gray-700 text-white font-bold rounded-xl shadow-lg transition">
            <i class="fas fa-arrow-left"></i> Voltar à lista
        </a>
    </div>

    <!-- Formulário -->
    <form method="POST" action="{{ isset($type) ? route('consultation-types.update', $type->id) : route('consultation-types.store') }}" 
          class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden" id="typeForm">
        @csrf
        @if(isset($type))
            @method('PUT')
        @endif

        @if ($errors->any())
            <div class="mx-6 mt-6 bg-red-50 border-l-4 border-red-500 p-4 rounded-r-lg shadow-sm">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <i class="fas fa-exclamation-circle text-red-500 text-xl"></i>
                    </div>
                    <div class="ml-3">
                        <h3 class="text-sm font-bold text-red-800">
                            Por favor, corrija os seguintes erros:
                        </h3>
                        <div class="mt-2 text-sm text-red-700">
                            <ul class="list-disc pl-5 space-y-1">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        <div class="p-6 md:p-8 space-y-8">
            
            <!-- Identificação -->
            <div>
                <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center gap-2">
                    <i class="fas fa-tag text-purple-600"></i> Identificação
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Código <span class="text-red-500">*</span>
                            <span class="text-gray-400 text-xs ml-1">(Ex: CONSESP, CONSUCGL)</span>
                        </label>
                        <input type="text" name="code" id="code" value="{{ old('code', $type->code ?? '') }}" 
                               class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500 outline-none transition font-mono uppercase {{ $errors->has('code') ? 'border-red-500 bg-red-50' : '' }}" 
                               placeholder="Ex: CONSESP" required maxlength="20">
                        @error('code') <p class="mt-1 text-sm text-red-600"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Categoria <span class="text-red-500">*</span>
                            <span class="text-gray-400 text-xs ml-1">(Ex: A, B, C)</span>
                        </label>
                        <input type="text" name="category" id="category" value="{{ old('category', $type->category ?? '') }}" 
                               class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500 outline-none transition uppercase {{ $errors->has('category') ? 'border-red-500 bg-red-50' : '' }}" 
                               placeholder="Ex: A" required maxlength="10">
                        @error('category') <p class="mt-1 text-sm text-red-600"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p> @enderror
                    </div>

                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Nome / Descrição <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="name" id="name" value="{{ old('name', $type->name ?? '') }}" 
                               class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500 outline-none transition {{ $errors->has('name') ? 'border-red-500 bg-red-50' : '' }}" 
                               placeholder="Ex: Primeira Consulta - Especialidade" required maxlength="255">
                        @error('name') <p class="mt-1 text-sm text-red-600"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p> @enderror
                    </div>
                </div>
            </div>

            <hr class="border-gray-100">

            <!-- Valores e Preços -->
            <div>
                <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center gap-2">
                    <i class="fas fa-money-bill-wave text-purple-600"></i> Valores e Preços
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Preço Base (MT) <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <input type="number" name="base_price" id="base_price" step="0.01" min="0" 
                                   value="{{ old('base_price', $type->base_price ?? '') }}" 
                                   class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500 outline-none transition {{ $errors->has('base_price') ? 'border-red-500 bg-red-50' : '' }}" 
                                   placeholder="0.00" required>
                            <span class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 font-semibold">MT</span>
                        </div>
                        @error('base_price') <p class="mt-1 text-sm text-red-600"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            IVA (%) <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <input type="number" name="iva_percentage" id="iva_percentage" step="0.01" min="0" max="100" 
                                   value="{{ old('iva_percentage', $type->iva_percentage ?? '5.00') }}" 
                                   class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500 outline-none transition {{ $errors->has('iva_percentage') ? 'border-red-500 bg-red-50' : '' }}" 
                                   placeholder="5.00" required>
                            <span class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 font-semibold">%</span>
                        </div>
                        @error('iva_percentage') <p class="mt-1 text-sm text-red-600"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p> @enderror
                    </div>
                </div>
            </div>

            <hr class="border-gray-100">

            <!-- Personalização -->
            <div>
                <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center gap-2">
                    <i class="fas fa-palette text-purple-600"></i> Personalização
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Cor de Identificação <span class="text-gray-400 text-xs">(Opcional)</span>
                        </label>
                        <div class="flex items-center gap-3">
                            <input type="color" name="color" id="color" value="{{ old('color', $type->color ?? '#6d28d9') }}" 
                                   class="w-16 h-12 border border-gray-300 rounded-lg cursor-pointer">
                            <input type="text" name="color_text" id="color_text" value="{{ old('color', $type->color ?? '#6d28d9') }}" 
                                   class="flex-1 px-4 py-2.5 border border-gray-300 rounded-lg font-mono uppercase" 
                                   placeholder="#6d28d9" maxlength="20">
                        </div>
                        <p class="mt-1 text-xs text-gray-500">Usada para identificar visualmente este tipo de consulta</p>
                    </div>

                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Descrição Detalhada <span class="text-gray-400 text-xs">(Opcional)</span>
                        </label>
                        <textarea name="description" id="description" rows="3" 
                                  class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500 outline-none transition" 
                                  placeholder="Ex: Primeira consulta com especialista, inclui avaliação inicial e plano de tratamento.">{{ old('description', $type->description ?? '') }}</textarea>
                        @error('description') <p class="mt-1 text-sm text-red-600"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p> @enderror
                    </div>
                </div>
            </div>

        </div>

        <!-- Botões de Ação -->
        <div class="bg-gray-50 px-6 md:px-8 py-5 flex items-center justify-end gap-4 border-t border-gray-100">
            <a href="{{ route('consultation-types.index') }}" class="px-6 py-2.5 border border-gray-300 text-gray-700 font-medium rounded-lg hover:bg-gray-100 transition-colors">
                Cancelar
            </a>
            <button type="submit" class="px-8 py-2.5 bg-purple-600 text-white font-bold rounded-lg hover:bg-purple-700 shadow-md transition-all transform hover:scale-105 flex items-center gap-2">
                <i class="fas fa-save"></i> {{ isset($type) ? 'Guardar Alterações' : 'Criar Tipo de Consulta' }}
            </button>
        </div>
    </form>

</x-layouts.admin>

<script>
    // Sincronizar color picker com campo de texto
    document.getElementById('color').addEventListener('input', function(e) {
        document.getElementById('color_text').value = e.target.value;
    });
    
    document.getElementById('color_text').addEventListener('input', function(e) {
        const value = e.target.value;
        if (/^#[0-9A-F]{6}$/i.test(value)) {
            document.getElementById('color').value = value;
        }
    });
</script>