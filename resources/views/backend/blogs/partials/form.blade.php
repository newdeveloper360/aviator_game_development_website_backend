<x-admin.card>
    <form action="{{ $action }}" method="POST" enctype="multipart/form-data">
        @csrf
        @if($method !== 'POST') @method($method) @endif
        <div class="form-section-card mb-3">
            <div class="form-section-title">Blog Details</div>
            <div class="form-section-body">
                <div class="mb-3">
                    <label class="form-label" for="blog-featured-image">Featured Image</label>
                    <input id="blog-featured-image" type="file" name="featured_image" class="form-control @error('featured_image') is-invalid @enderror" accept="image/jpeg,image/png,image/webp,image/jpg">
                    @error('featured_image')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label class="form-label" for="blog-title">Title<span class="form-required-mark" aria-hidden="true">*</span></label>
                    <input id="blog-title" type="text" name="title" placeholder="Enter blog title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title', $blog?->title ?? '') }}" required>
                    @error('title')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                    @error('slug')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label class="form-label" for="blog-short-description">Short description<span class="form-required-mark" aria-hidden="true">*</span></label>
                    <textarea id="blog-short-description" name="short_description" rows="4" class="form-control @error('short_description') is-invalid @enderror" placeholder="Summary or excerpt (plain text)…" required maxlength="5000">{{ old('short_description', $blog?->short_description ?? '') }}</textarea>
                    @error('short_description')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                    <div class="form-text">Shown in listings and previews. Max 5000 characters.</div>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="blog-content-editor">Content<span class="form-required-mark" aria-hidden="true">*</span></label>
                    <textarea id="blog-content-editor" name="content" rows="12" class="form-control @error('content') is-invalid @enderror" placeholder="Write blog content…">{{ old('content', $blog?->content ?? '') }}</textarea>
                    @error('content')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                    <div class="form-text">Use the image button in the toolbar to insert pictures; uploads are stored on the server (ensure <code>php artisan storage:link</code> has been run so images load).</div>
                </div>
            </div>
        </div>
        <div class="form-section-card mb-3">
            <div class="form-section-title">SEO</div>
            <div class="form-section-body">
                <div class="mb-3">
                    <label class="form-label" for="blog-meta-title">Meta Title</label>
                    <input id="blog-meta-title" type="text" name="meta_title" placeholder="Meta title" class="form-control @error('meta_title') is-invalid @enderror" value="{{ old('meta_title', $blog?->meta_title ?? '') }}">
                    @error('meta_title')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label class="form-label" for="blog-meta-keywords">Meta Keywords</label>
                    <textarea id="blog-meta-keywords" name="meta_keywords" rows="2" class="form-control @error('meta_keywords') is-invalid @enderror" placeholder="Comma-separated keywords">{{ old('meta_keywords', $blog?->meta_keywords ?? '') }}</textarea>
                    @error('meta_keywords')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-0">
                    <label class="form-label" for="blog-meta-description">Meta Description</label>
                    <textarea id="blog-meta-description" name="meta_description" rows="3" class="form-control @error('meta_description') is-invalid @enderror" placeholder="Meta description">{{ old('meta_description', $blog?->meta_description ?? '') }}</textarea>
                    @error('meta_description')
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
    var el = document.querySelector('#blog-content-editor');
    if (!el || typeof ClassicEditor === 'undefined') return;

    var uploadUrl = @json(route('backend.blogs.editor-upload-image'));
    var appRoot = @json(rtrim(request()->root(), '/'));
    var meta = document.querySelector('meta[name="csrf-token"]');
    var csrfToken = meta ? meta.getAttribute('content') : '';

    function resolveUploadedImageUrl(u) {
        if (!u) return u;
        if (/^https?:\/\//i.test(u)) return u;
        if (u.startsWith('//')) return window.location.protocol + u;
        return appRoot + (u.startsWith('/') ? u : '/' + u);
    }

    function BlogEditorUploadAdapter(loader) {
        this.loader = loader;
    }

    BlogEditorUploadAdapter.prototype.upload = function () {
        var loader = this.loader;
        return loader.file.then(function (file) {
            return new Promise(function (resolve, reject) {
                var data = new FormData();
                data.append('upload', file);

                fetch(uploadUrl, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        Accept: 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: data,
                    credentials: 'same-origin'
                })
                    .then(function (response) {
                        var ct = response.headers.get('content-type') || '';
                        if (!ct.includes('application/json')) {
                            throw new Error(
                                response.status === 419
                                    ? 'Session expired — refresh the page and try again.'
                                    : 'Upload failed (unexpected server response).'
                            );
                        }
                        return response.json().then(function (body) {
                            if (!response.ok) {
                                var msg =
                                    (body.errors && body.errors.upload && body.errors.upload[0]) ||
                                    body.message ||
                                    'Upload failed.';
                                throw new Error(msg);
                            }
                            if (!body.url) {
                                throw new Error('Invalid server response.');
                            }
                            resolve({ default: resolveUploadedImageUrl(body.url) });
                        });
                    })
                    .catch(function (err) {
                        reject(err.message ? err.message : err);
                    });
            });
        });
    };

    BlogEditorUploadAdapter.prototype.abort = function () {};

    function blogEditorUploadAdapterPlugin(editor) {
        editor.plugins.get('FileRepository').createUploadAdapter = function (loader) {
            return new BlogEditorUploadAdapter(loader);
        };
    }

    ClassicEditor.create(el, {
        extraPlugins: [blogEditorUploadAdapterPlugin],
        toolbar: {
            items: [
                'heading', '|',
                'bold', 'italic', '|',
                'bulletedList', 'numberedList', '|',
                'outdent', 'indent', '|',
                'blockQuote', 'insertTable', '|',
                'link', 'uploadImage', '|',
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
