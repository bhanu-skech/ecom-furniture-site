<div class="row g-4">
    @forelse($products as $product)
    <div class="col-lg-3 col-md-4 col-sm-6">
        <div class="product-card h-100">
            <div class="product-img">
                <img src="{{ $product->image ? asset('storage/'.$product->image) : asset('assets/images/logo.png') }}" alt="{{ $product->name }}">
                @if($product->is_popular)
                    <span class="product-badge">Popular</span>
                @endif
            </div>

            <div class="product-body text-center">
                <h6>{{ $product->name }}</h6>
                @if($product->category)
                    <span class="product-category-label">{{ $product->category->name }}</span>
                @endif
                <p class="price">&#8377;{{ number_format($product->price) }}</p>

                <a href="{{ route('product.show', $product->id) }}" class="btn theme-btn-outline btn-sm">
                    View Details
                </a>
            </div>
        </div>
    </div>
    @empty
    <div class="col-12">
        <div class="shop-empty-state">
            <i class="bi bi-search"></i>
            <h5>No products found</h5>
            <p>Try another category or search for a different furniture item.</p>
            <a href="{{ route('shop') }}" class="btn theme-btn-outline btn-sm">View all products</a>
        </div>
    </div>
    @endforelse
</div>

@if($products->hasPages())
<div class="mt-4 d-flex justify-content-center">
    {{ $products->withQueryString()->links('vendor.pagination.shop') }}
</div>
@endif
