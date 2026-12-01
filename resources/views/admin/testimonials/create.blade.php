@extends('admin.layouts.app')

@section('title', 'Add Testimonial')
@section('page_title', 'Add Testimonial')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="admin-card">
            <div class="card-header-custom">
                <div>
                    <h5 class="card-title-custom">Add Testimonial</h5>
                    <p class="card-subtitle-custom">Add client feedback and quote</p>
                </div>
            </div>

            <form action="{{ route('admin.testimonials.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="mb-3">
                    <label class="form-label-custom">Client Name <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control-custom" placeholder="e.g. Eng. Khalid Al-Otaibi" value="{{ old('name') }}" required>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label-custom">Role / Organization</label>
                        <input type="text" name="role" class="form-control-custom" placeholder="e.g. Project Director, Aramco Contractor" value="{{ old('role') }}">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label-custom">Rating (1 to 5 Stars)</label>
                        <select name="rating" class="form-select-custom">
                            <option value="5" {{ old('rating', '5') == '5' ? 'selected' : '' }}>⭐⭐⭐⭐⭐ (5 Stars)</option>
                            <option value="4" {{ old('rating') == '4' ? 'selected' : '' }}>⭐⭐⭐⭐ (4 Stars)</option>
                            <option value="3" {{ old('rating') == '3' ? 'selected' : '' }}>⭐⭐⭐ (3 Stars)</option>
                            <option value="2" {{ old('rating') == '2' ? 'selected' : '' }}>⭐⭐ (2 Stars)</option>
                            <option value="1" {{ old('rating') == '1' ? 'selected' : '' }}>⭐ (1 Star)</option>
                        </select>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label-custom">Testimonial Message <span class="text-danger">*</span></label>
                    <textarea name="message" rows="4" class="form-control-custom" placeholder="Enter review or quote" required>{{ old('message') }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label-custom">Client Photo / Avatar</label>
                    <input type="file" name="image" class="form-control form-control-custom" accept="image/*">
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
                        Save Testimonial
                    </button>
                    <a href="{{ route('admin.testimonials.index') }}" class="btn btn-admin-secondary px-4 py-2">
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
