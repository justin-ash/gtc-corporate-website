@extends('admin.layouts.app')

@section('title', 'Add Service')
@section('page_title', 'Add New Service')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-9">
        <div class="admin-card">
            <div class="card-header-custom">
                <h5 class="card-title-custom">Service Information</h5>
            </div>

            <form action="{{ route('admin.services.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="mb-3">
                    <label class="form-label-custom">Title <span class="text-danger">*</span></label>
                    <input type="text" name="title" class="form-control-custom" placeholder="e.g. Industrial Construction" value="{{ old('title') }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label-custom">Short Description</label>
                    <input type="text" name="short_description" class="form-control-custom" placeholder="Brief summary" value="{{ old('short_description') }}">
                </div>

                <div class="mb-3">
                    <label class="form-label-custom">Description</label>
                    <textarea name="description" rows="5" class="form-control-custom" placeholder="Detailed service description">{{ old('description') }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label-custom">Key Areas</label>
                    <textarea name="key_areas" rows="3" class="form-control-custom" placeholder="Key service areas or bullet points (e.g. Heavy Civil, Cathodic Survey, Structural Concrete)">{{ old('key_areas') }}</textarea>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label-custom">Link (URL or Portfolio slug)</label>
                        <input type="text" name="link" class="form-control-custom" placeholder="e.g. /project/green-top-construction" value="{{ old('link') }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label-custom">Status</label>
                        <select name="is_active" class="form-select-custom">
                            <option value="1" {{ old('is_active', '1') == '1' ? 'selected' : '' }}>Active</option>
                            <option value="0" {{ old('is_active') == '0' ? 'selected' : '' }}>Inactive</option>
                        </select>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label-custom">Thumbnail</label>
                    <input type="file" name="thumbnail" class="form-control form-control-custom" accept="image/*">
                    <small class="text-muted">Upload service card photo or banner.</small>
                </div>

                <div class="d-flex align-items-center gap-3 pt-3 border-top">
                    <button type="submit" class="btn btn-admin-primary px-4 py-2">
                        Save Service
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
