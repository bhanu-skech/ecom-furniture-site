@extends('frontend.layouts.app')

@section('title', 'My Orders | S.Kumar Furniture')

@section('content')
<div class="container py-5 orders-page">
    <div class="page-heading-row">
        <div>
            <h3>My Orders</h3>
            <p>Track your recent purchases and delivery status.</p>
        </div>
        <a href="{{ route('shop') }}" class="btn theme-btn-outline btn-sm">Continue Shopping</a>
    </div>

    @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($orders->count())
    <div class="frontend-table-card">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th>Order</th>
                        <th>Date</th>
                        <th>Status</th>
                        <th>Items</th>
                        <th>Total</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($orders as $order)
                    <tr>
                        <td>{{ $order->order_number }}</td>
                        <td>{{ $order->created_at->format('d M Y') }}</td>
                        <td><span class="order-status-pill">{{ ucfirst($order->status) }}</span></td>
                        <td>{{ $order->items_count }}</td>
                        <td>₹{{ number_format($order->total_amount, 2) }}</td>
                        <td class="text-end">
                            <a href="{{ route('customer.orders.show', $order) }}" class="btn btn-sm theme-btn">View</a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4">
        {{ $orders->links() }}
    </div>
    @else
    <div class="cart-empty-state">
        <i class="bi bi-bag"></i>
        <h5>No orders yet</h5>
        <p>Place your first order from the shop and it will appear here.</p>
        <a href="{{ route('shop') }}" class="btn theme-btn">Browse Products</a>
    </div>
    @endif
</div>
@endsection
