@extends('admin.layouts.app')

@section('title', 'Submitted Contacts')
@section('page_title', 'Contacts & Inquiries')

@section('content')
<div class="admin-card">
    <div class="card-header-custom">
        <div>
            <h5 class="card-title-custom">Submitted Contact Inquiries</h5>
            <p class="card-subtitle-custom">Review, search, and manage messages sent through the website contact form</p>
        </div>
    </div>

    <!-- Filter & Search Bar -->
    <div class="row g-3 mb-4">
        <div class="col-md-5">
            <form action="{{ route('admin.contacts.index') }}" method="GET" class="d-flex gap-2">
                <input type="text" name="search" class="form-control-custom" placeholder="Search by name, email, phone, message..." value="{{ request('search') }}">
                @if(request('status'))
                    <input type="hidden" name="status" value="{{ request('status') }}">
                @endif
                <button type="submit" class="btn-admin-secondary py-2 px-3"><i class="fa fa-search"></i></button>
                @if(request()->hasAny(['search', 'status']))
                    <a href="{{ route('admin.contacts.index') }}" class="btn btn-light border py-2 px-3"><i class="fa fa-times"></i></a>
                @endif
            </form>
        </div>

        <div class="col-md-7 text-md-end">
            <div class="btn-group" role="group">
                <a href="{{ route('admin.contacts.index', ['search' => request('search')]) }}" class="btn btn-sm {{ !request('status') ? 'btn-primary' : 'btn-outline-secondary' }}">
                    All ({{ \App\Models\Contact::count() }})
                </a>
                <a href="{{ route('admin.contacts.index', ['status' => 'unread', 'search' => request('search')]) }}" class="btn btn-sm {{ request('status') === 'unread' ? 'btn-primary' : 'btn-outline-secondary' }}">
                    Unread ({{ \App\Models\Contact::where('is_read', 0)->count() }})
                </a>
                <a href="{{ route('admin.contacts.index', ['status' => 'read', 'search' => request('search')]) }}" class="btn btn-sm {{ request('status') === 'read' ? 'btn-primary' : 'btn-outline-secondary' }}">
                    Read
                </a>
            </div>
        </div>
    </div>

    <!-- Table -->
    <div class="table-responsive">
        <table class="admin-table">
            <thead>
                <tr>
                    <th style="width: 60px;">ID</th>
                    <th>Sender Name</th>
                    <th>Email & Phone</th>
                    <th>Message Snippet</th>
                    <th>Submitted Date</th>
                    <th>Status</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($contacts as $c)
                    <tr class="{{ !$c->is_read ? 'table-light fw-medium' : '' }}" id="row-contact-{{ $c->id }}">
                        <td class="text-muted small">#{{ $c->id }}</td>
                        <td>
                            <div class="fw-semibold text-dark">{{ $c->name }}</div>
                        </td>
                        <td>
                            <div><a href="mailto:{{ $c->email }}" class="text-primary text-decoration-none small">{{ $c->email }}</a></div>
                            @if($c->phone)
                                <div class="text-muted small">{{ $c->phone }}</div>
                            @endif
                        </td>
                        <td>
                            <div class="text-muted small text-truncate" style="max-width: 280px;" title="{{ $c->message }}">
                                {{ $c->message }}
                            </div>
                        </td>
                        <td class="text-muted small">
                            {{ $c->created_at ? $c->created_at->format('M d, Y h:i A') : 'N/A' }}
                        </td>
                        <td>
                            @if($c->is_read)
                                <span class="badge badge-read" id="badge-{{ $c->id }}">Read</span>
                            @else
                                <span class="badge badge-unread" id="badge-{{ $c->id }}">Unread</span>
                            @endif
                        </td>
                        <td class="text-end">
                            <div class="d-inline-flex gap-2">
                                <!-- View Button (Opens modal to display all info) -->
                                <button type="button" class="btn btn-sm btn-light text-primary border" onclick="viewContactModal({{ $c->id }})" title="View Full Info">
                                    <i class="fa fa-eye"></i> View
                                </button>
                                
                                <form action="{{ route('admin.contacts.toggle-read', $c->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-light border text-muted" title="{{ $c->is_read ? 'Mark as Unread' : 'Mark as Read' }}">
                                        <i class="fa {{ $c->is_read ? 'fa-envelope' : 'fa-envelope-open' }}"></i>
                                    </button>
                                </form>

                                <form action="{{ route('admin.contacts.destroy', $c->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this contact?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-light text-danger border" title="Delete">
                                        <i class="fa fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-4 text-muted">No contacts found matching your query.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $contacts->links('pagination::bootstrap-5') }}
    </div>
</div>

<!-- Modal for Viewing Full Contact Info -->
<div class="modal fade" id="contactViewModal" tabindex="-1" aria-labelledby="contactViewModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header border-bottom">
                <h5 class="modal-title fw-semibold text-dark" id="contactViewModalLabel">Contact Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div class="mb-3">
                    <span class="text-muted small text-uppercase fw-semibold d-block">Sender Name</span>
                    <h5 class="fw-bold text-dark mt-1" id="modal_name">-</h5>
                </div>
                <div class="row g-3 mb-3">
                    <div class="col-sm-6">
                        <span class="text-muted small text-uppercase fw-semibold d-block">Email</span>
                        <a href="#" id="modal_email_link" class="text-primary text-decoration-none fw-medium"><span id="modal_email">-</span></a>
                    </div>
                    <div class="col-sm-6">
                        <span class="text-muted small text-uppercase fw-semibold d-block">Phone</span>
                        <span class="text-dark fw-medium" id="modal_phone">-</span>
                    </div>
                </div>
                <div class="mb-3">
                    <span class="text-muted small text-uppercase fw-semibold d-block">Received At</span>
                    <span class="text-muted" id="modal_date">-</span>
                </div>
                <div>
                    <span class="text-muted small text-uppercase fw-semibold d-block mb-1">Message</span>
                    <div class="p-3 bg-light rounded-3 text-dark border" style="white-space: pre-wrap; font-size: 14.5px; line-height: 1.6;" id="modal_message">-</div>
                </div>
            </div>
            <div class="modal-footer border-top bg-light">
                <a href="#" id="modal_reply_btn" class="btn btn-admin-primary btn-sm px-3">
                    <i class="fa fa-reply me-1"></i> Reply via Email
                </a>
                <button type="button" class="btn btn-admin-secondary btn-sm" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function viewContactModal(id) {
        const modal = new bootstrap.Modal(document.getElementById('contactViewModal'));
        
        // Fetch contact details via AJAX
        fetch(`{{ url('admin/contacts') }}/${id}`, {
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            }
        })
        .then(res => res.json())
        .then(data => {
            if (data.success && data.contact) {
                const c = data.contact;
                document.getElementById('modal_name').innerText = c.name || 'Anonymous';
                document.getElementById('modal_email').innerText = c.email || 'N/A';
                document.getElementById('modal_email_link').href = `mailto:${c.email}`;
                document.getElementById('modal_reply_btn').href = `mailto:${c.email}?subject=RE: Green Top Global Inquiry`;
                document.getElementById('modal_phone').innerText = c.phone || 'N/A';
                document.getElementById('modal_date').innerText = data.created_formatted;
                document.getElementById('modal_message').innerText = c.message || 'No message provided.';

                // Update badge to Read in table
                const badge = document.getElementById(`badge-${c.id}`);
                if (badge) {
                    badge.className = 'badge badge-read';
                    badge.innerText = 'Read';
                }

                modal.show();
            }
        })
        .catch(err => {
            console.error(err);
            // Fallback: navigate to show route
            window.location.href = `{{ url('admin/contacts') }}/${id}`;
        });
    }
</script>
@endpush
