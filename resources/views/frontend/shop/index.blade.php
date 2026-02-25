@extends('frontend.layouts.app')

@section('title', 'Shop | S.Kumar Furniture')

@section('content')

{{-- ================= SHOP BY CATEGORY ================= --}}
<section class="shop-category-circle py-3">
    <div class="container">

        <h4 class="section-title mb-5">Shop By Category</h4>

        <div class="category-circle-grid">


            <a href="{{ route('shop') }}" class="category-circle-item {{ request('category') ? '' : 'active' }}">
                <div class="circle-img">
                    <i class="bi bi-arrow-repeat"></i>
                </div>
                <span>All</span>
            </a>


            @foreach($categories as $category)
            <a href="{{ route('shop', ['category' => $category->slug]) }}" class="category-circle-item
                   {{ request('category') == $category->slug ? 'active' : '' }}">

                <div class="circle-img">
                    <img src="{{ asset('storage/categories/'.$category->image) }}" alt="{{ $category->name }}">
                </div>

                <span>{{ $category->name }}</span>
            </a>
            @endforeach

        </div>

    </div>
</section>


<hr>

<section class="shop-page py-2">
    <div class="container">

        <h4 class="section-title mb-5">Products</h4>

        <div id="shopProducts">
            @include('frontend.shop._products')
        </div>

    </div>
</section>




@endsection


<script src="{{ asset('assets/js/frontend/shop.js') }}"></script>