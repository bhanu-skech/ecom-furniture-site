@extends('admin.layouts.admin')

@section('title', 'Settings')

@section('content')

<div class="row">
    <div class="col-md-8">

        <div class="card settings-card">
            <div class="card-header">
                <h5>Store Settings</h5>
            </div>

            <div class="card-body">

                @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}

                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close">
                    </button>
                </div>
                @endif

                <form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data">
                    @csrf


                    <div class="mb-3">
                        <label class="form-label">Store Name</label>
                        <input type="text" class="form-control" name="store_name" value="{{ $settings->store_name }}">

                    </div>

                    <label class="form-label">Select Logo</label>

                    <div class="mb-3 d-flex align-items-center gap-3">
                        <div class="logo-preview">
                            @if($settings->logo)
                            <img src="{{ asset('storage/'.$settings->logo) }}">
                            @else

                            <div class="logo-placeholder">
                                <i class="bi bi-image"></i>
                            </div>
                            @endif
                        </div>

                        <input type="file" name="logo" class="form-control">
                    </div>


                    <label class="form-label">Select Theme</label>

                    <div class="theme-options">
                        <label>
                            <input type="radio" name="theme" value="light"
                                {{ $settings['theme']=='light'?'checked':'' }}>
                            Light
                        </label>

                        <label>
                            <input type="radio" name="theme" value="orange"
                                {{ $settings['theme']=='orange'?'checked':'' }}>
                            Orange
                        </label>

                        <label>
                            <input type="radio" name="theme" value="dark" {{ $settings['theme']=='dark'?'checked':'' }}>
                            Dark
                        </label>
                    </div>


                    <div class="my-3 mb-3">
                        <label class="form-label">Store Email</label>
                        <input type="email" class="form-control" name="store_email"
                            value="{{ $settings['store_email'] }}">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Store Phone</label>
                        <input type="text" class="form-control" name="store_phone"
                            value="{{ $settings['store_phone'] }}">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Address</label>
                        <textarea class="form-control" rows="3" name="address">{{ $settings['address'] }}</textarea>
                    </div>

                    <button class="btn btn-warning px-4">
                        Save Settings
                    </button>
                </form>

            </div>
        </div>

    </div>
</div>

@endsection