@extends('frontend.layouts.app')

@section('title', 'Order Details | S.Kumar Furniture')

@section('content')
<div class="container py-5 order-detail-page">
    <div class="page-heading-row">
        <div>
            <h3>{{ $order->order_number }}</h3>
            <p>Placed on {{ $order->created_at->format('d M Y, h:i A') }}</p>
        </div>
        <span class="order-status-pill">{{ ucfirst($order->status) }}</span>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="frontend-table-card">
                <h5 class="mb-3">Items</h5>
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Price</th>
                                <th>Qty</th>
                                <th>Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($order->items as $item)
                            <tr>
                                <td>{{ $item->product_name }}</td>
                                <td>₹{{ number_format($item->product_price, 2) }}</td>
                                <td>{{ $item->quantity }}</td>
                                <td>₹{{ number_format($item->line_total, 2) }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="checkout-card mb-3">
                <h6>Shipping Details</h6>
                <p class="mb-1"><strong>Phone:</strong> {{ $order->customer_phone ?? '-' }}</p>
                <p class="mb-0">{{ $order->shipping_address }}</p>
                @if($order->latitude && $order->longitude)
                <p class="mt-2 mb-0">
                    <a href="https://www.google.com/maps?q={{ $order->latitude }},{{ $order->longitude }}" target="_blank" rel="noopener">
                        <i class="bi bi-geo-alt"></i> View delivery location
                    </a>
                </p>
                @endif
            </div>

            <div class="checkout-card">
                <h6>Payment Summary</h6>
                <div class="checkout-summary-row"><span>Method</span><strong class="text-uppercase">{{ $order->payment_method }}</strong></div>
                <div class="checkout-summary-row"><span>Subtotal</span><strong>₹{{ number_format($order->subtotal, 2) }}</strong></div>
                <div class="checkout-summary-row"><span>Shipping</span><strong>₹{{ number_format($order->shipping_charge, 2) }}</strong></div>
                <div class="checkout-summary-row checkout-total"><span>Total</span><strong>₹{{ number_format($order->total_amount, 2) }}</strong></div>
            </div>
        </div>
    </div>
</div>
@endsection
