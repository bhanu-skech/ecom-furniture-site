@extends('frontend.layouts.app')

@section('title', 'My Orders | S.Kumar Furniture')

@section('content')
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="mb-0">My Orders</h3>
        <a href="{{ route('shop') }}" class="btn theme-btn-outline btn-sm">Continue Shopping</a>
    </div>

    @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($orders->count())
    <div class="table-responsive">
        <table class="table align-middle">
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
                    <td>
                        <span class="badge text-bg-secondary text-uppercase">{{ $order->status }}</span>
                    </td>
                    <td>{{ $order->items_count }}</td>
                    <td>Rs {{ number_format($order->total_amount, 2) }}</td>
                    <td>
                        <a href="{{ route('customer.orders.show', $order) }}" class="btn btn-sm theme-btn">View</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{ $orders->links() }}
    @else
    <div class="alert alert-info">No orders yet. Place your first order from the shop.</div>
    @endif
</div>
@endsection
