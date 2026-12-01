@extends('admin.layouts.app')

@section('title', 'GT Global Settings')
@section('page_title', 'GT Global settings')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-10">
        <div class="admin-card">
            <div class="card-header-custom">
                <div>
                    <h5 class="card-title-custom">GT Global settings</h5>
                    <p class="card-subtitle-custom">Update your global settings</p>
                </div>
            </div>

            <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <!-- Logo Section -->
                <div class="p-3 mb-4 rounded-3 border bg-light">
                    <label class="form-label-custom fw-semibold">Logo</label>
                    <div class="d-flex flex-wrap align-items-center gap-4">
                        @if(!empty($settings['logo']))
                            <div class="p-2 bg-white rounded border d-flex align-items-center justify-content-center" style="min-width: 140px; height: 64px;">
                                <img src="{{ media_url($settings['logo']) }}" alt="Logo" style="max-height: 48px; max-width: 100%;">
                            </div>
                        @endif
                        <div class="flex-grow-1">
                            <input type="file" name="logo" class="form-control form-control-custom" accept="image/*">
                            <small class="text-muted">Upload high-resolution PNG or SVG logo.</small>
                        </div>
                    </div>
                </div>

                <div class="row g-4 mb-3">
                    <!-- App Name -->
                    <div class="col-md-6">
                        <label class="form-label-custom">App name <span class="text-danger">*</span></label>
                        <input type="text" name="app_name" class="form-control-custom" placeholder="Green Top Global" value="{{ old('app_name', $settings['app_name'] ?? 'Green Top Global') }}" required>
                    </div>

                    <!-- Email -->
                    <div class="col-md-6">
                        <label class="form-label-custom">Email <span class="text-danger">*</span></label>
                        <input type="email" name="email" class="form-control-custom" placeholder="info@greentopindia.com" value="{{ old('email', $settings['email'] ?? 'info@greentopindia.com') }}" required>
                    </div>

                    <!-- Phone -->
                    <div class="col-md-6">
                        <label class="form-label-custom">Phone</label>
                        <input type="text" name="phone" class="form-control-custom" placeholder="+966 57 0075 993" value="{{ old('phone', $settings['phone'] ?? '') }}">
                    </div>

                    <!-- Working Hours -->
                    <div class="col-md-6">
                        <label class="form-label-custom">Working hours</label>
                        <input type="text" name="working_hours" class="form-control-custom" placeholder="Daily: 8 AM to 5 PM" value="{{ old('working_hours', $settings['working_hours'] ?? 'Daily: 8 AM to 5 PM') }}">
                    </div>
                </div>

                <!-- Social Links -->
                <h6 class="fw-semibold text-dark mt-4 mb-3 pb-2 border-bottom">Social Media Links</h6>
                <div class="row g-4 mb-4">
                    <div class="col-md-6">
                        <label class="form-label-custom"><i class="fab fa-facebook text-primary me-1"></i> Facebook</label>
                        <input type="text" name="facebook" class="form-control-custom" placeholder="https://www.facebook.com/..." value="{{ old('facebook', $settings['facebook'] ?? '') }}">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label-custom"><i class="fab fa-instagram text-danger me-1"></i> Instagram</label>
                        <input type="text" name="instagram" class="form-control-custom" placeholder="https://www.instagram.com/..." value="{{ old('instagram', $settings['instagram'] ?? '') }}">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label-custom"><i class="fab fa-linkedin text-info me-1"></i> Linkedin</label>
                        <input type="text" name="linkedin" class="form-control-custom" placeholder="https://www.linkedin.com/..." value="{{ old('linkedin', $settings['linkedin'] ?? '') }}">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label-custom"><i class="fab fa-twitter text-primary me-1"></i> Twitter</label>
                        <input type="text" name="twitter" class="form-control-custom" placeholder="https://x.com/..." value="{{ old('twitter', $settings['twitter'] ?? '') }}">
                    </div>
                </div>

                <!-- Address & Google Map -->
                <h6 class="fw-semibold text-dark mt-4 mb-3 pb-2 border-bottom">Location & Contact Information</h6>
                <div class="mb-3">
                    <label class="form-label-custom">Address</label>
                    <textarea name="address" rows="3" class="form-control-custom" placeholder="Headquarters physical address">{{ old('address', str_ireplace(['<br>', '<br/>', '<br />', '&lt;br&gt;', '&lt;br/&gt;'], "\n", $settings['address'] ?? '')) }}</textarea>
                </div>

                <div class="mb-4">
                    <label class="form-label-custom">Google map embeded (iframe src URL or full iframe HTML)</label>
                    <textarea name="google_map_embeded" rows="3" class="form-control-custom" placeholder="https://www.google.com/maps/embed?...">{{ old('google_map_embeded', $settings['google_map_embeded'] ?? '') }}</textarea>
                    <small class="text-muted">Enter either the embed URL or the full Google Maps iframe code.</small>
                </div>

                <div class="d-flex align-items-center gap-3 pt-3 border-top">
                    <button type="submit" class="btn btn-admin-primary px-5 py-2">
                        Save Global Settings
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
