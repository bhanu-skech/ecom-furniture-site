@extends('frontend.layouts.app')

@section('title', 'My Profile | S.Kumar Furniture')

@section('content')

@php($customer = auth('customer')->user())

<section class="profile-page py-5">
    <div class="container">
        <div class="page-heading-row">
            <div>
                <h3>My Profile</h3>
                <p>Your account and order shortcuts.</p>
            </div>
            <a href="{{ route('customer.orders.index') }}" class="btn theme-btn-outline btn-sm">My Orders</a>
        </div>

        <div class="row g-4">
            <div class="col-lg-4">
                <div class="profile-card text-center">
                    <div class="profile-avatar">
                        <i class="bi bi-person-circle"></i>
                    </div>
                    <h5 class="mt-3">{{ $customer->name }}</h5>
                    <p class="text-muted mb-0">{{ $customer->email ?? $customer->phone }}</p>
                </div>
            </div>

            <div class="col-lg-8">
                <div class="profile-card">
                    <h5 class="mb-4">Account Details</h5>

                    <div class="profile-detail-grid">
                        <div>
                            <span>Name</span>
                            <strong>{{ $customer->name }}</strong>
                        </div>
                        <div>
                            <span>Email</span>
                            <strong>{{ $customer->email ?? '-' }}</strong>
                        </div>
                        <div>
                            <span>Phone</span>
                            <strong>{{ $customer->phone ?? '-' }}</strong>
                        </div>
                    </div>

                    <div class="profile-actions">
                        <a href="{{ route('customer.orders.index') }}" class="btn btn-dark">View My Orders</a>
                        <a href="{{ route('contact') }}?subject=Profile%20update" class="btn theme-btn-outline">Request Profile Update</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection
