@extends('admin.layouts.admin')

@section('title','Order Details')

@section('content')

<div class="order-details">

    <!-- HEADER -->
    <div class="order-head">
        <div>
            <h4>Order #ORD-1021</h4>
            <p>Placed on 12 Aug 2026</p>
        </div>

        <span class="order-status delivered">
            <i class="bi bi-check-circle"></i> Delivered
        </span>
    </div>

    <!-- INFO GRID -->
    <div class="row g-4 mt-2">

        <!-- CUSTOMER -->
        <div class="col-md-6">
            <div class="info-card">
                <h6>Customer Details</h6>
                <ul>
                    <li><strong>Name:</strong> Rahul Kumar</li>
                    <li><strong>Phone:</strong> 9876543210</li>
                    <li><strong>Email:</strong> rahul@gmail.com</li>
                    <li><strong>Address:</strong> Jaipur, Rajasthan</li>
                </ul>
            </div>
        </div>

        <!-- PAYMENT -->
        <div class="col-md-6">
            <div class="info-card">
                <h6>Payment Details</h6>
                <ul>
                    <li><strong>Method:</strong> Cash on Delivery</li>
                    <li><strong>Payment Status:</strong> Paid</li>
                    <li><strong>Subtotal:</strong> ₹11,500</li>
                    <li><strong>Delivery:</strong> ₹1,000</li>
                    <li class="total"><strong>Total:</strong> ₹12,500</li>
                </ul>
            </div>
        </div>

    </div>

    <!-- PRODUCTS -->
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
                <tr>
                    <td>Wooden Sofa Set</td>
                    <td>₹25,000</td>
                    <td>1</td>
                    <td>₹25,000</td>
                </tr>
                <tr>
                    <td>Center Table</td>
                    <td>₹8,000</td>
                    <td>1</td>
                    <td>₹8,000</td>
                </tr>
            </tbody>
        </table>
    </div>

    <!-- ACTIONS -->
    <div class="order-actions mt-4">
        <button class="btn btn-outline-secondary">Back</button>
        <button class="btn btn-warning">Mark as Pending</button>
        <button class="btn btn-success">Mark as Delivered</button>
    </div>

</div>

@endsection