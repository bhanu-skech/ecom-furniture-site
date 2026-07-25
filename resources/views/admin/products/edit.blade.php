@extends('admin.layouts.admin')
@section('title','Edit Product')

@section('content')

<div class="product-edit-page">
    <div class="order-head mb-3">
        <div>
            <h4>Edit Product</h4>
            <p>Update product details, stock and gallery images</p>
        </div>

        <div class="product-detail-actions">
            <a href="{{ route('admin.products.show',$product) }}" class="btn btn-outline-dark btn-sm">
                <i class="bi bi-eye"></i> View
            </a>
            <a href="{{ route('admin.products.index') }}" class="btn btn-secondary btn-sm">
                <i class="bi bi-arrow-left"></i> Back
            </a>
        </div>
    </div>

    <form id="edit-product-form" method="POST" action="{{ route('admin.products.update',$product) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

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
                        <input type="text" name="name" value="{{ old('name', $product->name) }}" class="form-control" required>
                    </div>

                    <div class="product-form-field">
                        <label>Subcategory</label>
                        <select name="category_id" class="form-select" required>
                            @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ old('category_id', $product->category_id) == $cat->id ? 'selected' : '' }}>
                                {{ $cat->name }}
                            </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="product-form-field">
                        <label>Price</label>
                        <div class="product-input-prefix">
                            <span>&#8377;</span>
                            <input type="number" name="price" value="{{ old('price', $product->price) }}" class="form-control" min="0" step="0.01" required>
                        </div>
                    </div>

                    <div class="product-form-field">
                        <label>Quantity</label>
                        <input type="number" name="quantity" value="{{ old('quantity', $product->quantity) }}" class="form-control" min="0" required>
                    </div>
                </div>

                <label class="product-popular-toggle">
                    <input type="checkbox" name="is_popular" value="1" {{ old('is_popular', $product->is_popular) ? 'checked' : '' }}>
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
                        <p>Leave blank to keep the existing product image</p>
                    </div>
                </div>

                <div class="product-current-image">
                    @if($product->image)
                    <img src="{{ Storage::url($product->image) }}" alt="{{ $product->name }}">
                    @else
                    <div class="product-edit-placeholder">
                        <i class="bi bi-image"></i>
                    </div>
                    @endif
                </div>

                <label class="product-file-drop">
                    <input type="file" name="image" accept="image/*">
                    <i class="bi bi-cloud-arrow-up"></i>
                    <strong>Choose new main image</strong>
                    <span>PNG, JPG or WEBP</span>
                </label>
            </div>
        </div>

        <div class="product-edit-card mt-3">
            <div class="product-gallery-head">
                <div>
                    <h6>Current Gallery Images</h6>
                    <p>Delete old angles or upload more gallery photos</p>
                </div>
                <span>{{ $product->images->count() }} Photos</span>
            </div>

            @if($product->images && $product->images->count())
            <div class="edit-product-gallery">
                @foreach($product->images as $img)
                <div class="edit-product-gallery-item">
                    <img src="{{ Storage::url($img->image) }}" alt="{{ $product->name }} gallery image {{ $loop->iteration }}">
                    <button type="submit" form="delete-img-{{ $img->id }}" class="gallery-delete-btn"
                        onclick="return confirm('Delete this image?')" title="Delete image">
                        <i class="bi bi-x-lg"></i>
                    </button>
                </div>
                @endforeach
            </div>
            @else
            <div class="product-empty-gallery">
                <i class="bi bi-images"></i>
                <span>No gallery images added yet</span>
            </div>
            @endif

            <div class="product-gallery-upload">
                <label class="product-file-drop product-file-drop-wide">
                    <input type="file" name="images[]" multiple accept="image/*" onchange="previewImages(this)">
                    <i class="bi bi-images"></i>
                    <strong>Add gallery images</strong>
                    <span>Select multiple images if needed</span>
                </label>

                <div id="imagePreview" class="edit-gallery-preview"></div>
            </div>
        </div>

        <div class="product-edit-actions">
            <button class="btn-admin-primary" type="submit">
                <i class="bi bi-check2-circle"></i> Update Product
            </button>
            <a href="{{ route('admin.products.index') }}" class="btn-admin-back">
                <i class="bi bi-arrow-left"></i> Back
            </a>
        </div>
    </form>

    @foreach($product->images as $img)
    <form id="delete-img-{{ $img->id }}" action="{{ route('admin.products.image.destroy', $img->id) }}" method="POST" class="d-none">
        @csrf
        @method('DELETE')
    </form>
    @endforeach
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
