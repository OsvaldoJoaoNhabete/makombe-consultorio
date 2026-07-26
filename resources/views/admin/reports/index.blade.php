<x-layouts.admin title="Gerar Relatórios">

    <div class="mb-6">
        <h1 class="text-3xl font-bold text-gray-900 mb-2">Central de Relatórios</h1>
        <p class="text-gray-600">Selecione os parâmetros para gerar relatórios profissionais em PDF ou para impressão.</p>
    </div>

    <div class="max-w-3xl bg-white rounded-xl shadow-sm border border-gray-200 p-8">
        <form action="{{ route('reports.generate.consultations') }}" method="GET" class="space-y-6">
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Data Início -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Data Inicial <span class="text-red-500">*</span></label>
                    <input type="date" name="start_date" required value="{{ old('start_date', now()->subDays(30)->format('Y-m-d')) }}" 
                           class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500 outline-none">
                </div>

                <!-- Data Fim -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Data Final <span class="text-red-500">*</span></label>
                    <input type="date" name="end_date" required value="{{ old('end_date', now()->format('Y-m-d')) }}" 
                           class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500 outline-none">
                </div>

                <!-- Médico -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Médico (Opcional)</label>
                    <select name="doctor_id" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500 outline-none bg-white">
                        <option value="">Todos os Médicos</option>
                        @foreach($doctors as $doctor)
                            <option value="{{ $doctor->id }}" {{ old('doctor_id') == $doctor->id ? 'selected' : '' }}>
                                Dr(a). {{ $doctor->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Estado -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Estado da Consulta (Opcional)</label>
                    <select name="status" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500 outline-none bg-white">
                        <option value="all">Todos os Estados</option>
                        <option value="agendada">Agendada</option>
                        <option value="confirmada">Confirmada</option>
                        <option value="concluida">Concluída</option>
                        <option value="cancelada">Cancelada</option>
                    </select>
                </div>
            </div>

            <div class="pt-4 border-t border-gray-100 flex items-center justify-end gap-4">
                <a href="{{ route('admin.dashboard') }}" class="px-6 py-2.5 border border-gray-300 text-gray-700 font-medium rounded-lg hover:bg-gray-50 transition">
                    Cancelar
                </a>
                <button type="submit" class="px-8 py-2.5 bg-purple-600 text-white font-bold rounded-lg hover:bg-purple-700 shadow-md transition-all transform hover:scale-105 flex items-center gap-2">
                    <i class="fas fa-file-pdf"></i> Gerar Relatório
                </button>
            </div>
        </form>
    </div>

</x-layouts.admin>