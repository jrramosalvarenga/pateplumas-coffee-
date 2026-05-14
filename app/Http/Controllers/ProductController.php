<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Presentation;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with('category')
            ->when($request->search, fn($q, $s) => $q->where('name', 'like', "%$s%"))
            ->when($request->category_id, fn($q, $c) => $q->where('category_id', $c))
            ->when($request->filled('active'), fn($q) => $q->where('active', $request->active));

        $products   = $query->orderBy('category_id')->orderBy('sort_order')->paginate(20)->withQueryString();
        $categories = Category::where('active', true)->orderBy('name')->get();

        return view('products.index', compact('products', 'categories'));
    }

    public function create()
    {
        $categories    = Category::where('active', true)->orderBy('name')->get();
        $presentations = Presentation::where('active', true)->get();
        return view('products.create', compact('categories', 'presentations'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'          => 'required|string|max:120',
            'category_id'   => 'required|exists:categories,id',
            'description'   => 'nullable|string',
            'base_price'    => 'required|numeric|min:0',
            'image'         => 'nullable|image|max:2048',
            'available'     => 'nullable',
            'active'        => 'nullable',
            'sort_order'    => 'integer|min:0',
            'presentations' => 'nullable|array',
            'presentations.*.id'    => 'exists:presentations,id',
            'presentations.*.price' => 'numeric|min:0',
        ]);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        $data['available'] = $request->boolean('available', true);
        $data['active']    = $request->boolean('active', true);

        $product = Product::create($data);

        if (!empty($data['presentations'])) {
            foreach ($data['presentations'] as $p) {
                if (!empty($p['id']) && isset($p['price'])) {
                    $product->productPresentations()->create([
                        'presentation_id' => $p['id'],
                        'price'           => $p['price'],
                        'active'          => true,
                    ]);
                }
            }
        }

        return redirect()->route('productos.index')->with('success', "Producto '{$product->name}' creado exitosamente.");
    }

    public function show(Product $producto)
    {
        $producto->load(['category', 'productPresentations.presentation']);
        return view('products.show', compact('producto'));
    }

    public function edit(Product $producto)
    {
        $producto->load('productPresentations.presentation');
        $categories    = Category::where('active', true)->orderBy('name')->get();
        $presentations = Presentation::where('active', true)->get();
        return view('products.edit', compact('producto', 'categories', 'presentations'));
    }

    public function update(Request $request, Product $producto)
    {
        $data = $request->validate([
            'name'          => 'required|string|max:120',
            'category_id'   => 'required|exists:categories,id',
            'description'   => 'nullable|string',
            'base_price'    => 'required|numeric|min:0',
            'image'         => 'nullable|image|max:2048',
            'available'     => 'nullable',
            'active'        => 'nullable',
            'sort_order'    => 'integer|min:0',
            'presentations' => 'nullable|array',
        ]);

        if ($request->hasFile('image')) {
            if ($producto->image) Storage::disk('public')->delete($producto->image);
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        $data['available'] = $request->boolean('available', true);
        $data['active']    = $request->boolean('active', true);

        $producto->update($data);

        if ($request->has('presentations')) {
            $producto->productPresentations()->delete();
            foreach ($request->presentations as $p) {
                if (!empty($p['id']) && isset($p['price'])) {
                    $producto->productPresentations()->create([
                        'presentation_id' => $p['id'],
                        'price'           => $p['price'],
                        'active'          => true,
                    ]);
                }
            }
        }

        return redirect()->route('productos.index')->with('success', "Producto '{$producto->name}' actualizado.");
    }

    public function destroy(Product $producto)
    {
        if ($producto->image) Storage::disk('public')->delete($producto->image);
        $producto->delete();
        return redirect()->route('productos.index')->with('success', 'Producto eliminado.');
    }

    public function apiIndex(Request $request)
    {
        $products = Product::with(['category', 'productPresentations.presentation'])
            ->where('active', true)
            ->where('available', true)
            ->when($request->category_id, fn($q, $c) => $q->where('category_id', $c))
            ->orderBy('sort_order')
            ->get()
            ->map(fn($p) => [
                'id'            => $p->id,
                'name'          => $p->name,
                'base_price'    => $p->base_price,
                'image_url'     => $p->image_url,
                'category'      => $p->category->name,
                'presentations' => $p->productPresentations->map(fn($pp) => [
                    'id'    => $pp->presentation_id,
                    'name'  => $pp->presentation->name,
                    'price' => $pp->price,
                ]),
            ]);

        return response()->json($products);
    }
}
