@extends('frontend.layouts.app')

@section('title', 'Shop by Category | S.Kumar Furniture')

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/css/frontend/categories.css') }}">
@endpush

@section('content')
<section class="categories-page">
    <header class="categories-page__header container text-center">
        <h1 class="categories-page__title">Shop by Category</h1>
        <p class="categories-page__subtitle">
            Find furniture for every space in your home and office
        </p>
    </header>

    <div class="container categories-page__grid">
        @foreach($categories as $index => $category)
        <a
            href="{{ $category['url'] }}"
            class="category-showcase-card"
            data-category-card
            style="--card-delay: {{ $index * 80 }}ms"
            aria-label="Browse {{ $category['name'] }}"
        >
            <span class="category-showcase-card__media">
                <img
                    src="{{ asset($category['image']) }}"
                    alt="{{ $category['name'] }}"
                    loading="lazy"
                >
            </span>
            <span class="category-showcase-card__overlay" aria-hidden="true"></span>
            <span class="category-showcase-card__content">
                <span class="category-showcase-card__title">{{ $category['name'] }}</span>
                <span class="category-showcase-card__desc">{{ $category['subtitle'] }}</span>
                <span class="category-showcase-card__cta">
                    Explore <i class="bi bi-arrow-right"></i>
                </span>
            </span>
        </a>
        @endforeach
    </div>
</section>
@endsection

@push('scripts')
<script src="{{ asset('assets/js/frontend/categories.js') }}"></script>
@endpush
