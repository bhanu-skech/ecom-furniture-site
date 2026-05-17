@extends('frontend.layouts.app')

@section('title', 'Maintenance | ' . config('furniture.name'))

@section('content')
<section class="page-hero text-center" style="padding:5rem 0;">
    <div class="container">
        <h1 style="font-size:4rem;font-weight:700;color:#ff4d00;">503</h1>
        <h2 class="mb-3">We'll be back soon</h2>
        <p class="text-muted mb-4">{{ config('furniture.name') }} is temporarily down for maintenance.</p>
    </div>
</section>
@endsection
