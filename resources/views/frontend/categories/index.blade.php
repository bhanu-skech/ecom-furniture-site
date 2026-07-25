@extends('frontend.layouts.app')

@section('title', 'Shop by Category | S.Kumar Furniture')

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/css/frontend/categories.css') }}">
@endpush

@section('content')
<section class="categories-page">
    <header class="categories-page__header container">
        <span class="categories-page__eyebrow">Furniture Categories</span>
        <h1 class="categories-page__title">Start with the space you are furnishing.</h1>
        <p class="categories-page__subtitle">A visual category guide for beds, sofas, dining, chairs, storage, curtains, and every room-first choice.</p>
    </header>

    @if($categories->isNotEmpty())
    @php
        $featuredCategory = $categories->sortByDesc('active_products_count')->first();
    @endphp
    <div class="container">
        <a href="{{ route('shop', ['category' => $featuredCategory->slug]) }}" class="categories-featured">
            <span class="categories-featured__media">
                @if($featuredCategory->image)
                    <img src="{{ asset('storage/categories/'.$featuredCategory->image) }}" alt="{{ $featuredCategory->name }}">
                @else
                    <span class="category-showcase-card__fallback"><i class="bi bi-grid-3x3-gap"></i></span>
                @endif
            </span>
            <span class="categories-featured__content">
                <span class="categories-featured__label">Most stocked category</span>
                <strong>{{ $featuredCategory->name }}</strong>
                <small>{{ $featuredCategory->active_products_count }} {{ \Illuminate\Support\Str::plural('product', $featuredCategory->active_products_count) }} ready to browse</small>
                <span class="categories-featured__cta">Open collection <i class="bi bi-arrow-right"></i></span>
            </span>
        </a>
    </div>
    @endif

    @if($mainCategories->isNotEmpty())
    <div class="container categories-main-grid">
        @foreach($mainCategories as $mainCategory)
        <section class="category-cluster">
            <div class="category-cluster__head">
                <div>
                    <span class="category-cluster__icon">
                        @if($mainCategory->image)
                            <img src="{{ asset('storage/furniture-categories/'.$mainCategory->image) }}" alt="">
                        @else
                            <strong>{{ \Illuminate\Support\Str::of($mainCategory->name)->replace('Furniture for ', '')->trim()->substr(0, 1)->upper() }}</strong>
                        @endif
                    </span>
                    <span>Main Category</span>
                    <h2>{{ $mainCategory->name }}</h2>
                </div>
                <a href="{{ route('shop', ['main_category' => $mainCategory->slug]) }}">Shop all <i class="bi bi-arrow-right"></i></a>
            </div>

            <div class="category-cluster__items">
                @forelse($mainCategory->activeSubcategories as $subcategory)
                <a href="{{ route('shop', ['main_category' => $mainCategory->slug, 'category' => $subcategory->slug]) }}" class="category-cluster-card">
                    <span class="category-cluster-card__media">
                        @if($subcategory->image)
                            <img src="{{ asset('storage/categories/'.$subcategory->image) }}" alt="{{ $subcategory->name }}" loading="lazy">
                        @else
                            <i class="bi bi-grid-3x3-gap"></i>
                        @endif
                    </span>
                    <span>
                        <strong>{{ $subcategory->name }}</strong>
                        <small>{{ $subcategory->active_products_count }} {{ \Illuminate\Support\Str::plural('product', $subcategory->active_products_count) }}</small>
                    </span>
                </a>
                @empty
                <p class="categories-empty-inline">No subcategories assigned yet.</p>
                @endforelse
            </div>
        </section>
        @endforeach
    </div>
    @else
    <div class="container categories-page__grid">
        @forelse($categories as $index => $category)
        <a
            href="{{ route('shop', ['category' => $category->slug]) }}"
            class="category-showcase-card"
            data-category-card
            style="--card-delay: {{ $index * 80 }}ms"
            aria-label="Browse {{ $category->name }}"
        >
            <span class="category-showcase-card__media">
                @if($category->image)
                    <img src="{{ asset('storage/categories/'.$category->image) }}" alt="{{ $category->name }}" loading="lazy">
                @else
                    <span class="category-showcase-card__fallback">
                        <i class="bi bi-grid-3x3-gap"></i>
                    </span>
                @endif
            </span>
            <span class="category-showcase-card__overlay" aria-hidden="true"></span>
            <span class="category-showcase-card__content">
                <span class="category-showcase-card__title">{{ $category->name }}</span>
                <span class="category-showcase-card__desc">
                    {{ $category->active_products_count }} {{ \Illuminate\Support\Str::plural('product', $category->active_products_count) }}
                </span>
                <span class="category-showcase-card__cta">
                    Explore <i class="bi bi-arrow-right"></i>
                </span>
            </span>
        </a>
        @empty
        <div class="categories-empty-state">
            <i class="bi bi-grid-3x3-gap"></i>
            <h5>No active categories found</h5>
            <p>Add active categories from the admin panel to show them here.</p>
        </div>
        @endforelse
    </div>
    @endif
</section>
@endsection

@push('scripts')
<script src="{{ asset('assets/js/frontend/categories.js') }}"></script>
@endpush
