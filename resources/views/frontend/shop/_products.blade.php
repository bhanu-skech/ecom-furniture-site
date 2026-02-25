<div class="row g-4">

    @forelse($products as $product)
    <div class="col-lg-3 col-md-4 col-sm-6">
        <div class="product-card h-100">

            <div class="product-img">
                <img src="{{ asset('storage/'.$product->image) }}" alt="{{ $product->name }}">
            </div>

            <div class="product-body text-center">
                <h6>{{ $product->name }}</h6>
                <p class="price">₹{{ number_format($product->price) }}</p>

                <a href="{{ route('product.show', $product->id) }}" class="btn btn-outline-dark btn-sm">
                    View Details
                </a>
            </div>

        </div>
    </div>
    @empty
    <div class="col-12 text-center">
        <p class="text-muted">No products found</p>
    </div>
    @endforelse

</div>

<div class="mt-4 d-flex justify-content-center">
    {{ $products->withQueryString()->links('vendor.pagination.shop') }}
</div>