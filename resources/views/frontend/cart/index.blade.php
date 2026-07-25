@extends('frontend.layouts.app')

@section('title', 'Shopping Cart | S.Kumar Furniture')

@section('content')

<div class="container py-5 cart-page">
    <div class="page-heading-row">
        <div>
            <h3>Shopping Cart</h3>
            <p>Review your selected furniture before checkout.</p>
        </div>
        <a href="{{ route('shop') }}" class="btn theme-btn-outline btn-sm">Continue Shopping</a>
    </div>

    @if(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    @if($cart)
    <div id="cartContent" class="cart-shell">
        <div class="cart-table-wrap">
            <table class="table align-middle cart-table">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Price</th>
                        <th width="170">Qty</th>
                        <th>Total</th>
                        <th></th>
                    </tr>
                </thead>

                <tbody id="cartBody">
                    @php $grand = 0; @endphp
                    @foreach($cart as $id => $item)
                    @php $total = $item['price'] * $item['quantity']; $grand += $total; @endphp
                    <tr data-id="{{ $id }}" data-price="{{ $item['price'] }}">
                        <td>
                            <div class="cart-product">
                                <img src="{{ !empty($item['image']) ? asset('storage/'.$item['image']) : asset('assets/images/logo.png') }}" alt="{{ $item['name'] }}">
                                <span>{{ $item['name'] }}</span>
                            </div>
                        </td>
                        <td>₹{{ number_format($item['price']) }}</td>
                        <td>
                            <input type="number" value="{{ $item['quantity'] }}" min="1" class="form-control qtyInput">
                        </td>
                        <td class="itemTotal">₹{{ number_format($total) }}</td>
                        <td class="text-end">
                            <button class="btn btn-sm btn-danger removeBtn" type="button" aria-label="Remove {{ $item['name'] }}">
                                <i class="bi bi-x-lg"></i>
                            </button>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="cart-summary">
            <span>Grand Total</span>
            <strong>₹<span id="grandTotal">{{ number_format($grand) }}</span></strong>
            @auth('customer')
            <a href="{{ route('checkout.index') }}" class="btn theme-btn w-100 mt-3">Proceed to Checkout</a>
            @else
            <a href="{{ route('login') }}" class="btn theme-btn w-100 mt-3">Login to Checkout</a>
            @endauth
        </div>
    </div>
    @else
    <div id="emptyCartMessage" class="cart-empty-state">
        <i class="bi bi-cart3"></i>
        <h5>Your cart is empty</h5>
        <p>Add a few products you like and they will appear here.</p>
        <a href="{{ route('shop') }}" class="btn theme-btn">Browse Products</a>
    </div>
    @endif
</div>

@endsection

@push('scripts')
<script src="{{ asset('assets/js/frontend/cart.js') }}"></script>
@endpush
