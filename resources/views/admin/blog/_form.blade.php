{{-- Shared form fields for create & edit blog post --}}
@php $post ??= new \App\Models\BlogPost; @endphp

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/cropperjs@1.6.2/dist/cropper.min.css">
<style>
    /* ── TinyMCE wrapper ── */
    #editor-wrap { border-radius: 0.5rem; }
    #editor-wrap .tox-tinymce { border: 1px solid #cbd5e1; border-radius: 0.5rem; }
    #editor-wrap:focus-within .tox-tinymce {
        border-color: #3b82f6;
        box-shadow: 0 0 0 3px rgba(59,130,246,.25);
    }
    #editor-wrap.has-error .tox-tinymce {
        border-color: #f87171;
        box-shadow: 0 0 0 3px rgba(248,113,113,.2);
    }
    #blog-body { min-height: 520px; }

    /* ── Cover Image Uploader ── */
    #cover-drop-zone {
        border: 2px dashed #cbd5e1;
        border-radius: 0.75rem;
        background: #f8fafc;
        transition: border-color 0.2s, background 0.2s;
        cursor: pointer;
        position: relative;
    }
    #cover-drop-zone:hover,
    #cover-drop-zone.drag-over {
        border-color: #0052a3;
        background: #eff6ff;
    }
    #cover-drop-zone input[type="file"] {
        position: absolute;
        inset: 0;
        opacity: 0;
        cursor: pointer;
        width: 100%;
        height: 100%;
    }
    #cover-preview-wrap img {
        width: 100%;
        aspect-ratio: 16 / 9;
        object-fit: cover;
        border-radius: 0.5rem;
        display: block;
    }

    /* ── Crop modal ── */
    #crop-modal { position: fixed; inset: 0; z-index: 100; display: none; align-items: center; justify-content: center; padding: 16px; background: rgba(15,23,42,.75); }
    #crop-modal.is-open { display: flex; }
    #crop-modal .crop-panel { background: #fff; border-radius: 14px; width: 100%; max-width: 980px; max-height: calc(100vh - 32px); display: flex; flex-direction: column; overflow: hidden; box-shadow: 0 30px 60px rgba(0,0,0,.35); }
    #crop-modal .crop-stage { flex: 1; min-height: 0; background: #0f172a; height: min(62vh, 560px); }
    #crop-modal .crop-stage img { display: block; max-width: 100%; }
    .crop-ratio-btn { font-size: .72rem; font-weight: 600; padding: 6px 12px; border-radius: 999px; border: 1px solid #e2e8f0; background: #fff; color: #475569; cursor: pointer; }
    .crop-ratio-btn.is-active { background: #0052a3; border-color: #0052a3; color: #fff; }
    .crop-tool-btn { width: 34px; height: 34px; border-radius: 8px; border: 1px solid #e2e8f0; background: #fff; color: #475569; display: inline-flex; align-items: center; justify-content: center; cursor: pointer; }
    .crop-tool-btn:hover, .crop-ratio-btn:hover { border-color: #0052a3; color: #0052a3; }
    .crop-ratio-btn.is-active:hover { color: #fff; }

    /* ── Field label ── */
    .field-label {
        display: block;
        font-size: 0.72rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.06em;
        color: #475569;
        margin-bottom: 6px;
    }

    /* ── SEO counter colours ── */
    .seo-count-ok   { color: #64748b; }
    .seo-count-warn { color: #f59e0b; }
    .seo-count-over { color: #ef4444; }
</style>

{{-- ───────────────────────────────────────────────────────────
     TWO-COLUMN LAYOUT: main left, sidebar right
──────────────────────────────────────────────────────────────── --}}
<div class="grid grid-cols-1 xl:grid-cols-[1fr_320px] gap-6 items-start">

    {{-- ── LEFT COLUMN ── --}}
    <div class="space-y-6">

        {{-- POST CONTENT --}}
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6 space-y-5">
            <div class="flex items-center gap-2 pb-3 border-b border-slate-100">
                <i data-lucide="file-text" class="w-4 h-4 text-slate-400"></i>
                <h2 class="text-xs font-bold text-slate-600 uppercase tracking-wider">Post Content</h2>
            </div>

            {{-- Title --}}
            <div>
                <label class="field-label">
                    Title <span class="text-rose-500 normal-case font-normal">*</span>
                </label>
                <input type="text" name="title" id="post-title"
                       value="{{ old('title', $post->title) }}" required
                       placeholder="Enter post title…"
                       class="w-full rounded-lg border border-slate-200 bg-slate-50 px-3.5 py-2.5 text-sm text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent focus:bg-white transition @error('title') border-red-400 bg-red-50 @enderror">
                @error('title')<p class="mt-1.5 text-xs text-red-600 flex items-center gap-1"><i data-lucide="alert-circle" class="w-3 h-3"></i>{{ $message }}</p>@enderror
            </div>

            {{-- Excerpt --}}
            <div>
                <label class="field-label">
                    Excerpt
                    <span class="normal-case font-normal text-slate-400 tracking-normal ml-1">— shown on the listing page</span>
                </label>
                <textarea name="excerpt" rows="2" placeholder="A short summary (1–2 sentences)…"
                          class="w-full rounded-lg border border-slate-200 bg-slate-50 px-3.5 py-2.5 text-sm text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:bg-white transition resize-none">{{ old('excerpt', $post->excerpt) }}</textarea>
            </div>

            {{-- Body – TinyMCE editor --}}
            <div>
                <label class="field-label">
                    Body <span class="text-rose-500 normal-case font-normal">*</span>
                </label>

                <div id="editor-wrap" class="{{ $errors->has('body') ? 'has-error' : '' }}">
                    <textarea name="body" id="blog-body">{{ old('body', $post->exists ? $post->normalized_body : '') }}</textarea>
                </div>

                @error('body')
                    <p class="mt-1.5 text-xs text-red-600 flex items-center gap-1">
                        <i data-lucide="alert-circle" class="w-3 h-3"></i>{{ $message }}
                    </p>
                @enderror

                <p class="mt-1.5 text-xs text-slate-400">
                    Tip: type <code class="font-mono text-slate-500">## </code> for a heading, <code class="font-mono text-slate-500">- </code> for a bullet list, <code class="font-mono text-slate-500">1. </code> for a numbered list.
                    Images dropped or pasted into the editor are uploaded automatically.
                </p>
            </div>
        </div>

        {{-- SEO --}}
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6 space-y-5">
            <div class="flex items-center gap-2 pb-3 border-b border-slate-100">
                <i data-lucide="search" class="w-4 h-4 text-slate-400"></i>
                <h2 class="text-xs font-bold text-slate-600 uppercase tracking-wider">SEO</h2>
                <span class="text-xs text-slate-400 font-normal">(optional)</span>
            </div>

            <div>
                <label class="field-label">Meta Title</label>
                <input type="text" name="meta_title" id="meta-title"
                       value="{{ old('meta_title', $post->meta_title) }}"
                       placeholder="Leave blank to use post title…"
                       class="w-full rounded-lg border border-slate-200 bg-slate-50 px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:bg-white transition placeholder-slate-400">
                <p class="mt-1.5 text-xs text-slate-400">
                    <span id="meta-title-count" class="seo-count-ok font-semibold">0</span> / 60 characters recommended
                </p>
            </div>

            <div>
                <label class="field-label">Meta Description</label>
                <textarea name="meta_description" id="meta-desc" rows="2"
                          placeholder="Summarise the page for search engines…"
                          class="w-full rounded-lg border border-slate-200 bg-slate-50 px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:bg-white transition resize-none placeholder-slate-400">{{ old('meta_description', $post->meta_description) }}</textarea>
                <p class="mt-1.5 text-xs text-slate-400">
                    <span id="meta-desc-count" class="seo-count-ok font-semibold">0</span> / 155 characters recommended
                </p>
            </div>

            {{-- SERP Preview --}}
            <div>
                <p class="field-label mb-2">Google Preview</p>
                <div class="rounded-lg border border-slate-200 bg-white p-4" style="font-family: arial,sans-serif; max-width: 600px;">
                    <p id="serp-title" class="text-[1.1rem] leading-tight text-blue-800 truncate font-normal">{{ $post->meta_title ?: $post->title ?: 'Post title…' }}</p>
                    <p class="text-[0.78rem] text-emerald-700 truncate mt-0.5">https://research-chem.uk/blog/{{ $post->slug ?: 'post-slug' }}</p>
                    <p id="serp-desc" class="text-[0.82rem] text-slate-600 mt-1 leading-snug" style="display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;">{{ $post->meta_description ?: $post->excerpt ?: 'Meta description will appear here…' }}</p>
                </div>
            </div>
        </div>

    </div>{{-- / LEFT --}}

    {{-- ── RIGHT SIDEBAR ── --}}
    <div class="space-y-6">

        {{-- COVER IMAGE --}}
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-5 space-y-4">
            <div class="flex items-center gap-2 pb-3 border-b border-slate-100">
                <i data-lucide="image" class="w-4 h-4 text-slate-400"></i>
                <h2 class="text-xs font-bold text-slate-600 uppercase tracking-wider">Cover Image</h2>
            </div>

            {{-- Drop zone --}}
            <div id="cover-drop-zone" class="rounded-xl" x-data="coverUploader()">

                {{-- Hidden native input --}}
                <input type="file" name="cover_image" id="cover-file-input" accept="image/jpeg,image/png,image/webp,image/gif"
                       @change="handleFile($event.target.files[0])">

                {{-- Preview (shown after pick) --}}
                <div id="cover-preview-wrap" class="hidden">
                    <div class="relative">
                        <img id="cover-preview-img" src="" alt="Cover preview">
                        <button type="button" @click="clearImage()"
                                class="absolute top-2 right-2 w-7 h-7 rounded-full bg-black/60 hover:bg-black/80 text-white flex items-center justify-center transition"
                                title="Remove image">
                            <i data-lucide="x" class="w-3.5 h-3.5"></i>
                        </button>
                    </div>
                    <div class="relative flex items-center justify-between gap-2 mt-2 px-1">
                        <p id="cover-filename" class="text-xs text-slate-500 truncate"></p>
                        <button type="button" @click="recrop()"
                                class="shrink-0 inline-flex items-center gap-1.5 text-xs font-semibold px-2.5 py-1.5 rounded-md border border-slate-200 bg-white text-slate-700 hover:border-blue-500 hover:text-blue-700 transition">
                            <i data-lucide="crop" class="w-3.5 h-3.5"></i> Crop
                        </button>
                    </div>
                    <p class="relative mt-1.5 px-1 text-[11px] text-slate-400">Preview shows the 16:9 frame used on the blog.</p>
                </div>

                {{-- Placeholder (shown when no image) --}}
                <div id="cover-placeholder" class="py-8 text-center px-4 pointer-events-none">
                    <div class="w-12 h-12 rounded-full bg-blue-50 flex items-center justify-center mx-auto mb-3">
                        <i data-lucide="upload-cloud" class="w-6 h-6" style="color:#0052a3;"></i>
                    </div>
                    <p class="text-sm font-semibold text-slate-700 mb-1">Click or drag to upload</p>
                    <p class="text-xs text-slate-400">PNG, JPG, WebP — any size</p>
                    <p class="text-xs text-slate-400">You can crop it after choosing</p>
                </div>
            </div>

        </div>

        {{-- Crop modal --}}
        <div id="crop-modal" role="dialog" aria-modal="true" aria-labelledby="crop-title">
            <div class="crop-panel">
                <div class="flex items-center justify-between gap-3 px-5 py-3.5 border-b border-slate-200">
                    <div>
                        <h3 id="crop-title" class="text-sm font-bold text-slate-800">Crop cover image</h3>
                        <p class="text-xs text-slate-500">Drag to move, scroll or pinch to zoom. The blog shows covers at 16:9.</p>
                    </div>
                    <button type="button" class="crop-tool-btn" data-crop-cancel title="Close">
                        <i data-lucide="x" class="w-4 h-4"></i>
                    </button>
                </div>
                <div class="crop-stage"><img id="crop-image" src="" alt="Image to crop"></div>
                <div class="flex flex-wrap items-center justify-between gap-3 px-5 py-3.5 border-t border-slate-200">
                    <div class="flex flex-wrap items-center gap-1.5">
                        <button type="button" class="crop-ratio-btn is-active" data-ratio="1.7777778">16:9 Blog</button>
                        <button type="button" class="crop-ratio-btn" data-ratio="1.9047619">1.91:1 Social</button>
                        <button type="button" class="crop-ratio-btn" data-ratio="1.3333333">4:3</button>
                        <button type="button" class="crop-ratio-btn" data-ratio="1">1:1</button>
                        <button type="button" class="crop-ratio-btn" data-ratio="NaN">Free</button>
                        <span class="w-px h-6 bg-slate-200 mx-1"></span>
                        <button type="button" class="crop-tool-btn" data-crop-action="zoomOut" title="Zoom out"><i data-lucide="zoom-out" class="w-4 h-4"></i></button>
                        <button type="button" class="crop-tool-btn" data-crop-action="zoomIn" title="Zoom in"><i data-lucide="zoom-in" class="w-4 h-4"></i></button>
                        <button type="button" class="crop-tool-btn" data-crop-action="rotate" title="Rotate 90°"><i data-lucide="rotate-cw" class="w-4 h-4"></i></button>
                        <button type="button" class="crop-tool-btn" data-crop-action="flip" title="Flip horizontally"><i data-lucide="flip-horizontal" class="w-4 h-4"></i></button>
                        <button type="button" class="crop-tool-btn" data-crop-action="reset" title="Reset"><i data-lucide="refresh-ccw" class="w-4 h-4"></i></button>
                    </div>
                    <div class="flex items-center gap-2">
                        <button type="button" data-crop-cancel class="px-4 py-2 rounded-lg text-sm font-semibold text-slate-600 border border-slate-200 hover:bg-slate-50">Cancel</button>
                        <button type="button" id="crop-apply" class="px-4 py-2 rounded-lg text-sm font-semibold text-white" style="background:#0052a3;">Apply crop</button>
                    </div>
                </div>
            </div>
        </div>

        {{-- POST DETAILS --}}
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-5 space-y-4">
            <div class="flex items-center gap-2 pb-3 border-b border-slate-100">
                <i data-lucide="settings-2" class="w-4 h-4 text-slate-400"></i>
                <h2 class="text-xs font-bold text-slate-600 uppercase tracking-wider">Post Details</h2>
            </div>

            {{-- Author --}}
            <div>
                <label class="field-label">Author</label>
                <div class="relative">
                    <i data-lucide="user" class="absolute left-3 top-1/2 -translate-y-1/2 w-3.5 h-3.5 text-slate-400 pointer-events-none"></i>
                    <input type="text" name="author" value="{{ old('author', $post->author ?? 'Research-Chem.uk') }}"
                           class="w-full rounded-lg border border-slate-200 bg-slate-50 pl-9 pr-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:bg-white transition">
                </div>
            </div>

            {{-- Slug --}}
            <div>
                <label class="field-label">URL Slug</label>
                <div class="relative">
                    <i data-lucide="link" class="absolute left-3 top-1/2 -translate-y-1/2 w-3.5 h-3.5 text-slate-400 pointer-events-none"></i>
                    <input type="text" name="slug" id="post-slug"
                           value="{{ old('slug', $post->slug) }}"
                           placeholder="auto-generated-from-title"
                           class="w-full rounded-lg border border-slate-200 bg-slate-50 pl-9 pr-3.5 py-2.5 text-sm font-mono focus:outline-none focus:ring-2 focus:ring-blue-500 focus:bg-white transition">
                </div>
                <p class="mt-1.5 text-xs text-slate-400">
                    /blog/<span id="slug-preview" class="text-blue-600 font-medium font-mono">{{ $post->slug ?: '…' }}</span>
                </p>
            </div>

            {{-- Category --}}
            <div>
                <label class="field-label">Category</label>
                <div class="relative">
                    <i data-lucide="tag" class="absolute left-3 top-1/2 -translate-y-1/2 w-3.5 h-3.5 text-slate-400 pointer-events-none"></i>
                    <input type="text" name="category" id="category-input"
                           value="{{ old('category', $post->category ?? 'Research') }}"
                           list="blog-cats"
                           placeholder="Select or type a category…"
                           class="w-full rounded-lg border border-slate-200 bg-slate-50 pl-9 pr-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:bg-white transition">
                </div>
                <datalist id="blog-cats">
                    @foreach($categories ?? [] as $cat)
                        <option>{{ $cat }}</option>
                    @endforeach
                </datalist>
                {{-- Quick-pick chips --}}
                <div class="flex flex-wrap gap-1.5 mt-2">
                    @foreach($categories ?? [] as $cat)
                    <button type="button"
                            onclick="document.getElementById('category-input').value='{{ $cat }}'"
                            class="text-[0.6rem] font-semibold uppercase tracking-wide px-2 py-1 rounded-full border border-slate-200 bg-slate-50 text-slate-600 hover:border-blue-400 hover:text-blue-700 hover:bg-blue-50 transition">
                        {{ $cat }}
                    </button>
                    @endforeach
                </div>
            </div>

            {{-- Publish Date --}}
            <div>
                <label class="field-label">Publish Date</label>
                <div class="relative">
                    <i data-lucide="calendar" class="absolute left-3 top-1/2 -translate-y-1/2 w-3.5 h-3.5 text-slate-400 pointer-events-none"></i>
                    <input type="datetime-local" name="published_at"
                           value="{{ old('published_at', $post->published_at ? $post->published_at->format('Y-m-d\TH:i') : '') }}"
                           class="w-full rounded-lg border border-slate-200 bg-slate-50 pl-9 pr-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:bg-white transition">
                </div>
                <p class="mt-1.5 text-xs text-slate-400">Leave blank — set automatically on publish.</p>
            </div>

            {{-- Status badge --}}
            @if($post->exists)
            <div class="pt-1">
                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold
                    {{ $post->is_published ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' }}">
                    <span class="w-1.5 h-1.5 rounded-full {{ $post->is_published ? 'bg-emerald-500' : 'bg-amber-500' }}"></span>
                    {{ $post->is_published ? 'Published' : 'Draft' }}
                </span>
            </div>
            @endif
        </div>

    </div>{{-- / RIGHT SIDEBAR --}}
</div>

{{-- ── TinyMCE (self-hosted GPL build via jsDelivr, no API key) ── --}}
<script src="https://cdn.jsdelivr.net/npm/tinymce@7.6.1/tinymce.min.js" referrerpolicy="origin"></script>
<script src="https://cdn.jsdelivr.net/npm/cropperjs@1.6.2/dist/cropper.min.js"></script>

<script>
/* ── Cover image drag-and-drop uploader (Alpine component) ── */
function coverUploader() {
    return {
        cropper: null,
        sourceUrl: null,
        sourceName: 'cover',
        pendingFile: null,
        ratio: 16 / 9,
        flipX: 1,
        init() {
            this.bindCropControls();
            const zone = document.getElementById('cover-drop-zone');
            zone.addEventListener('dragover', (e) => { e.preventDefault(); zone.classList.add('drag-over'); });
            zone.addEventListener('dragleave', () => zone.classList.remove('drag-over'));
            zone.addEventListener('drop', (e) => {
                e.preventDefault();
                zone.classList.remove('drag-over');
                const file = e.dataTransfer.files[0];
                if (file) this.handleFile(file);
            });

            // If editing and already has a cover, populate the preview area
            @if(!empty($post->cover_image))
            {
                const img  = document.getElementById('cover-preview-img');
                const wrap = document.getElementById('cover-preview-wrap');
                const ph   = document.getElementById('cover-placeholder');
                img.src = @json($post->cover_url);
                document.getElementById('cover-filename').textContent = @json(basename($post->cover_image));
                wrap.classList.remove('hidden');
                ph.classList.add('hidden');
                this.sourceUrl  = @json($post->cover_url);
                this.sourceName = @json(pathinfo($post->cover_image, PATHINFO_FILENAME));
            }
            @endif
        },
        handleFile(file) {
            if (!file || !file.type.startsWith('image/')) return;
            if (file.size > 25 * 1024 * 1024) {
                alert('Image is too large. Please choose an image under 25 MB.');
                return;
            }
            if (this.sourceUrl && this.sourceUrl.startsWith('blob:')) URL.revokeObjectURL(this.sourceUrl);
            this.sourceUrl  = URL.createObjectURL(file);
            this.sourceName = file.name;
            this.pendingFile = file;
            this.setPreview(this.sourceUrl, file.name);
            this.setInputFile(file);
            this.openCropper();
        },
        recrop() {
            if (this.sourceUrl) this.openCropper();
        },
        setPreview(src, name) {
            document.getElementById('cover-preview-img').src = src;
            document.getElementById('cover-filename').textContent = name;
            document.getElementById('cover-preview-wrap').classList.remove('hidden');
            document.getElementById('cover-placeholder').classList.add('hidden');
            if (window.lucide) window.lucide.createIcons();
        },
        setInputFile(file) {
            const dt = new DataTransfer();
            dt.items.add(file);
            document.getElementById('cover-file-input').files = dt.files;
        },
        openCropper() {
            const modal = document.getElementById('crop-modal');
            const img   = document.getElementById('crop-image');
            if (this.cropper) { this.cropper.destroy(); this.cropper = null; }
            modal.classList.add('is-open');
            document.body.style.overflow = 'hidden';
            if (window.lucide) window.lucide.createIcons();
            img.onload = () => {
                this.cropper = new Cropper(img, {
                    aspectRatio: this.ratio,
                    viewMode: 1,
                    dragMode: 'move',
                    autoCropArea: 1,
                    background: false,
                    responsive: true,
                    checkOrientation: true,
                });
            };
            img.src = this.sourceUrl;
        },
        closeCropper() {
            if (this.cropper) { this.cropper.destroy(); this.cropper = null; }
            document.getElementById('crop-modal').classList.remove('is-open');
            document.body.style.overflow = '';
        },
        cancelCrop() {
            if (this.pendingFile && this.pendingFile.size > 5 * 1024 * 1024) {
                alert('This image is over 5 MB. Click "Apply crop" so it is resized and compressed before upload.');
                return;
            }
            this.pendingFile = null;
            this.closeCropper();
        },
        applyCrop() {
            if (!this.cropper) return;
            const canvas = this.cropper.getCroppedCanvas({
                maxWidth: 2000,
                maxHeight: 2000,
                fillColor: '#ffffff',
                imageSmoothingEnabled: true,
                imageSmoothingQuality: 'high',
            });
            const base = (this.sourceName || 'cover').replace(/\.[^.]+$/, '');
            const done = (blob, ext, type) => {
                const file = new File([blob], base + '-cropped.' + ext, { type });
                this.setInputFile(file);
                this.setPreview(URL.createObjectURL(blob), file.name + ' · ' + canvas.width + '×' + canvas.height);
                this.pendingFile = null;
                this.closeCropper();
            };
            canvas.toBlob((blob) => {
                if (blob && blob.type === 'image/webp') return done(blob, 'webp', 'image/webp');
                canvas.toBlob((jpg) => done(jpg, 'jpg', 'image/jpeg'), 'image/jpeg', 0.9);
            }, 'image/webp', 0.88);
        },
        bindCropControls() {
            const modal = document.getElementById('crop-modal');
            modal.querySelectorAll('[data-crop-cancel]').forEach(b => b.addEventListener('click', () => this.cancelCrop()));
            modal.addEventListener('click', (e) => { if (e.target === modal) this.cancelCrop(); });
            document.addEventListener('keydown', (e) => { if (e.key === 'Escape' && modal.classList.contains('is-open')) this.cancelCrop(); });
            document.getElementById('crop-apply').addEventListener('click', () => this.applyCrop());
            modal.querySelectorAll('[data-ratio]').forEach(btn => btn.addEventListener('click', () => {
                modal.querySelectorAll('[data-ratio]').forEach(b => b.classList.toggle('is-active', b === btn));
                this.ratio = parseFloat(btn.dataset.ratio);
                if (this.cropper) this.cropper.setAspectRatio(this.ratio);
            }));
            modal.querySelectorAll('[data-crop-action]').forEach(btn => btn.addEventListener('click', () => {
                if (!this.cropper) return;
                const a = btn.dataset.cropAction;
                if (a === 'zoomIn') this.cropper.zoom(0.1);
                if (a === 'zoomOut') this.cropper.zoom(-0.1);
                if (a === 'rotate') this.cropper.rotate(90);
                if (a === 'flip') { this.flipX = -(this.flipX || 1); this.cropper.scaleX(this.flipX); }
                if (a === 'reset') { this.flipX = 1; this.cropper.reset(); }
            }));
        },
        clearImage() {
            document.getElementById('cover-preview-img').src = '';
            document.getElementById('cover-preview-wrap').classList.add('hidden');
            document.getElementById('cover-placeholder').classList.remove('hidden');
            document.getElementById('cover-file-input').value = '';
            this.sourceUrl = null;
            this.pendingFile = null;
            if (window.lucide) window.lucide.createIcons();
        }
    };
}

(function () {
    const hiddenTA = document.getElementById('blog-body');
    const csrf = document.querySelector('meta[name="csrf-token"]')?.content
        || document.querySelector('input[name="_token"]')?.value || '';
    let editor = null;
    const editorText = () => {
        if (editor && editor.initialized) return editor.getContent({ format: 'text' }).trim();
        return new DOMParser().parseFromString(hiddenTA.value, 'text/html').body.textContent.trim();
    };

    tinymce.init({
        selector: '#blog-body',
        license_key: 'gpl',
        height: 620,
        menubar: 'edit view insert format table tools',
        plugins: 'advlist autolink lists link image charmap preview anchor searchreplace visualblocks code fullscreen insertdatetime media table wordcount codesample autoresize quickbars',
        toolbar: 'undo redo | blocks | bold italic underline strikethrough | forecolor backcolor | bullist numlist outdent indent | alignleft aligncenter alignright | link image media table codesample blockquote | removeformat code fullscreen preview',
        toolbar_sticky: true,
        toolbar_mode: 'sliding',
        min_height: 520,
        max_height: 1100,
        autoresize_bottom_margin: 40,
        block_formats: 'Paragraph=p; Heading 2=h2; Heading 3=h3; Heading 4=h4; Quote=blockquote; Code=pre',
        quickbars_selection_toolbar: 'bold italic | quicklink h2 h3 blockquote',
        quickbars_insert_toolbar: false,
        text_patterns: [
            { start: '#', format: 'h2', trigger: 'space' },
            { start: '##', format: 'h2', trigger: 'space' },
            { start: '###', format: 'h3', trigger: 'space' },
            { start: '####', format: 'h4', trigger: 'space' },
            { start: '>', format: 'blockquote', trigger: 'space' },
            { start: '-', cmd: 'InsertUnorderedList', trigger: 'space' },
            { start: '*', cmd: 'InsertUnorderedList', trigger: 'space' },
            { start: '1.', cmd: 'InsertOrderedList', trigger: 'space' },
            { start: '---', replacement: '<hr/>' },
            { start: '**', end: '**', format: 'bold' },
            { start: '*', end: '*', format: 'italic' },
            { start: '`', end: '`', format: 'code' },
        ],
        branding: false,
        promotion: false,
        statusbar: true,
        elementpath: false,
        placeholder: 'Write your article here…',
        convert_urls: false,
        entity_encoding: 'raw',
        image_caption: true,
        image_advtab: false,
        image_dimensions: false,
        automatic_uploads: true,
        paste_data_images: true,
        images_file_types: 'jpeg,jpg,png,webp,gif',
        images_upload_handler: (blobInfo, progress) => new Promise((resolve, reject) => {
            const fd = new FormData();
            fd.append('file', blobInfo.blob(), blobInfo.filename());
            fetch(@json(route('admin.blog.upload-image')), {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' },
                body: fd,
                credentials: 'same-origin',
            })
            .then(r => r.ok ? r.json() : r.json().then(j => Promise.reject(j.message || ('Upload failed (' + r.status + ')'))))
            .then(j => resolve(j.location))
            .catch(err => reject({ message: String(err), remove: true }));
        }),
        content_style: `
            body { font-family: Inter, system-ui, -apple-system, Segoe UI, sans-serif; font-size: 16px; line-height: 1.8; color: #1e293b; max-width: 760px; margin: 24px auto; padding: 0 20px; }
            h2 { font-size: 1.6rem; font-weight: 800; color: #0b1f44; margin: 1.6em 0 .5em; letter-spacing: -.01em; }
            h3 { font-size: 1.25rem; font-weight: 700; color: #0b1f44; margin: 1.4em 0 .4em; }
            h4 { font-size: 1.05rem; font-weight: 700; color: #0b1f44; }
            a { color: #0052a3; }
            blockquote { border-left: 4px solid #0052a3; background: #f1f6fd; margin: 1.2em 0; padding: .8em 1.2em; color: #334155; }
            img { max-width: 100%; height: auto; border-radius: 8px; }
            figure.image { margin: 1.5em 0; text-align: center; }
            figure.image figcaption { font-size: .85rem; color: #64748b; margin-top: .5em; }
            table { border-collapse: collapse; width: 100%; }
            table td, table th { border: 1px solid #e2e8f0; padding: .5rem .75rem; }
            pre { background: #0f172a; color: #e2e8f0; padding: 1rem; border-radius: 8px; }
        `,
        setup: (ed) => {
            editor = ed;
            ed.on('input change keyup SetContent', () => { ed.save(); updateSEO(); });
            ed.on('focus', () => document.getElementById('editor-wrap').classList.remove('has-error'));
        },
    });

    /* ── Validate on submit ── */
    const form = hiddenTA.closest('form');
    if (form) {
        form.addEventListener('submit', function (e) {
            if (editor) editor.save();
            const wrap = document.getElementById('editor-wrap');
            if (!editorText()) {
                e.preventDefault();
                wrap.classList.add('has-error');
                if (editor) editor.focus();
                wrap.scrollIntoView({ behavior: 'smooth', block: 'center' });
                return;
            }
            if (editor && editor.getBody().querySelector('img[src^="blob:"], img[src^="data:"]')) {
                e.preventDefault();
                alert('An image is still uploading. Please wait a moment and try again.');
            }
        });
    }

    /* ── Slug: auto-generate on create, live preview on edit ── */
    (function () {
        const slugInput   = document.getElementById('post-slug');
        const slugPreview = document.getElementById('slug-preview');
        const titleInput  = document.getElementById('post-title');

        function slugify(text) {
            return text.toLowerCase()
                .replace(/[^a-z0-9\s-]/g, '')
                .trim()
                .replace(/[\s]+/g, '-')
                .replace(/-+/g, '-')
                .replace(/^-+|-+$/g, '');
        }

        @if(!$post->exists)
        // Create mode: auto-fill slug from title unless manually edited
        let slugTouched = false;
        if (slugInput) {
            slugInput.addEventListener('input', function () {
                slugTouched = true;
                if (slugPreview) slugPreview.textContent = this.value || '…';
            });
        }
        if (titleInput && slugInput) {
            titleInput.addEventListener('input', function () {
                if (!slugTouched) {
                    const s = slugify(this.value);
                    slugInput.value = s;
                    if (slugPreview) slugPreview.textContent = s || '…';
                }
            });
        }
        @else
        // Edit mode: just keep preview in sync
        if (slugInput && slugPreview) {
            slugInput.addEventListener('input', function () {
                slugPreview.textContent = slugify(this.value) || '…';
            });
        }
        @endif
    })();

    /* ── SEO counters + live SERP preview ── */
    const metaTitle = document.getElementById('meta-title');
    const metaDesc  = document.getElementById('meta-desc');
    const postTitle = document.getElementById('post-title');

    function colourClass(val, warn, over) {
        return val > over ? 'seo-count-over' : val > warn ? 'seo-count-warn' : 'seo-count-ok';
    }

    function updateSEO() {
        const tVal = metaTitle.value.trim();
        const dVal = metaDesc.value.trim();

        const tc = document.getElementById('meta-title-count');
        const dc = document.getElementById('meta-desc-count');
        tc.textContent = tVal.length;
        dc.textContent = dVal.length;
        tc.className = colourClass(tVal.length, 50, 60) + ' font-semibold';
        dc.className = colourClass(dVal.length, 140, 155) + ' font-semibold';

        document.getElementById('serp-title').textContent =
            tVal || (postTitle ? postTitle.value.trim() : '') || 'Post title…';
        document.getElementById('serp-desc').textContent =
            dVal || editorText().slice(0, 160) || 'Meta description will appear here…';
    }

    if (metaTitle) metaTitle.addEventListener('input', updateSEO);
    if (metaDesc)  metaDesc.addEventListener('input',  updateSEO);
    if (postTitle) postTitle.addEventListener('input', updateSEO);
    updateSEO();
})();
</script>
