@extends('admin.layouts.admin')
@section('title','Add Product')

@section('content')

<div class="product-edit-page">
    <div class="order-head mb-3">
        <div>
            <h4>Add Product</h4>
            <p>Create a product with pricing, stock and gallery images</p>
        </div>

        <div class="product-detail-actions">
            <a href="{{ route('admin.products.index') }}" class="btn btn-secondary btn-sm">
                <i class="bi bi-arrow-left"></i> Back
            </a>
        </div>
    </div>

    <form method="POST" action="{{ route('admin.products.store') }}" enctype="multipart/form-data">
        @csrf

        <div class="product-edit-layout">
            <div class="product-edit-card">
                <div class="product-edit-card-head">
                    <span class="product-edit-icon"><i class="bi bi-box-seam"></i></span>
                    <div>
                        <h6>Basic Details</h6>
                        <p>Name, subcategory, pricing and inventory</p>
                    </div>
                </div>

                <div class="product-form-grid">
                    <div class="product-form-field">
                        <label>Product Name</label>
                        <input type="text" name="name" value="{{ old('name') }}" class="form-control" required>
                    </div>

                    <div class="product-form-field">
                        <label>Subcategory</label>
                        <select name="category_id" class="form-select" required>
                            @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>
                                {{ $cat->name }}
                            </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="product-form-field">
                        <label>Price</label>
                        <div class="product-input-prefix">
                            <span>&#8377;</span>
                            <input type="number" name="price" value="{{ old('price') }}" class="form-control" min="0" step="0.01" required>
                        </div>
                    </div>

                    <div class="product-form-field">
                        <label>Quantity</label>
                        <input type="number" name="quantity" value="{{ old('quantity') }}" class="form-control" min="0" required>
                    </div>
                </div>

                <label class="product-popular-toggle">
                    <input type="checkbox" name="is_popular" value="1" {{ old('is_popular') ? 'checked' : '' }}>
                    <span><i class="bi bi-star-fill"></i></span>
                    <div>
                        <strong>Mark as Popular Product</strong>
                        <small>Show this product in featured homepage sections.</small>
                    </div>
                </label>
            </div>

            <div class="product-edit-card">
                <div class="product-edit-card-head">
                    <span class="product-edit-icon"><i class="bi bi-image"></i></span>
                    <div>
                        <h6>Main Image</h6>
                        <p>Upload the primary product photo</p>
                    </div>
                </div>

                <div class="product-current-image">
                    <div class="product-edit-placeholder">
                        <i class="bi bi-image"></i>
                    </div>
                </div>

                <label class="product-file-drop">
                    <input type="file" name="image" accept="image/*">
                    <i class="bi bi-cloud-arrow-up"></i>
                    <strong>Choose main image</strong>
                    <span>PNG, JPG or WEBP</span>
                </label>
            </div>
        </div>

        <div class="product-edit-card mt-3">
            <div class="product-gallery-head">
                <div>
                    <h6>Gallery Images</h6>
                    <p>Add multiple angles of the same product</p>
                </div>
                <span>New Photos</span>
            </div>

            <div class="product-gallery-upload">
                <label class="product-file-drop product-file-drop-wide">
                    <input type="file" name="images[]" multiple accept="image/*" onchange="previewImages(this)">
                    <i class="bi bi-images"></i>
                    <strong>Add gallery images</strong>
                    <span>Select multiple product images</span>
                </label>

                <div id="imagePreview" class="edit-gallery-preview"></div>
            </div>
        </div>

        <div class="product-edit-actions">
            <button class="btn-admin-primary" type="submit">
                <i class="bi bi-check2-circle"></i> Save Product
            </button>
            <a href="{{ route('admin.products.index') }}" class="btn-admin-back">
                <i class="bi bi-arrow-left"></i> Back
            </a>
        </div>
    </form>
</div>

<script>
function previewImages(input) {
    const preview = document.getElementById('imagePreview');
    preview.innerHTML = '';

    if (!input.files) return;

    Array.from(input.files).forEach(file => {
        if (!file.type.startsWith('image/')) return;

        const reader = new FileReader();

        reader.onload = function(e) {
            const item = document.createElement('div');
            item.className = 'edit-gallery-preview-item';
            item.innerHTML = `<img src="${e.target.result}" alt="New gallery preview">`;
            preview.appendChild(item);
        };

        reader.readAsDataURL(file);
    });
}
</script>

@endsection
