@extends('emails.layout')

@section('title', 'Order Confirmation')

@section('content')
<h2 style="margin:0 0 16px;color:#111827;">Thank you for your order!</h2>
<p style="color:#4b5563;line-height:1.6;">Hi {{ $order->customer_name }}, we've received your order and will contact you shortly for delivery.</p>

<table width="100%" cellpadding="8" cellspacing="0" style="background:#faf9f7;border-radius:8px;margin:20px 0;">
    <tr><td style="color:#6b7280;">Order number</td><td align="right"><strong>{{ $order->order_number }}</strong></td></tr>
    <tr><td style="color:#6b7280;">Phone</td><td align="right">{{ $order->customer_phone }}</td></tr>
    <tr><td style="color:#6b7280;">Payment</td><td align="right">{{ strtoupper($order->payment_method) }}</td></tr>
    <tr><td style="color:#6b7280;">Total</td><td align="right"><strong style="color:#ff4d00;">₹{{ number_format($order->total_amount, 2) }}</strong></td></tr>
</table>

<p style="color:#4b5563;font-size:14px;"><strong>Delivery address:</strong><br>{{ $order->shipping_address }}</p>

<h3 style="font-size:16px;color:#111827;margin:24px 0 12px;">Items</h3>
<table width="100%" cellpadding="6" cellspacing="0" style="border-collapse:collapse;font-size:14px;">
    @foreach($order->items as $item)
    <tr style="border-bottom:1px solid #eee;">
        <td>{{ $item->product_name }} × {{ $item->quantity }}</td>
        <td align="right">₹{{ number_format($item->line_total, 2) }}</td>
    </tr>
    @endforeach
</table>

<p style="margin-top:24px;">
    <a href="{{ route('customer.orders.show', $order) }}" style="display:inline-block;background:#ff4d00;color:#fff;padding:12px 24px;border-radius:6px;text-decoration:none;font-weight:600;">View Order</a>
</p>
@endsection
