@extends('frontend.layouts.app')

@section('content')

<div class="container py-5">

    <h3 class="mb-4">Shopping Cart</h3>

    @if(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    @if($cart)
    <div id="cartContent">

    <table class="table align-middle">

        <thead>
            <tr>
                <th>Product</th>
                <th>Price</th>
                <th width="180">Qty</th>
                <th>Total</th>
                <th></th>
            </tr>
        </thead>

        <tbody id="cartBody">

            @php $grand=0; @endphp

            @foreach($cart as $id=>$item)

            @php $total=$item['price']*$item['quantity']; $grand+=$total; @endphp

            <tr data-id="{{$id}}" data-price="{{$item['price']}}">

                <td>
                    <img src="{{asset('storage/'.$item['image'])}}" width="60">
                    {{$item['name']}}
                </td>

                <td>₹{{$item['price']}}</td>

                <td>
                    <input type="number" value="{{$item['quantity']}}" min="1" class="form-control qtyInput">
                </td>

                <td class="itemTotal">₹{{$total}}</td>

                <td>
                    <button class="btn btn-sm btn-danger removeBtn">
                        ✕
                    </button>
                </td>

            </tr>

            @endforeach

        </tbody>

    </table>

    <div class="text-end">
        <h4>
            Grand Total :
            ₹<span id="grandTotal">{{$grand}}</span>
        </h4>
        @auth('customer')
        <a href="{{ route('checkout.index') }}" class="btn theme-btn mt-2">Proceed to Checkout</a>
        @else
        <a href="{{ route('login') }}" class="btn theme-btn mt-2">Login to Checkout</a>
        @endauth
    </div>
    </div>

    @else
    <p id="emptyCartMessage">Cart empty</p>
    @endif

</div>
<script src="{{ asset('assets/js/frontend/cart.js') }}"></script>

@endsection