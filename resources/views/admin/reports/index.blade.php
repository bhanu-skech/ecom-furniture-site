@extends('admin.layouts.admin')

@section('title', 'Reports')

@section('content')

<div class="reports-wrapper">
    <div class="order-head">
        <div>
            <h4>Reports</h4>
            <p>Live sales, orders and product performance overview</p>
        </div>
    </div>

    <div class="report-summary-grid">
        <div class="report-summary-card">
            <span class="icon orange"><i class="bi bi-currency-rupee"></i></span>
            <div>
                <small>Total Revenue</small>
                <strong>&#8377;{{ number_format($totalRevenue, 0) }}</strong>
            </div>
        </div>

        <div class="report-summary-card">
            <span class="icon blue"><i class="bi bi-receipt"></i></span>
            <div>
                <small>Total Orders</small>
                <strong>{{ number_format($totalOrders) }}</strong>
            </div>
        </div>

        <div class="report-summary-card">
            <span class="icon green"><i class="bi bi-box-seam"></i></span>
            <div>
                <small>Active Products</small>
                <strong>{{ number_format($activeProducts) }}</strong>
            </div>
        </div>
    </div>

    <div class="reports-top">
        <div class="report-card report-large">
            <div class="report-head">
                <div>
                    <h5>Sales Overview</h5>
                    <span>Last 6 months revenue</span>
                </div>
            </div>
            <canvas id="salesBarChart"></canvas>
        </div>

        <div class="report-card report-small">
            <div class="report-head">
                <div>
                    <h5>Recent Orders</h5>
                    <span>Latest customer purchases</span>
                </div>
            </div>

            <ul class="recent-orders">
                @forelse($recentOrders as $order)
                <li>
                    <div>
                        <strong>{{ $order->order_number ?? '#'.$order->id }}</strong>
                        <small>{{ $order->customer_name }} · {{ ucfirst($order->status) }}</small>
                    </div>
                    <span class="amount">&#8377;{{ number_format($order->total_amount, 0) }}</span>
                </li>
                @empty
                <li>
                    <div>
                        <strong>No orders yet</strong>
                        <small>New orders will appear here</small>
                    </div>
                </li>
                @endforelse
            </ul>
        </div>
    </div>

    <div class="reports-middle">
        <div class="report-card text-center">
            <div class="report-head">
                <div>
                    <h5>Sales Target</h5>
                    <span>This month goal</span>
                </div>
            </div>
            <div class="circle-wrap">
                <canvas id="targetChart"></canvas>
                <div class="circle-center">
                    <strong>{{ $targetPercent }}%</strong>
                    <span>Achieved</span>
                </div>
            </div>
            <p class="report-helper">&#8377;{{ number_format($currentMonthRevenue, 0) }} of &#8377;{{ number_format($salesTarget, 0) }}</p>
        </div>

        <div class="report-card text-center">
            <div class="report-head">
                <div>
                    <h5>Monthly Revenue</h5>
                    <span>Current month</span>
                </div>
            </div>
            <div class="circle-wrap">
                <canvas id="revenueChart"></canvas>
                <div class="circle-center">
                    <strong>&#8377;{{ number_format($currentMonthRevenue, 0) }}</strong>
                    <span>This Month</span>
                </div>
            </div>
            <p class="report-helper">Revenue excludes cancelled orders</p>
        </div>
    </div>

    <div class="report-card report-line">
        <div class="report-head">
            <div>
                <h5>Monthly Orders</h5>
                <span>Last 6 months order count</span>
            </div>
        </div>
        <canvas id="monthlyLineChart"></canvas>
    </div>
</div>

@endsection

@push('scripts')
<script>
window.salesLabels = @json($salesChart['labels']);
window.salesData = @json($salesChart['data']);
window.monthlyLabels = @json($monthlyOrders['labels']);
window.monthlyData = @json($monthlyOrders['data']);
window.targetPercent = @json($targetPercent);
window.currentMonthRevenue = @json($currentMonthRevenue);
window.salesTarget = @json($salesTarget);
</script>
<script src="{{ asset('assets/js/reports.js') }}"></script>
@endpush
