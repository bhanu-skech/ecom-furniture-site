@extends('admin.layouts.admin')

@section('title','Categories')

@section('content')

<div class="table-card">

    <div class="table-head">
        <h5>Categories</h5>
        <a href="{{ route('admin.categories.create') }}" class="btn btn-warning btn-sm">
            + Add Category
        </a>
    </div>

    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}

        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close">
        </button>
    </div>
    @endif


    <table class="table recent-orders">
        <thead>
            <tr>
                <th>#</th>
                <th>Image</th>
                <th>Name</th>
                <th>Slug</th>
                <th>Status</th>
                <th width="120">Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($categories as $category)
            <tr>


                <td>{{ $loop->iteration }}</td>
                <td>
                    @if($category->image)
                    <img src="{{ asset('storage/categories/'.$category->image) }}" width="50" height="50"
                        style="object-fit:cover;border-radius:6px;">
                    @endif
                </td>
                <td>{{ $category->name }}</td>
                <td>{{ $category->slug }}</td>
                <td>
                    <span class="status {{ $category->status ? 'delivered' : 'cancelled' }}">
                        {{ $category->status ? 'Active' : 'Inactive' }}
                    </span>
                </td>
                <td>

                    <!-- EDIT -->
                    <a href="{{ route('admin.categories.edit', $category) }}" class="action-icon edit" title="Edit">
                        <i class="bi bi-pencil"></i>
                    </a>

                    <!-- DELETE -->
                    <form action="{{ route('admin.categories.destroy', $category) }}" method="POST"
                        style="display:inline-block">
                        @csrf
                        @method('DELETE')

                        <button type="submit" class="action-icon delete" title="Delete"
                            onclick="return confirm('Delete this category?')">
                            <i class="bi bi-trash"></i>
                        </button>
                    </form>

                </td>

            </tr>
            @endforeach
        </tbody>
    </table>

</div>

@endsection