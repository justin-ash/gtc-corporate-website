@extends('admin.layouts.app')

@section('title', 'Edit Banner: ' . $banner->title)
@section('page_title', 'Edit Hero Banner')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="admin-card">
            <div class="card-header-custom">
                <div>
                    <h5 class="card-title-custom">Banner details</h5>
                    <p class="card-subtitle-custom">Update hero slide content</p>
                </div>
            </div>

            <form action="{{ route('admin.banners.update', $banner->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label-custom">Title (Sub Title / Badge) <span class="text-danger">*</span></label>
                    <input type="text" name="title" class="form-control-custom" placeholder="Title" value="{{ old('title', $banner->title) }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label-custom">Main Title (Headline) <span class="text-danger">*</span></label>
                    <input type="text" name="main_title" class="form-control-custom" placeholder="Main Title" value="{{ old('main_title', $banner->main_title) }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label-custom">Description</label>
                    <textarea name="description" rows="3" class="form-control-custom" placeholder="Description">{{ old('description', $banner->description) }}</textarea>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label-custom">Button Text</label>
                        <input type="text" name="button_text" class="form-control-custom" placeholder="Button Text" value="{{ old('button_text', $banner->button_text) }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label-custom">Button Link</label>
                        <input type="text" name="button_link" class="form-control-custom" placeholder="Button Link" value="{{ old('button_link', $banner->button_link) }}">
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label-custom">Upload File</label>
                    @if($banner->image)
                        <div class="mb-2 d-flex align-items-center gap-3">
                            <img src="{{ media_url($banner->image) }}" alt="{{ $banner->title }}" style="width: 120px; height: 60px; object-fit: cover; border-radius: 6px; border: 1px solid #cbd5e1;">
                            <span class="small text-muted">Current slide image</span>
                        </div>
                    @endif
                    <input type="file" name="image" class="form-control form-control-custom" accept="image/*">
                </div>

                <div class="mb-4">
                    <label class="form-label-custom">Status</label>
                    <select name="is_active" class="form-select-custom">
                        <option value="1" {{ old('is_active', (string)$banner->is_active) == '1' ? 'selected' : '' }}>Active</option>
                        <option value="0" {{ old('is_active', (string)$banner->is_active) == '0' ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div>

                <div class="d-flex align-items-center gap-3 pt-3 border-top">
                    <button type="submit" class="btn btn-admin-primary px-4 py-2">
                        Update Banner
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
