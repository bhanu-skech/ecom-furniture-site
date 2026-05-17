@extends('frontend.layouts.app')

@section('title', 'My Profile | S.Kumar Furniture')

@section('content')

<section class="profile-page py-5">
    <div class="container">

        <div class="row">

            {{-- LEFT CARD --}}
            <div class="col-md-4 mb-4">
                <div class="profile-card text-center">

                    <div class="profile-avatar">
                        <i class="bi bi-person-circle"></i>
                    </div>

                    <h5 class="mt-3">
                        {{ auth('customer')->user()->name }}
                    </h5>

                    <p class="text-muted">
                        {{ auth('customer')->user()->email ?? auth('customer')->user()->phone }}
                    </p>

                </div>
            </div>

            {{-- RIGHT CARD --}}
            <div class="col-md-8">
                <div class="profile-card">

                    <h5 class="mb-4">Account Details</h5>

                    <form method="POST" action="#">
                        @csrf

                        <div class="row">

                            <div class="col-md-6 mb-3">
                                <label>Name</label>
                                <input type="text" class="form-control" value="{{ auth('customer')->user()->name }}"
                                    disabled>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label>Email</label>
                                <input type="text" class="form-control" value="{{ auth('customer')->user()->email }}"
                                    disabled>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label>Phone</label>
                                <input type="text" class="form-control" value="{{ auth('customer')->user()->phone }}"
                                    disabled>
                            </div>

                        </div>

                        <button class="btn btn-outline-dark mt-3" disabled>
                            Edit Profile (Coming Soon)
                        </button>
                        <a href="{{ route('customer.orders.index') }}" class="btn btn-dark mt-3">
                            View My Orders
                        </a>

                    </form>

                </div>
            </div>

        </div>

    </div>
</section>

@endsection