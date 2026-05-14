<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ExpenseController extends Controller
{
    public function index(Request $request)
    {
        $expenses = Expense::with('user')
            ->when($request->category, fn($q, $c) => $q->where('category', $c))
            ->when($request->payment_method, fn($q, $p) => $q->where('payment_method', $p))
            ->when($request->date_from, fn($q, $d) => $q->whereDate('expense_date', '>=', $d))
            ->when($request->date_to, fn($q, $d) => $q->whereDate('expense_date', '<=', $d))
            ->when($request->search, fn($q, $s) => $q->where(function ($q) use ($s) {
                $q->where('description', 'ilike', "%{$s}%")
                  ->orWhere('supplier', 'ilike', "%{$s}%")
                  ->orWhere('expense_number', 'ilike', "%{$s}%");
            }))
            ->orderBy('expense_date', 'desc')
            ->orderBy('created_at', 'desc')
            ->paginate(20)
            ->withQueryString();

        $total = $expenses->getCollection()->sum('amount');

        return view('expenses.index', compact('expenses', 'total'));
    }

    public function create()
    {
        return view('expenses.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'category'       => 'required|in:' . implode(',', array_keys(Expense::$categories)),
            'description'    => 'required|string|max:255',
            'supplier'       => 'nullable|string|max:100',
            'amount'         => 'required|numeric|min:0.01',
            'payment_method' => 'required|in:efectivo,tarjeta,transferencia',
            'expense_date'   => 'required|date',
            'receipt_number' => 'nullable|string|max:100',
            'notes'          => 'nullable|string',
        ], [
            'category.required'       => 'Selecciona una categoría.',
            'description.required'    => 'La descripción es requerida.',
            'amount.required'         => 'El monto es requerido.',
            'amount.min'              => 'El monto debe ser mayor a 0.',
            'payment_method.required' => 'Selecciona un método de pago.',
            'expense_date.required'   => 'La fecha es requerida.',
        ]);

        $data['user_id']        = Auth::id();
        $data['expense_number'] = Expense::generateNumber();

        Expense::create($data);

        return redirect()->route('gastos.index')->with('success', 'Gasto registrado correctamente.');
    }

    public function show(Expense $gasto)
    {
        return view('expenses.show', compact('gasto'));
    }

    public function edit(Expense $gasto)
    {
        return view('expenses.edit', compact('gasto'));
    }

    public function update(Request $request, Expense $gasto)
    {
        $data = $request->validate([
            'category'       => 'required|in:' . implode(',', array_keys(Expense::$categories)),
            'description'    => 'required|string|max:255',
            'supplier'       => 'nullable|string|max:100',
            'amount'         => 'required|numeric|min:0.01',
            'payment_method' => 'required|in:efectivo,tarjeta,transferencia',
            'expense_date'   => 'required|date',
            'receipt_number' => 'nullable|string|max:100',
            'notes'          => 'nullable|string',
        ]);

        $gasto->update($data);

        return redirect()->route('gastos.index')->with('success', 'Gasto actualizado correctamente.');
    }

    public function destroy(Expense $gasto)
    {
        $gasto->delete();
        return back()->with('success', 'Gasto eliminado.');
    }

    public function statement(Request $request)
    {
        $dateFrom = $request->date_from ?? now()->startOfMonth()->format('Y-m-d');
        $dateTo   = $request->date_to   ?? now()->format('Y-m-d');

        $expenses = Expense::with('user')
            ->whereDate('expense_date', '>=', $dateFrom)
            ->whereDate('expense_date', '<=', $dateTo)
            ->orderBy('expense_date')
            ->get();

        $byCategory = $expenses
            ->groupBy('category')
            ->map(fn($group) => [
                'label'  => Expense::$categories[$group->first()->category],
                'icon'   => Expense::$categoryIcons[$group->first()->category] ?? 'bi-tag',
                'count'  => $group->count(),
                'total'  => $group->sum('amount'),
            ])
            ->sortByDesc('total');

        $grandTotal = $expenses->sum('amount');

        return view('expenses.statement', compact('expenses', 'byCategory', 'grandTotal', 'dateFrom', 'dateTo'));
    }
}
