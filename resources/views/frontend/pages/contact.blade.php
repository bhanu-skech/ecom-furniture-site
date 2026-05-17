@extends('frontend.layouts.app')

@section('title', 'Contact Us | ' . config('furniture.name'))

@php
    $metaDescription = 'Contact ' . config('furniture.name') . ' in Rajgarh — call, WhatsApp, or send a message about furniture orders and enquiries.';
@endphp

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin="">
<link rel="stylesheet" href="{{ asset('assets/css/frontend/pages.css') }}">
@endpush

@section('content')

<section class="page-hero text-center">
    <div class="container">
        <h1>Contact Us</h1>
        <p>Have a question about an order, product, or delivery? We'd love to hear from you.</p>
    </div>
</section>

<section class="page-section">
    <div class="container">
        @if(session('success'))
        <div class="alert alert-success mb-4">{{ session('success') }}</div>
        @endif

        <div class="contact-grid">
            <div class="contact-info-card">
                <h4 class="mb-4">Get in Touch</h4>

                <div class="contact-info-item">
                    <i class="bi bi-geo-alt-fill"></i>
                    <div>
                        <strong>Store Address</strong>
                        <p class="mb-0 opacity-75">{{ config('furniture.address') }}</p>
                    </div>
                </div>

                <div class="contact-info-item">
                    <i class="bi bi-telephone-fill"></i>
                    <div>
                        <strong>Phone</strong>
                        <p class="mb-0"><a href="tel:+{{ config('furniture.phone_raw') }}">{{ config('furniture.phone') }}</a></p>
                    </div>
                </div>

                <div class="contact-info-item">
                    <i class="bi bi-envelope-fill"></i>
                    <div>
                        <strong>Email</strong>
                        <p class="mb-0"><a href="mailto:{{ config('furniture.email') }}">{{ config('furniture.email') }}</a></p>
                    </div>
                </div>

                <div class="contact-info-item">
                    <i class="bi bi-clock-fill"></i>
                    <div>
                        <strong>Store Hours</strong>
                        <p class="mb-0 opacity-75">{{ config('furniture.hours') }}</p>
                    </div>
                </div>

                <a href="{{ config('furniture.whatsapp') }}" target="_blank" class="btn theme-btn w-100 mt-3">
                    <i class="bi bi-whatsapp"></i> Chat on WhatsApp
                </a>

                <div id="storeMap" class="contact-map-wrap"></div>
            </div>

            <div class="contact-form-card">
                <h4 class="mb-3">Send a Message</h4>
                <form method="POST" action="{{ route('contact.store') }}">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Your Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                            value="{{ old('name', auth('customer')->user()->name ?? '') }}" required>
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Phone <span class="text-danger">*</span></label>
                            <input type="tel" name="phone" class="form-control @error('phone') is-invalid @enderror"
                                value="{{ old('phone') }}" placeholder="9876543210" maxlength="10" pattern="[6-9][0-9]{9}" required>
                            @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Email (optional)</label>
                            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                                value="{{ old('email', auth('customer')->user()->email ?? '') }}">
                            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Subject</label>
                        <input type="text" name="subject" class="form-control @error('subject') is-invalid @enderror"
                            value="{{ old('subject', request('subject')) }}" placeholder="Product enquiry, delivery, custom order…">
                        @error('subject')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Message <span class="text-danger">*</span></label>
                        <textarea name="message" rows="5" class="form-control @error('message') is-invalid @enderror"
                            placeholder="How can we help you?" required>{{ old('message') }}</textarea>
                        @error('message')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <button type="submit" class="btn theme-btn w-100">Send Message</button>
                </form>
            </div>
        </div>
    </div>
</section>

@endsection

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>
<script>
(function () {
  var el = document.getElementById('storeMap');
  if (!el || typeof L === 'undefined') return;
  var lat = {{ config('furniture.map_lat') }};
  var lng = {{ config('furniture.map_lng') }};
  var map = L.map(el).setView([lat, lng], 14);
  L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '&copy; OpenStreetMap'
  }).addTo(map);
  L.marker([lat, lng]).addTo(map).bindPopup('{{ config('furniture.name') }}').openPopup();
  setTimeout(function () { map.invalidateSize(); }, 300);
})();
</script>
@endpush
