@extends('admin.layouts.admin')

@section('content')

<div class="table-card">



    <div class="table-head">
        <h5>Users</h5>

        @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}

            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close">
            </button>
        </div>
        @endif

        <a href="{{ route('admin.users.create') }}" class="btn btn-success btn-sm">
            + Add User
        </a>
    </div>
    <table class="table recent-orders">

        <thead>

            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Role</th>
                <th class="text-end">Action</th>
            </tr>
        </thead>


        @foreach($users as $user)
        <tr>
            <td>{{ $user->name }}</td>
            <td>{{ $user->email }}</td>
            <td>{{ $user->role->name }}</td>
            <td class="text-end">
                <a href="{{ route('admin.users.edit',$user) }}" class="action-icon edit" title="Edit">
                    <i class="bi bi-pencil"></i>
                </a>
                <form method="POST" action="{{ route('admin.users.destroy',$user) }}" style="display:inline-block">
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
    </table>

</div>

@endsection