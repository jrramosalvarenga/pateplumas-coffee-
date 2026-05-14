<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Order;
use App\Models\Product;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $from = $request->input('from', now()->startOfMonth()->format('Y-m-d'));
        $to   = $request->input('to', now()->format('Y-m-d'));

        $fromDate = Carbon::parse($from)->startOfDay();
        $toDate   = Carbon::parse($to)->endOfDay();

        $totalSales   = Invoice::whereBetween('created_at', [$fromDate, $toDate])->sum('total');
        $totalOrders  = Invoice::whereBetween('created_at', [$fromDate, $toDate])->count();
        $avgTicket    = $totalOrders > 0 ? $totalSales / $totalOrders : 0;
        $cancelledOrders = Order::where('status', 'cancelada')->whereBetween('created_at', [$fromDate, $toDate])->count();

        $paymentSummary = Invoice::whereBetween('created_at', [$fromDate, $toDate])
            ->selectRaw('payment_method, COUNT(*) as count, SUM(total) as total')
            ->groupBy('payment_method')
            ->get();

        $dailySales = Invoice::whereBetween('created_at', [$fromDate, $toDate])
            ->selectRaw('DATE(created_at) as date, COUNT(*) as count, SUM(total) as total')
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        $topProducts = Product::withCount(['orderItems as sold_qty' => function ($q) use ($fromDate, $toDate) {
            $q->whereHas('order', fn($o) => $o->whereBetween('created_at', [$fromDate, $toDate])
                ->where('status', 'facturada'));
        }])
            ->withSum(['orderItems as revenue' => function ($q) use ($fromDate, $toDate) {
                $q->whereHas('order', fn($o) => $o->whereBetween('created_at', [$fromDate, $toDate])
                    ->where('status', 'facturada'));
            }], 'subtotal')
            ->orderByDesc('sold_qty')
            ->take(10)
            ->get();

        return view('reports.index', compact(
            'from', 'to', 'totalSales', 'totalOrders', 'avgTicket',
            'cancelledOrders', 'paymentSummary', 'dailySales', 'topProducts'
        ));
    }

    public function sales(Request $request)
    {
        return $this->index($request);
    }

    public function products(Request $request)
    {
        return $this->index($request);
    }

    public function export(Request $request)
    {
        return back()->with('error', 'Exportación en desarrollo.');
    }
}
