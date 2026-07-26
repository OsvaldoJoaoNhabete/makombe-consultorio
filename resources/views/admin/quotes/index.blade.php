<x-layouts.admin title="Gestão de Cotações">

    <!-- Cabeçalho -->
    <div class="mb-6 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <h1 class="text-3xl font-bold text-gray-900 mb-2">Gestão de Cotações</h1>
            <p class="text-gray-600">Acompanhe e gerencie todas as cotações emitidas aos pacientes.</p>
        </div>
        <a href="{{ route('quotes.create') }}" class="inline-flex items-center gap-2 px-6 py-3 bg-purple-600 hover:bg-purple-700 text-white font-bold rounded-xl shadow-lg transition">
            <i class="fas fa-plus"></i> Nova Cotação
        </a>
    </div>

    @if(session('success'))
        <div class="mb-6 bg-green-50 border-l-4 border-green-500 p-4 rounded-r-lg shadow-sm">
            <p class="text-sm text-green-700 font-medium"><i class="fas fa-check-circle mr-2"></i>{{ session('success') }}</p>
        </div>
    @endif

    <!-- Cards de Estatísticas -->
    <div class="grid grid-cols-2 md:grid-cols-5 gap-4 mb-6">
        <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 text-center">
            <p class="text-xs text-gray-500 uppercase font-semibold">Total</p>
            <p class="text-2xl font-bold text-gray-800">{{ $stats['total'] ?? 0 }}</p>
        </div>
        <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 text-center">
            <p class="text-xs text-gray-500 uppercase font-semibold">Rascunhos</p>
            <p class="text-2xl font-bold text-gray-600">{{ $stats['rascunhos'] ?? 0 }}</p>
        </div>
        <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 text-center">
            <p class="text-xs text-gray-500 uppercase font-semibold">Pendentes</p>
            <p class="text-2xl font-bold text-amber-600">{{ $stats['pendentes'] ?? 0 }}</p>
        </div>
        <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 text-center">
            <p class="text-xs text-gray-500 uppercase font-semibold">Aprovadas</p>
            <p class="text-2xl font-bold text-green-600">{{ $stats['aprovadas'] ?? 0 }}</p>
        </div>
        <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 text-center">
            <p class="text-xs text-gray-500 uppercase font-semibold">Recusadas</p>
            <p class="text-2xl font-bold text-red-600">{{ $stats['recusadas'] ?? 0 }}</p>
        </div>
    </div>

    <!-- Filtros -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 mb-6">
        <form method="GET" action="{{ route('quotes.index') }}" class="flex flex-col md:flex-row gap-4">
            <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Pesquisar por paciente ou descrição..." 
                   class="flex-1 px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 outline-none">
            
            <select name="status" class="px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 outline-none bg-white">
                <option value="all" {{ ($status ?? 'all') === 'all' ? 'selected' : '' }}>Todos os Estados</option>
                <option value="rascunho" {{ ($status ?? '') === 'rascunho' ? 'selected' : '' }}>Rascunho</option>
                <option value="pendente" {{ ($status ?? '') === 'pendente' ? 'selected' : '' }}>Pendente</option>
                <option value="aprovada" {{ ($status ?? '') === 'aprovada' ? 'selected' : '' }}>Aprovada</option>
                <option value="recusada" {{ ($status ?? '') === 'recusada' ? 'selected' : '' }}>Recusada</option>
            </select>

            <button type="submit" class="px-6 py-2.5 bg-purple-600 hover:bg-purple-700 text-white font-bold rounded-lg transition">
                <i class="fas fa-filter"></i> Filtrar
            </button>
            
            @if($search || ($status ?? 'all') !== 'all')
                <a href="{{ route('quotes.index') }}" class="px-6 py-2.5 bg-gray-200 hover:bg-gray-300 text-gray-700 font-bold rounded-lg transition text-center">
                    Limpar
                </a>
            @endif
        </form>
    </div>

    <!-- Tabela de Cotações -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-gray-50 border-b border-gray-100">
                    <tr>
                        <th class="px-6 py-4 font-semibold text-gray-600">Nº Cotação</th>
                        <th class="px-6 py-4 font-semibold text-gray-600">Paciente</th>
                        <th class="px-6 py-4 font-semibold text-gray-600">Descrição</th>
                        <th class="px-6 py-4 font-semibold text-gray-600">Validade</th>
                        <th class="px-6 py-4 font-semibold text-gray-600">Valor (MT)</th>
                        <th class="px-6 py-4 font-semibold text-gray-600">Estado</th>
                        <th class="px-6 py-4 font-semibold text-gray-600 text-right">Ações</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($quotes as $quote)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-6 py-4 font-mono text-sm text-gray-500">#{{ str_pad($quote->id, 4, '0', STR_PAD_LEFT) }}</td>
                            <td class="px-6 py-4">
                                <p class="font-medium text-gray-900">{{ $quote->patient->full_name ?? 'N/A' }}</p>
                                <p class="text-xs text-gray-500">NID: {{ $quote->patient->nid ?? 'N/A' }}</p>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-700 max-w-xs truncate" title="{{ $quote->description }}">
                                {{ $quote->description }}
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-700">
                                {{ \Carbon\Carbon::parse($quote->valid_until)->format('d/m/Y') }}
                            </td>
                            <td class="px-6 py-4 font-bold text-gray-900">
                                {{ number_format($quote->total_amount, 2, ',', '.') }}
                            </td>
                            <td class="px-6 py-4">
                                @php
                                    $statusColors = [
                                        'rascunho' => 'bg-gray-100 text-gray-700',
                                        'pendente' => 'bg-amber-100 text-amber-800',
                                        'aprovada' => 'bg-green-100 text-green-800',
                                        'recusada' => 'bg-red-100 text-red-800',
                                    ];
                                    $color = $statusColors[$quote->status] ?? 'bg-gray-100 text-gray-800';
                                @endphp
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold {{ $color }}">
                                    {{ ucfirst($quote->status) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('quotes.show', $quote->id) }}" class="p-2 text-gray-500 hover:text-purple-600 rounded-lg hover:bg-purple-50 transition" title="Ver">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    
                                    @if($quote->status === 'pendente')
                                        <form action="{{ route('quotes.approve', $quote->id) }}" method="POST" class="inline">
                                            @csrf
                                            <button type="submit" class="p-2 text-green-600 hover:bg-green-50 rounded-lg transition" title="Aprovar" onclick="return confirm('Aprovar esta cotação?')">
                                                <i class="fas fa-check"></i>
                                            </button>
                                        </form>
                                        <form action="{{ route('quotes.reject', $quote->id) }}" method="POST" class="inline">
                                            @csrf
                                            <button type="submit" class="p-2 text-red-600 hover:bg-red-50 rounded-lg transition" title="Recusar" onclick="return confirm('Recusar esta cotação?')">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </form>
                                    @endif

                                    <form action="{{ route('quotes.destroy', $quote->id) }}" method="POST" class="inline" onsubmit="return confirm('Tem a certeza que deseja eliminar esta cotação?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-2 text-gray-400 hover:text-red-600 rounded-lg hover:bg-red-50 transition" title="Eliminar">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center text-gray-500">
                                <i class="fas fa-file-invoice text-4xl mb-3 text-gray-300"></i>
                                <p class="text-lg font-medium">Nenhuma cotação encontrada</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($quotes->hasPages())
            <div class="p-4 border-t border-gray-100 flex justify-center">
                {{ $quotes->links() }}
            </div>
        @endif
    </div>

</x-layouts.admin>