@extends('admin.layouts.admin')

@section('title','Orders')

@section('content')

<div class="orders-page">

    <!-- HEADER -->
    <div class="orders-head">
        <h4>Orders</h4>

        <div class="orders-search">
            <i class="bi bi-search"></i>
            <input type="text" id="orderSearch" placeholder="Search orders...">
        </div>
    </div>

    <!-- TABLE -->
    <div class="orders-card">
        @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <table class="table orders-table" id="ordersTable">
            <thead>
                <tr>
                    <th>Order ID</th>
                    <th>Customer</th>
                    <th>Status</th>
                    <th>Amount</th>
                    <th>Date</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                <tr>
                    <td>{{ $order->order_number }}</td>
                    <td>{{ $order->customer_name }}</td>
                    <td><span class="status {{ strtolower($order->status) }}">{{ ucfirst($order->status) }}</span></td>
                    <td>₹{{ number_format($order->total_amount, 2) }}</td>
                    <td>{{ $order->created_at->format('d M Y') }}</td>
                    <td>
                        <a href="{{ route('admin.orders.show', $order) }}" class="view-btn">View</a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center text-muted py-4">No orders found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>

        <!-- PAGINATION -->
        <div class="pagination-wrap">
            {{ $orders->links('vendor.pagination.admin') }}
        </div>
    </div>

</div>

@endsection