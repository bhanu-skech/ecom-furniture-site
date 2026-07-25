@extends('admin.layouts.admin')

@section('title','Edit Main Category')

@section('content')

<div class="admin-form-page">
    <div class="order-head mb-3">
        <div>
            <h4>Edit Main Category</h4>
            <p>Update the top-level category shown to customers</p>
        </div>

        <div class="product-detail-actions">
            <a href="{{ route('admin.furniture-categories.index') }}" class="btn btn-secondary btn-sm">
                <i class="bi bi-arrow-left"></i> Back
            </a>
        </div>
    </div>

    <form method="POST" action="{{ route('admin.furniture-categories.update', $furnitureCategory) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="admin-form-layout">
            <div class="admin-form-card">
                <div class="admin-form-card-head">
                    <span class="admin-form-icon"><i class="bi bi-diagram-3"></i></span>
                    <div>
                        <h6>Main Category Details</h6>
                        <p>Keep names buyer-friendly and easy to scan</p>
                    </div>
                </div>

                <div class="admin-form-grid">
                    <div class="admin-form-field full">
                        <label>Main Category Name</label>
                        <input type="text" name="name" value="{{ old('name', $furnitureCategory->name) }}" class="form-control" required>
                    </div>

                    <div class="admin-form-field full">
                        <label>Status</label>
                        <select name="status" class="form-select">
                            <option value="1" {{ old('status', $furnitureCategory->status) ? 'selected' : '' }}>Active</option>
                            <option value="0" {{ !old('status', $furnitureCategory->status) ? 'selected' : '' }}>Inactive</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="admin-preview-card">
                <div class="admin-form-card-head">
                    <span class="admin-form-icon"><i class="bi bi-image"></i></span>
                    <div>
                        <h6>Main Category Logo</h6>
                        <p>Leave blank to keep the current image</p>
                    </div>
                </div>

                <div class="admin-image-preview">
                    @if($furnitureCategory->image)
                        <img src="{{ asset('storage/furniture-categories/'.$furnitureCategory->image) }}" alt="{{ $furnitureCategory->name }}">
                    @else
                        <div class="admin-preview-placeholder">
                            <i class="bi bi-image"></i>
                        </div>
                    @endif
                </div>

                <label class="admin-file-drop">
                    <input type="file" name="image" accept="image/*">
                    <i class="bi bi-cloud-arrow-up"></i>
                    <strong>Choose main category image</strong>
                    <span>PNG, JPG or WEBP</span>
                </label>
            </div>
        </div>

        <div class="admin-form-actions">
            <button class="btn-admin-primary" type="submit">
                <i class="bi bi-check2-circle"></i> Update Main Category
            </button>
            <a href="{{ route('admin.furniture-categories.index') }}" class="btn-admin-back">
                <i class="bi bi-arrow-left"></i> Back
            </a>
        </div>
    </form>
</div>

@endsection
