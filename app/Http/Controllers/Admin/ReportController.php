<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class ReportController extends Controller
{
    public function index()
    {
        // 🔹 Dummy data (future me DB se aayega)
        $salesChart = [
            'labels' => ['Jan', 'Feb', 'Mar', 'Apr', 'May'],
            'data'   => [120000, 180000, 95000, 220000, 170000],
        ];

        $monthlyOrders = [
            'labels' => ['Jan', 'Feb', 'Mar', 'Apr', 'May'],
            'data'   => [80, 120, 90, 160, 140],
        ];

        $recentOrders = [
            ['id' => 1001, 'customer' => 'Rahul', 'status' => 'Pending', 'amount' => 12000],
            ['id' => 1002, 'customer' => 'Aman',  'status' => 'Delivered', 'amount' => 25000],
            ['id' => 1003, 'customer' => 'Neha',  'status' => 'Delivered', 'amount' => 8500],
        ];

        return view('admin.reports.index', compact(
            'salesChart',
            'monthlyOrders',
            'recentOrders'
        ));
    }
}