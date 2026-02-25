@extends('admin.layouts.admin')
@section('title','Customers')

@section('content')

<div class="table-card">
    <div class="table-head">
        <h5>Customers</h5>
    </div>

    @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table recent-orders">
        <thead>
            <tr>
                <th>#</th>
                <th>Name</th>
                <th>Phone</th>
                <th>Email</th>
                <th>Status</th>
                <th class="text-end">Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($customers as $c)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $c->name }}</td>
                <td>{{ $c->phone }}</td>
                <td>{{ $c->email ?? '-' }}</td>
                <td>
                    <span class="status {{ $c->is_active == 1 ? 'delivered' : 'cancelled' }}">
                        {{ $c->is_active == 1 ? 'Active' : 'Inactive' }}
                    </span>

                </td>
                <td class="text-end">
                    <form action="{{ route('admin.customers.destroy',$c) }}" method="POST" style="display:inline">
                        @csrf @method('DELETE')
                        <button class="action-icon delete" onclick="return confirm('Delete customer?')">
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