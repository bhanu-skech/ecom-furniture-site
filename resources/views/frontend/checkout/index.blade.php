@extends('frontend.layouts.app')

@section('title', 'Checkout | S.Kumar Furniture')

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin="">
<link rel="stylesheet" href="{{ asset('assets/css/frontend/checkout.css') }}">
@endpush

@section('content')
<div class="container py-5 checkout-page">
    <div class="page-heading-row">
        <div>
            <h3>Checkout</h3>
            <p>Confirm your delivery details and order summary.</p>
        </div>
        <a href="{{ route('cart.index') }}" class="btn theme-btn-outline btn-sm">Back to Cart</a>
    </div>

    @if(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="row g-4">
        <div class="col-lg-7">
            <div class="checkout-card">
                <h5>Shipping Details</h5>

                <form method="POST" action="{{ route('checkout.place-order') }}" id="checkoutForm">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Phone Number <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text">+91</span>
                            <input type="tel" name="customer_phone" id="customerPhone"
                                class="form-control @error('customer_phone') is-invalid @enderror"
                                value="{{ old('customer_phone', preg_replace('/\D/', '', $customer->phone ?? '')) }}"
                                placeholder="9876543210" maxlength="10" pattern="[6-9][0-9]{9}" required>
                        </div>
                        <small class="text-muted">We'll call on this number for delivery updates.</small>
                        @error('customer_phone')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label d-flex flex-wrap justify-content-between align-items-center gap-2">
                            <span>Delivery Location <span class="text-danger">*</span></span>
                            <button type="button" class="btn btn-sm theme-btn-outline" id="useMyLocation">
                                <i class="bi bi-geo-alt-fill"></i> Use my location
                            </button>
                        </label>
                        <div id="deliveryMap" class="checkout-map" role="application" aria-label="Pick delivery location on map"></div>
                        <small class="text-muted d-block mt-2">Tap on the map or drag the pin to set your exact delivery point.</small>
                        @error('latitude')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                        @error('longitude')<div class="text-danger small">{{ $message }}</div>@enderror
                    </div>

                    <input type="hidden" name="latitude" id="latitude" value="{{ old('latitude') }}">
                    <input type="hidden" name="longitude" id="longitude" value="{{ old('longitude') }}">

                    <div class="mb-3">
                        <label class="form-label">Full Address <span class="text-danger">*</span></label>
                        <textarea name="shipping_address" id="shippingAddress" rows="3"
                            class="form-control @error('shipping_address') is-invalid @enderror"
                            placeholder="House no., street, landmark, city, PIN code" required>{{ old('shipping_address') }}</textarea>
                        @error('shipping_address')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Payment Method</label>
                        <select name="payment_method" class="form-select @error('payment_method') is-invalid @enderror">
                            <option value="cod" {{ old('payment_method', 'cod') === 'cod' ? 'selected' : '' }}>Cash on Delivery</option>
                        </select>
                        @error('payment_method')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Order Notes (optional)</label>
                        <textarea name="notes" rows="2" class="form-control @error('notes') is-invalid @enderror"
                            placeholder="Floor, gate code, preferred delivery time...">{{ old('notes') }}</textarea>
                        @error('notes')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <button class="btn theme-btn w-100" type="submit">Place Order</button>
                </form>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="checkout-card checkout-summary-card">
                <h5>Order Summary</h5>

                @foreach($cart as $item)
                <div class="checkout-summary-row">
                    <span>{{ $item['name'] }} x {{ $item['quantity'] }}</span>
                    <strong>₹{{ number_format($item['price'] * $item['quantity'], 2) }}</strong>
                </div>
                @endforeach

                <hr>

                <div class="checkout-summary-row">
                    <span>Subtotal</span>
                    <strong>₹{{ number_format($subtotal, 2) }}</strong>
                </div>
                <div class="checkout-summary-row">
                    <span>Shipping</span>
                    <strong>₹{{ number_format($shipping, 2) }}</strong>
                </div>
                <div class="checkout-summary-row checkout-total">
                    <span>Total</span>
                    <strong>₹{{ number_format($total, 2) }}</strong>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>
<script>
    window.SK_CHECKOUT = {
        defaultLat: {{ config('furniture.map_lat') }},
        defaultLng: {{ config('furniture.map_lng') }},
        oldLat: {{ old('latitude') ? (float) old('latitude') : 'null' }},
        oldLng: {{ old('longitude') ? (float) old('longitude') : 'null' }},
    };
</script>
<script src="{{ asset('assets/js/frontend/checkout-location.js') }}"></script>
@endpush
