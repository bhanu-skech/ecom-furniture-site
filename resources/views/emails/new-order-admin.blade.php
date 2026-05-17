@extends('emails.layout')

@section('title', 'New Order')

@section('content')
<h2 style="margin:0 0 16px;color:#111827;">New order received</h2>
<p style="color:#4b5563;">Order <strong>{{ $order->order_number }}</strong> from {{ $order->customer_name }}.</p>

<table width="100%" cellpadding="8" cellspacing="0" style="background:#faf9f7;border-radius:8px;margin:16px 0;font-size:14px;">
    <tr><td>Phone</td><td align="right">{{ $order->customer_phone }}</td></tr>
    <tr><td>Email</td><td align="right">{{ $order->customer_email ?? '—' }}</td></tr>
    <tr><td>Total</td><td align="right"><strong>₹{{ number_format($order->total_amount, 2) }}</strong></td></tr>
    <tr><td>Status</td><td align="right">{{ ucfirst($order->status) }}</td></tr>
</table>

<p style="color:#4b5563;font-size:14px;"><strong>Address:</strong> {{ $order->shipping_address }}</p>
@if($order->latitude && $order->longitude)
<p><a href="https://www.google.com/maps?q={{ $order->latitude }},{{ $order->longitude }}" style="color:#ff4d00;">Open delivery location on map</a></p>
@endif

<p style="margin-top:20px;">
    <a href="{{ route('admin.orders.show', $order) }}" style="display:inline-block;background:#1f2937;color:#fff;padding:12px 24px;border-radius:6px;text-decoration:none;">View in Admin</a>
</p>
@endsection
