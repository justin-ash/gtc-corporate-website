@extends('admin.layouts.app')

@section('title', 'Add Portfolio')
@section('page_title', 'Add Portfolio')

@section('content')
<form action="{{ route('admin.projects.store') }}" method="POST" enctype="multipart/form-data">
    @csrf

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
                    <input type="text" id="portfolio_name" name="project_name" class="form-control-custom" placeholder="Portfolio Name" value="{{ old('project_name') }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label-custom">Slug</label>
                    <input type="text" id="portfolio_slug" name="slug" class="form-control-custom" placeholder="Slug (auto-generated)" value="{{ old('slug') }}">
                    <small class="text-muted">URL will be: /project/&lt;slug&gt;</small>
                </div>

                <div class="mb-3">
                    <label class="form-label-custom">Short Description</label>
                    <textarea name="short_description" rows="3" class="form-control-custom" placeholder="Short description">{{ old('short_description') }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label-custom">Status</label>
                    <select name="is_active" class="form-select-custom">
                        <option value="1" {{ old('is_active', '1') == '1' ? 'selected' : '' }}>Active</option>
                        <option value="0" {{ old('is_active') == '0' ? 'selected' : '' }}>Inactive</option>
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
                    <input type="text" name="project_location" class="form-control-custom" placeholder="Portfolio Location" value="{{ old('project_location') }}">
                </div>

                <div class="mb-3">
                    <label class="form-label-custom">Portfolio Type</label>
                    <input type="text" name="project_type" class="form-control-custom" placeholder="Portfolio Type (e.g. Construction, Cathodic Protection)" value="{{ old('project_type') }}">
                </div>

                <div class="mb-3">
                    <label class="form-label-custom">Established Date</label>
                    <input type="date" name="established_date" class="form-control-custom" value="{{ old('established_date') }}">
                </div>

                <div class="mb-3">
                    <label class="form-label-custom">Website</label>
                    <input type="text" name="website" class="form-control-custom" placeholder="Website or Profile PDF path" value="{{ old('website') }}">
                </div>
            </div>
        </div>
    </div>

    <!-- Card 3: Portfolio Description, Thumbnail & Gallery (Matches Screenshot 2) -->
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
            <div class="wysiwyg-editor" id="editor" contenteditable="true" placeholder="Write something...">{{ old('detail_text') }}</div>
            <input type="hidden" name="detail_text" id="detail_text_input" value="{{ old('detail_text') }}">
        </div>

        <!-- Thumbnail Upload -->
        <div class="mb-4">
            <label class="form-label-custom">Thumbnail</label>
            <div class="input-group">
                <input type="file" name="thumbnail" class="form-control form-control-custom" id="thumbnail_input" accept="image/*">
                <button class="btn btn-admin-primary" type="button" onclick="document.getElementById('thumbnail_input').click();">
                    <i class="fa fa-upload me-1"></i> Upload
                </button>
            </div>
            <small class="text-muted">Recommended aspect ratio: 4:3 or 16:9. Max 5MB.</small>
        </div>

        <!-- Upload Gallery Multiple -->
        <div class="mb-4">
            <label class="form-label-custom">Upload Gallery</label>
            <input type="file" name="gallery[]" multiple class="form-control form-control-custom" id="gallery_input" accept="image/*">
            <small class="text-muted">You can select multiple photos to build the portfolio project gallery.</small>
        </div>

        <!-- Submit & Cancel Buttons -->
        <div class="d-flex align-items-center gap-3 pt-3 border-top">
            <button type="submit" class="btn btn-admin-primary px-4 py-2" id="submitBtn">
                Submit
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
    // Auto Slug generation from Portfolio Name
    const nameInput = document.getElementById('portfolio_name');
    const slugInput = document.getElementById('portfolio_slug');
    if (nameInput && slugInput) {
        nameInput.addEventListener('input', function () {
            if (!slugInput.dataset.manual) {
                slugInput.value = this.value
                    .toLowerCase()
                    .trim()
                    .replace(/[^a-z0-9\s-]/g, '')
                    .replace(/[\s-]+/g, '-');
            }
        });
        slugInput.addEventListener('input', function() {
            slugInput.dataset.manual = 'true';
        });
    }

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
</script>
@endpush
