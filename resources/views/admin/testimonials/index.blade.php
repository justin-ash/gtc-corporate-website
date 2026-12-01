@extends('admin.layouts.app')

@section('title', 'Manage Testimonials')
@section('page_title', 'Client Testimonials')

@section('content')
<div class="admin-card">
    <div class="card-header-custom">
        <div>
            <h5 class="card-title-custom">Client Reviews & Testimonials</h5>
            <p class="card-subtitle-custom">Manage client testimonials, roles, ratings, and quotes</p>
        </div>
        <a href="{{ route('admin.testimonials.create') }}" class="btn-admin-primary">
            <i class="fa fa-plus"></i> Add Testimonial
        </a>
    </div>

    <!-- Table -->
    <div class="table-responsive">
        <table class="admin-table">
            <thead>
                <tr>
                    <th style="width: 70px;">Client</th>
                    <th>Name</th>
                    <th>Role / Company</th>
                    <th>Rating</th>
                    <th>Message</th>
                    <th>Status</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($testimonials as $t)
                    <tr>
                        <td>
                            @if($t->image)
                                <img src="{{ media_url($t->image) }}" alt="{{ $t->name }}" style="width: 44px; height: 44px; object-fit: cover; border-radius: 50%; border: 1px solid #e2e8f0;">
                            @else
                                <div style="width: 44px; height: 44px; background: #e0e7ff; color: #4338ca; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: bold; font-size: 14px;">
                                    {{ substr($t->name, 0, 1) }}
                                </div>
                            @endif
                        </td>
                        <td>
                            <div class="fw-semibold text-dark">{{ $t->name }}</div>
                        </td>
                        <td>
                            <span class="text-muted small">{{ $t->role ?: 'Client' }}</span>
                        </td>
                        <td>
                            <div class="text-warning small">
                                @for($i = 1; $i <= 5; $i++)
                                    @if($i <= ($t->rating ?? 5))
                                        <i class="fa fa-star text-warning"></i>
                                    @else
                                        <i class="fa fa-star text-muted opacity-25"></i>
                                    @endif
                                @endfor
                            </div>
                        </td>
                        <td>
                            <div class="text-muted small text-truncate" style="max-width: 320px;">
                                {{ $t->message }}
                            </div>
                        </td>
                        <td>
                            @if($t->is_active)
                                <span class="badge badge-active">Active</span>
                            @else
                                <span class="badge badge-inactive">Inactive</span>
                            @endif
                        </td>
                        <td class="text-end">
                            <div class="d-inline-flex gap-2">
                                <a href="{{ route('admin.testimonials.edit', $t->id) }}" class="btn btn-sm btn-light text-primary border" title="Edit">
                                    <i class="fa fa-edit"></i> Edit
                                </a>
                                <form action="{{ route('admin.testimonials.destroy', $t->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this testimonial?');">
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
                        <td colspan="7" class="text-center py-4 text-muted">No testimonials found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $testimonials->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection
