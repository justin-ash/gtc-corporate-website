@extends('admin.layouts.app')

@section('title', 'View Contact: ' . $contact->name)
@section('page_title', 'Contact Details')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="admin-card">
            <div class="card-header-custom">
                <div>
                    <h5 class="card-title-custom">Inquiry Details #{{ $contact->id }}</h5>
                    <p class="card-subtitle-custom">Submitted on {{ $contact->created_at ? $contact->created_at->format('M d, Y h:i A') : 'N/A' }}</p>
                </div>
                <div>
                    @if($contact->is_read)
                        <span class="badge badge-read">Read</span>
                    @else
                        <span class="badge badge-unread">New / Unread</span>
                    @endif
                </div>
            </div>

            <div class="row g-4 mb-4">
                <div class="col-md-6">
                    <span class="text-muted small text-uppercase fw-semibold d-block">Sender Name</span>
                    <h5 class="fw-bold text-dark mt-1">{{ $contact->name }}</h5>
                </div>
                <div class="col-md-6">
                    <span class="text-muted small text-uppercase fw-semibold d-block">Email Address</span>
                    <a href="mailto:{{ $contact->email }}" class="text-primary text-decoration-none fs-6 fw-medium">
                        {{ $contact->email }}
                    </a>
                </div>
                <div class="col-md-6">
                    <span class="text-muted small text-uppercase fw-semibold d-block">Phone Number</span>
                    <span class="text-dark fs-6">{{ $contact->phone ?: 'Not provided' }}</span>
                </div>
                <div class="col-md-6">
                    <span class="text-muted small text-uppercase fw-semibold d-block">Submission Time</span>
                    <span class="text-muted">{{ $contact->created_at ? $contact->created_at->diffForHumans() : 'N/A' }}</span>
                </div>
            </div>

            <div class="mb-4">
                <span class="text-muted small text-uppercase fw-semibold d-block mb-2">Message Body</span>
                <div class="p-4 bg-light rounded-3 text-dark border" style="white-space: pre-wrap; font-size: 15px; line-height: 1.7;">
                    {{ $contact->message }}
                </div>
            </div>

            <div class="d-flex align-items-center justify-content-between pt-3 border-top">
                <div class="d-flex gap-2">
                    <a href="mailto:{{ $contact->email }}?subject=RE: Green Top Global Inquiry" class="btn btn-admin-primary">
                        <i class="fa fa-reply me-1"></i> Reply to {{ $contact->name }}
                    </a>
                    <a href="{{ route('admin.contacts.index') }}" class="btn btn-admin-secondary">
                        &larr; Back to Contacts
                    </a>
                </div>

                <form action="{{ route('admin.contacts.destroy', $contact->id) }}" method="POST" onsubmit="return confirm('Delete this contact record?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-outline-danger btn-sm">
                        <i class="fa fa-trash me-1"></i> Delete
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
