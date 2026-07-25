@extends('admin.layouts.admin')

@section('title', 'Settings')

@section('content')

<div class="admin-form-page">
    <div class="order-head mb-3">
        <div>
            <h4>Store Settings</h4>
            <p>Manage storefront identity, contact details and admin theme</p>
        </div>
    </div>

    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif

    <form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data">
        @csrf

        <div class="admin-form-layout">
            <div class="admin-form-card">
                <div class="admin-form-card-head">
                    <span class="admin-form-icon"><i class="bi bi-shop"></i></span>
                    <div>
                        <h6>Store Details</h6>
                        <p>These details appear across customer-facing pages</p>
                    </div>
                </div>

                <div class="admin-form-grid">
                    <div class="admin-form-field full">
                        <label>Store Name</label>
                        <input type="text" class="form-control" name="store_name" value="{{ old('store_name', $settings->store_name) }}">
                    </div>

                    <div class="admin-form-field">
                        <label>Store Email</label>
                        <input type="email" class="form-control" name="store_email" value="{{ old('store_email', $settings->store_email) }}">
                    </div>

                    <div class="admin-form-field">
                        <label>Store Phone</label>
                        <input type="text" class="form-control" name="store_phone" value="{{ old('store_phone', $settings->store_phone) }}">
                    </div>

                    <div class="admin-form-field full">
                        <label>Address</label>
                        <textarea class="form-control" rows="4" name="address">{{ old('address', $settings->address) }}</textarea>
                    </div>
                </div>
            </div>

            <div class="admin-preview-card">
                <div class="admin-form-card-head">
                    <span class="admin-form-icon"><i class="bi bi-image"></i></span>
                    <div>
                        <h6>Logo & Theme</h6>
                        <p>Branding used in admin and storefront</p>
                    </div>
                </div>

                <div class="admin-image-preview">
                    @if($settings->logo)
                    <img src="{{ asset('storage/'.$settings->logo) }}" alt="{{ $settings->store_name ?? 'Store logo' }}">
                    @else
                    <div class="admin-preview-placeholder">
                        <i class="bi bi-image"></i>
                    </div>
                    @endif
                </div>

                <label class="admin-file-drop">
                    <input type="file" name="logo" accept="image/*">
                    <i class="bi bi-cloud-arrow-up"></i>
                    <strong>Choose new logo</strong>
                    <span>PNG, JPG or WEBP up to 2MB</span>
                </label>

                <div class="settings-theme-grid">
                    @foreach(['light' => 'Light', 'orange' => 'Orange', 'dark' => 'Dark'] as $value => $label)
                    <label class="settings-theme-option theme-swatch-{{ $value }}">
                        <input type="radio" name="theme" value="{{ $value }}" {{ old('theme', $settings->theme) === $value ? 'checked' : '' }}>
                        <span></span>
                        <strong>{{ $label }}</strong>
                    </label>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="admin-form-actions">
            <button class="btn-admin-primary" type="submit">
                <i class="bi bi-check2-circle"></i> Save Settings
            </button>
        </div>
    </form>
</div>

@endsection
