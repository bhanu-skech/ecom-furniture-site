@extends('frontend.layouts.app')

@section('title', 'Shop | S.Kumar Furniture')

@section('content')

@php
    $totalCategoryProducts = $categories->sum('active_products_count');
@endphp

<section class="shop-catalog-hero">
    <div class="container">
        <div class="shop-catalog-hero__inner">
            <div>
                <span class="shop-catalog-hero__eyebrow">S.Kumar Furniture Catalog</span>
                <h1>Browse furniture that fits your home.</h1>
                <p>Search products, filter by category, and sort by price or popularity from one focused shop page.</p>
            </div>

            <div class="shop-catalog-hero__stats" aria-label="Shop summary">
                <span>
                    <strong>{{ $products->total() }}</strong>
                    Products
                </span>
                <span>
                    <strong>{{ $mainCategories->count() }}</strong>
                    Main categories
                </span>
                <span>
                    <strong>{{ $totalCategoryProducts }}</strong>
                    Active items
                </span>
            </div>
        </div>
    </div>
</section>

<section class="shop-page">
    <div class="container">
        <div class="shop-catalog-shell">
            <aside class="shop-catalog-sidebar" aria-label="Shop categories">
                <div class="shop-catalog-sidebar__head">
                    <span>Main Categories</span>
                    <a href="{{ route('categories') }}">View all</a>
                </div>

                <div class="shop-category-list">
                    <a href="{{ route('shop', request()->except('main_category', 'category', 'page')) }}" class="shop-category-chip {{ request('main_category') ? '' : 'active' }}">
                        <span class="shop-category-chip__icon"><span class="shop-category-logo-letter">All</span></span>
                        <span>
                            <strong>All Products</strong>
                            <small>{{ $totalCategoryProducts }} items</small>
                        </span>
                    </a>

                    @foreach($mainCategories as $mainCategory)
                    <a
                        href="{{ route('shop', array_merge(request()->except('page', 'category'), ['main_category' => $mainCategory->slug])) }}"
                        class="shop-category-chip {{ request('main_category') == $mainCategory->slug ? 'active' : '' }}"
                    >
                        <span class="shop-category-chip__icon">
                            @if($mainCategory->image)
                                <img src="{{ asset('storage/furniture-categories/'.$mainCategory->image) }}" alt="">
                            @else
                                <span class="shop-category-logo-letter">
                                    {{ \Illuminate\Support\Str::of($mainCategory->name)->replace('Furniture for ', '')->trim()->substr(0, 1)->upper() }}
                                </span>
                            @endif
                        </span>
                        <span>
                            <strong>{{ $mainCategory->name }}</strong>
                            <small>{{ $mainCategory->active_subcategories_count }} subcategories</small>
                        </span>
                    </a>
                    @endforeach
                </div>

                <div class="shop-catalog-sidebar__head shop-catalog-sidebar__subhead">
                    <span>Subcategories</span>
                </div>

                <div class="shop-category-list">
                    @foreach($categories as $category)
                    <a
                        href="{{ route('shop', array_merge(request()->except('page'), ['category' => $category->slug])) }}"
                        class="shop-category-chip {{ request('category') == $category->slug ? 'active' : '' }}"
                    >
                        <span class="shop-category-chip__icon">
                            @if($category->image)
                                <img src="{{ asset('storage/categories/'.$category->image) }}" alt="">
                            @else
                                <i class="bi bi-grid-3x3-gap"></i>
                            @endif
                        </span>
                        <span>
                            <strong>{{ $category->name }}</strong>
                            <small>{{ $category->active_products_count }} {{ \Illuminate\Support\Str::plural('item', $category->active_products_count) }}</small>
                        </span>
                    </a>
                    @endforeach
                </div>
            </aside>

            <div class="shop-catalog-main">
                <form class="shop-toolbar" method="GET" action="{{ route('shop') }}" data-shop-filter-form>
                    @if($selectedCategory)
                        <input type="hidden" name="category" value="{{ $selectedCategory->slug }}">
                    @endif
                    @if($selectedMainCategory)
                        <input type="hidden" name="main_category" value="{{ $selectedMainCategory->slug }}">
                    @endif

                    <label class="shop-search-field" aria-label="Search products">
                        <i class="bi bi-search"></i>
                        <input type="search" name="q" value="{{ $search }}" placeholder="Search beds, sofas, chairs...">
                    </label>

                    <label class="shop-sort-field">
                        <span>Sort</span>
                        <select name="sort" data-shop-sort>
                            <option value="latest" @selected($sort === 'latest')>Newest first</option>
                            <option value="popular" @selected($sort === 'popular')>Popular first</option>
                            <option value="price_low" @selected($sort === 'price_low')>Price: Low to high</option>
                            <option value="price_high" @selected($sort === 'price_high')>Price: High to low</option>
                        </select>
                    </label>

                    <button type="submit" class="theme-btn shop-filter-btn">
                        <i class="bi bi-sliders"></i>
                        Apply
                    </button>
                </form>

                <div class="shop-filter-summary">
                    <div>
                        <h4 id="shopProductsTitle" class="section-title mb-2">
                            {{ $selectedCategory ? $selectedCategory->name . ' Products' : ($selectedMainCategory ? $selectedMainCategory->name : 'All Products') }}
                        </h4>
                        <p id="shopProductsSummary" class="shop-muted mb-0">
                            @if($selectedCategory)
                                {{ $products->total() }} {{ \Illuminate\Support\Str::plural('item', $products->total()) }} available in {{ $selectedCategory->name }}
                            @elseif($selectedMainCategory)
                                {{ $products->total() }} active {{ \Illuminate\Support\Str::plural('product', $products->total()) }} available for {{ $selectedMainCategory->name }}
                            @else
                                {{ $products->total() }} active {{ \Illuminate\Support\Str::plural('product', $products->total()) }} available
                            @endif
                        </p>
                    </div>

                    @if($selectedCategory || $selectedMainCategory || $search || $sort !== 'latest')
                        <a href="{{ route('shop') }}" class="theme-btn-outline btn-sm shop-clear-filter">Clear filters</a>
                    @endif
                </div>

                <div id="shopProducts">
                    @include('frontend.shop._products')
                </div>
            </div>
        </div>
    </div>
</section>

@endsection

@push('scripts')
<script src="{{ asset('assets/js/frontend/shop.js') }}"></script>
@endpush
