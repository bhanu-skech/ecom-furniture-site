@extends('admin.layouts.admin')

@section('title', 'Contact Messages')

@section('content')
<div class="orders-page">
    <div class="orders-head">
        <h4>Contact Messages @if($unreadCount > 0)<span class="badge bg-danger ms-2">{{ $unreadCount }} new</span>@endif</h4>
    </div>

    @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="orders-card">
        <table class="table orders-table">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Phone</th>
                    <th>Subject</th>
                    <th>Date</th>
                    <th>Status</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse($messages as $msg)
                <tr class="{{ !$msg->is_read ? 'table-warning' : '' }}">
                    <td>{{ $msg->name }}</td>
                    <td><a href="tel:+91{{ $msg->phone }}">+91 {{ $msg->phone }}</a></td>
                    <td>{{ Str::limit($msg->subject ?: Str::limit($msg->message, 40), 40) }}</td>
                    <td>{{ $msg->created_at->format('d M Y, h:i A') }}</td>
                    <td>
                        @if($msg->is_read)
                        <span class="status delivered">Read</span>
                        @else
                        <span class="status pending">New</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('admin.contact-messages.show', $msg) }}" class="action-icon view" title="View">
                            <i class="bi bi-eye"></i>
                        </a>
                        <form action="{{ route('admin.contact-messages.destroy', $msg) }}" method="POST" class="d-inline"
                            onsubmit="return confirm('Delete this message?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="action-icon delete border-0 bg-transparent" title="Delete">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center text-muted py-4">No messages yet.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="pagination-wrap">{{ $messages->links('vendor.pagination.admin') }}</div>
    </div>
</div>
@endsection
