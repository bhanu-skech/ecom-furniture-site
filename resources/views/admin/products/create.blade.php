@extends('admin.layouts.admin')
@section('title','Add Product')

@section('content')

<div class="info-card">
    <h6>Add Product</h6>

    <form method="POST" action="{{ route('admin.products.store') }}" enctype="multipart/form-data">
        @csrf
        <div class="row">
            <div class="mb-3 col">
                <label>Product Name</label>
                <input type="text" name="name" class="form-control" required>

            </div>
            <div class="mb-3 col">

                <label>Category</label>
                <select name="category_id" class="form-select" required>
                    @foreach($categories as $cat)
                    <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="row">
            <div class="mb-3 col">
                <label>Price</label>
                <input type="number" name="price" class="form-control" required>
            </div>

            <div class="mb-3 col-md-6">
                <label>Quantity</label>
                <input type="number" name="quantity" class="form-control" required>

            </div>
        </div>

        <div class="mb-3 col-md-6">
            <label>Image</label>
            <input type="file" name="image" class="form-control">


        </div>

        <div class="mb-3">
            <label>Product Gallery Images</label>

            <input type="file" name="images[]" class="form-control" multiple accept="image/*"
                onchange="previewImages(this)">


            <small class="text-muted">
                Hold <b>Ctrl</b> (Windows) / <b>Cmd</b> (Mac) to select multiple images
            </small>
        </div>


        <div id="imagePreview" style="display:flex;gap:10px;flex-wrap:wrap;margin-top:12px;">
        </div>
        <div class="form-check mt-3">
            <input class="form-check-input" type="checkbox" name="is_popular" value="1">

            <label class="form-check-label">
                Mark as Popular Product
            </label>
        </div>


        <button class="btn btn-warning">Save</button>
        <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">Back</a>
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
            const div = document.createElement('div');
            div.style.position = 'relative';

            div.innerHTML = `
                <img src="${e.target.result}"
                     style="width:90px;height:90px;object-fit:cover;border-radius:10px;border:1px solid #ddd">
            `;

            preview.appendChild(div);
        };

        reader.readAsDataURL(file);
    });
}
</script>


@endsection