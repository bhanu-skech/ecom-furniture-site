@extends('frontend.layouts.app')

@section('title', 'About Us | ' . config('furniture.name'))

@php
    $metaDescription = 'Learn about ' . config('furniture.name') . ' — premium furniture for homes and offices in Rajgarh, Himachal Pradesh since ' . config('furniture.established') . '.';
@endphp

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/css/frontend/pages.css') }}">
@endpush

@section('content')

<section class="page-hero text-center">
    <div class="container">
        <h1>About {{ config('furniture.name') }}</h1>
        <p>{{ config('furniture.tagline') }} — crafted for homes and offices across Himachal Pradesh since {{ config('furniture.established') }}.</p>
    </div>
</section>

<section class="page-section pt-0">
    <div class="container">
        <div class="about-stat-grid">
            <div class="about-stat-card">
                <strong>15+</strong>
                <span>Years of trust</span>
            </div>
            <div class="about-stat-card">
                <strong>500+</strong>
                <span>Happy customers</span>
            </div>
            <div class="about-stat-card">
                <strong>80+</strong>
                <span>Product designs</span>
            </div>
            <div class="about-stat-card">
                <strong>8</strong>
                <span>Categories</span>
            </div>
        </div>
    </div>
</section>

<section class="page-section">
    <div class="container">
        <div class="row g-5 align-items-center">
            <div class="col-lg-6">
                <h2 class="mb-3">Our Story</h2>
                <p class="text-muted">
                    {{ config('furniture.name') }} started in {{ config('furniture.established') }} with a simple mission:
                    bring durable, beautiful furniture to families in Rajgarh and nearby towns at honest prices.
                </p>
                <p class="text-muted">
                    From handcrafted beds and sofas to modern office desks and dining sets, we curate pieces that
                    balance comfort, style, and long-lasting build quality. Every order is handled with care —
                    from showroom selection to doorstep delivery.
                </p>
                <a href="{{ route('shop') }}" class="btn theme-btn mt-2">Explore Our Shop</a>
            </div>
            <div class="col-lg-6">
                <img src="{{ asset('assets/images/slider/slide1-living.jpg') }}" alt="S.Kumar Furniture showroom" class="about-story-img">
            </div>
        </div>
    </div>
</section>

<section class="page-section alt">
    <div class="container text-center mb-5">
        <h2 class="mb-2">Why Choose Us</h2>
        <p class="text-muted">The S.Kumar promise — quality you can see and service you can count on.</p>
    </div>
    <div class="container about-feature-grid">
        <div class="about-feature-card">
            <i class="bi bi-award"></i>
            <h5>Premium Quality</h5>
            <p class="text-muted mb-0">Solid materials and careful finishing on every bed, sofa, and cabinet we sell.</p>
        </div>
        <div class="about-feature-card">
            <i class="bi bi-truck"></i>
            <h5>Local Delivery</h5>
            <p class="text-muted mb-0">Reliable delivery across Rajgarh and Himachal Pradesh with location-based checkout.</p>
        </div>
        <div class="about-feature-card">
            <i class="bi bi-headset"></i>
            <h5>Personal Support</h5>
            <p class="text-muted mb-0">Call or WhatsApp us anytime — we help you choose the right furniture for your space.</p>
        </div>
        <div class="about-feature-card">
            <i class="bi bi-cash-coin"></i>
            <h5>Fair Pricing</h5>
            <p class="text-muted mb-0">Transparent prices with Cash on Delivery — no hidden charges.</p>
        </div>
        <div class="about-feature-card">
            <i class="bi bi-grid"></i>
            <h5>Wide Range</h5>
            <p class="text-muted mb-0">Beds, sofas, dining, office, mattresses, curtains, and more under one roof.</p>
        </div>
        <div class="about-feature-card">
            <i class="bi bi-shield-check"></i>
            <h5>Trusted Locally</h5>
            <p class="text-muted mb-0">A household name in Rajgarh built on word-of-mouth and repeat customers.</p>
        </div>
    </div>
</section>

<section class="page-section text-center">
    <div class="container">
        <h2 class="mb-3">Visit Our Store</h2>
        <p class="text-muted mb-4">{{ config('furniture.address') }} · {{ config('furniture.hours') }}</p>
        <div class="d-flex flex-wrap justify-content-center gap-3">
            <a href="{{ route('contact') }}" class="btn theme-btn">Contact Us</a>
            <a href="{{ config('furniture.whatsapp') }}" target="_blank" class="btn theme-btn-outline">
                <i class="bi bi-whatsapp"></i> WhatsApp
            </a>
        </div>
    </div>
</section>

@endsection
