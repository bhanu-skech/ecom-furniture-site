@extends('admin.layouts.admin')
@section('title','Edit Product')

@section('content')

<div class="info-card">
    <h6>Edit Product</h6>

    <form method="POST" action="{{ route('admin.products.update',$product) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="row">

            <div class="mb-3 col">
                <label>Product Name</label>
                <input type="text" name="name" value="{{ $product->name }}" class="form-control" required>
            </div>

            <div class="mb-3 col">
                <label>Category</label>
                <select name="category_id" class="form-select" required>
                    @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ $product->category_id == $cat->id ? 'selected' : '' }}>
                        {{ $cat->name }}
                    </option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="row">
            <div class="mb-3 col">
                <label>Price</label>
                <input type="number" name="price" value="{{ $product->price }}" class="form-control" required>
            </div>

            <div class="mb-3 col">
                <label>Quantity</label>
                <input type="number" name="quantity" value="{{ $product->quantity }}" class="form-control" required>
            </div>
        </div>
        <div class="mb-3">
            <label>Image</label>
            <input type="file" name="image" class="form-control">
            <small class="text-muted">
                Leave blank to keep existing image
            </small>



            @if($product->image)
            <div class="mb-3">
                <label class="form-label">Current Image</label><br>
                <img src="{{ Storage::url($product->image) }}" width="80">

            </div>
            @endif
            <div class="mb-3">
                <label>Gallery Images</label>
                <input type="file" name="images[]" class="form-control" multiple accept="image/*">
                <small class="text-muted">You can select multiple images</small>
            </div>
        </div>

        <div class="form-check mt-3">
            <input class="form-check-input" type="checkbox" name="is_popular" value="1"
                {{ old('is_popular', $product->is_popular) ? 'checked' : '' }}>

            <label class="form-check-label">
                Mark as Popular Product
            </label>
        </div>


        <button class="btn btn-warning">Update</button>
        <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">Back</a>
    </form>
</div>

@endsection