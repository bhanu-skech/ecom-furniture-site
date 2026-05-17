@extends('emails.layout')

@section('title', 'Contact Form')

@section('content')
<h2 style="margin:0 0 16px;color:#111827;">New contact message</h2>
<table width="100%" cellpadding="8" cellspacing="0" style="font-size:14px;color:#374151;">
    <tr><td style="color:#6b7280;width:100px;">Name</td><td><strong>{{ $message->name }}</strong></td></tr>
    <tr><td style="color:#6b7280;">Phone</td><td>{{ $message->phone }}</td></tr>
    @if($message->email)
    <tr><td style="color:#6b7280;">Email</td><td>{{ $message->email }}</td></tr>
    @endif
    @if($message->subject)
    <tr><td style="color:#6b7280;">Subject</td><td>{{ $message->subject }}</td></tr>
    @endif
</table>
<p style="margin-top:20px;padding:16px;background:#faf9f7;border-radius:8px;line-height:1.6;color:#374151;">{{ $message->message }}</p>
<p style="margin-top:20px;">
    <a href="{{ route('admin.contact-messages.show', $message) }}" style="display:inline-block;background:#1f2937;color:#fff;padding:12px 24px;border-radius:6px;text-decoration:none;">View in Admin</a>
</p>
@endsection
