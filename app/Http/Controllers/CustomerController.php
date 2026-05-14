<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index(Request $request)
    {
        $customers = Customer::when($request->search, fn($q, $s) => $q->where('name', 'like', "%$s%")->orWhere('phone', 'like', "%$s%"))
            ->orderBy('name')->paginate(20)->withQueryString();
        return view('customers.index', compact('customers'));
    }

    public function create()
    {
        return view('customers.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'    => 'required|string|max:120',
            'phone'   => 'nullable|string|max:20',
            'email'   => 'nullable|email',
            'nit'     => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'notes'   => 'nullable|string',
        ]);
        $data['active'] = true;
        Customer::create($data);
        return redirect()->route('clientes.index')->with('success', 'Cliente registrado.');
    }

    public function edit(Customer $cliente)
    {
        return view('customers.edit', compact('cliente'));
    }

    public function update(Request $request, Customer $cliente)
    {
        $data = $request->validate([
            'name'    => 'required|string|max:120',
            'phone'   => 'nullable|string|max:20',
            'email'   => 'nullable|email',
            'nit'     => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'notes'   => 'nullable|string',
        ]);
        $data['active'] = $request->boolean('active', true);
        $cliente->update($data);
        return redirect()->route('clientes.index')->with('success', 'Cliente actualizado.');
    }

    public function destroy(Customer $cliente)
    {
        $cliente->delete();
        return redirect()->route('clientes.index')->with('success', 'Cliente eliminado.');
    }

    public function show(Customer $cliente) { return redirect()->route('clientes.index'); }

    public function search(Request $request)
    {
        $q = $request->input('q', '');
        $customers = Customer::where('name', 'like', "%$q%")
            ->orWhere('phone', 'like', "%$q%")
            ->orWhere('nit', 'like', "%$q%")
            ->limit(10)
            ->get(['id', 'name', 'phone', 'nit']);
        return response()->json($customers);
    }
}
