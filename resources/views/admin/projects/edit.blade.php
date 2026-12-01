@extends('admin.layouts.app')

@section('title', 'Edit Portfolio: ' . $project->project_name)
@section('page_title', 'Edit Portfolio')

@section('content')
<form action="{{ route('admin.projects.update', $project->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <!-- Top Two Cards Row (Matches Screenshot 2) -->
    <div class="row g-4 mb-4">
        <!-- Card 1: Portfolio Details -->
        <div class="col-lg-6">
            <div class="admin-card h-100">
                <div class="card-header-custom">
                    <h5 class="card-title-custom">Enter portfolio details</h5>
                </div>

                <div class="mb-3">
                    <label class="form-label-custom">Portfolio Name <span class="text-danger">*</span></label>
                    <input type="text" id="portfolio_name" name="project_name" class="form-control-custom" placeholder="Portfolio Name" value="{{ old('project_name', $project->project_name) }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label-custom">Slug</label>
                    <input type="text" id="portfolio_slug" name="slug" class="form-control-custom" placeholder="Slug" value="{{ old('slug', $project->slug) }}">
                    <small class="text-muted">Live URL: <a href="{{ route('project.detail', $project->slug) }}" target="_blank">/project/{{ $project->slug }}</a></small>
                </div>

                <div class="mb-3">
                    <label class="form-label-custom">Short Description</label>
                    <textarea name="short_description" rows="3" class="form-control-custom" placeholder="Short description">{{ old('short_description', $project->short_description) }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label-custom">Status</label>
                    <select name="is_active" class="form-select-custom">
                        <option value="1" {{ old('is_active', (string)$project->is_active) == '1' ? 'selected' : '' }}>Active</option>
                        <option value="0" {{ old('is_active', (string)$project->is_active) == '0' ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Card 2: Company Formation Details -->
        <div class="col-lg-6">
            <div class="admin-card h-100">
                <div class="card-header-custom">
                    <h5 class="card-title-custom">Company formation details</h5>
                </div>

                <div class="mb-3">
                    <label class="form-label-custom">Portfolio Location</label>
                    <input type="text" name="project_location" class="form-control-custom" placeholder="Portfolio Location" value="{{ old('project_location', $project->project_location) }}">
                </div>

                <div class="mb-3">
                    <label class="form-label-custom">Portfolio Type</label>
                    <input type="text" name="project_type" class="form-control-custom" placeholder="Portfolio Type (e.g. Construction)" value="{{ old('project_type', $project->project_type) }}">
                </div>

                <div class="mb-3">
                    <label class="form-label-custom">Established Date</label>
                    <input type="date" name="established_date" class="form-control-custom" value="{{ old('established_date', $project->established_date ? \Carbon\Carbon::parse($project->established_date)->format('Y-m-d') : '') }}">
                </div>

                <div class="mb-3">
                    <label class="form-label-custom">Website</label>
                    <input type="text" name="website" class="form-control-custom" placeholder="Website or PDF link" value="{{ old('website', $project->website) }}">
                </div>
            </div>
        </div>
    </div>

    <!-- Card 3: Portfolio Description, Thumbnail & Gallery -->
    <div class="admin-card mb-4">
        <div class="card-header-custom">
            <div>
                <h5 class="card-title-custom">Portfolio Description</h5>
                <p class="card-subtitle-custom">Portfolio description details</p>
            </div>
        </div>

        <!-- Rich Text Details -->
        <div class="mb-4">
            <label class="form-label-custom">Portfolio Details</label>
            <div class="wysiwyg-toolbar" id="toolbar">
                <button type="button" onclick="formatDoc('bold')" title="Bold"><b>B</b></button>
                <button type="button" onclick="formatDoc('italic')" title="Italic"><i>I</i></button>
                <button type="button" onclick="formatDoc('underline')" title="Underline"><u>U</u></button>
                <button type="button" onclick="formatDoc('strikeThrough')" title="Strikethrough"><s>S</s></button>
                <button type="button" onclick="formatDoc('insertUnorderedList')" title="Bullet List"><i class="fa fa-list-ul"></i></button>
                <button type="button" onclick="formatDoc('insertOrderedList')" title="Numbered List"><i class="fa fa-list-ol"></i></button>
                <button type="button" onclick="formatDoc('justifyLeft')" title="Align Left"><i class="fa fa-align-left"></i></button>
                <button type="button" onclick="formatDoc('justifyCenter')" title="Align Center"><i class="fa fa-align-center"></i></button>
                <button type="button" onclick="formatDoc('justifyRight')" title="Align Right"><i class="fa fa-align-right"></i></button>
                <button type="button" onclick="createLink()" title="Insert Link"><i class="fa fa-link"></i></button>
                <button type="button" onclick="formatDoc('formatBlock', '<h3>')" title="Heading">H3</button>
                <button type="button" onclick="formatDoc('formatBlock', '<p>')" title="Paragraph">P</button>
            </div>
            <div class="wysiwyg-editor" id="editor" contenteditable="true">{!! old('detail_text', $project->detail_text) !!}</div>
            <input type="hidden" name="detail_text" id="detail_text_input" value="{{ old('detail_text', $project->detail_text) }}">
        </div>

        <!-- Thumbnail Upload -->
        <div class="mb-4">
            <label class="form-label-custom">Thumbnail</label>
            @if($project->thumbnail)
                <div class="mb-2 d-flex align-items-center gap-3">
                    <img src="{{ media_url($project->thumbnail) }}" alt="Current Thumbnail" style="width: 80px; height: 80px; object-fit: cover; border-radius: 8px; border: 1px solid #cbd5e1;">
                    <span class="small text-muted">Current thumbnail</span>
                </div>
            @endif
            <div class="input-group">
                <input type="file" name="thumbnail" class="form-control form-control-custom" id="thumbnail_input" accept="image/*">
                <button class="btn btn-admin-primary" type="button" onclick="document.getElementById('thumbnail_input').click();">
                    <i class="fa fa-upload me-1"></i> Upload
                </button>
            </div>
        </div>

        <!-- Gallery Management & Upload -->
        <div class="mb-4">
            <label class="form-label-custom">Upload Gallery (Multiple files)</label>
            <input type="file" name="gallery[]" multiple class="form-control form-control-custom" id="gallery_input" accept="image/*">
            <small class="text-muted">Select additional photos to add to the gallery.</small>

            @php
                $galleryImages = is_array($project->gallery) ? $project->gallery : (json_decode($project->gallery, true) ?? []);
            @endphp

            @if(!empty($galleryImages))
                <div class="mt-3">
                    <h6 class="small fw-semibold text-muted text-uppercase mb-2">Existing Gallery Photos ({{ count($galleryImages) }})</h6>
                    <div class="gallery-grid" id="galleryGrid">
                        @foreach($galleryImages as $img)
                            <div class="gallery-item" id="gallery-item-{{ md5($img) }}">
                                <img src="{{ media_url($img) }}" alt="Gallery Image">
                                <button type="button" class="btn-delete-img" onclick="deleteGalleryPhoto('{{ $img }}', '{{ md5($img) }}')" title="Delete this image">
                                    <i class="fa fa-times"></i>
                                </button>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>

        <!-- Submit & Cancel Buttons -->
        <div class="d-flex align-items-center gap-3 pt-3 border-top">
            <button type="submit" class="btn btn-admin-primary px-4 py-2">
                Update Portfolio
            </button>
            <a href="{{ route('admin.projects.index') }}" class="btn btn-admin-secondary px-4 py-2">
                Cancel
            </a>
        </div>
    </div>
</form>
@endsection

@push('scripts')
<script>
    // Rich Text Editor formatting
    function formatDoc(cmd, val = null) {
        document.execCommand(cmd, false, val);
        document.getElementById('editor').focus();
    }

    function createLink() {
        const url = prompt('Enter URL:');
        if (url) {
            formatDoc('createLink', url);
        }
    }

    // Sync editor HTML with hidden input on submit
    const form = document.querySelector('form');
    if (form) {
        form.addEventListener('submit', function () {
            document.getElementById('detail_text_input').value = document.getElementById('editor').innerHTML;
        });
    }

    // AJAX Delete Gallery Photo
    function deleteGalleryPhoto(imagePath, itemKey) {
        if (!confirm('Are you sure you want to remove this image from the gallery?')) return;

        fetch("{{ route('admin.projects.gallery.delete', $project->id) }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ image: imagePath })
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                const el = document.getElementById('gallery-item-' + itemKey);
                if (el) el.remove();
            }
        })
        .catch(err => console.error(err));
    }
</script>
@endpush
