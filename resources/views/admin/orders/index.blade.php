@extends('admin.layouts.admin')

@section('title','Orders & Bills')

@section('content')

<div class="orders-page">
    <div class="orders-head">
        <div>
            <h4>Orders & Bills</h4>
            <p class="mb-0 text-muted small">Track online orders and create offline sales invoices.</p>
        </div>

        <div class="table-actions">
            <div class="orders-search">
                <i class="bi bi-search"></i>
                <input type="text" id="orderSearch" placeholder="Search orders...">
            </div>
            <a href="{{ route('admin.orders.offline.create') }}" class="btn-admin-primary">
                <i class="bi bi-receipt"></i> Create Offline Bill
            </a>
        </div>
    </div>

    <div class="orders-card">
        @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <table class="table orders-table" id="ordersTable">
            <thead>
                <tr>
                    <th>Order ID</th>
                    <th>Customer</th>
                    <th>Type</th>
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
                    <td><span class="admin-mini-chip">{{ ucfirst($order->sale_channel ?? 'online') }}</span></td>
                    <td><span class="status {{ strtolower($order->status) }}">{{ ucfirst($order->status) }}</span></td>
                    <td>&#8377;{{ number_format($order->total_amount, 2) }}</td>
                    <td>{{ $order->created_at->format('d M Y') }}</td>
                    <td>
                        <a href="{{ route('admin.orders.show', $order) }}" class="view-btn">View</a>
                        <a href="{{ route('admin.orders.invoice', $order) }}" class="view-btn ms-2">Bill</a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center text-muted py-4">No orders found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>

        <div class="pagination-wrap">
            {{ $orders->links('vendor.pagination.admin') }}
        </div>
    </div>
</div>

@endsection
