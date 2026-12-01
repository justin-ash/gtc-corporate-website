@extends('admin.layouts.app')

@section('title', 'Manage Portfolios')
@section('page_title', 'Portfolios & Projects')

@section('content')
<div class="admin-card">
    <div class="card-header-custom">
        <div>
            <h5 class="card-title-custom">All Portfolios</h5>
            <p class="card-subtitle-custom">Manage company formation details, divisions, and showcase projects</p>
        </div>
        <a href="{{ route('admin.projects.create') }}" class="btn-admin-primary">
            <i class="fa fa-plus"></i> Add Portfolio
        </a>
    </div>

    <!-- Filters & Search -->
    <div class="row g-3 mb-4">
        <div class="col-md-6 col-lg-4">
            <form action="{{ route('admin.projects.index') }}" method="GET" class="d-flex gap-2">
                <input type="text" name="search" class="form-control-custom" placeholder="Search by name, type, location..." value="{{ request('search') }}">
                <button type="submit" class="btn-admin-secondary py-2 px-3">
                    <i class="fa fa-search"></i>
                </button>
                @if(request()->hasAny(['search', 'status']))
                    <a href="{{ route('admin.projects.index') }}" class="btn btn-light border py-2 px-3" title="Clear Filters">
                        <i class="fa fa-times"></i>
                    </a>
                @endif
            </form>
        </div>
        <div class="col-md-4 ms-auto text-md-end">
            <div class="btn-group" role="group">
                <a href="{{ route('admin.projects.index') }}" class="btn btn-sm {{ !request('status') ? 'btn-primary' : 'btn-outline-secondary' }}">All ({{ \App\Models\Project::count() }})</a>
                <a href="{{ route('admin.projects.index', ['status' => 'active']) }}" class="btn btn-sm {{ request('status') === 'active' ? 'btn-primary' : 'btn-outline-secondary' }}">Active</a>
                <a href="{{ route('admin.projects.index', ['status' => 'inactive']) }}" class="btn btn-sm {{ request('status') === 'inactive' ? 'btn-primary' : 'btn-outline-secondary' }}">Inactive</a>
            </div>
        </div>
    </div>

    <!-- Table -->
    <div class="table-responsive">
        <table class="admin-table">
            <thead>
                <tr>
                    <th style="width: 70px;">Thumbnail</th>
                    <th>Portfolio Name</th>
                    <th>Type</th>
                    <th>Location</th>
                    <th>Established</th>
                    <th>Status</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($projects as $p)
                    <tr>
                        <td>
                            @if($p->thumbnail)
                                <img src="{{ media_url($p->thumbnail) }}" alt="{{ $p->project_name }}" style="width: 50px; height: 50px; object-fit: cover; border-radius: 8px; border: 1px solid #e2e8f0;">
                            @else
                                <div style="width: 50px; height: 50px; background: #f1f5f9; border-radius: 8px; display: flex; align-items: center; justify-content: center; color: #94a3b8;">
                                    <i class="fa fa-image"></i>
                                </div>
                            @endif
                        </td>
                        <td>
                            <div class="fw-semibold text-dark">{{ $p->project_name }}</div>
                            <small class="text-muted">Slug: /project/{{ $p->slug }}</small>
                        </td>
                        <td>
                            <span class="badge bg-light text-dark border">{{ $p->project_type ?? 'N/A' }}</span>
                        </td>
                        <td class="text-muted">{{ $p->project_location ?? 'N/A' }}</td>
                        <td class="text-muted">
                            {{ $p->established_date ? \Carbon\Carbon::parse($p->established_date)->format('M d, Y') : 'N/A' }}
                        </td>
                        <td>
                            @if($p->is_active)
                                <span class="badge badge-active">Active</span>
                            @else
                                <span class="badge badge-inactive">Inactive</span>
                            @endif
                        </td>
                        <td class="text-end">
                            <div class="d-inline-flex gap-2">
                                <a href="{{ route('project.detail', $p->slug) }}" target="_blank" class="btn btn-sm btn-light border text-muted" title="Preview on Website">
                                    <i class="fa fa-external-link-alt"></i>
                                </a>
                                <a href="{{ route('admin.projects.edit', $p->id) }}" class="btn btn-sm btn-light text-primary border" title="Edit">
                                    <i class="fa fa-edit"></i>
                                </a>
                                <form action="{{ route('admin.projects.destroy', $p->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this portfolio?');">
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
                        <td colspan="7" class="text-center py-4 text-muted">No portfolios found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="mt-4">
        {{ $projects->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection
