@extends('admin.layouts.app')

@section('title', 'Edit Widget: ' . $widget->widget_code)
@section('page_title', 'Edit Widget')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-9">
        <div class="admin-card">
            <div class="card-header-custom">
                <div>
                    <h5 class="card-title-custom">Edit Widget: {{ $widget->widget_code }}</h5>
                    <p class="card-subtitle-custom">Update live content displayed on the website</p>
                </div>
            </div>

            <form action="{{ route('admin.widgets.update', $widget->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row g-3 mb-3">
                    <div class="col-md-7">
                        <label class="form-label-custom">Widget Code <span class="text-danger">*</span></label>
                        <input type="text" name="widget_code" class="form-control-custom font-monospace" placeholder="WIDGET_CODE" value="{{ old('widget_code', $widget->widget_code) }}" required>
                        <small class="text-muted">Template call: <code>widget('{{ $widget->widget_code }}')</code></small>
                    </div>

                    <div class="col-md-5">
                        <label class="form-label-custom">Page Category <span class="text-danger">*</span></label>
                        <input type="text" name="page" list="page_list" class="form-control-custom" placeholder="Page" value="{{ old('page', $widget->page) }}" required>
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
                    <input type="text" name="title" class="form-control-custom" placeholder="Title" value="{{ old('title', $widget->title) }}">
                </div>

                <div class="mb-3">
                    <label class="form-label-custom">Widget Description / HTML Content <span class="text-danger">*</span></label>
                    <textarea name="description" rows="8" class="form-control-custom font-monospace" placeholder="Content" required style="font-size: 13.5px;">{{ old('description', $widget->description) }}</textarea>
                    <small class="text-muted">Plain text or HTML markup supported.</small>
                </div>

                <div class="mb-4">
                    <label class="form-label-custom">Status</label>
                    <select name="is_active" class="form-select-custom">
                        <option value="1" {{ old('is_active', (string)$widget->is_active) == '1' ? 'selected' : '' }}>Active</option>
                        <option value="0" {{ old('is_active', (string)$widget->is_active) == '0' ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div>

                <div class="d-flex align-items-center gap-3 pt-3 border-top">
                    <button type="submit" class="btn btn-admin-primary px-4 py-2">
                        Update Widget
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
