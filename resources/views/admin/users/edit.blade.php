@extends('admin.layouts.admin')

@section('title', 'Edit User')

@section('content')

<div class="admin-content">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="mb-0 text-info">Edit User</h4>
        <a href="{{ route('admin.users.index') }}" class="btn btn-light btn-sm">
            ← Back
        </a>
    </div>

    <div class="card settings-card">
        <div class="card-body">

            <form method="POST" action="{{ route('admin.users.update', $user) }}">
                @csrf
                @method('PUT')

                <div class="row g-3">

                    {{-- NAME --}}
                    <div class="col-md-12">
                        <label class="form-label">Full Name</label>
                        <input type="text" name="name" class="form-control" value="{{ $user->name }}" required>
                    </div>

                    {{-- EMAIL --}}
                    <div class="col-md-12">
                        <label class="form-label">Email Address</label>
                        <input type="email" name="email" class="form-control" value="{{ $user->email }}" required>
                    </div>

                    {{-- PASSWORD --}}
                    <div class="col-md-12">
                        <label class="form-label">
                            Password
                            <small class="text-muted">(leave blank to keep same)</small>
                        </label>
                        <input type="password" name="password" class="form-control" placeholder="New password">
                    </div>

                    {{-- ROLE --}}
                    <div class="col-md-12">
                        <label class="form-label">Role</label>
                        <select name="role_id" class="form-control" required>
                            @foreach($roles as $role)
                            <option value="{{ $role->id }}" {{ $user->role_id == $role->id ? 'selected' : '' }}>
                                {{ ucfirst(str_replace('_',' ', $role->name)) }}
                            </option>
                            @endforeach
                        </select>
                    </div>

                </div>

                <div class="mt-4 text-end">
                    <button class="btn btn-primary px-4">
                        Update User
                    </button>
                </div>

            </form>

        </div>
    </div>

</div>

@endsection