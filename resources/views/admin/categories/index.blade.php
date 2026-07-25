@extends('admin.layouts.admin')

@section('title','Subcategories')

@section('content')

<div class="table-card">

    <div class="table-head">
        <h5>Subcategories</h5>
        <div class="table-actions">
            <form class="table-search" data-live-search method="GET" action="{{ route('admin.categories.index') }}">
                <i class="bi bi-search"></i>
                <input type="search" name="search" value="{{ $search ?? '' }}" placeholder="Search subcategories...">
            </form>
            <a href="{{ route('admin.categories.create') }}" class="btn btn-warning btn-sm">
                + Add Subcategory
            </a>
        </div>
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
                <th>Subcategory</th>
                <th>Main Categories</th>
                <th>Slug</th>
                <th>Status</th>
                <th width="120">Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse($categories as $category)
            <tr>


                <td>{{ $categories->firstItem() + $loop->index }}</td>
                <td>
                    @if($category->image)
                    <img src="{{ asset('storage/categories/'.$category->image) }}" width="50" height="50"
                        style="object-fit:cover;border-radius:6px;">
                    @endif
                </td>
                <td>{{ $category->name }}</td>
                <td>
                    <div class="admin-chip-wrap">
                        @forelse($category->mainCategories as $mainCategory)
                            <span class="admin-mini-chip">{{ $mainCategory->name }}</span>
                        @empty
                            <span class="text-muted">Not assigned</span>
                        @endforelse
                    </div>
                </td>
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
                            onclick="return confirm('Delete this subcategory?')">
                            <i class="bi bi-trash"></i>
                        </button>
                    </form>

                </td>

            </tr>
            @empty
            <tr>
                <td colspan="7" class="text-center text-muted py-4">
                    {{ ($search ?? '') !== '' ? 'No subcategories match your search.' : 'No subcategories found.' }}
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

    @if($categories->total() > 0)
    <div class="pagination-wrap">
        {{ $categories->links('vendor.pagination.admin') }}
    </div>
    @endif

</div>

@endsection
