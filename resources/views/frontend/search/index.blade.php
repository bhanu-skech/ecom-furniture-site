@extends('frontend.layouts.app')

@section('title', 'Search | S.Kumar Furniture')

@section('content')

<section class="search-results-page py-4">
    <div class="container">

        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
            <div>
                <h3 class="mb-1">Search results</h3>
                <p class="text-muted mb-0">
                    For: <strong>{{ $searchQuery }}</strong>
                </p>
            </div>
            <a href="{{ route('shop') }}" class="btn theme-btn-outline btn-sm">Browse full shop</a>
        </div>

        @php
            $p = $parsedMeta;
        @endphp

        <div class="search-meta-chips mb-4 d-flex flex-wrap gap-2">
            @if(count($p['tokens']))
                <span class="badge rounded-pill bg-light text-dark border">
                    Matching any of: {{ implode(', ', $p['tokens']) }}
                </span>
            @endif
            @if($p['between_min'] !== null && $p['between_max'] !== null)
                <span class="badge rounded-pill bg-light text-dark border">
                    Price: ₹{{ number_format($p['between_min']) }} – ₹{{ number_format($p['between_max']) }}
                </span>
            @endif
            @if($p['max_price'] !== null)
                <span class="badge rounded-pill bg-light text-dark border">
                    Max: ₹{{ number_format($p['max_price']) }} (under / up to)
                </span>
            @endif
            @if($p['min_price'] !== null)
                <span class="badge rounded-pill bg-light text-dark border">
                    Min: ₹{{ number_format($p['min_price']) }}
                </span>
            @endif
        </div>

        <h5 class="section-title text-start mb-4">Matching products</h5>
        <div id="shopProducts">
            @include('frontend.shop._products')
        </div>

        @if($products->total() === 0 && $relatedProducts->isNotEmpty())
        <div class="search-related mt-4">
            <div class="alert alert-light border mb-4">
                <strong>No exact matches</strong> for your search — here are related products you may like.
            </div>
            <h5 class="section-title text-start mb-3">Related products</h5>
            <div class="row g-4">
                @foreach($relatedProducts as $product)
                <div class="col-lg-3 col-md-4 col-sm-6">
                    <div class="product-card h-100">
                        <div class="product-img">
                            <img src="{{ asset('storage/'.$product->image) }}" alt="{{ $product->name }}">
                        </div>
                        <div class="product-body text-center">
                            <h6>{{ $product->name }}</h6>
                            <p class="price">₹{{ number_format($product->price) }}</p>
                            <a href="{{ route('product.show', $product->id) }}" class="btn theme-btn-outline btn-sm">View</a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif

        @if($nearbyProducts->isNotEmpty())
        <hr class="my-5">
        <div class="alert alert-warning border-0 mb-4" style="background:#fff7ed;border-left:4px solid #ff4d00!important;">
            <strong>Near your budget:</strong> Slightly above ₹{{ number_format($p['max_price'] ?? 0) }} — similar items you might like.
        </div>
        <h5 class="section-title text-start mb-3">Just above your max (up to ~25%)</h5>
        <div class="row g-4 mb-4">
            @foreach($nearbyProducts as $product)
            <div class="col-lg-3 col-md-4 col-sm-6">
                <div class="product-card h-100">
                    <div class="product-img">
                        <img src="{{ asset('storage/'.$product->image) }}" alt="{{ $product->name }}">
                    </div>
                    <div class="product-body text-center">
                        <h6>{{ $product->name }}</h6>
                        <p class="price">₹{{ number_format($product->price) }}</p>
                        <a href="{{ route('product.show', $product->id) }}" class="btn theme-btn-outline btn-sm">View</a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        @endif

        <hr class="my-5">

        <h4 class="section-title mb-4">Shop by category</h4>
        <div class="category-circle-grid">
            <a href="{{ route('shop') }}" class="category-circle-item">
                <div class="circle-img"><i class="bi bi-arrow-repeat"></i></div>
                <span>All</span>
            </a>
            @foreach($categories as $category)
            <a href="{{ route('shop', ['category' => $category->slug]) }}" class="category-circle-item">
                <div class="circle-img">
                    @if($category->image)
                    <img src="{{ asset('storage/categories/'.$category->image) }}" alt="{{ $category->name }}">
                    @else
                    <i class="bi bi-tag"></i>
                    @endif
                </div>
                <span>{{ $category->name }}</span>
            </a>
            @endforeach
        </div>

    </div>
</section>

@endsection
