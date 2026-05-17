@extends('admin.layouts.admin')

@section('title','Dashboard')

@section('content')
<div class="dashboard">
    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <div class="dash-card">
                <div class="dash-head">
                    <div class="dash-icon"><i class="bi bi-cart-check text-orange"></i></div>
                    <div class="dash-title">Total Orders</div>
                </div>
                <div class="dash-value">{{ number_format($totalOrders) }}</div>
                <div class="dash-sub text-muted">All time</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="dash-card">
                <div class="dash-head">
                    <div class="dash-icon"><i class="bi bi-currency-rupee text-orange"></i></div>
                    <div class="dash-title">Revenue</div>
                </div>
                <div class="dash-value">₹{{ number_format($totalRevenue, 0) }}</div>
                <div class="dash-sub text-muted">Excl. cancelled</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="dash-card">
                <div class="dash-head">
                    <div class="dash-icon"><i class="bi bi-box-seam text-orange"></i></div>
                    <div class="dash-title">Products</div>
                </div>
                <div class="dash-value">{{ number_format($totalProducts) }}</div>
                <div class="dash-sub text-muted">Active</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="dash-card">
                <div class="dash-head">
                    <div class="dash-icon"><i class="bi bi-people text-orange"></i></div>
                    <div class="dash-title">Customers</div>
                </div>
                <div class="dash-value">{{ number_format($totalCustomers) }}</div>
                @if($unreadMessages > 0)
                <div class="dash-sub"><a href="{{ route('admin.contact-messages.index') }}">{{ $unreadMessages }} new message(s)</a></div>
                @else
                <div class="dash-sub text-muted">Registered</div>
                @endif
            </div>
        </div>
    </div>

    <div class="row g-4 mt-1">
        <div class="col-md-8">
            <div class="table-card">
                <div class="table-head">
                    <h5>Recent Orders</h5>
                    <a href="{{ route('admin.orders.index') }}" class="view-all">View all</a>
                </div>
                <table class="table recent-orders">
                    <thead>
                        <tr>
                            <th>Order</th>
                            <th>Customer</th>
                            <th>Status</th>
                            <th>Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentOrders as $order)
                        <tr>
                            <td><a href="{{ route('admin.orders.show', $order) }}">{{ $order->order_number }}</a></td>
                            <td>{{ $order->customer_name }}</td>
                            <td><span class="status {{ strtolower($order->status) }}">{{ ucfirst($order->status) }}</span></td>
                            <td>₹{{ number_format($order->total_amount, 0) }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="4" class="text-center text-muted py-3">No orders yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="col-md-4">
            <div class="report-card">
                <h5>Orders by status</h5>
                <ul class="list-unstyled mt-3 mb-0">
                    @forelse($statusCounts as $status => $count)
                    <li class="d-flex justify-content-between py-2 border-bottom">
                        <span class="text-capitalize">{{ $status }}</span>
                        <strong>{{ $count }}</strong>
                    </li>
                    @empty
                    <li class="text-muted">No data</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection
