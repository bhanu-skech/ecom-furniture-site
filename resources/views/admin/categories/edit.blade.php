@extends('admin.layouts.admin')

@section('title','Edit Category')

@section('content')

<div class="info-card">
    <h6>Edit Category</h6>

    <form method="POST" action="{{ route('admin.categories.update',$category) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Category Name</label>
            <input type="text" name="name" value="{{ $category->name }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Category Image</label>
            <input type="file" name="image" class="form-control">
        </div>


        <div class="mb-3">
            <label>Status</label>
            <select name="status" class="form-select">
                <option value="1" {{ $category->status ? 'selected' : '' }}>Active</option>
                <option value="0" {{ !$category->status ? 'selected' : '' }}>Inactive</option>
            </select>
        </div>

        <button class="btn btn-warning">Update</button>
        <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary">Back</a>
    </form>
</div>

@endsection