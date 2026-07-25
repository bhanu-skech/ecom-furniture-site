@extends('admin.layouts.admin')

@section('title', 'Add User')

@section('content')

<div class="admin-form-page">
    <div class="order-head mb-3">
        <div>
            <h4>Add User</h4>
            <p>Create a new admin team member and assign role access</p>
        </div>

        <div class="product-detail-actions">
            <a href="{{ route('admin.users.index') }}" class="btn btn-secondary btn-sm">
                <i class="bi bi-arrow-left"></i> Back
            </a>
        </div>
    </div>

    <form method="POST" action="{{ route('admin.users.store') }}">
        @csrf

        <div class="admin-form-layout">
            <div class="admin-form-card">
                <div class="admin-form-card-head">
                    <span class="admin-form-icon"><i class="bi bi-person-plus"></i></span>
                    <div>
                        <h6>User Details</h6>
                        <p>Login credentials and role permissions</p>
                    </div>
                </div>

                <div class="admin-form-grid">
                    <div class="admin-form-field full">
                        <label>Full Name</label>
                        <input type="text" name="name" value="{{ old('name') }}" class="form-control" placeholder="Enter full name" required>
                    </div>

                    <div class="admin-form-field full">
                        <label>Email Address</label>
                        <input type="email" name="email" value="{{ old('email') }}" class="form-control" placeholder="user@email.com" required>
                    </div>

                    <div class="admin-form-field">
                        <label>Password</label>
                        <input type="password" name="password" class="form-control" placeholder="Minimum 6 characters" required>
                    </div>

                    <div class="admin-form-field">
                        <label>Role</label>
                        <select name="role_id" class="form-select" required>
                            <option value="">Select role</option>
                            @foreach($roles as $role)
                            <option value="{{ $role->id }}" {{ old('role_id') == $role->id ? 'selected' : '' }}>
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
                        <p>Role controls what this user can manage</p>
                    </div>
                </div>

                <div class="role-preview-card">
                    <div class="role-preview-avatar">
                        <i class="bi bi-person"></i>
                    </div>
                    <strong>New Team Member</strong>
                    <span>Assign the correct role before saving</span>
                </div>

                <p class="admin-form-note">
                    Use admin access only for trusted users who can manage products, categories, users or settings.
                </p>
            </div>
        </div>

        <div class="admin-form-actions">
            <button class="btn-admin-primary" type="submit">
                <i class="bi bi-check2-circle"></i> Create User
            </button>
            <a href="{{ route('admin.users.index') }}" class="btn-admin-back">
                <i class="bi bi-arrow-left"></i> Back
            </a>
        </div>
    </form>
</div>

@endsection
