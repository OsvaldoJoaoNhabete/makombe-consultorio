<x-layouts.admin title="Gestão de Permissões">

    <div class="mb-6">
        <h1 class="text-3xl font-bold text-gray-900 mb-2">Gestão de Permissões</h1>
        <p class="text-gray-600">Atribua ou remova perfis de acesso aos utilizadores do sistema.</p>
    </div>

    @if(session('success'))
        <div class="mb-6 bg-green-50 border-l-4 border-green-500 p-4 rounded-r-lg shadow-sm">
            <p class="text-sm text-green-700 font-medium"><i class="fas fa-check-circle mr-2"></i>{{ session('success') }}</p>
        </div>
    @endif

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-gray-50 border-b border-gray-100">
                    <tr>
                        <th class="px-6 py-4 font-semibold text-gray-600">Utilizador</th>
                        <th class="px-6 py-4 font-semibold text-gray-600">Perfis Atuais</th>
                        <th class="px-6 py-4 font-semibold text-gray-600">Alterar Permissões</th>
                        <th class="px-6 py-4 font-semibold text-gray-600 text-right">Ação</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($users as $user)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-6 py-4 align-top">
                                <p class="font-bold text-gray-900">{{ $user->name }}</p>
                                <p class="text-xs text-gray-500">{{ $user->email }}</p>
                            </td>
                            <td class="px-6 py-4 align-top">
                                <div class="flex flex-wrap gap-1">
                                    @forelse($user->roles as $role)
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-purple-100 text-purple-800">
                                            {{ $role->name }}
                                        </span>
                                    @empty
                                        <span class="text-xs text-red-500 italic">Nenhum</span>
                                    @endforelse
                                </div>
                            </td>
                            <td class="px-6 py-4 align-top">
                                <form action="{{ route('permissions.update', $user->id) }}" method="POST">
                                    @csrf
                                    @method('PUT')
                                    <div class="grid grid-cols-2 md:grid-cols-3 gap-2">
                                        @foreach($roles as $role)
                                            <label class="flex items-center gap-2 text-sm cursor-pointer hover:bg-purple-50 p-2 rounded-lg transition">
                                                <input type="checkbox" name="roles[]" value="{{ $role->name }}" 
                                                       class="rounded text-purple-600 focus:ring-purple-500 w-4 h-4"
                                                       {{ $user->hasRole($role->name) ? 'checked' : '' }}>
                                                <span class="text-gray-700">{{ $role->name }}</span>
                                            </label>
                                        @endforeach
                                    </div>
                            </td>
                            <td class="px-6 py-4 text-right align-top">
                                <button type="submit" class="px-4 py-2 bg-purple-600 hover:bg-purple-700 text-white text-sm font-bold rounded-lg transition">
                                    <i class="fas fa-save"></i> Guardar
                                </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</x-layouts.admin>