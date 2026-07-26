<x-layouts.admin title="Tipos de Consulta e Preços">
    <div class="mb-6 flex justify-between items-center">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Tipos de Consulta e Preços</h1>
            <p class="text-gray-600">Gira os valores base e IVA de cada modalidade de atendimento.</p>
        </div>
        <a href="{{ route('consultation-types.create') }}" class="px-6 py-3 bg-purple-600 text-white font-bold rounded-xl hover:bg-purple-700 transition">
            <i class="fas fa-plus"></i> Novo Tipo de Consulta
        </a>
    </div>

    @if(session('success'))
        <div class="mb-4 p-4 bg-green-50 border-l-4 border-green-500 text-green-700 rounded-r-lg">{{ session('success') }}</div>
    @endif

    <div class="bg-white rounded-xl shadow-sm border overflow-hidden">
        <table class="w-full text-left">
            <thead class="bg-gray-50 border-b">
                <tr>
                    <th class="px-6 py-4 font-semibold text-gray-600">Código</th>
                    <th class="px-6 py-4 font-semibold text-gray-600">Descrição</th>
                    <th class="px-6 py-4 font-semibold text-gray-600">Categoria</th>
                    <th class="px-6 py-4 font-semibold text-gray-600">Preço Base (MT)</th>
                    <th class="px-6 py-4 font-semibold text-gray-600">IVA (%)</th>
                    <th class="px-6 py-4 font-semibold text-gray-600 text-right">Ações</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @foreach($types as $type)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 font-mono text-sm font-bold text-purple-700">{{ $type->code }}</td>
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-2">
                                <span class="w-3 h-3 rounded-full" style="background-color: {{ $type->color ?? '#ccc' }}"></span>
                                {{ $type->name }}
                            </div>
                        </td>
                        <td class="px-6 py-4"><span class="px-2 py-1 bg-gray-100 rounded text-xs font-semibold">{{ $type->category }}</span></td>
                        <td class="px-6 py-4 font-bold text-gray-900">{{ number_format($type->base_price, 2, ',', '.') }} MT</td>
                        <td class="px-6 py-4">{{ $type->iva_percentage }}%</td>
                        <td class="px-6 py-4 text-right">
                            <a href="{{ route('consultation-types.edit', $type->id) }}" class="text-blue-600 hover:text-blue-800 mr-3"><i class="fas fa-edit"></i></a>
                            <form action="{{ route('consultation-types.destroy', $type->id) }}" method="POST" class="inline" onsubmit="return confirm('Tem a certeza?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-800"><i class="fas fa-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <div class="p-4 border-t">{{ $types->links() }}</div>
    </div>
</x-layouts.admin>