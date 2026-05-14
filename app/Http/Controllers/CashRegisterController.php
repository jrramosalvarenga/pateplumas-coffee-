<?php

namespace App\Http\Controllers;

use App\Models\CashRegister;
use App\Models\Invoice;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CashRegisterController extends Controller
{
    public function index()
    {
        $openCashRegister = CashRegister::where('status', 'open')
            ->where('user_id', Auth::id())
            ->with('user')
            ->latest()
            ->first();

        $todaySummary = null;
        if ($openCashRegister) {
            $todaySummary = Invoice::whereBetween('created_at', [
                $openCashRegister->opened_at,
                now(),
            ])->selectRaw('COUNT(*) as count, SUM(total) as total, payment_method')
              ->groupBy('payment_method')
              ->get();
        }

        return view('cash-register.index', compact('openCashRegister', 'todaySummary'));
    }

    public function open(Request $request)
    {
        $existing = CashRegister::where('status', 'open')->where('user_id', Auth::id())->first();
        if ($existing) return back()->with('error', 'Ya tienes una caja abierta.');

        $data = $request->validate([
            'opening_amount' => 'required|numeric|min:0',
            'opening_notes'  => 'nullable|string',
        ]);

        CashRegister::create([
            'user_id'        => Auth::id(),
            'opening_amount' => $data['opening_amount'],
            'opening_notes'  => $data['opening_notes'] ?? null,
            'opened_at'      => now(),
            'status'         => 'open',
        ]);

        return redirect()->route('caja.index')->with('success', 'Caja abierta exitosamente.');
    }

    public function close(Request $request)
    {
        $cashRegister = CashRegister::where('status', 'open')
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $data = $request->validate([
            'closing_amount' => 'required|numeric|min:0',
            'closing_notes'  => 'nullable|string',
        ]);

        $expectedAmount = Invoice::where('created_at', '>=', $cashRegister->opened_at)
            ->whereHas('order', fn($q) => $q->where('cash_register_id', $cashRegister->id))
            ->whereIn('payment_method', ['efectivo'])
            ->sum('total');

        $expectedAmount += $cashRegister->opening_amount;

        $cashRegister->update([
            'closing_amount'  => $data['closing_amount'],
            'expected_amount' => $expectedAmount,
            'difference'      => $data['closing_amount'] - $expectedAmount,
            'closing_notes'   => $data['closing_notes'] ?? null,
            'closed_at'       => now(),
            'closed_by'       => Auth::id(),
            'status'          => 'closed',
        ]);

        return redirect()->route('caja.index')->with('success', 'Caja cerrada correctamente.');
    }

    public function history()
    {
        $registers = CashRegister::with(['user', 'closedByUser'])
            ->orderByDesc('opened_at')
            ->paginate(20);
        return view('cash-register.history', compact('registers'));
    }
}
