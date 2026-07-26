<x-layouts.admin title="Gestão de Consultas">

    <div class="mb-6 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <h1 class="text-3xl font-bold text-gray-900 mb-2">Consultas</h1>
            <p class="text-gray-600">Gestão e acompanhamento de todas as consultas</p>
        </div>
        @canany(['Administrador', 'Gerente', 'Atendente'])
            <a href="{{ route('consultations.create') }}" class="inline-flex items-center gap-2 px-6 py-3 bg-purple-600 hover:bg-purple-700 text-white font-bold rounded-xl shadow-lg transition">
                <i class="fas fa-plus"></i> Nova Consulta
            </a>
        @endcanany
    </div>

    @if (session('success'))
        <div class="mb-6 bg-green-50 border-l-4 border-green-500 p-4 rounded-r-lg shadow-sm">
            <p class="text-sm text-green-700 font-medium"><i class="fas fa-check-circle mr-2"></i>{{ session('success') }}</p>
        </div>
    @endif

    <!-- Filtros -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 mb-6">
        <form method="GET" action="{{ route('consultations.index') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div>
                <label class="block text-xs font-semibold text-gray-500 uppercase mb-1">Data</label>
                <input type="date" name="date" value="{{ request('date', today()->format('Y-m-d')) }}" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 outline-none">
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-500 uppercase mb-1">Estado</label>
                <select name="status" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 outline-none bg-white">
                    <option value="all" {{ request('status') === 'all' ? 'selected' : '' }}>Todos</option>
                    <option value="agendada" {{ request('status') === 'agendada' ? 'selected' : '' }}>Agendada</option>
                    <option value="confirmada" {{ request('status') === 'confirmada' ? 'selected' : '' }}>Confirmada</option>
                    <option value="concluida" {{ request('status') === 'concluida' ? 'selected' : '' }}>Concluída</option>
                    <option value="cancelada" {{ request('status') === 'cancelada' ? 'selected' : '' }}>Cancelada</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-500 uppercase mb-1">Tipo</label>
                <select name="type" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 outline-none bg-white">
                    <option value="all" {{ request('type') === 'all' ? 'selected' : '' }}>Todos</option>
                    <option value="presencial" {{ request('type') === 'presencial' ? 'selected' : '' }}>Presencial</option>
                    <option value="teleconsulta" {{ request('type') === 'teleconsulta' ? 'selected' : '' }}>Teleconsulta</option>
                    <option value="domicilio" {{ request('type') === 'domicilio' ? 'selected' : '' }}>Domicílio</option>
                </select>
            </div>
            <div class="flex items-end">
                <button type="submit" class="w-full px-4 py-2 bg-purple-600 hover:bg-purple-700 text-white font-bold rounded-lg transition">
                    <i class="fas fa-filter"></i> Filtrar
                </button>
            </div>
        </form>
    </div>

    <!-- Tabela de Consultas -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-gray-50 border-b border-gray-100">
                    <tr>
                        <th class="px-6 py-4 font-semibold text-gray-600">Paciente</th>
                        <th class="px-6 py-4 font-semibold text-gray-600">Médico / Especialidade</th>
                        <th class="px-6 py-4 font-semibold text-gray-600">Data / Hora</th>
                        <th class="px-6 py-4 font-semibold text-gray-600">Tipo</th>
                        <th class="px-6 py-4 font-semibold text-gray-600">Pagamento</th>
                        <th class="px-6 py-4 font-semibold text-gray-600">Estado</th>
                        <th class="px-6 py-4 font-semibold text-gray-600 text-right">Ações</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($consultations as $c)
                        <tr class="hover:bg-gray-50 transition {{ $c->is_urgent ? 'bg-red-50' : '' }}">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    @if($c->is_urgent)
                                        <i class="fas fa-ambulance text-red-500 animate-pulse" title="Urgente"></i>
                                    @endif
                                    <div>
                                        <p class="font-medium text-gray-900">{{ $c->patient->full_name ?? 'N/A' }}</p>
                                        <p class="text-xs text-gray-500">NID: {{ $c->patient->nid ?? 'N/A' }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <p class="text-sm font-medium text-gray-900">Dr(a). {{ $c->doctor->name ?? 'N/A' }}</p>
                                <p class="text-xs text-gray-500">{{ $c->doctor->specialty->name ?? 'Clínica Geral' }}</p>
                            </td>
                            <td class="px-6 py-4">
                                <p class="text-sm font-medium text-gray-900">{{ \Carbon\Carbon::parse($c->scheduled_at)->format('d/m/Y') }}</p>
                                <p class="text-xs text-gray-500">{{ \Carbon\Carbon::parse($c->scheduled_at)->format('H:i') }}</p>
                            </td>
                            <td class="px-6 py-4">
                                @if($c->type === 'presencial')
                                    <span class="text-xs px-2 py-1 bg-blue-100 text-blue-800 rounded-full"><i class="fas fa-hospital"></i> Presencial</span>
                                @elseif($c->type === 'teleconsulta')
                                    <span class="text-xs px-2 py-1 bg-green-100 text-green-800 rounded-full"><i class="fas fa-video"></i> Teleconsulta</span>
                                @else
                                    <span class="text-xs px-2 py-1 bg-amber-100 text-amber-800 rounded-full"><i class="fas fa-home"></i> Domicílio</span>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                @if($c->payment_confirmed)
                                    <span class="text-xs px-2 py-1 bg-green-100 text-green-800 rounded-full"><i class="fas fa-check"></i> Confirmado</span>
                                @else
                                    <span class="text-xs px-2 py-1 bg-amber-100 text-amber-800 rounded-full"><i class="fas fa-clock"></i> Pendente</span>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                @php
                                    $statusColors = [
                                        'agendada' => 'bg-blue-100 text-blue-800',
                                        'confirmada' => 'bg-green-100 text-green-800',
                                        'em_andamento' => 'bg-purple-100 text-purple-800',
                                        'concluida' => 'bg-gray-100 text-gray-800',
                                        'cancelada' => 'bg-red-100 text-red-800',
                                        'faltou' => 'bg-gray-200 text-gray-600',
                                    ];
                                    $color = $statusColors[$c->status] ?? 'bg-gray-100 text-gray-800';
                                @endphp
                                <span class="text-xs px-2 py-1 {{ $color }} rounded-full font-semibold">
                                    {{ ucfirst(str_replace('_', ' ', $c->status)) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('consultations.show', $c->id) }}" class="p-2 text-gray-500 hover:text-purple-600 rounded-lg hover:bg-purple-50 transition" title="Ver Detalhes">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    @canany(['Administrador', 'Gerente'])
                                        <a href="{{ route('consultations.edit', $c->id) }}" class="p-2 text-gray-500 hover:text-blue-600 rounded-lg hover:bg-blue-50 transition" title="Editar">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                    @endcanany
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center text-gray-500">
                                <i class="fas fa-calendar-times text-4xl mb-3 text-gray-300"></i>
                                <p class="text-lg font-medium">Nenhuma consulta encontrada</p>
                                <p class="text-sm text-gray-400">Tente ajustar os filtros ou crie uma nova consulta</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($consultations->hasPages())
            <div class="p-4 border-t border-gray-100 flex justify-center">
                {{ $consultations->links() }}
            </div>
        @endif
    </div>
</x-layouts.admin>