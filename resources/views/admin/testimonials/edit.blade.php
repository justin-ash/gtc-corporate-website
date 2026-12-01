@extends('admin.layouts.app')

@section('title', 'Edit Testimonial: ' . $testimonial->name)
@section('page_title', 'Edit Testimonial')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="admin-card">
            <div class="card-header-custom">
                <div>
                    <h5 class="card-title-custom">Edit Testimonial</h5>
                    <p class="card-subtitle-custom">Update client feedback</p>
                </div>
            </div>

            <form action="{{ route('admin.testimonials.update', $testimonial->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label-custom">Client Name <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control-custom" placeholder="Name" value="{{ old('name', $testimonial->name) }}" required>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label-custom">Role / Organization</label>
                        <input type="text" name="role" class="form-control-custom" placeholder="Role" value="{{ old('role', $testimonial->role) }}">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label-custom">Rating (1 to 5 Stars)</label>
                        <select name="rating" class="form-select-custom">
                            @for($i = 5; $i >= 1; $i--)
                                <option value="{{ $i }}" {{ old('rating', (string)$testimonial->rating) == (string)$i ? 'selected' : '' }}>
                                    {{ str_repeat('⭐', $i) }} ({{ $i }} Stars)
                                </option>
                            @endfor
                        </select>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label-custom">Testimonial Message <span class="text-danger">*</span></label>
                    <textarea name="message" rows="4" class="form-control-custom" placeholder="Message" required>{{ old('message', $testimonial->message) }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label-custom">Client Photo</label>
                    @if($testimonial->image)
                        <div class="mb-2 d-flex align-items-center gap-3">
                            <img src="{{ media_url($testimonial->image) }}" alt="{{ $testimonial->name }}" style="width: 50px; height: 50px; object-fit: cover; border-radius: 50%; border: 1px solid #cbd5e1;">
                            <span class="small text-muted">Current photo</span>
                        </div>
                    @endif
                    <input type="file" name="image" class="form-control form-control-custom" accept="image/*">
                </div>

                <div class="mb-4">
                    <label class="form-label-custom">Status</label>
                    <select name="is_active" class="form-select-custom">
                        <option value="1" {{ old('is_active', (string)$testimonial->is_active) == '1' ? 'selected' : '' }}>Active</option>
                        <option value="0" {{ old('is_active', (string)$testimonial->is_active) == '0' ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div>

                <div class="d-flex align-items-center gap-3 pt-3 border-top">
                    <button type="submit" class="btn btn-admin-primary px-4 py-2">
                        Update Testimonial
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
