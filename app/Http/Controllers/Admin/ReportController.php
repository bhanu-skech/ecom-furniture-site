<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use Carbon\CarbonPeriod;

class ReportController extends Controller
{
    public function index()
    {
        $months = collect(CarbonPeriod::create(now()->subMonths(5)->startOfMonth(), '1 month', now()->startOfMonth()));
        $monthKeys = $months->map(fn ($month) => $month->format('Y-m'));

        $completedOrders = Order::query()
            ->whereNotIn('status', ['cancelled'])
            ->where('created_at', '>=', now()->subMonths(5)->startOfMonth())
            ->get(['id', 'customer_name', 'status', 'total_amount', 'created_at']);

        $revenueByMonth = $completedOrders
            ->groupBy(fn ($order) => $order->created_at->format('Y-m'))
            ->map(fn ($orders) => (float) $orders->sum('total_amount'));

        $ordersByMonth = $completedOrders
            ->groupBy(fn ($order) => $order->created_at->format('Y-m'))
            ->map(fn ($orders) => $orders->count());

        $salesChart = [
            'labels' => $months->map(fn ($month) => $month->format('M'))->values(),
            'data' => $monthKeys->map(fn ($key) => round($revenueByMonth->get($key, 0), 2))->values(),
        ];

        $monthlyOrders = [
            'labels' => $months->map(fn ($month) => $month->format('M'))->values(),
            'data' => $monthKeys->map(fn ($key) => $ordersByMonth->get($key, 0))->values(),
        ];

        $currentMonthRevenue = (float) Order::whereNotIn('status', ['cancelled'])
            ->whereBetween('created_at', [now()->startOfMonth(), now()->endOfMonth()])
            ->sum('total_amount');

        $salesTarget = max(100000, $currentMonthRevenue > 0 ? ceil($currentMonthRevenue / 100000) * 100000 : 100000);
        $targetPercent = min(100, (int) round(($currentMonthRevenue / $salesTarget) * 100));

        $totalRevenue = (float) Order::whereNotIn('status', ['cancelled'])->sum('total_amount');
        $totalOrders = Order::count();
        $activeProducts = Product::where('status', 1)->count();

        $recentOrders = Order::latest()
            ->take(6)
            ->get(['id', 'order_number', 'customer_name', 'status', 'total_amount']);

        return view('admin.reports.index', compact(
            'salesChart',
            'monthlyOrders',
            'recentOrders',
            'currentMonthRevenue',
            'salesTarget',
            'targetPercent',
            'totalRevenue',
            'totalOrders',
            'activeProducts'
        ));
    }
}
