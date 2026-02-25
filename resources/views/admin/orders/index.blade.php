@extends('admin.layouts.admin')

@section('title','Orders')

@section('content')

<div class="orders-page">

    <!-- HEADER -->
    <div class="orders-head">
        <h4>Orders</h4>

        <div class="orders-search">
            <i class="bi bi-search"></i>
            <input type="text" id="orderSearch" placeholder="Search orders...">
        </div>
    </div>

    <!-- TABLE -->
    <div class="orders-card">
        <table class="table orders-table" id="ordersTable">
            <thead>
                <tr>
                    <th>Order ID</th>
                    <th>Customer</th>
                    <th>Status</th>
                    <th>Amount</th>
                    <th>Date</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>#ORD-1021</td>
                    <td>Rahul Kumar</td>
                    <td><span class="status delivered">Delivered</span></td>
                    <td>₹12,500</td>
                    <td>12 Aug 2026</td>
                    <td>
                        <a href="{{ route('admin.orders.show',1021) }}" class="view-btn">View</a>
                    </td>
                </tr>

                <tr>
                    <td>#ORD-1022</td>
                    <td>Ankit Verma</td>
                    <td><span class="status pending">Pending</span></td>
                    <td>₹8,900</td>
                    <td>13 Aug 2026</td>
                    <td>
                        <a href="{{ route('admin.orders.show',1022) }}" class="view-btn">View</a>
                    </td>
                </tr>

                <tr>
                    <td>#ORD-1023</td>
                    <td>Neha Singh</td>
                    <td><span class="status cancelled">Cancelled</span></td>
                    <td>₹5,200</td>
                    <td>14 Aug 2026</td>
                    <td>
                        <a href="{{ route('admin.orders.show',1023) }}" class="view-btn">View</a>
                    </td>
                </tr>
            </tbody>
        </table>

        <!-- PAGINATION -->
        <div class="pagination-wrap">
            <button class="page-btn active">1</button>
            <button class="page-btn">2</button>
            <button class="page-btn">3</button>
        </div>
    </div>

</div>

@endsection