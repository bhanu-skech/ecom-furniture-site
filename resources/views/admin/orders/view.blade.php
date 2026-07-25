@extends('admin.layouts.admin')

@section('title','Order Details')

@section('content')

<div class="order-details">
    @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($errors->any())
    <div class="alert alert-danger">{{ $errors->first() }}</div>
    @endif

    <div class="order-head">
        <div>
            <h4>Order {{ $order->order_number }}</h4>
            <p>
                {{ ucfirst($order->sale_channel ?? 'online') }} sale
                @if($order->invoice_number)
                    | Invoice {{ $order->invoice_number }}
                @endif
                | Placed on {{ $order->created_at->format('d M Y, h:i A') }}
            </p>
        </div>

        <span class="order-status {{ strtolower($order->status) }}">
            <i class="bi bi-check-circle"></i> {{ ucfirst($order->status) }}
        </span>
    </div>

    <div class="row g-4 mt-2">
        <div class="col-md-6">
            <div class="info-card">
                <h6>Customer Details</h6>
                <ul>
                    <li><strong>Name:</strong> {{ $order->customer_name }}</li>
                    <li><strong>Phone:</strong> {{ $order->customer_phone ?? 'N/A' }}</li>
                    <li><strong>Email:</strong> {{ $order->customer_email ?? 'N/A' }}</li>
                    <li><strong>Address:</strong> {{ $order->shipping_address }}</li>
                    @if($order->latitude && $order->longitude)
                    <li>
                        <strong>Location:</strong>
                        <a href="https://www.google.com/maps?q={{ $order->latitude }},{{ $order->longitude }}" target="_blank" rel="noopener">
                            View on map <i class="bi bi-geo-alt"></i>
                        </a>
                    </li>
                    @endif
                </ul>
            </div>
        </div>

        <div class="col-md-6">
            <div class="info-card">
                <h6>Payment Details</h6>
                <ul>
                    <li><strong>Method:</strong> {{ strtoupper(str_replace('_', ' ', $order->payment_method)) }}</li>
                    <li><strong>Payment Status:</strong> {{ $order->status === 'cancelled' ? 'Cancelled' : 'Received / Pending as per method' }}</li>
                    <li><strong>Subtotal:</strong> &#8377;{{ number_format($order->subtotal, 2) }}</li>
                    <li><strong>Delivery:</strong> &#8377;{{ number_format($order->shipping_charge, 2) }}</li>
                    <li><strong>Discount:</strong> &#8377;{{ number_format($order->discount_amount ?? 0, 2) }}</li>
                    <li class="total"><strong>Total:</strong> &#8377;{{ number_format($order->total_amount, 2) }}</li>
                </ul>
            </div>
        </div>
    </div>

    <div class="product-card mt-4">
        <h6>Ordered Products</h6>

        <table class="table order-products">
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
                    <td>&#8377;{{ number_format($item->product_price, 2) }}</td>
                    <td>{{ $item->quantity }}</td>
                    <td>&#8377;{{ number_format($item->line_total, 2) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="order-action-bar mt-4">
        <a href="{{ route('admin.orders.index') }}" class="btn-admin-back">
            <i class="bi bi-arrow-left"></i>
            <span>Back to Orders</span>
        </a>

        <a href="{{ route('admin.orders.invoice', $order) }}" class="btn-admin-primary" target="_blank">
            <i class="bi bi-receipt"></i>
            <span>Print Bill</span>
        </a>

        <form method="POST" action="{{ route('admin.orders.update-status', $order) }}" class="order-status-form">
            @csrf
            @method('PATCH')
            <span class="order-status-form__label">Update status</span>
            <div class="order-status-form__controls">
                <select class="status-select" name="status" aria-label="Order status">
                    @foreach(['pending','confirmed','shipped','delivered','cancelled'] as $status)
                    <option value="{{ $status }}" {{ $order->status === $status ? 'selected' : '' }}>
                        {{ ucfirst($status) }}
                    </option>
                    @endforeach
                </select>
                <button class="btn-admin-primary" type="submit">
                    <i class="bi bi-check2-circle"></i>
                    <span>Save Status</span>
                </button>
            </div>
        </form>
    </div>
</div>

@endsection
