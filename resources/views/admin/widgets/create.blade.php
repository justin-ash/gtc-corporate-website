@extends('admin.layouts.app')

@section('title', 'Add Widget')
@section('page_title', 'Create Content Widget')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-9">
        <div class="admin-card">
            <div class="card-header-custom">
                <div>
                    <h5 class="card-title-custom">Widget Configuration</h5>
                    <p class="card-subtitle-custom">Create an editable text block or section content</p>
                </div>
            </div>

            <form action="{{ route('admin.widgets.store') }}" method="POST">
                @csrf

                <div class="row g-3 mb-3">
                    <div class="col-md-7">
                        <label class="form-label-custom">Widget Code <span class="text-danger">*</span></label>
                        <input type="text" name="widget_code" class="form-control-custom font-monospace" placeholder="e.g. HOME_HEADER_TITLE" value="{{ old('widget_code') }}" required>
                        <small class="text-muted">Unique key used in Blade templates, e.g. <code>widget('HOME_HEADER_TITLE')</code></small>
                    </div>

                    <div class="col-md-5">
                        <label class="form-label-custom">Page Category <span class="text-danger">*</span></label>
                        <input type="text" name="page" list="page_list" class="form-control-custom" placeholder="e.g. home, about, contact, footer" value="{{ old('page', 'home') }}" required>
                        <datalist id="page_list">
                            @foreach($pages as $p)
                                <option value="{{ $p }}">
                            @endforeach
                            <option value="general">
                        </datalist>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label-custom">Title / Heading</label>
                    <input type="text" name="title" class="form-control-custom" placeholder="Optional title or label" value="{{ old('title') }}">
                </div>

                <div class="mb-3">
                    <label class="form-label-custom">Widget Description / HTML Content <span class="text-danger">*</span></label>
                    <textarea name="description" rows="7" class="form-control-custom" placeholder="Enter paragraph text, HTML markup, or formatting" required>{{ old('description') }}</textarea>
                    <small class="text-muted">Supports plain text or HTML tags (&lt;p&gt;, &lt;strong&gt;, &lt;h3&gt;, etc.)</small>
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
                        Create Widget
                    </button>
                    <a href="{{ route('admin.widgets.index') }}" class="btn btn-admin-secondary px-4 py-2">
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
