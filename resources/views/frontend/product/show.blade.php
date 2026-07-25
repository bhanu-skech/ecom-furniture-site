@extends('frontend.layouts.app')

@section('title', $product->name.' | S.Kumar Furniture')

@section('content')

<div class="container py-5">
    @php
    $galleryImages = collect([$product->image])
        ->merge($product->images->pluck('image'))
        ->filter()
        ->unique()
        ->values();
    @endphp

    <!-- BREADCRUMB -->
    <nav class="mb-4">
        <a href="{{ route('home') }}">Home</a> |
        <a href="{{ route('shop', ['category'=>$product->category->slug ?? '']) }}">
            {{ $product->category->name ?? 'Category' }}
        </a> |
        <span>{{ $product->name }}</span>
    </nav>

    <div class="row g-5">

        <!-- LEFT: IMAGE -->
        <div class="col-md-6">

            <div class="product-image-zoom">

                <div class="img-preview">
                    <img id="mainImage" src="{{ $galleryImages->isNotEmpty() ? asset('storage/'.$galleryImages->first()) : asset('assets/images/logo.png') }}" alt="{{ $product->name }}">
                </div>

                <div class="zoom-overlay" id="zoomPreview"></div>
            </div>

            <!-- GALLERY -->
            @if($galleryImages->count() > 1)
            <div class="product-gallery mt-3">
                @foreach($galleryImages as $image)
                <div>
                    <button type="button" class="product-gallery-thumb {{ $loop->first ? 'active' : '' }}"
                        data-full="{{ asset('storage/'.$image) }}" aria-label="View {{ $product->name }} image {{ $loop->iteration }}">
                        <img src="{{ asset('storage/'.$image) }}" alt="{{ $product->name }} image {{ $loop->iteration }}">
                    </button>
                </div>
                @endforeach
            </div>
            @endif

        </div>

        <!-- RIGHT: DETAILS -->
        <div class="col-md-6">

            <h2 class="mb-2">{{ $product->name }}</h2>

            <p class="fs-4 text-warning fw-bold">
                ₹{{ number_format($product->price) }}
            </p>

            <p class="mb-2">
                <strong>Status:</strong>
                @if($product->quantity > 0)
                <span class="text-success">In Stock</span>
                @else
                <span class="text-danger">Out of Stock</span>
                @endif
            </p>

            <p class="text-muted">
                {{ $product->short_description ?? 'Quality furniture selected for everyday comfort and long-lasting use.' }}
            </p>

            <!-- QTY -->
            <div class="qty-box d-flex align-items-center mb-4">
                <button type="button" class="qty-btn" id="qtyMinus">−</button>

                <input type="number" id="qtyInput" value="1" min="1" max="{{ $product->quantity }}" readonly>

                <button type="button" class="qty-btn" id="qtyPlus">+</button>
            </div>

            <!-- ADD CART -->
            @if($product->quantity > 0)
            <button onclick="addToCart({{$product->id}})" class="btn btn-dark w-100">
                Add To Cart
            </button>
            @else
            <button class="btn btn-secondary w-100" disabled>
                Out of Stock
            </button>
            @endif

        </div>

    </div>

    <!-- RELATED -->
    @if($relatedProducts->count())
    <div class="mt-5">

        <h4 class="mb-4">Related Products</h4>

        <div class="row g-4">
            @foreach($relatedProducts as $rp)
            <div class="col-md-3 col-sm-6">

                <div class="product-card text-center">

                    <img src="{{ asset('storage/'.$rp->image) }}" class="w-100"
                        style="height:180px;object-fit:contain;">

                    <h6 class="mt-2">{{ $rp->name }}</h6>

                    <p class="text-warning fw-bold">
                        ₹{{ number_format($rp->price) }}
                    </p>

                    <a href="{{ route('product.show', $rp->id) }}" class="btn btn-outline-dark btn-sm">
                        View
                    </a>

                </div>

            </div>
            @endforeach
        </div>

    </div>
    @endif

</div>

<!-- SCRIPT -->
<script>
    /* ADD TO CART */
    function addToCart(id) {
        const qty = document.getElementById("qtyInput").value;
        const token = document.querySelector('meta[name="csrf-token"]')?.content;

        fetch('/cart/add', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': token
                },
                body: JSON.stringify({
                    product_id: id,
                    quantity: qty
                })
            })
            .then(r => r.json())
            .then(data => {
                if (!data.success) {
                    throw new Error(data.message || 'Unable to add this product to cart.');
                }
                window.location.href = "/cart";
            })
            .catch(error => {
                window.showSiteToast?.(error.message, 'error');
            });
    }

    document.addEventListener('DOMContentLoaded', () => {
        const minus = document.getElementById('qtyMinus');
        const plus = document.getElementById('qtyPlus');
        const input = document.getElementById('qtyInput');

        if (minus && plus && input) {

            plus.addEventListener('click', () => {
                let v = parseInt(input.value);
                let max = parseInt(input.max);
                if (v < max) input.value = v + 1;
            });

            minus.addEventListener('click', () => {
                let v = parseInt(input.value);
                if (v > 1) input.value = v - 1;
            });

        }

        /* THUMB CLICK */
        const mainImage = document.getElementById("mainImage");

        document.querySelectorAll(".product-gallery-thumb").forEach(thumb => {
            thumb.addEventListener("click", () => {
                mainImage.src = thumb.dataset.full;
                const zoomPreview = document.getElementById("zoomPreview");
                if (zoomPreview) {
                    zoomPreview.style.backgroundImage = `url(${thumb.dataset.full})`;
                }
                document.querySelectorAll(".product-gallery-thumb").forEach(item => {
                    item.classList.remove("active");
                });
                thumb.classList.add("active");
            });
        });
    });
</script>

@endsection
