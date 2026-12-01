{{-- Shared form fields for create & edit blog post --}}
@php $post ??= new \App\Models\BlogPost; @endphp

{{-- ── Quill CSS ── --}}
<link href="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.snow.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/katex@0.16.9/dist/katex.min.css">
<style>
    /* ── Quill Editor ── */
    #quill-editor-wrap {
        border: 1px solid #cbd5e1;
        border-radius: 0.5rem;
        overflow: hidden;
        background: #fff;
    }
    #quill-editor-wrap:focus-within {
        outline: none;
        box-shadow: 0 0 0 3px rgba(59,130,246,.25);
        border-color: #3b82f6;
    }
    #quill-editor-wrap.has-error {
        border-color: #f87171;
        box-shadow: 0 0 0 3px rgba(248,113,113,.2);
    }
    .ql-toolbar.ql-snow {
        border: none;
        border-bottom: 1px solid #e2e8f0;
        background: #f8fafc;
        padding: 8px 10px;
        flex-wrap: wrap;
    }
    .ql-container.ql-snow {
        border: none;
        font-size: 0.95rem;
        font-family: inherit;
        min-height: 400px;
    }
    .ql-editor {
        min-height: 400px;
        padding: 16px 20px;
        line-height: 1.75;
        color: #1e293b;
    }
    .ql-editor.ql-blank::before {
        color: #94a3b8;
        font-style: italic;
        font-size: 0.9rem;
    }
    .ql-toolbar .ql-formats { margin-right: 10px; }
    .ql-snow .ql-picker-label { font-size: 0.78rem; }
    #quill-wordcount {
        font-size: 0.65rem;
        color: #94a3b8;
        padding: 4px 12px;
        background: #f8fafc;
        border-top: 1px solid #e2e8f0;
        text-align: right;
        font-family: 'JetBrains Mono', monospace;
    }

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
        height: 180px;
        object-fit: cover;
        border-radius: 0.5rem;
        display: block;
    }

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

            {{-- Body – Quill editor --}}
            <div>
                <label class="field-label">
                    Body <span class="text-rose-500 normal-case font-normal">*</span>
                </label>

                <textarea name="body" id="blog-body" class="hidden">{{ old('body', $post->body) }}</textarea>

                <div id="quill-editor-wrap" class="{{ $errors->has('body') ? 'has-error' : '' }}">
                    <div id="quill-toolbar">
                        <span class="ql-formats">
                            <select class="ql-header">
                                <option value="1">Heading 1</option>
                                <option value="2">Heading 2</option>
                                <option value="3">Heading 3</option>
                                <option value="4">Heading 4</option>
                                <option selected>Normal</option>
                            </select>
                        </span>
                        <span class="ql-formats">
                            <select class="ql-font">
                                <option selected>Default</option>
                                <option value="serif">Serif</option>
                                <option value="monospace">Monospace</option>
                            </select>
                        </span>
                        <span class="ql-formats">
                            <select class="ql-size">
                                <option value="small">Small</option>
                                <option selected>Normal</option>
                                <option value="large">Large</option>
                                <option value="huge">Huge</option>
                            </select>
                        </span>
                        <span class="ql-formats">
                            <button class="ql-bold"></button>
                            <button class="ql-italic"></button>
                            <button class="ql-underline"></button>
                            <button class="ql-strike"></button>
                        </span>
                        <span class="ql-formats">
                            <select class="ql-color"></select>
                            <select class="ql-background"></select>
                        </span>
                        <span class="ql-formats">
                            <button class="ql-script" value="sub"></button>
                            <button class="ql-script" value="super"></button>
                        </span>
                        <span class="ql-formats">
                            <button class="ql-list" value="ordered"></button>
                            <button class="ql-list" value="bullet"></button>
                            <button class="ql-list" value="check"></button>
                        </span>
                        <span class="ql-formats">
                            <button class="ql-indent" value="-1"></button>
                            <button class="ql-indent" value="+1"></button>
                        </span>
                        <span class="ql-formats">
                            <select class="ql-align"></select>
                        </span>
                        <span class="ql-formats">
                            <button class="ql-blockquote"></button>
                            <button class="ql-code-block"></button>
                            <button class="ql-code"></button>
                        </span>
                        <span class="ql-formats">
                            <button class="ql-link"></button>
                            <button class="ql-image"></button>
                            <button class="ql-video"></button>
                            <button class="ql-formula"></button>
                        </span>
                        <span class="ql-formats">
                            <button class="ql-clean"></button>
                        </span>
                    </div>
                    <div id="quill-editor"></div>
                    <div id="quill-wordcount">0 words · 0 characters</div>
                </div>

                @error('body')
                    <p class="mt-1.5 text-xs text-red-600 flex items-center gap-1">
                        <i data-lucide="alert-circle" class="w-3 h-3"></i>{{ $message }}
                    </p>
                @enderror

                {{-- Size warning (shown via JS when content > 4 MB) --}}
                <div id="body-size-warning" class="hidden mt-2 flex items-start gap-2 rounded-lg border border-amber-300 bg-amber-50 px-3.5 py-2.5 text-xs text-amber-800">
                    <i data-lucide="alert-triangle" class="w-3.5 h-3.5 mt-0.5 shrink-0 text-amber-600"></i>
                    <span>Content size is <strong data-size></strong> — images pasted directly into the editor embed as base64 and cause 500 errors on upload. Use the <strong>Cover Image</strong> uploader for images instead of pasting them here.</span>
                </div>

                <p class="mt-1.5 text-xs text-slate-400">Rich HTML is saved. Paste from Word or Docs — formatting is preserved. Do not paste images directly into the editor.</p>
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
                    <p id="cover-filename" class="mt-2 text-xs text-slate-500 text-center truncate px-2"></p>
                </div>

                {{-- Placeholder (shown when no image) --}}
                <div id="cover-placeholder" class="py-8 text-center px-4 pointer-events-none">
                    <div class="w-12 h-12 rounded-full bg-blue-50 flex items-center justify-center mx-auto mb-3">
                        <i data-lucide="upload-cloud" class="w-6 h-6" style="color:#0052a3;"></i>
                    </div>
                    <p class="text-sm font-semibold text-slate-700 mb-1">Click or drag to upload</p>
                    <p class="text-xs text-slate-400">PNG, JPG, WebP — max 3 MB</p>
                    <p class="text-xs text-slate-400">Recommended 1200 × 630 px</p>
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

{{-- ── Quill + KaTeX JS ── --}}
<script src="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.js"></script>
<script src="https://cdn.jsdelivr.net/npm/katex@0.16.9/dist/katex.min.js"></script>

<script>
/* ── Cover image drag-and-drop uploader (Alpine component) ── */
function coverUploader() {
    return {
        init() {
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
                img.src = '{{ $post->cover_url }}';
                document.getElementById('cover-filename').textContent = '{{ basename($post->cover_image) }}';
                wrap.classList.remove('hidden');
                ph.classList.add('hidden');
            }
            @endif
        },
        handleFile(file) {
            if (!file || !file.type.startsWith('image/')) return;
            if (file.size > 3 * 1024 * 1024) {
                alert('Image is too large. Maximum size is 3 MB.');
                return;
            }
            const reader = new FileReader();
            reader.onload = (e) => {
                document.getElementById('cover-preview-img').src = e.target.result;
                document.getElementById('cover-filename').textContent = file.name;
                document.getElementById('cover-preview-wrap').classList.remove('hidden');
                document.getElementById('cover-placeholder').classList.add('hidden');

                // Transfer file to real input
                const dt = new DataTransfer();
                dt.items.add(file);
                document.getElementById('cover-file-input').files = dt.files;

                if (window.lucide) window.lucide.createIcons();
            };
            reader.readAsDataURL(file);
        },
        clearImage() {
            document.getElementById('cover-preview-img').src = '';
            document.getElementById('cover-preview-wrap').classList.add('hidden');
            document.getElementById('cover-placeholder').classList.remove('hidden');
            document.getElementById('cover-file-input').value = '';
            if (window.lucide) window.lucide.createIcons();
        }
    };
}

(function () {
    /* ── Init Quill ── */
    const quill = new Quill('#quill-editor', {
        theme: 'snow',
        modules: {
            toolbar: '#quill-toolbar',
            history: { delay: 1000, maxStack: 200 },
        },
        placeholder: 'Write your article here…',
        bounds: '#quill-editor-wrap',
    });

    /* ── Seed from hidden textarea ── */
    const hiddenTA = document.getElementById('blog-body');
    const initial  = hiddenTA.value.trim();
    if (initial) quill.clipboard.dangerouslyPasteHTML(initial);

    /* ── Sync hidden textarea ── */
    function syncBody() {
        hiddenTA.value = quill.getSemanticHTML
            ? quill.getSemanticHTML()
            : quill.root.innerHTML;
    }
    quill.on('text-change', syncBody);

    /* ── Word / char count ── */
    const wordBar = document.getElementById('quill-wordcount');
    quill.on('text-change', function () {
        const text  = quill.getText().trim();
        const words = text ? text.split(/\s+/).filter(Boolean).length : 0;
        const chars = text.length;
        wordBar.textContent = words + ' word' + (words !== 1 ? 's' : '') + ' · ' + chars + ' character' + (chars !== 1 ? 's' : '');
    });

    /* ── Warn when body is very large (embedded base64 images) ── */
    const bodySizeWarn = document.getElementById('body-size-warning');
    function checkBodySize() {
        const bytes = new Blob([hiddenTA.value]).size;
        const mb    = bytes / 1024 / 1024;
        if (bodySizeWarn) {
            bodySizeWarn.classList.toggle('hidden', mb < 4);
            bodySizeWarn.querySelector('[data-size]').textContent = mb.toFixed(1) + ' MB';
        }
    }
    quill.on('text-change', function() { syncBody(); checkBodySize(); });

    /* ── Validate on submit ── */
    const form = hiddenTA.closest('form');
    if (form) {
        form.addEventListener('submit', function (e) {
            syncBody();
            const plain = quill.getText().trim();
            const wrap  = document.getElementById('quill-editor-wrap');
            if (!plain) {
                e.preventDefault();
                wrap.classList.add('has-error');
                quill.focus();
                wrap.scrollIntoView({ behavior: 'smooth', block: 'center' });
                return;
            }
            wrap.classList.remove('has-error');
            // Block submit if content exceeds 10 MB
            const bytes = new Blob([hiddenTA.value]).size;
            if (bytes > 10 * 1024 * 1024) {
                e.preventDefault();
                alert('Your post content is ' + (bytes/1024/1024).toFixed(1) + ' MB — too large to upload. Remove any images pasted directly into the editor and use the cover image uploader instead.');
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
            dVal || quill.getText().trim().slice(0, 160) || 'Meta description will appear here…';
    }

    if (metaTitle) metaTitle.addEventListener('input', updateSEO);
    if (metaDesc)  metaDesc.addEventListener('input',  updateSEO);
    if (postTitle) postTitle.addEventListener('input', updateSEO);
    quill.on('text-change', updateSEO);
    updateSEO();

    window.addEventListener('beforeunload', syncBody);
})();
</script>
