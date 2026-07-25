@extends('admin.layouts.admin')

@section('title','Add Subcategory')

@section('content')

<div class="admin-form-page">
    <div class="order-head mb-3">
        <div>
            <h4>Add Subcategory</h4>
            <p>Create a product subcategory and assign it to one or more main categories</p>
        </div>

        <div class="product-detail-actions">
            <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary btn-sm">
                <i class="bi bi-arrow-left"></i> Back
            </a>
        </div>
    </div>

    <form method="POST" action="{{ route('admin.categories.store') }}" enctype="multipart/form-data">
        @csrf

        <div class="admin-form-layout">
            <div class="admin-form-card">
                <div class="admin-form-card-head">
                    <span class="admin-form-icon"><i class="bi bi-tags"></i></span>
                    <div>
                        <h6>Subcategory Details</h6>
                        <p>Name and status used across the storefront</p>
                    </div>
                </div>

                <div class="admin-form-grid">
                    <div class="admin-form-field full">
                        <label>Subcategory Name</label>
                        <input type="text" name="name" value="{{ old('name') }}" class="form-control" required>
                    </div>

                    <div class="admin-form-field full">
                        <label>Main Categories</label>
                        <div class="admin-check-grid">
                            @forelse($mainCategories as $mainCategory)
                            <label class="admin-check-card">
                                <input type="checkbox" name="main_category_ids[]" value="{{ $mainCategory->id }}" {{ in_array($mainCategory->id, old('main_category_ids', [])) ? 'checked' : '' }}>
                                <span>{{ $mainCategory->name }}</span>
                            </label>
                            @empty
                            <p class="admin-form-note mb-0">Create a main category first, then assign this subcategory.</p>
                            @endforelse
                        </div>
                    </div>

                    <div class="admin-form-field full">
                        <label>Status</label>
                        <select name="status" class="form-select">
                            <option value="1" {{ old('status', 1) == 1 ? 'selected' : '' }}>Active</option>
                            <option value="0" {{ old('status') == 0 && old('status') !== null ? 'selected' : '' }}>Inactive</option>
                        </select>
                    </div>
                </div>

                <p class="admin-form-note">
                    Subcategory slug will be generated automatically from the subcategory name.
                </p>
            </div>

            <div class="admin-preview-card">
                <div class="admin-form-card-head">
                    <span class="admin-form-icon"><i class="bi bi-image"></i></span>
                    <div>
                        <h6>Subcategory Image</h6>
                        <p>Upload a clean representative image</p>
                    </div>
                </div>

                <div class="admin-image-preview">
                    <div class="admin-preview-placeholder">
                        <i class="bi bi-image"></i>
                    </div>
                </div>

                <label class="admin-file-drop">
                    <input type="file" name="image" accept="image/*">
                    <i class="bi bi-cloud-arrow-up"></i>
                    <strong>Choose subcategory image</strong>
                    <span>PNG, JPG or WEBP</span>
                </label>
            </div>
        </div>

        <div class="admin-form-actions">
            <button class="btn-admin-primary" type="submit">
                <i class="bi bi-check2-circle"></i> Save Subcategory
            </button>
            <a href="{{ route('admin.categories.index') }}" class="btn-admin-back">
                <i class="bi bi-arrow-left"></i> Back
            </a>
        </div>
    </form>
</div>

@endsection
