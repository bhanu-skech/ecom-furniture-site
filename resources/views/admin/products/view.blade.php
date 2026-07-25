@extends('admin.layouts.admin')

@section('title','Product Details')

@section('content')

<div class="product-detail-page">
    <div class="order-head mb-3">
        <div>
            <h4>{{ $product->name }}</h4>
            <p>Product details, stock and gallery images</p>
        </div>

        <div class="product-detail-actions">
            <a href="{{ route('admin.products.edit',$product) }}" class="btn btn-warning btn-sm">
                <i class="bi bi-pencil"></i> Edit
            </a>

            <a href="{{ route('admin.products.index') }}" class="btn btn-secondary btn-sm">
                <i class="bi bi-arrow-left"></i> Back
            </a>
        </div>
    </div>

    <div class="product-detail-layout">
        <div class="product-media-card">
            <div class="product-media-top">
                <span class="status {{ $product->status ? 'delivered' : 'cancelled' }}">
                    {{ $product->status ? 'Active' : 'Inactive' }}
                </span>
            </div>

            @if($product->image)
            <img src="{{ Storage::url($product->image) }}" alt="{{ $product->name }}" class="product-detail-image">
            @else
            <div class="product-detail-placeholder">
                <i class="bi bi-image"></i>
            </div>
            @endif
        </div>

        <div class="product-info-card">
            <div class="product-info-head">
                <div>
                    <span class="product-kicker">Product Information</span>
                    <h5>{{ $product->name }}</h5>
                </div>
                <div class="product-price-pill">
                    &#8377;{{ number_format($product->price) }}
                </div>
            </div>

            <div class="product-stats-grid">
                <div class="product-stat">
                    <span class="product-stat-icon orange"><i class="bi bi-grid"></i></span>
                    <div>
                        <small>Category</small>
                        <strong>{{ $product->category->name ?? '-' }}</strong>
                    </div>
                </div>

                <div class="product-stat">
                    <span class="product-stat-icon green"><i class="bi bi-box-seam"></i></span>
                    <div>
                        <small>Stock</small>
                        <strong>{{ $product->quantity }} pcs</strong>
                    </div>
                </div>

                <div class="product-stat">
                    <span class="product-stat-icon blue"><i class="bi bi-images"></i></span>
                    <div>
                        <small>Gallery</small>
                        <strong>{{ $product->images->count() }} images</strong>
                    </div>
                </div>
            </div>

            <div class="product-meta-list">
                <div>
                    <span>Created At</span>
                    <strong>{{ $product->created_at->format('d M Y') }}</strong>
                </div>

                <div>
                    <span>Last Updated</span>
                    <strong>{{ $product->updated_at->format('d M Y') }}</strong>
                </div>

                <div>
                    <span>Product ID</span>
                    <strong>#{{ $product->id }}</strong>
                </div>
            </div>
        </div>
    </div>

    <div class="product-gallery-card mt-3">
        <div class="product-gallery-head">
            <div>
                <h6>Gallery Images</h6>
                <p>Same product images used on frontend product page</p>
            </div>
            <span>{{ $product->images->count() }} Photos</span>
        </div>

        @if($product->images && $product->images->count())
        <div class="admin-product-gallery">
            @foreach($product->images as $img)
            <a href="{{ Storage::url($img->image) }}" target="_blank" class="admin-product-gallery-item">
                <img src="{{ Storage::url($img->image) }}" alt="{{ $product->name }} gallery image {{ $loop->iteration }}">
            </a>
            @endforeach
        </div>
        @else
        <div class="product-empty-gallery">
            <i class="bi bi-images"></i>
            <span>No gallery images added yet</span>
        </div>
        @endif
    </div>
</div>

@endsection
