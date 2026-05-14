<?php

namespace App\Http\Controllers;

use App\Models\Presentation;
use Illuminate\Http\Request;

class PresentationController extends Controller
{
    public function index()
    {
        $presentations = Presentation::all();
        return view('presentations.index', compact('presentations'));
    }

    public function create()
    {
        return view('presentations.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'        => 'required|string|max:80|unique:presentations,name',
            'size'        => 'nullable|string|max:20',
            'unit'        => 'nullable|string|max:20',
            'description' => 'nullable|string',
        ]);
        $data['active'] = $request->boolean('active', true);
        Presentation::create($data);
        return redirect()->route('presentaciones.index')->with('success', 'Presentación creada.');
    }

    public function edit(Presentation $presentacione)
    {
        return view('presentations.edit', ['presentacion' => $presentacione]);
    }

    public function update(Request $request, Presentation $presentacione)
    {
        $data = $request->validate([
            'name'        => "required|string|max:80|unique:presentations,name,{$presentacione->id}",
            'size'        => 'nullable|string|max:20',
            'unit'        => 'nullable|string|max:20',
            'description' => 'nullable|string',
        ]);
        $data['active'] = $request->boolean('active', true);
        $presentacione->update($data);
        return redirect()->route('presentaciones.index')->with('success', 'Presentación actualizada.');
    }

    public function destroy(Presentation $presentacione)
    {
        $presentacione->delete();
        return redirect()->route('presentaciones.index')->with('success', 'Presentación eliminada.');
    }

    public function show(Presentation $presentacione) { return redirect()->route('presentaciones.index'); }
}
