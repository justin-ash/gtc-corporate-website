@extends('admin.layouts.app')

@section('title', 'Manage Hero Banners')
@section('page_title', 'Hero Banners')

@section('content')
<div class="admin-card">
    <div class="card-header-custom">
        <div>
            <h5 class="card-title-custom">Home Page Hero Banners</h5>
            <p class="card-subtitle-custom">Manage slider slides, headings, call-to-action buttons and backdrop images</p>
        </div>
        <a href="{{ route('admin.banners.create') }}" class="btn-admin-primary">
            <i class="fa fa-plus"></i> Add Banner
        </a>
    </div>

    <div class="table-responsive">
        <table class="admin-table">
            <thead>
                <tr>
                    <th style="width: 100px;">Banner Image</th>
                    <th>Sub Title</th>
                    <th>Main Title</th>
                    <th>Button</th>
                    <th>Status</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($banners as $b)
                    <tr>
                        <td>
                            @if($b->image)
                                <img src="{{ media_url($b->image) }}" alt="{{ $b->title }}" style="width: 90px; height: 50px; object-fit: cover; border-radius: 6px; border: 1px solid #e2e8f0;">
                            @else
                                <div style="width: 90px; height: 50px; background: #f1f5f9; border-radius: 6px; display: flex; align-items: center; justify-content: center; color: #94a3b8;">
                                    <i class="fa fa-image"></i>
                                </div>
                            @endif
                        </td>
                        <td>
                            <div class="fw-semibold text-dark">{{ $b->title }}</div>
                            <small class="text-muted">{{ Str::limit($b->description, 50) }}</small>
                        </td>
                        <td>
                            <div class="fw-semibold text-dark">{{ $b->main_title }}</div>
                        </td>
                        <td>
                            <span class="badge bg-light text-dark border">{{ $b->button_text ?: 'Discover More' }}</span>
                            <div class="text-muted small">{{ $b->button_link ?: '/about' }}</div>
                        </td>
                        <td>
                            @if($b->is_active)
                                <span class="badge badge-active">Active</span>
                            @else
                                <span class="badge badge-inactive">Inactive</span>
                            @endif
                        </td>
                        <td class="text-end">
                            <div class="d-inline-flex gap-2">
                                <a href="{{ route('admin.banners.edit', $b->id) }}" class="btn btn-sm btn-light text-primary border" title="Edit">
                                    <i class="fa fa-edit"></i>
                                </a>
                                <form action="{{ route('admin.banners.destroy', $b->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this banner?');">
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
                        <td colspan="6" class="text-center py-4 text-muted">No hero banners created yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $banners->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection
