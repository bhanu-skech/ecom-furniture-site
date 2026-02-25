@extends('frontend.layouts.app')

@section('title', $product->name.' | S.Kumar Furniture')

@section('content')

<div class="container py-5">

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
                    <img id="mainImage" src="{{ asset('storage/'.$product->image) }}" alt="{{ $product->name }}">
                </div>

                <div class="zoom-overlay" id="zoomPreview"></div>
            </div>

            <!-- GALLERY -->
            @if($product->images && $product->images->count())
            <div class="row g-2 mt-2">
                @foreach($product->images as $img)
                <div class="col-3">
                    <img src="{{ asset('storage/'.$img->image) }}" class="w-100 rounded thumb"
                        style="height:90px;object-fit:cover;cursor:pointer;">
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
                {{ $product->short_description ?? 'Premium quality furniture for modern homes.' }}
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
            .then(() => {
                window.location.href = "/cart";
            });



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

        /* TOAST */

        function showToast(msg) {
            const toast = document.createElement("div");
            toast.innerText = msg;
            toast.style.cssText =
                "position:fixed;bottom:30px;right:30px;background:#111;color:#fff;padding:12px 20px;border-radius:6px;z-index:9999;";
            document.body.appendChild(toast);
            setTimeout(() => toast.remove(), 2000);
        }

        /* THUMB CLICK */

        document.querySelectorAll(".thumb").forEach(img => {
            img.addEventListener("click", () => {
                document.getElementById("mainImage").src = img.src;
            });
        });
    }
</script>

@endsection