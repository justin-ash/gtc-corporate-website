@extends('admin.layouts.app')

@section('title', 'SEO Management')
@section('page_title', 'Search Engine Optimization (SEO)')

@section('content')
<div class="admin-card">
    <div class="card-header-custom">
        <div>
            <h5 class="card-title-custom">Website SEO Pages</h5>
            <p class="card-subtitle-custom">Manage meta titles, keywords, and search descriptions for each page</p>
        </div>
        <a href="{{ route('admin.seo.create') }}" class="btn-admin-primary">
            <i class="fa fa-plus"></i> Add SEO Page
        </a>
    </div>

    <!-- Search -->
    <div class="row g-3 mb-4">
        <div class="col-md-5">
            <form action="{{ route('admin.seo.index') }}" method="GET" class="d-flex gap-2">
                <input type="text" name="search" class="form-control-custom" placeholder="Search page name or title..." value="{{ request('search') }}">
                <button type="submit" class="btn-admin-secondary py-2 px-3"><i class="fa fa-search"></i></button>
                @if(request('search'))
                    <a href="{{ route('admin.seo.index') }}" class="btn btn-light border py-2 px-3"><i class="fa fa-times"></i></a>
                @endif
            </form>
        </div>
    </div>

    <!-- Table -->
    <div class="table-responsive">
        <table class="admin-table">
            <thead>
                <tr>
                    <th style="width: 180px;">Page Identifier</th>
                    <th>Meta Title</th>
                    <th>Meta Description</th>
                    <th>Keywords</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($seoPages as $item)
                    <tr>
                        <td>
                            <span class="badge bg-light text-dark border px-2 py-1 fw-semibold font-monospace">
                                {{ $item->page }}
                            </span>
                        </td>
                        <td>
                            <div class="fw-semibold text-dark">{{ $item->meta_title }}</div>
                        </td>
                        <td>
                            <div class="text-muted small text-truncate" style="max-width: 320px;">
                                {{ $item->meta_description ?: 'Not specified' }}
                            </div>
                        </td>
                        <td>
                            <div class="text-muted small text-truncate" style="max-width: 200px;">
                                {{ $item->meta_keywords ?: 'Not specified' }}
                            </div>
                        </td>
                        <td class="text-end">
                            <div class="d-inline-flex gap-2">
                                <a href="{{ route('admin.seo.edit', $item->id) }}" class="btn btn-sm btn-light text-primary border" title="Edit">
                                    <i class="fa fa-edit"></i> Edit
                                </a>
                                <form action="{{ route('admin.seo.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this SEO page?');">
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
                        <td colspan="5" class="text-center py-4 text-muted">No SEO pages found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $seoPages->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection
