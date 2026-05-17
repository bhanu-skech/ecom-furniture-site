@extends('admin.layouts.admin')

@section('title', 'Message from ' . $contactMessage->name)

@section('content')
<div class="order-details">
    @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="order-head">
        <div>
            <h4>{{ $contactMessage->subject ?: 'Contact enquiry' }}</h4>
            <p>{{ $contactMessage->created_at->format('d M Y, h:i A') }}</p>
        </div>
        @if(!$contactMessage->is_read)
        <form method="POST" action="{{ route('admin.contact-messages.mark-read', $contactMessage) }}">
            @csrf
            <button type="submit" class="btn btn-sm btn-outline-secondary">Mark as read</button>
        </form>
        @endif
    </div>

    <div class="row g-4 mt-2">
        <div class="col-md-6">
            <div class="info-card">
                <h6>From</h6>
                <ul>
                    <li><strong>Name:</strong> {{ $contactMessage->name }}</li>
                    <li><strong>Phone:</strong> <a href="tel:+91{{ $contactMessage->phone }}">+91 {{ $contactMessage->phone }}</a></li>
                    <li><strong>Email:</strong> {{ $contactMessage->email ?: '—' }}</li>
                </ul>
            </div>
        </div>
        <div class="col-md-6">
            <div class="info-card">
                <h6>Quick actions</h6>
                <div class="d-flex flex-wrap gap-2">
                    <a href="tel:+91{{ $contactMessage->phone }}" class="btn btn-sm theme-btn">Call</a>
                    <a href="https://wa.me/91{{ $contactMessage->phone }}" target="_blank" class="btn btn-sm btn-success">WhatsApp</a>
                    @if($contactMessage->email)
                    <a href="mailto:{{ $contactMessage->email }}" class="btn btn-sm btn-outline-secondary">Email</a>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="info-card mt-4">
        <h6>Message</h6>
        <p class="mb-0" style="white-space:pre-wrap;">{{ $contactMessage->message }}</p>
    </div>

    <div class="mt-4">
        <a href="{{ route('admin.contact-messages.index') }}" class="btn btn-secondary">Back</a>
        <form action="{{ route('admin.contact-messages.destroy', $contactMessage) }}" method="POST" class="d-inline"
            onsubmit="return confirm('Delete this message?')">
            @csrf @method('DELETE')
            <button type="submit" class="btn btn-outline-danger">Delete</button>
        </form>
    </div>
</div>
@endsection
