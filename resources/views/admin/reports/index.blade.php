@extends('admin.layouts.admin')

@section('content')

<div class="reports-wrapper">

    <!-- TOP ROW -->
    <div class="reports-top">

        <!-- SALES BAR -->
        <div class="report-card report-large">
            <div class="report-head">
                <h5>Sales Overview</h5>
                <span>This Month</span>
            </div>
            <canvas id="salesBarChart"></canvas>
        </div>

        <!-- RECENT ORDERS -->
        <div class="report-card report-small">
            <div class="report-head">
                <h5>Recent Orders</h5>
            </div>

            <ul class="recent-orders">
                @foreach($recentOrders as $order)
                <li>
                    <div>
                        <strong>#{{ $order['id'] }}</strong>
                        <small>{{ $order['customer'] }}</small>
                    </div>
                    <span class="amount">₹{{ number_format($order['amount']) }}</span>
                </li>
                @endforeach
            </ul>
        </div>

    </div>

    <!-- MIDDLE ROW -->
    <div class="reports-middle">

        <div class="report-card text-center">
            <h5>Sales Target</h5>
            <div class="circle-wrap">
                <canvas id="targetChart"></canvas>
                <div class="circle-center">
                    <strong>69%</strong>
                    <span>Achieved</span>
                </div>
            </div>
        </div>

        <div class="report-card text-center">
            <h5>Total Revenue</h5>
            <div class="circle-wrap">
                <canvas id="revenueChart"></canvas>
                <div class="circle-center">
                    <strong>₹45K</strong>
                    <span>This Month</span>
                </div>
            </div>
        </div>

    </div>

    <!-- BOTTOM -->
    <div class="report-card report-line">
        <div class="report-head">
            <h5>Monthly Progress</h5>
        </div>
        <canvas id="monthlyLineChart"></canvas>
    </div>

</div>



@endsection

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
window.salesLabels = @json($salesChart['labels']);
window.salesData = @json($salesChart['data']);
window.monthlyLabels = @json($monthlyOrders['labels']);
window.monthlyData = @json($monthlyOrders['data']);
</script>

<script src="{{ asset('assets/js/reports.js') }}"></script>