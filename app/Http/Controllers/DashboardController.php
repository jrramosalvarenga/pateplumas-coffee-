<?php

namespace App\Http\Controllers;

use App\Models\CashRegister;
use App\Models\Order;
use App\Models\Product;
use App\Models\Invoice;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $today = Carbon::today();

        $openCashRegister = CashRegister::where('status', 'open')
            ->where('user_id', Auth::id())
            ->latest()
            ->first();

        $todaySales = Invoice::whereDate('created_at', $today)->sum('total');
        $todayOrders = Order::whereDate('created_at', $today)->count();
        $openOrders = Order::whereNotIn('status', ['facturada', 'cancelada'])->count();
        $kitchenOrders = Order::where('status', 'en_cocina')->count();

        $recentOrders = Order::with(['mesa', 'user', 'items'])
            ->whereDate('created_at', $today)
            ->latest()
            ->take(8)
            ->get();

        $topProducts = Product::withCount(['orderItems as sold_count' => function ($q) use ($today) {
            $q->whereHas('order', fn($o) => $o->whereDate('created_at', $today));
        }])
            ->orderByDesc('sold_count')
            ->take(5)
            ->get();

        return view('dashboard.index', compact(
            'openCashRegister', 'todaySales', 'todayOrders',
            'openOrders', 'kitchenOrders', 'recentOrders', 'topProducts'
        ));
    }
}
