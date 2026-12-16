<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $startDate = $request->query('start_date', now()->subDays(30)->toDateString());
        $endDate = $request->query('end_date', now()->toDateString());

        $baseQuery = Order::where('order_status', '!=', Order::STATUS_CANCELLED)
            ->whereDate('created_at', '>=', $startDate)
            ->whereDate('created_at', '<=', $endDate);

        $totalSales = (float) (clone $baseQuery)->sum('total_price');
        $totalTransactions = (clone $baseQuery)->count();

        $topProducts = OrderItem::select(
            'product_name',
            DB::raw('SUM(quantity) as total_qty'),
            DB::raw('SUM(subtotal) as total_revenue')
        )
            ->whereHas('order', function ($q) use ($startDate, $endDate) {
                $q->where('order_status', '!=', Order::STATUS_CANCELLED)
                    ->whereDate('created_at', '>=', $startDate)
                    ->whereDate('created_at', '<=', $endDate);
            })
            ->groupBy('product_name')
            ->orderByDesc('total_qty')
            ->limit(10)
            ->get();

        $periodRecap = (clone $baseQuery)
            ->select(
                DB::raw('DATE(created_at) as period_date'),
                DB::raw('COUNT(*) as order_count'),
                DB::raw('SUM(total_price) as revenue')
            )
            ->groupBy('period_date')
            ->orderByDesc('period_date')
            ->get();

        return view('admin.reports.index', compact(
            'startDate',
            'endDate',
            'totalSales',
            'totalTransactions',
            'topProducts',
            'periodRecap'
        ));
    }
}
