@extends('frontend.layouts.app')

@section('title', 'Server Error | ' . config('furniture.name'))

@section('content')
<section class="page-hero text-center" style="padding:5rem 0;">
    <div class="container">
        <h1 style="font-size:4rem;font-weight:700;color:#ff4d00;">500</h1>
        <h2 class="mb-3">Something went wrong</h2>
        <p class="text-muted mb-4">We're working on it. Please try again in a few minutes.</p>
        <a href="{{ route('home') }}" class="btn theme-btn me-2">Go Home</a>
        <a href="{{ route('contact') }}" class="btn theme-btn-outline">Contact Us</a>
    </div>
</section>
@endsection
