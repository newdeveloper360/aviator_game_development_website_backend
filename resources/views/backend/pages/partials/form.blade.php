<x-admin.card>
    <form action="{{ $action }}" method="POST">
        @csrf
        @if($method !== 'POST') @method($method) @endif
        <div class="form-section-card mb-3">
            <div class="form-section-title">Page Details</div>
            <div class="form-section-body">
                <div class="mb-3">
                    <label class="form-label" for="page-title">Title<span class="form-required-mark" aria-hidden="true">*</span></label>
                    <input id="page-title" type="text" name="title" placeholder="Enter page title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title', $page?->title ?? '') }}" required>
                    @error('title')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label class="form-label" for="page-slug">URL slug</label>
                    <input id="page-slug" type="text" name="slug" list="website-page-slugs" class="form-control @error('slug') is-invalid @enderror" value="{{ old('slug', $page?->slug) }}" placeholder="Generated from the title if left blank">
                    <datalist id="website-page-slugs">
                        @foreach(\App\Models\Page::WEBSITE_ROUTES as $slug => $routeName)
                            <option value="{{ $slug }}">{{ route('frontend.'.$routeName, [], false) }}</option>
                        @endforeach
                        @foreach(array_keys(\App\Models\Page::LEGAL_PAGE_LABELS) as $slug)
                            <option value="{{ $slug }}">{{ route('frontend.page.show', $slug, false) }}</option>
                        @endforeach
                    </datalist>
                    <div class="form-text">Use <code>home</code> for the homepage or select a slug for an existing website page.</div>
                    @error('slug')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-0">
                    <label class="form-label" for="page-content-editor">Content<span class="form-required-mark" aria-hidden="true">*</span></label>
                    <textarea id="page-content-editor" name="content" rows="10" placeholder="Write page content…" class="form-control @error('content') is-invalid @enderror">{{ old('content', $page?->content ?? '') }}</textarea>
                    @error('content')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>
        <div class="form-section-card mb-3">
            <div class="form-section-title">SEO (optional)</div>
            <div class="form-section-body">
                <div class="mb-3">
                    <label class="form-label" for="page-meta-keywords">Meta Keywords</label>
                    <textarea id="page-meta-keywords" name="meta_keywords" rows="2" class="form-control @error('meta_keywords') is-invalid @enderror" placeholder="Comma-separated keywords">{{ old('meta_keywords', $page?->meta_keywords ?? '') }}</textarea>
                    @error('meta_keywords')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label class="form-label" for="page-meta-description">Meta Description</label>
                    <textarea id="page-meta-description" name="meta_description" rows="3" class="form-control @error('meta_description') is-invalid @enderror" placeholder="~150–160 characters">{{ old('meta_description', $page?->meta_description ?? '') }}</textarea>
                    @error('meta_description')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-0">
                    <label class="form-label" for="page-meta-title">Meta Title</label>
                    <input id="page-meta-title" type="text" name="meta_title" class="form-control @error('meta_title') is-invalid @enderror" placeholder="Browser title (defaults to page title)" value="{{ old('meta_title', $page?->meta_title ?? '') }}">
                    @error('meta_title')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>
        <button class="btn btn-admin-primary">Submit</button>
    </form>
</x-admin.card>

@push('scripts')
<script src="https://cdn.ckeditor.com/ckeditor5/40.2.0/classic/ckeditor.js"></script>
<script>
(function () {
    var el = document.querySelector('#page-content-editor');
    if (!el || typeof ClassicEditor === 'undefined') return;
    ClassicEditor.create(el, {
        toolbar: {
            items: [
                'heading', '|',
                'bold', 'italic', '|',
                'bulletedList', 'numberedList', '|',
                'outdent', 'indent', '|',
                'blockQuote', 'insertTable', '|',
                'link', '|',
                'undo', 'redo'
            ]
        },
        heading: {
            options: [
                { model: 'paragraph', title: 'Paragraph', class: 'ck-heading_paragraph' },
                { model: 'heading2', view: 'h2', title: 'Heading 2', class: 'ck-heading_heading2' },
                { model: 'heading3', view: 'h3', title: 'Heading 3', class: 'ck-heading_heading3' }
            ]
        }
    }).then(function (editor) {
        var form = el.closest('form');
        if (form) {
            form.addEventListener('submit', function () {
                el.value = editor.getData();
            });
        }
    }).catch(function (err) {
        console.error(err);
    });
})();
</script>
@endpush
