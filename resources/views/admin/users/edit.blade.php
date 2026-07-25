@extends('admin.layouts.admin')

@section('title', 'Edit User')

@section('content')

<div class="admin-form-page">
    <div class="order-head mb-3">
        <div>
            <h4>Edit User</h4>
            <p>Update team member details and role access</p>
        </div>

        <div class="product-detail-actions">
            <a href="{{ route('admin.users.index') }}" class="btn btn-secondary btn-sm">
                <i class="bi bi-arrow-left"></i> Back
            </a>
        </div>
    </div>

    <form method="POST" action="{{ route('admin.users.update', $user) }}">
        @csrf
        @method('PUT')

        <div class="admin-form-layout">
            <div class="admin-form-card">
                <div class="admin-form-card-head">
                    <span class="admin-form-icon"><i class="bi bi-person-gear"></i></span>
                    <div>
                        <h6>User Details</h6>
                        <p>Change identity, password or role permissions</p>
                    </div>
                </div>

                <div class="admin-form-grid">
                    <div class="admin-form-field full">
                        <label>Full Name</label>
                        <input type="text" name="name" value="{{ old('name', $user->name) }}" class="form-control" required>
                    </div>

                    <div class="admin-form-field full">
                        <label>Email Address</label>
                        <input type="email" name="email" value="{{ old('email', $user->email) }}" class="form-control" required>
                    </div>

                    <div class="admin-form-field">
                        <label>Password <small class="text-muted">(leave blank to keep same)</small></label>
                        <input type="password" name="password" class="form-control" placeholder="New password">
                    </div>

                    <div class="admin-form-field">
                        <label>Role</label>
                        <select name="role_id" class="form-select" required>
                            @foreach($roles as $role)
                            <option value="{{ $role->id }}" {{ old('role_id', $user->role_id) == $role->id ? 'selected' : '' }}>
                                {{ ucfirst(str_replace('_',' ', $role->name)) }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>

            <div class="admin-preview-card">
                <div class="admin-form-card-head">
                    <span class="admin-form-icon"><i class="bi bi-shield-check"></i></span>
                    <div>
                        <h6>Access Profile</h6>
                        <p>Current account summary</p>
                    </div>
                </div>

                <div class="role-preview-card">
                    <div class="role-preview-avatar">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </div>
                    <strong>{{ $user->name }}</strong>
                    <span>{{ $user->email }}</span>
                </div>

                <p class="admin-form-note">
                    Password field is optional. Fill it only when you want to set a new password.
                </p>
            </div>
        </div>

        <div class="admin-form-actions">
            <button class="btn-admin-primary" type="submit">
                <i class="bi bi-check2-circle"></i> Update User
            </button>
            <a href="{{ route('admin.users.index') }}" class="btn-admin-back">
                <i class="bi bi-arrow-left"></i> Back
            </a>
        </div>
    </form>
</div>

@endsection
