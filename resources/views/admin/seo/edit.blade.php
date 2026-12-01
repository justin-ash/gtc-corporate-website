@extends('admin.layouts.app')

@section('title', 'Edit SEO: ' . $seo->page)
@section('page_title', 'Edit SEO Page')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="admin-card">
            <div class="card-header-custom">
                <div>
                    <h5 class="card-title-custom">Page SEO Metadata: {{ $seo->page }}</h5>
                    <p class="card-subtitle-custom">Configure search engine titles and descriptions</p>
                </div>
            </div>

            <form action="{{ route('admin.seo.update', $seo->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label-custom">Page Slug / Route Name <span class="text-danger">*</span></label>
                    <input type="text" name="page" class="form-control-custom" placeholder="Page identifier" value="{{ old('page', $seo->page) }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label-custom">Meta Title <span class="text-danger">*</span></label>
                    <input type="text" name="meta_title" id="meta_title_input" class="form-control-custom" placeholder="Meta Title" value="{{ old('meta_title', $seo->meta_title) }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label-custom">Meta Keywords</label>
                    <textarea name="meta_keywords" rows="2" class="form-control-custom" placeholder="Keywords">{{ old('meta_keywords', $seo->meta_keywords) }}</textarea>
                </div>

                <div class="mb-4">
                    <label class="form-label-custom">Meta Description</label>
                    <textarea name="meta_description" id="meta_desc_input" rows="3" class="form-control-custom" placeholder="Search description snippet">{{ old('meta_description', $seo->meta_description) }}</textarea>
                </div>

                <!-- Google Preview -->
                <div class="p-3 mb-4 rounded-3 border bg-light">
                    <span class="small fw-semibold text-muted text-uppercase d-block mb-2">Google Search Preview</span>
                    <div style="font-family: Arial, sans-serif; max-width: 600px;">
                        <div class="text-muted small" style="font-size: 13px;">https://greentopglobal.com &gt; <span id="preview_page">{{ $seo->page }}</span></div>
                        <div class="text-primary fw-normal fs-5" id="preview_title" style="color: #1a0dab !important; line-height: 1.3;">{{ $seo->meta_title }}</div>
                        <div class="text-muted small mt-1" id="preview_desc" style="color: #4d5156 !important; font-size: 13.5px; line-height: 1.4;">{{ $seo->meta_description ?: 'Meta description snippet will appear here...' }}</div>
                    </div>
                </div>

                <div class="d-flex align-items-center gap-3 pt-3 border-top">
                    <button type="submit" class="btn btn-admin-primary px-4 py-2">
                        Update SEO Settings
                    </button>
                    <a href="{{ route('admin.seo.index') }}" class="btn btn-admin-secondary px-4 py-2">
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const titleIn = document.getElementById('meta_title_input');
    const descIn = document.getElementById('meta_desc_input');
    const pageIn = document.querySelector('input[name="page"]');

    function updatePreview() {
        document.getElementById('preview_title').innerText = titleIn.value || 'Page Meta Title';
        document.getElementById('preview_desc').innerText = descIn.value || 'Meta description snippet will appear here...';
        document.getElementById('preview_page').innerText = pageIn.value || 'page';
    }

    if (titleIn) titleIn.addEventListener('input', updatePreview);
    if (descIn) descIn.addEventListener('input', updatePreview);
    if (pageIn) pageIn.addEventListener('input', updatePreview);
</script>
@endpush
