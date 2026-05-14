<?php

namespace App\Http\Controllers;

use App\Models\Mesa;
use Illuminate\Http\Request;

class MesaController extends Controller
{
    public function index()
    {
        $mesas = Mesa::with('activeOrder')->orderBy('numero')->get();
        return view('mesas.index', compact('mesas'));
    }

    public function create()
    {
        return view('mesas.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'numero'    => 'required|string|max:10|unique:mesas,numero',
            'nombre'    => 'nullable|string|max:60',
            'capacidad' => 'integer|min:1|max:20',
        ]);
        $data['active'] = true;
        Mesa::create($data);
        return redirect()->route('mesas.index')->with('success', 'Mesa creada.');
    }

    public function edit(Mesa $mesa)
    {
        return view('mesas.edit', compact('mesa'));
    }

    public function update(Request $request, Mesa $mesa)
    {
        $data = $request->validate([
            'numero'    => "required|string|max:10|unique:mesas,numero,{$mesa->id}",
            'nombre'    => 'nullable|string|max:60',
            'capacidad' => 'integer|min:1|max:20',
            'estado'    => 'in:disponible,ocupada,reservada',
        ]);
        $data['active'] = $request->boolean('active', true);
        $mesa->update($data);
        return redirect()->route('mesas.index')->with('success', 'Mesa actualizada.');
    }

    public function destroy(Mesa $mesa)
    {
        $mesa->delete();
        return redirect()->route('mesas.index')->with('success', 'Mesa eliminada.');
    }

    public function show(Mesa $mesa) { return redirect()->route('mesas.index'); }

    public function release(Mesa $mesa)
    {
        $mesa->update(['estado' => 'disponible']);
        return back()->with('success', "Mesa {$mesa->numero} liberada correctamente.");
    }

    public function apiIndex()
    {
        return response()->json(Mesa::where('active', true)->orderBy('numero')->get());
    }
}
