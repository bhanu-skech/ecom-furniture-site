@extends('admin.layouts.admin')


@section('title','Dashboard')

@section('content')

<div class="dashboard">

    <div class="row g-4 mb-4">

        <div class="col-md-3">
            <div class="dash-card">
                <div class="dash-head">
                    <div class="dash-icon">
                        <i class="bi bi-cart-check text-orange"></i>
                    </div>
                    <div class="dash-title">Total Orders</div>
                </div>

                <div class="dash-value">1,248</div>
                <div class="dash-sub text-success">
                    <i class="bi bi-arrow-up"></i> This month
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="dash-card">
                <div class="dash-head">
                    <div class="dash-icon ">
                        <i class="bi bi-currency-rupee text-orange"></i>
                    </div>
                    <div class="dash-title">Revenue</div>
                </div>

                <div class="dash-value">₹4.6L</div>
                <div class="dash-sub text-success">
                    <i class="bi bi-arrow-up"></i> This month
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="dash-card">
                <div class="dash-head">
                    <div class="dash-icon ">
                        <i class="bi bi-box-seam text-orange"></i>
                    </div>
                    <div class="dash-title">Products</div>
                </div>

                <div class="dash-value">312</div>
                <div class="dash-sub text-muted">Active items</div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="dash-card">
                <div class="dash-head">
                    <div class="dash-icon ">
                        <i class="bi bi-people bg-orange"></i>
                    </div>
                    <div class="dash-title">Customers</div>
                </div>

                <div class="dash-value">786</div>
                <div class="dash-sub text-success">
                    <i class="bi bi-arrow-up"></i> Active Users
                </div>
            </div>
        </div>

    </div>
    <div class="row g-4 mt-1">

        <!-- RECENT ORDERS -->
        <div class="col-md-8">
            <div class="table-card">
                <div class="table-head">
                    <h5>Recent Orders</h5>
                    <span class="view-all">View all</span>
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
                        <tr>
                            <td>#ORD-1021</td>
                            <td>Rahul Kumar</td>
                            <td><span class="status delivered">Delivered</span></td>
                            <td>₹12,500</td>
                        </tr>
                        <tr>
                            <td>#ORD-1021</td>
                            <td>Rahul Kumar</td>
                            <td><span class="status delivered">Delivered</span></td>
                            <td>₹12,500</td>
                        </tr>
                        <tr>
                            <td>#ORD-1021</td>
                            <td>Rahul Kumar</td>
                            <td><span class="status delivered">Delivered</span></td>
                            <td>₹12,500</td>
                        </tr>
                        <tr>
                            <td>#ORD-1022</td>
                            <td>Ankit Verma</td>
                            <td><span class="status pending">Pending</span></td>
                            <td>₹8,900</td>
                        </tr>
                        <tr>
                            <td>#ORD-1023</td>
                            <td>Neha Singh</td>
                            <td><span class="status cancelled">Cancelled</span></td>
                            <td>₹5,200</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- REPORT CARD -->
        <div class="col-md-4">
            <div class="report-card">
                <h5>Monthly Report</h5>

                <div class="circle-wrap">
                    <canvas id="reportChart"></canvas>
                    <div class="circle-center">
                        <strong>72%</strong>
                        <span>Achieved</span>
                    </div>
                </div>

                <p class="report-text">
                    <i class="bi bi-arrow-up"></i>
                    12% increase from last month
                </p>
            </div>
        </div>

    </div>

</div>



@endsection