@extends('admin.layouts.app')

@section('title', 'Add Hero Banner')
@section('page_title', 'Add Hero Banner')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="admin-card">
            <div class="card-header-custom">
                <div>
                    <h5 class="card-title-custom">Banner details</h5>
                    <p class="card-subtitle-custom">Create a new hero slide for the homepage slider</p>
                </div>
            </div>

            <form action="{{ route('admin.banners.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="mb-3">
                    <label class="form-label-custom">Title (Sub Title / Badge) <span class="text-danger">*</span></label>
                    <input type="text" name="title" class="form-control-custom" placeholder="e.g. Welcome to Green Top Global" value="{{ old('title') }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label-custom">Main Title (Headline) <span class="text-danger">*</span></label>
                    <input type="text" name="main_title" class="form-control-custom" placeholder="e.g. Excellence in Contracting, IT Infrastructure & Engineering" value="{{ old('main_title') }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label-custom">Description</label>
                    <textarea name="description" rows="3" class="form-control-custom" placeholder="Slide caption / summary">{{ old('description') }}</textarea>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label-custom">Button Text</label>
                        <input type="text" name="button_text" class="form-control-custom" placeholder="e.g. Discover More" value="{{ old('button_text', 'Discover More') }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label-custom">Button Link</label>
                        <input type="text" name="button_link" class="form-control-custom" placeholder="e.g. /about or /our-expertise" value="{{ old('button_link', '/about') }}">
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label-custom">Upload File (Banner Background Image) <span class="text-danger">*</span></label>
                    <input type="file" name="image" class="form-control form-control-custom" accept="image/*" required>
                    <small class="text-muted">High resolution landscape image (recommended 1920x800px).</small>
                </div>

                <div class="mb-4">
                    <label class="form-label-custom">Status</label>
                    <select name="is_active" class="form-select-custom">
                        <option value="1" {{ old('is_active', '1') == '1' ? 'selected' : '' }}>Active</option>
                        <option value="0" {{ old('is_active') == '0' ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div>

                <div class="d-flex align-items-center gap-3 pt-3 border-top">
                    <button type="submit" class="btn btn-admin-primary px-4 py-2">
                        Save Banner
                    </button>
                    <a href="{{ route('admin.banners.index') }}" class="btn btn-admin-secondary px-4 py-2">
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
