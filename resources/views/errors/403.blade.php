@extends('frontend.layouts.app')

@section('title', 'Access Denied | ' . config('furniture.name'))

@section('content')
<section class="page-hero text-center" style="padding:5rem 0;">
    <div class="container">
        <h1 style="font-size:4rem;font-weight:700;color:#ff4d00;">403</h1>
        <h2 class="mb-3">Access denied</h2>
        <p class="text-muted mb-4">You don't have permission to view this page.</p>
        <a href="{{ route('home') }}" class="btn theme-btn">Go Home</a>
    </div>
</section>
@endsection
