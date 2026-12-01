@extends('admin.layouts.app')

@section('title', 'Add Milestone')
@section('page_title', 'Add Milestone')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="admin-card">
            <div class="card-header-custom">
                <div>
                    <h5 class="card-title-custom">Add Milestone</h5>
                    <p class="card-subtitle-custom">Record a historical milestone for Green Top</p>
                </div>
            </div>

            <form action="{{ route('admin.milestones.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="mb-3">
                    <label class="form-label-custom">Title <span class="text-danger">*</span></label>
                    <input type="text" name="title" class="form-control-custom" placeholder="e.g. Foundation & Early Operations" value="{{ old('title') }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label-custom">Year <span class="text-danger">*</span></label>
                    <input type="number" name="year" class="form-control-custom" placeholder="e.g. 1951" value="{{ old('year', date('Y')) }}" min="1900" max="2099" required>
                </div>

                <div class="mb-4">
                    <label class="form-label-custom">Description <span class="text-danger">*</span></label>
                    <textarea name="description" rows="5" class="form-control-custom" placeholder="Description of the milestone and its impact" required>{{ old('description') }}</textarea>
                </div>

                <div class="d-flex align-items-center gap-3 pt-3 border-top">
                    <button type="submit" class="btn btn-admin-primary px-4 py-2">
                        Save Milestone
                    </button>
                    <a href="{{ route('admin.milestones.index') }}" class="btn btn-admin-secondary px-4 py-2">
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
