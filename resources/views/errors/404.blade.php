@extends('frontend.layouts.app')

@section('title', 'Page Not Found | ' . config('furniture.name'))

@section('content')
<section class="page-hero text-center" style="padding:5rem 0;">
    <div class="container">
        <h1 style="font-size:5rem;font-weight:700;color:#ff4d00;">404</h1>
        <h2 class="mb-3">Page not found</h2>
        <p class="text-muted mb-4">The page you're looking for doesn't exist or was moved.</p>
        <a href="{{ route('home') }}" class="btn theme-btn me-2">Go Home</a>
        <a href="{{ route('shop') }}" class="btn theme-btn-outline">Browse Shop</a>
    </div>
</section>
@endsection
