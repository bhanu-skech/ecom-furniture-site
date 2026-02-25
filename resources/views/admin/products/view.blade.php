@extends('admin.layouts.admin')

@section('title','Product Details')

@section('content')

<div class="order-head mb-3">
    <div>
        <h4>{{ $product->name }}</h4>
        <p>Product details & information</p>
    </div>

    <div>
        <a href="{{ route('admin.products.edit',$product) }}" class="btn btn-warning btn-sm">
            <i class="bi bi-pencil"></i> Edit
        </a>

        <a href="{{ route('admin.products.index') }}" class="btn btn-secondary btn-sm">
            Back
        </a>
    </div>
</div>

<div class="row g-3">

    {{-- PRODUCT IMAGE --}}
    <div class="col-md-4">
        <div class="info-card text-center">
            @if($product->image)
            <img src="{{ Storage::url($product->image) }}"
                style="width:100%;max-height:260px;object-fit:cover;border-radius:12px;">
            @else
            <div class="logo-placeholder mx-auto">
                <i class="bi bi-image"></i>
            </div>
            @endif
        </div>
    </div>

    {{-- PRODUCT INFO --}}
    <div class="col-md-8">
        <div class="info-card">
            <h6>Product Information</h6>

            <ul class="list-unstyled mt-3">
                <li class="mb-2">
                    <strong>Category:</strong>
                    {{ $product->category->name ?? '-' }}
                </li>

                <li class="mb-2">
                    <strong>Price:</strong>
                    ₹ {{ number_format($product->price) }}
                </li>

                <li class="mb-2">
                    <strong>Quantity:</strong>
                    {{ $product->quantity }}
                </li>

                <li class="mb-2">
                    <strong>Status:</strong>
                    @if($product->status)
                    <span class="status delivered">Active</span>
                    @else
                    <span class="status cancelled">Inactive</span>
                    @endif
                </li>

                <li class="mb-2">
                    <strong>Created At:</strong>
                    {{ $product->created_at->format('d M Y') }}
                </li>

                <li>
                    <strong>Last Updated:</strong>
                    {{ $product->updated_at->format('d M Y') }}
                </li>
            </ul>
        </div>
    </div>
    <div class="row g-2 mt-2">

        @if($product->images && $product->images->count())

        @foreach($product->images as $img)
        <div class="col-3">
            <img src="{{ Storage::url($img->image) }}" class="img-fluid rounded"
                style="height:250px; object-fit:cover;">
        </div>
        @endforeach

        @else
        <div class="col-12">
            <p class="text-muted">No gallery images</p>
        </div>
        @endif

    </div>



</div>

@endsection