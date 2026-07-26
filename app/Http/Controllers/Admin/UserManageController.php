<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Specialty;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Role;

class UserManageController extends Controller
{
       /**
     * Lista de utilizadores
     */
    public function index(Request $request)
    {
        $search = $request->input('search');
        $role = $request->input('role');
        $status = $request->input('status');

        $query = User::query();

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        if ($role && $role !== 'all') {
            $query->role($role);
        }

        if ($status !== null && $status !== 'all') {
            $query->where('is_active', $status === 'active' ? 1 : 0);
        }

        $users = $query->with('roles')->orderBy('name')->paginate(15)->withQueryString();
        $roles = \Spatie\Permission\Models\Role::all();

        // Estatísticas completas para a view (incluindo 'medicos' e outros)
        $stats = [
            'total' => User::count(),
            'ativos' => User::where('is_active', true)->count(),
            'inativos' => User::where('is_active', false)->count(),
            'medicos' => User::role('Medico')->count(),
            'enfermeiros' => User::role('Enfermeiro')->count(),
            'atendentes' => User::role('Atendente')->count(),
            'gerentes' => User::role('Gerente')->count(),
        ];

        return view('admin.users.index', compact('users', 'roles', 'search', 'role', 'status', 'stats'));
    }

    /**
     * Formulário de criação
     */
    public function create()
    {
        $roles = Role::all();
        $specialties = Specialty::where('is_active', true)->orderBy('name')->get();
        return view('admin.users.create', compact('roles', 'specialties'));
    }

    /**
     * Criar novo utilizador
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'phone' => 'required|string|max:20',
            'password' => 'required|string|min:8|confirmed',
            'type' => 'required|in:staff,patient',
            'primary_role' => 'required|string|exists:roles,name',
            'specialty_id' => 'nullable|exists:specialties,id',
            'availability' => 'nullable|string|max:500',
            'temporary_roles' => 'nullable|array',
            'is_active' => 'nullable|boolean',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'password' => Hash::make($validated['password']),
            'type' => $validated['type'],
            'specialty_id' => $validated['specialty_id'] ?? null,
            'availability' => $validated['availability'] ?? null,
            'temporary_roles' => $validated['temporary_roles'] ?? [],
            'is_active' => $validated['is_active'] ?? true,
        ]);

        $user->assignRole($validated['primary_role']);

        // Upload de foto
        if ($request->hasFile('photo')) {
            $path = $request->file('photo')->store('users/photos', 'public');
            $user->update(['photo' => $path]);
        }

        return redirect()->route('users.index')->with('success', '✅ Utilizador criado com sucesso!');
    }

    /**
     * Detalhes do utilizador
     */
    public function show($id)
    {
        $user = User::with(['roles', 'specialty'])->findOrFail($id);
        return view('admin.users.show', compact('user'));
    }

    /**
     * Formulário de edição
     */
    public function edit($id)
    {
        $user = User::with(['roles', 'specialty'])->findOrFail($id);
        $roles = Role::all();
        $specialties = Specialty::where('is_active', true)->orderBy('name')->get();
        return view('admin.users.edit', compact('user', 'roles', 'specialties'));
    }

    /**
     * Atualizar utilizador
     */
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $id,
            'phone' => 'required|string|max:20',
            'password' => 'nullable|string|min:8|confirmed',
            'type' => 'required|in:staff,patient',
            'primary_role' => 'required|string|exists:roles,name',
            'specialty_id' => 'nullable|exists:specialties,id',
            'availability' => 'nullable|string|max:500',
            'temporary_roles' => 'nullable|array',
            'is_active' => 'nullable|boolean',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // Atualizar dados básicos
        $updateData = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'type' => $validated['type'],
            'specialty_id' => $validated['specialty_id'] ?? null,
            'availability' => $validated['availability'] ?? null,
            'temporary_roles' => $validated['temporary_roles'] ?? [],
            'is_active' => $validated['is_active'] ?? $user->is_active,
        ];

        // Atualizar senha apenas se fornecida
        if (!empty($validated['password'])) {
            $updateData['password'] = Hash::make($validated['password']);
        }

        $user->update($updateData);

        // Atualizar role principal
        $user->syncRoles([$validated['primary_role']]);

        // Upload de nova foto
        if ($request->hasFile('photo')) {
            // Apagar foto antiga
            if ($user->photo) {
                Storage::disk('public')->delete($user->photo);
            }
            $path = $request->file('photo')->store('users/photos', 'public');
            $user->update(['photo' => $path]);
        }

        return redirect()->route('users.index')->with('success', '✅ Utilizador atualizado com sucesso!');
    }

    /**
     * Ativar/Desativar utilizador
     */
    public function toggleStatus($id)
    {
        $user = User::findOrFail($id);
        $user->update(['is_active' => !$user->is_active]);

        $status = $user->is_active ? 'ativado' : 'desativado';
        return back()->with('success', "✅ Utilizador {$status} com sucesso!");
    }

    /**
     * Eliminar utilizador
     */
    public function destroy($id)
    {
        $user = User::findOrFail($id);

        // Não permitir eliminar o próprio utilizador
        if ($user->id === auth()->id()) {
            return back()->with('error', '❌ Não pode eliminar o seu próprio utilizador!');
        }

        // Apagar foto se existir
        if ($user->photo) {
            Storage::disk('public')->delete($user->photo);
        }

        $user->delete();

        return redirect()->route('users.index')->with('success', '✅ Utilizador eliminado com sucesso!');
    }
}