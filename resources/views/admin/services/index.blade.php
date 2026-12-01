@extends('admin.layouts.app')

@section('title', 'Manage Services')
@section('page_title', 'Services Management')

@section('content')
<div class="admin-card">
    <div class="card-header-custom">
        <div>
            <h5 class="card-title-custom">All Services</h5>
            <p class="card-subtitle-custom">Manage core capabilities, key business areas, and offerings</p>
        </div>
        <a href="{{ route('admin.services.create') }}" class="btn-admin-primary">
            <i class="fa fa-plus"></i> Add Service
        </a>
    </div>

    <!-- Search -->
    <div class="row g-3 mb-4">
        <div class="col-md-5">
            <form action="{{ route('admin.services.index') }}" method="GET" class="d-flex gap-2">
                <input type="text" name="search" class="form-control-custom" placeholder="Search service title..." value="{{ request('search') }}">
                <button type="submit" class="btn-admin-secondary py-2 px-3">
                    <i class="fa fa-search"></i>
                </button>
                @if(request('search'))
                    <a href="{{ route('admin.services.index') }}" class="btn btn-light border py-2 px-3"><i class="fa fa-times"></i></a>
                @endif
            </form>
        </div>
    </div>

    <!-- Table -->
    <div class="table-responsive">
        <table class="admin-table">
            <thead>
                <tr>
                    <th style="width: 70px;">Thumbnail</th>
                    <th>Title</th>
                    <th>Description</th>
                    <th>Key Areas</th>
                    <th>Status</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($services as $s)
                    <tr>
                        <td>
                            @if($s->thumbnail_path)
                                <img src="{{ media_url($s->thumbnail_path) }}" alt="{{ $s->title }}" style="width: 50px; height: 50px; object-fit: cover; border-radius: 8px; border: 1px solid #e2e8f0;">
                            @else
                                <div style="width: 50px; height: 50px; background: #f1f5f9; border-radius: 8px; display: flex; align-items: center; justify-content: center; color: #94a3b8;">
                                    <i class="fa fa-cogs"></i>
                                </div>
                            @endif
                        </td>
                        <td>
                            <div class="fw-semibold text-dark">{{ $s->title }}</div>
                            @if($s->link)
                                <small><a href="{{ $s->link }}" target="_blank" class="text-primary text-decoration-none">{{ $s->link }}</a></small>
                            @endif
                        </td>
                        <td>
                            <div class="text-muted small text-truncate" style="max-width: 250px;">
                                {{ strip_tags($s->description ?: $s->short_description) }}
                            </div>
                        </td>
                        <td>
                            <div class="text-muted small text-truncate" style="max-width: 180px;">
                                {{ $s->key_areas ?: 'General Scope' }}
                            </div>
                        </td>
                        <td>
                            @if($s->is_active)
                                <span class="badge badge-active">Active</span>
                            @else
                                <span class="badge badge-inactive">Inactive</span>
                            @endif
                        </td>
                        <td class="text-end">
                            <div class="d-inline-flex gap-2">
                                <a href="{{ route('admin.services.edit', $s->id) }}" class="btn btn-sm btn-light text-primary border" title="Edit">
                                    <i class="fa fa-edit"></i>
                                </a>
                                <form action="{{ route('admin.services.destroy', $s->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this service?');">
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
                        <td colspan="6" class="text-center py-4 text-muted">No services found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="mt-4">
        {{ $services->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection
