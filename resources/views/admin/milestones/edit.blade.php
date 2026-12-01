@extends('admin.layouts.app')

@section('title', 'Edit Milestone: ' . $milestone->title)
@section('page_title', 'Edit Milestone')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="admin-card">
            <div class="card-header-custom">
                <div>
                    <h5 class="card-title-custom">Edit Milestone: {{ $milestone->year }}</h5>
                    <p class="card-subtitle-custom">Update milestone details</p>
                </div>
            </div>

            <form action="{{ route('admin.milestones.update', $milestone->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label-custom">Title <span class="text-danger">*</span></label>
                    <input type="text" name="title" class="form-control-custom" placeholder="Title" value="{{ old('title', $milestone->title) }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label-custom">Year <span class="text-danger">*</span></label>
                    <input type="number" name="year" class="form-control-custom" placeholder="Year" value="{{ old('year', $milestone->year) }}" min="1900" max="2099" required>
                </div>

                <div class="mb-4">
                    <label class="form-label-custom">Description <span class="text-danger">*</span></label>
                    <textarea name="description" rows="5" class="form-control-custom" placeholder="Description" required>{{ old('description', $milestone->description) }}</textarea>
                </div>

                <div class="d-flex align-items-center gap-3 pt-3 border-top">
                    <button type="submit" class="btn btn-admin-primary px-4 py-2">
                        Update Milestone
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
