<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use App\Models\Order;

class CustomerOrderController extends Controller
{
    public function index()
    {
        $orders = Order::withCount('items')
            ->where('customer_id', auth('customer')->id())
            ->latest()
            ->paginate(10);

        return view('frontend.orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        abort_unless($order->customer_id === auth('customer')->id(), 403);

        $order->load('items.product');

        return view('frontend.orders.show', compact('order'));
    }
}
