@extends('admin.layouts.app')

@section('title', 'Manage Widgets')
@section('page_title', 'Widgets & Content Blocks')

@section('content')
<div class="admin-card">
    <div class="card-header-custom">
        <div>
            <h5 class="card-title-custom">Website Content & Text Widgets</h5>
            <p class="card-subtitle-custom">Edit and update any text block, callout, or section title across the entire website</p>
        </div>
        <a href="{{ route('admin.widgets.create') }}" class="btn-admin-primary">
            <i class="fa fa-plus"></i> Add Widget
        </a>
    </div>

    <!-- Filters & Search -->
    <div class="row g-3 mb-4">
        <div class="col-md-5">
            <form action="{{ route('admin.widgets.index') }}" method="GET" class="d-flex gap-2">
                <input type="text" name="search" class="form-control-custom" placeholder="Search by code, title, or content..." value="{{ request('search') }}">
                @if(request('page_filter'))
                    <input type="hidden" name="page_filter" value="{{ request('page_filter') }}">
                @endif
                <button type="submit" class="btn-admin-secondary py-2 px-3"><i class="fa fa-search"></i></button>
                @if(request()->hasAny(['search', 'page_filter']))
                    <a href="{{ route('admin.widgets.index') }}" class="btn btn-light border py-2 px-3"><i class="fa fa-times"></i></a>
                @endif
            </form>
        </div>

        <div class="col-md-7 text-md-end">
            <div class="d-inline-flex flex-wrap gap-1">
                <a href="{{ route('admin.widgets.index', ['search' => request('search')]) }}" class="btn btn-sm {{ !request('page_filter') ? 'btn-primary' : 'btn-outline-secondary' }}">
                    All Pages
                </a>
                @foreach($pages as $pg)
                    <a href="{{ route('admin.widgets.index', ['page_filter' => $pg, 'search' => request('search')]) }}" class="btn btn-sm {{ request('page_filter') === $pg ? 'btn-primary' : 'btn-outline-secondary' }}">
                        {{ ucfirst($pg) }}
                    </a>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Table -->
    <div class="table-responsive">
        <table class="admin-table">
            <thead>
                <tr>
                    <th style="width: 190px;">Widget Code</th>
                    <th style="width: 100px;">Page</th>
                    <th>Title</th>
                    <th>Widget Description / Content</th>
                    <th>Status</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($widgets as $w)
                    <tr>
                        <td>
                            <code class="bg-light text-primary px-2 py-1 rounded fw-semibold" style="font-size: 12.5px;">
                                {{ $w->widget_code }}
                            </code>
                        </td>
                        <td>
                            <span class="badge bg-light text-dark border">{{ ucfirst($w->page) }}</span>
                        </td>
                        <td>
                            <div class="fw-semibold text-dark">{{ $w->title ?: '-' }}</div>
                        </td>
                        <td>
                            <div class="text-muted small text-truncate" style="max-width: 320px;">
                                {{ strip_tags($w->description) }}
                            </div>
                        </td>
                        <td>
                            @if($w->is_active)
                                <span class="badge badge-active">Active</span>
                            @else
                                <span class="badge badge-inactive">Inactive</span>
                            @endif
                        </td>
                        <td class="text-end">
                            <div class="d-inline-flex gap-2">
                                <a href="{{ route('admin.widgets.edit', $w->id) }}" class="btn btn-sm btn-light text-primary border" title="Edit Content">
                                    <i class="fa fa-edit"></i> Edit
                                </a>
                                <form action="{{ route('admin.widgets.destroy', $w->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this widget?');">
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
                        <td colspan="6" class="text-center py-4 text-muted">No widgets found matching your criteria.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $widgets->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection
