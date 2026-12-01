@extends('admin.layouts.app')

@section('title', 'Manage Milestones')
@section('page_title', 'Company Milestones')

@section('content')
<div class="admin-card">
    <div class="card-header-custom">
        <div>
            <h5 class="card-title-custom">Company Journey & Milestones</h5>
            <p class="card-subtitle-custom">Manage history timeline points and key achievements since 1951</p>
        </div>
        <a href="{{ route('admin.milestones.create') }}" class="btn-admin-primary">
            <i class="fa fa-plus"></i> Add Milestone
        </a>
    </div>

    <!-- Table -->
    <div class="table-responsive">
        <table class="admin-table">
            <thead>
                <tr>
                    <th style="width: 100px;">Year</th>
                    <th>Milestone Title</th>
                    <th>Description</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($milestones as $m)
                    <tr>
                        <td>
                            <span class="badge bg-primary px-3 py-2 fs-6 fw-bold text-white rounded-pill">
                                {{ $m->year }}
                            </span>
                        </td>
                        <td>
                            <div class="fw-semibold text-dark">{{ $m->title }}</div>
                        </td>
                        <td>
                            <div class="text-muted small text-truncate" style="max-width: 450px;">
                                {{ $m->description }}
                            </div>
                        </td>
                        <td class="text-end">
                            <div class="d-inline-flex gap-2">
                                <a href="{{ route('admin.milestones.edit', $m->id) }}" class="btn btn-sm btn-light text-primary border" title="Edit">
                                    <i class="fa fa-edit"></i> Edit
                                </a>
                                <form action="{{ route('admin.milestones.destroy', $m->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this milestone?');">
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
                        <td colspan="4" class="text-center py-4 text-muted">No milestones found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $milestones->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection
