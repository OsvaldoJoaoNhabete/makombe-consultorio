<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Illuminate\Http\Request;

class PermissionManageController extends Controller
{
    /**
     * Exibir a página de gestão de permissões
     */
    public function index()
    {
        $users = User::with('roles')->orderBy('name')->get();
        $roles = Role::all();
        
        return view('admin.permissions.index', compact('users', 'roles'));
    }

    /**
     * Atualizar as permissões de um utilizador
     */
    public function update(Request $request, $userId)
    {
        $user = User::findOrFail($userId);
        
        $validated = $request->validate([
            'roles' => 'required|array|min:1',
            'roles.*' => 'exists:roles,name'
        ]);

        // Substitui as roles antigas pelas novas selecionadas
        $user->syncRoles($validated['roles']);

        return back()->with('success', "✅ Permissões de {$user->name} atualizadas com sucesso!");
    }
}