@extends('admin.layouts.admin')

@section('title','Main Categories')

@section('content')

<div class="table-card">
    <div class="table-head">
        <h5>Main Categories</h5>
        <div class="table-actions">
            <form class="table-search" data-live-search method="GET" action="{{ route('admin.furniture-categories.index') }}">
                <i class="bi bi-search"></i>
                <input type="search" name="search" value="{{ $search ?? '' }}" placeholder="Search main categories...">
            </form>
            <a href="{{ route('admin.furniture-categories.create') }}" class="btn btn-warning btn-sm">
                + Add Main Category
            </a>
        </div>
    </div>

    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif

    <table class="table recent-orders">
        <thead>
            <tr>
                <th>#</th>
                <th>Logo</th>
                <th>Name</th>
                <th>Slug</th>
                <th>Subcategories</th>
                <th>Status</th>
                <th width="120">Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse($mainCategories as $mainCategory)
            <tr>
                <td>{{ $mainCategories->firstItem() + $loop->index }}</td>
                <td>
                    @if($mainCategory->image)
                    <img src="{{ asset('storage/furniture-categories/'.$mainCategory->image) }}" width="50" height="50" style="object-fit:cover;border-radius:8px;">
                    @else
                    <span class="admin-category-icon">{{ \Illuminate\Support\Str::of($mainCategory->name)->replace('Furniture for ', '')->trim()->substr(0, 1)->upper() }}</span>
                    @endif
                </td>
                <td>{{ $mainCategory->name }}</td>
                <td>{{ $mainCategory->slug }}</td>
                <td>{{ $mainCategory->subcategories_count }}</td>
                <td>
                    <span class="status {{ $mainCategory->status ? 'delivered' : 'cancelled' }}">
                        {{ $mainCategory->status ? 'Active' : 'Inactive' }}
                    </span>
                </td>
                <td>
                    <a href="{{ route('admin.furniture-categories.edit', $mainCategory) }}" class="action-icon edit" title="Edit">
                        <i class="bi bi-pencil"></i>
                    </a>

                    <form action="{{ route('admin.furniture-categories.destroy', $mainCategory) }}" method="POST" style="display:inline-block">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="action-icon delete" title="Delete" onclick="return confirm('Delete this main category?')">
                            <i class="bi bi-trash"></i>
                        </button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="text-center text-muted py-4">
                    {{ ($search ?? '') !== '' ? 'No main categories match your search.' : 'No main categories found.' }}
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

    @if($mainCategories->total() > 0)
    <div class="pagination-wrap">
        {{ $mainCategories->links('vendor.pagination.admin') }}
    </div>
    @endif
</div>

@endsection
