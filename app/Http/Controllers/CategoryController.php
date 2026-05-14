<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::withCount('products')->orderBy('sort_order')->get();
        return view('categories.index', compact('categories'));
    }

    public function create()
    {
        return view('categories.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'        => 'required|string|max:100|unique:categories,name',
            'description' => 'nullable|string',
            'icon'        => 'nullable|string|max:50',
            'color'       => 'nullable|string|max:7',
            'sort_order'  => 'integer|min:0',
        ]);
        $data['active'] = $request->boolean('active', true);
        Category::create($data);
        return redirect()->route('categorias.index')->with('success', 'Categoría creada exitosamente.');
    }

    public function edit(Category $categoria)
    {
        return view('categories.edit', compact('categoria'));
    }

    public function update(Request $request, Category $categoria)
    {
        $data = $request->validate([
            'name'        => "required|string|max:100|unique:categories,name,{$categoria->id}",
            'description' => 'nullable|string',
            'icon'        => 'nullable|string|max:50',
            'color'       => 'nullable|string|max:7',
            'sort_order'  => 'integer|min:0',
        ]);
        $data['active'] = $request->boolean('active', true);
        $categoria->update($data);
        return redirect()->route('categorias.index')->with('success', 'Categoría actualizada.');
    }

    public function destroy(Category $categoria)
    {
        if ($categoria->products()->count() > 0) {
            return back()->with('error', 'No se puede eliminar una categoría con productos asociados.');
        }
        $categoria->delete();
        return redirect()->route('categorias.index')->with('success', 'Categoría eliminada.');
    }

    public function show(Category $categoria) { return redirect()->route('categorias.index'); }
}
