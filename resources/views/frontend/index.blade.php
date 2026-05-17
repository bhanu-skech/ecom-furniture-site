@extends('frontend.layouts.app')

@section('title', 'S.Kumar Furniture | Home')

@section('content')

<!-- ================= HERO ================= -->
<section class="hero">
    <div class="hero-overlay">
        <div class="container hero-content">

            <h1>
                Discover Your<br>
                Perfect Furniture
            </h1>

            <p>
                Wide selection of premium furniture for every room.
                Trusted locally for quality and comfort.
            </p>

            <div class="hero-actions">
                <a href="{{route('shop')}}" class="btn-primary">Shop Now</a>
                <a href="{{ route('categories') }}" class="btn-outline">View Categories</a>
            </div>

        </div>
    </div>
</section>

<!-- ================= SLIDER ================= -->
<section class="slider">
    <div class="slider-wrapper">

        <div class="slide active">
            <img src="{{ asset('assets/images/slider/slide1-living.jpg') }}">
            <div class="slide-text">
                <h2>Premium Living Room Furniture</h2>
                <p>Comfort & style for your home</p>
            </div>
        </div>

        <div class="slide">
            <img src="{{ asset('assets/images/slider/slide2-bedroom.jpg') }}">
            <div class="slide-text">
                <h2>Comfortable Bedroom Designs</h2>
                <p>Designed for peaceful sleep</p>
            </div>
        </div>

        <div class="slide">
            <img src="{{ asset('assets/images/slider/slide3-office.jpg') }}">
            <div class="slide-text">
                <h2>Modern Office Furniture</h2>
                <p>Work better, sit better</p>
            </div>
        </div>

        <button class="slider-btn prev">&#10094;</button>
        <button class="slider-btn next">&#10095;</button>

    </div>
</section>

<!-- ================= POPULAR PRODUCTS ================= -->
<section class="popular-products py-5">
    <div class="container">

        <h3 class="section-title text-center mb-4">
            Popular Products
        </h3>

        <div class="row g-4">

            @forelse($popularProducts as $product)
            <div class="col-lg-3 col-md-4 col-sm-6">
                <div class="product-card h-100">

                    <div class="product-img">
                        <img src="{{ $product->image
                                ? asset('storage/'.$product->image)
                                : asset('assets/images/no-image.png') }}" alt="{{ $product->name }}">
                    </div>

                    <div class="product-body text-center">
                        <h6 class="mb-1">{{ $product->name }}</h6>

                        <p class="price mb-2">
                            ₹{{ number_format($product->price) }}
                        </p>

                        <a href="{{ route('product.show', $product->id) }}" class="btn btn-outline-dark btn-sm">
                            View Details
                        </a>
                    </div>

                </div>
            </div>
            @empty
            <div class="col-12 text-center">
                <p class="text-muted">
                    No popular products selected yet.
                </p>
            </div>
            @endforelse

        </div>

    </div>
</section>


<!-- ================= CATEGORY SECTION ================= -->
<section class="shop-category-circle py-3">
    <div class="container">

        <h4 class="section-title mb-5">Shop By Category</h4>

        <div class="category-circle-grid">


            <a href="{{ route('shop') }}" class="category-circle-item {{ request('category') ? '' : 'active' }}">
                <div class="circle-img">
                    <i class="bi bi-arrow-repeat"></i>
                </div>
                <span>All</span>
            </a>


            @foreach($categories as $category)
            <a href="{{ route('shop', ['category' => $category->slug]) }}" class="category-circle-item
                   {{ request('category') == $category->slug ? 'active' : '' }}">

                <div class="circle-img">
                    <img src="{{ asset('storage/categories/'.$category->image) }}" alt="{{ $category->name }}">
                </div>

                <span>{{ $category->name }}</span>
            </a>
            @endforeach

        </div>

    </div>
</section>

@endsection