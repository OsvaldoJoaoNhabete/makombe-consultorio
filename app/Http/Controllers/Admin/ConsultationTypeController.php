<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ConsultationType;
use Illuminate\Http\Request;

class ConsultationTypeController extends Controller
{
    public function index()
    {
        $types = ConsultationType::orderBy('category')->orderBy('name')->paginate(15);
        return view('admin.consultation-types.index', compact('types'));
    }

    public function create()
    {
        return view('admin.consultation-types.form');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'code' => 'required|string|unique:consultation_types,code|max:20',
            'name' => 'required|string|max:255',
            'category' => 'required|string|max:10',
            'base_price' => 'required|numeric|min:0',
            'iva_percentage' => 'required|numeric|min:0|max:100',
            'color' => 'nullable|string|max:20',
            'description' => 'nullable|string|max:500',
        ]);

        $validated['is_active'] = true;
        ConsultationType::create($validated);

        return redirect()->route('consultation-types.index')->with('success', '✅ Tipo de consulta criado com sucesso!');
    }

    public function edit($id)
    {
        $type = ConsultationType::findOrFail($id);
        return view('admin.consultation-types.form', compact('type'));
    }

    public function update(Request $request, $id)
    {
        $type = ConsultationType::findOrFail($id);

        $validated = $request->validate([
            'code' => 'required|string|unique:consultation_types,code,' . $id . '|max:20',
            'name' => 'required|string|max:255',
            'category' => 'required|string|max:10',
            'base_price' => 'required|numeric|min:0',
            'iva_percentage' => 'required|numeric|min:0|max:100',
            'color' => 'nullable|string|max:20',
            'description' => 'nullable|string|max:500',
        ]);

        $type->update($validated);

        return redirect()->route('consultation-types.index')->with('success', '✅ Tipo de consulta atualizado com sucesso!');
    }

    public function destroy($id)
    {
        $type = ConsultationType::findOrFail($id);
        $type->delete();
        return back()->with('success', '✅ Tipo de consulta eliminado.');
    }

    public function toggleStatus($id)
    {
        $type = ConsultationType::findOrFail($id);
        $type->update(['is_active' => !$type->is_active]);
        return back()->with('success', $type->is_active ? '✅ Ativado com sucesso!' : '✅ Desativado com sucesso!');
    }
}