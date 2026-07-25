<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice {{ $order->invoice_number }} | S.Kumar Furniture</title>
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
    <style>
        body { background: #f3f4f6; color: #111827; font-family: "Segoe UI", system-ui, sans-serif; }
        .invoice-page { max-width: 920px; margin: 24px auto; background: #fff; border-radius: 8px; box-shadow: 0 18px 48px rgba(17,24,39,.12); overflow: hidden; }
        .invoice-head { display: flex; justify-content: space-between; gap: 24px; padding: 28px; background: #111827; color: #fff; }
        .invoice-brand { display: flex; align-items: center; gap: 14px; }
        .invoice-brand img { width: 150px; max-height: 70px; object-fit: contain; background: #fff; border-radius: 8px; padding: 6px; }
        .invoice-brand strong { display: block; font-size: 22px; }
        .invoice-brand span, .invoice-meta span, .invoice-box span { color: #cbd5e1; font-size: 13px; }
        .invoice-meta { text-align: right; }
        .invoice-meta strong { display: block; font-size: 28px; color: #ff7a18; }
        .invoice-body { padding: 28px; }
        .invoice-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 24px; }
        .invoice-box { padding: 16px; border: 1px solid #e5e7eb; border-radius: 8px; background: #f9fafb; }
        .invoice-box h6 { margin: 0 0 10px; font-weight: 800; }
        .invoice-box p { margin: 0; color: #374151; line-height: 1.7; }
        .invoice-table th { color: #6b7280; font-size: 12px; text-transform: uppercase; }
        .invoice-table td, .invoice-table th { padding: 12px 10px; border-bottom: 1px solid #eef0f3; }
        .invoice-totals { max-width: 340px; margin-left: auto; margin-top: 18px; }
        .invoice-total-row { display: flex; justify-content: space-between; padding: 8px 0; color: #374151; }
        .invoice-grand { margin-top: 8px; padding-top: 12px; border-top: 2px solid #111827; font-size: 22px; font-weight: 900; color: #111827; }
        .invoice-actions { max-width: 920px; margin: 24px auto 0; display: flex; justify-content: flex-end; gap: 10px; }
        .btn-print { border: 0; border-radius: 8px; padding: 11px 18px; background: #ff4d00; color: #fff; font-weight: 800; }
        .btn-back { border: 1px solid #d1d5db; border-radius: 8px; padding: 11px 18px; background: #fff; color: #374151; text-decoration: none; font-weight: 800; }
        .invoice-note { margin-top: 24px; padding: 14px; border-radius: 8px; background: #fff7ed; color: #7c2d12; font-size: 13px; }
        @media print {
            body { background: #fff; }
            .invoice-page { margin: 0; max-width: none; box-shadow: none; border-radius: 0; }
            .invoice-actions { display: none; }
        }
        @media (max-width: 700px) {
            .invoice-head, .invoice-grid { grid-template-columns: 1fr; display: grid; }
            .invoice-meta { text-align: left; }
        }
    </style>
</head>
<body>
    <div class="invoice-actions">
        <a href="{{ route('admin.orders.show', $order) }}" class="btn-back">Back</a>
        <button type="button" class="btn-print" onclick="window.print()">Print Bill</button>
    </div>

    <main class="invoice-page">
        <header class="invoice-head">
            <div class="invoice-brand">
                <img src="{{ asset('assets/images/logo.png') }}" alt="S.Kumar Furniture">
                <div>
                    <strong>{{ config('furniture.name') }}</strong>
                    <span>{{ config('furniture.address') }}</span>
                </div>
            </div>
            <div class="invoice-meta">
                <span>Invoice</span>
                <strong>{{ $order->invoice_number }}</strong>
                <div>{{ optional($order->billed_at)->format('d M Y, h:i A') }}</div>
            </div>
        </header>

        <section class="invoice-body">
            <div class="invoice-grid">
                <div class="invoice-box">
                    <h6>Bill To</h6>
                    <p>
                        <strong>{{ $order->customer_name }}</strong><br>
                        {{ $order->customer_phone ?: 'Phone: N/A' }}<br>
                        {{ $order->customer_email ?: 'Email: N/A' }}<br>
                        {{ $order->shipping_address }}
                    </p>
                </div>
                <div class="invoice-box">
                    <h6>Sale Details</h6>
                    <p>
                        Order: <strong>{{ $order->order_number }}</strong><br>
                        Type: <strong>{{ ucfirst($order->sale_channel ?? 'online') }}</strong><br>
                        Payment: <strong>{{ strtoupper(str_replace('_', ' ', $order->payment_method)) }}</strong><br>
                        Status: <strong>{{ ucfirst($order->status) }}</strong>
                    </p>
                </div>
            </div>

            <table class="table invoice-table">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th class="text-end">Price</th>
                        <th class="text-end">Qty</th>
                        <th class="text-end">Total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($order->items as $item)
                    <tr>
                        <td>{{ $item->product_name }}</td>
                        <td class="text-end">&#8377;{{ number_format($item->product_price, 2) }}</td>
                        <td class="text-end">{{ $item->quantity }}</td>
                        <td class="text-end">&#8377;{{ number_format($item->line_total, 2) }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="invoice-totals">
                <div class="invoice-total-row">
                    <span>Subtotal</span>
                    <strong>&#8377;{{ number_format($order->subtotal, 2) }}</strong>
                </div>
                <div class="invoice-total-row">
                    <span>Delivery</span>
                    <strong>&#8377;{{ number_format($order->shipping_charge, 2) }}</strong>
                </div>
                <div class="invoice-total-row">
                    <span>Discount</span>
                    <strong>- &#8377;{{ number_format($order->discount_amount ?? 0, 2) }}</strong>
                </div>
                <div class="invoice-total-row invoice-grand">
                    <span>Total</span>
                    <strong>&#8377;{{ number_format($order->total_amount, 2) }}</strong>
                </div>
            </div>

            @if($order->notes)
            <div class="invoice-note">
                <strong>Notes:</strong> {{ $order->notes }}
            </div>
            @endif
        </section>
    </main>
</body>
</html>
