@extends('admin.layouts.admin')

@section('title', 'Add User')

@section('content')

<div class="admin-content">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="mb-0 text-success">Add New User</h4>
        <a href="{{ route('admin.users.index') }}" class="btn btn-light btn-sm">
            ← Back
        </a>
    </div>

    <div class="card settings-card">
        <div class="card-body">

            <form method="POST" action="{{ route('admin.users.store') }}">
                @csrf

                <div class="row g-3">

                    {{-- NAME --}}
                    <div class="col-md-12">
                        <label class="form-label">Full Name</label>
                        <input type="text" name="name" class="form-control" placeholder="Enter full name" required>
                    </div>

                    {{-- EMAIL --}}
                    <div class="col-md-12">
                        <label class="form-label">Email Address</label>
                        <input type="email" name="email" class="form-control" placeholder="user@email.com" required>
                    </div>

                    {{-- PASSWORD --}}
                    <div class="col-md-12">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" placeholder="Minimum 6 characters"
                            required>
                    </div>

                    {{-- ROLE --}}
                    <div class="col-md-12">
                        <label class="form-label">Role</label>
                        <select name="role_id" class="form-control" required>
                            <option value="">Select role</option>
                            @foreach($roles as $role)
                            <option value="{{ $role->id }}">
                                {{ ucfirst(str_replace('_',' ', $role->name)) }}
                            </option>
                            @endforeach
                        </select>
                    </div>

                </div>

                <div class="mt-4 text-end">
                    <button class="btn btn-primary px-4">
                        Create User
                    </button>
                </div>

            </form>

        </div>
    </div>

</div>

@endsection