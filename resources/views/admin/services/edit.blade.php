@extends('admin.layouts.app')

@section('title', 'Edit Service: ' . $service->title)
@section('page_title', 'Edit Service')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-9">
        <div class="admin-card">
            <div class="card-header-custom">
                <h5 class="card-title-custom">Edit Service: {{ $service->title }}</h5>
            </div>

            <form action="{{ route('admin.services.update', $service->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label-custom">Title <span class="text-danger">*</span></label>
                    <input type="text" name="title" class="form-control-custom" placeholder="Service title" value="{{ old('title', $service->title) }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label-custom">Short Description</label>
                    <input type="text" name="short_description" class="form-control-custom" placeholder="Brief summary" value="{{ old('short_description', $service->short_description) }}">
                </div>

                <div class="mb-3">
                    <label class="form-label-custom">Description</label>
                    <textarea name="description" rows="5" class="form-control-custom" placeholder="Detailed service description">{{ old('description', $service->description) }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label-custom">Key Areas</label>
                    <textarea name="key_areas" rows="3" class="form-control-custom" placeholder="Key service areas">{{ old('key_areas', $service->key_areas) }}</textarea>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label-custom">Link (URL or Portfolio slug)</label>
                        <input type="text" name="link" class="form-control-custom" placeholder="e.g. /project/green-top-construction" value="{{ old('link', $service->link) }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label-custom">Status</label>
                        <select name="is_active" class="form-select-custom">
                            <option value="1" {{ old('is_active', (string)$service->is_active) == '1' ? 'selected' : '' }}>Active</option>
                            <option value="0" {{ old('is_active', (string)$service->is_active) == '0' ? 'selected' : '' }}>Inactive</option>
                        </select>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label-custom">Thumbnail</label>
                    @if($service->thumbnail_path)
                        <div class="mb-2 d-flex align-items-center gap-3">
                            <img src="{{ media_url($service->thumbnail_path) }}" alt="{{ $service->title }}" style="width: 70px; height: 70px; object-fit: cover; border-radius: 8px; border: 1px solid #cbd5e1;">
                            <span class="small text-muted">Current image</span>
                        </div>
                    @endif
                    <input type="file" name="thumbnail" class="form-control form-control-custom" accept="image/*">
                </div>

                <div class="d-flex align-items-center gap-3 pt-3 border-top">
                    <button type="submit" class="btn btn-admin-primary px-4 py-2">
                        Update Service
                    </button>
                    <a href="{{ route('admin.services.index') }}" class="btn btn-admin-secondary px-4 py-2">
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
