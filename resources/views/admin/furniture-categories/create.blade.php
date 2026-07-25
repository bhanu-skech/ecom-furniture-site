@extends('admin.layouts.admin')

@section('title','Add Main Category')

@section('content')

<div class="admin-form-page">
    <div class="order-head mb-3">
        <div>
            <h4>Add Main Category</h4>
            <p>Create top-level buying paths like Home, Kitchen, Bedroom or Office</p>
        </div>

        <div class="product-detail-actions">
            <a href="{{ route('admin.furniture-categories.index') }}" class="btn btn-secondary btn-sm">
                <i class="bi bi-arrow-left"></i> Back
            </a>
        </div>
    </div>

    <form method="POST" action="{{ route('admin.furniture-categories.store') }}" enctype="multipart/form-data">
        @csrf

        <div class="admin-form-layout">
            <div class="admin-form-card">
                <div class="admin-form-card-head">
                    <span class="admin-form-icon"><i class="bi bi-diagram-3"></i></span>
                    <div>
                        <h6>Main Category Details</h6>
                        <p>These appear above subcategories on the storefront</p>
                    </div>
                </div>

                <div class="admin-form-grid">
                    <div class="admin-form-field full">
                        <label>Main Category Name</label>
                        <input type="text" name="name" value="{{ old('name') }}" class="form-control" required>
                    </div>

                    <div class="admin-form-field full">
                        <label>Status</label>
                        <select name="status" class="form-select">
                            <option value="1" {{ old('status', 1) == 1 ? 'selected' : '' }}>Active</option>
                            <option value="0" {{ old('status') == 0 && old('status') !== null ? 'selected' : '' }}>Inactive</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="admin-preview-card">
                <div class="admin-form-card-head">
                    <span class="admin-form-icon"><i class="bi bi-image"></i></span>
                    <div>
                        <h6>Main Category Logo</h6>
                        <p>Upload a small clean image or logo</p>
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
                    <strong>Choose main category image</strong>
                    <span>PNG, JPG or WEBP</span>
                </label>
            </div>
        </div>

        <div class="admin-form-actions">
            <button class="btn-admin-primary" type="submit">
                <i class="bi bi-check2-circle"></i> Save Main Category
            </button>
            <a href="{{ route('admin.furniture-categories.index') }}" class="btn-admin-back">
                <i class="bi bi-arrow-left"></i> Back
            </a>
        </div>
    </form>
</div>

@endsection
