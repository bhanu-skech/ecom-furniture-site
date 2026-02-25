@extends('admin.layouts.admin')
@section('title','Products')

@section('content')

<div class="table-card">
    <div class="table-head">
        <h5>Products</h5>
        <a href="{{ route('admin.products.create') }}" class="btn btn-warning btn-sm">
            + Add Product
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
                <th>Category</th>
                <th>Price</th>
                <th>Stock</th>
                <th>Status</th>
                <th class="text-end">Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($products as $p)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>
                    @if($p->image)
                    <img src="{{ Storage::url($p->image) }}" width="80">

                    @endif
                </td>
                <td>{{ $p->name }}</td>
                <td>{{ $p->category->name }}</td>
                <td>₹{{ $p->price }}</td>
                <td>
                    @if($p->quantity > 0)
                    <span class="status delivered">{{ $p->quantity }} in stock</span>
                    @else
                    <span class="status cancelled">Out of stock</span>
                    @endif
                </td>
                <td>
                    <span class="status {{ $p->status ? 'delivered' : 'cancelled' }}">
                        {{ $p->status ? 'Active' : 'Inactive' }}
                    </span>
                </td>
                <td class="text-end">
                    <a href="{{ route('admin.products.show',$p) }}" class="action-icon" title="View">
                        <i class="bi bi-eye"></i>
                    </a>

                    <a href="{{ route('admin.products.edit',$p) }}" class="action-icon edit">
                        <i class="bi bi-pencil"></i>
                    </a>
                    <form action="{{ route('admin.products.destroy',$p) }}" method="POST" style="display:inline">
                        @csrf @method('DELETE')
                        <button class="action-icon delete" onclick="return confirm('Delete product?')">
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