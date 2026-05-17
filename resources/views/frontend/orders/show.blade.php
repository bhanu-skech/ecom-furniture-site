@extends('frontend.layouts.app')

@section('title', 'Order Details | S.Kumar Furniture')

@section('content')
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h3 class="mb-1">{{ $order->order_number }}</h3>
            <small class="text-muted">Placed on {{ $order->created_at->format('d M Y, h:i A') }}</small>
        </div>
        <span class="badge text-bg-secondary text-uppercase">{{ $order->status }}</span>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h5 class="mb-3">Items</h5>
                    <div class="table-responsive">
                        <table class="table align-middle">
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
                                    <td>Rs {{ number_format($item->product_price, 2) }}</td>
                                    <td>{{ $item->quantity }}</td>
                                    <td>Rs {{ number_format($item->line_total, 2) }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-body">
                    <h6>Shipping Details</h6>
                    <p class="mb-1"><strong>Phone:</strong> {{ $order->customer_phone ?? '—' }}</p>
                    <p class="mb-0">{{ $order->shipping_address }}</p>
                    @if($order->latitude && $order->longitude)
                    <p class="mt-2 mb-0">
                        <a href="https://www.google.com/maps?q={{ $order->latitude }},{{ $order->longitude }}" target="_blank" rel="noopener">
                            <i class="bi bi-geo-alt"></i> View delivery location
                        </a>
                    </p>
                    @endif
                </div>
            </div>

            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h6>Payment Summary</h6>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Method</span>
                        <span class="text-uppercase">{{ $order->payment_method }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Subtotal</span>
                        <span>Rs {{ number_format($order->subtotal, 2) }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Shipping</span>
                        <span>Rs {{ number_format($order->shipping_charge, 2) }}</span>
                    </div>
                    <div class="d-flex justify-content-between">
                        <strong>Total</strong>
                        <strong>Rs {{ number_format($order->total_amount, 2) }}</strong>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
