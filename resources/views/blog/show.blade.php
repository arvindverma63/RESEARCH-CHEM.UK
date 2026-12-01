@extends('layouts.app')

@section('title', ($post->meta_title ?: $post->title) . ' — ResearchChem.uk Blog')
@section('meta_description', $post->meta_description ?: $post->excerpt)
@section('canonical', route('blog.show', $post->slug))
@section('og_type', 'article')
@section('og_title', $post->title)
@if($post->cover_image)
@section('og_image', $post->cover_url)
@endif

@push('head')
<style>
    /* ── Overflow fix: all Quill-generated content stays inside its column ── */
    .blog-body {
        /* Prevent any child from blowing out the column */
        overflow-x: hidden;
        word-break: break-word;
        overflow-wrap: break-word;
    }
    /* Code blocks & pre: scroll horizontally inside their own box, never the page */
    .blog-body pre,
    .blog-body code {
        white-space: pre-wrap;
        overflow-x: auto;
        max-width: 100%;
        display: block;
        word-break: break-all;
    }
    /* Tables: scroll inside a wrapper, not the page */
    .blog-body table {
        display: block;
        overflow-x: auto;
        max-width: 100%;
        border-collapse: collapse;
    }
    /* Images & iframes never wider than their container */
    .blog-body img,
    .blog-body iframe,
    .blog-body video,
    .blog-body embed {
        max-width: 100% !important;
        height: auto;
    }
    /* Quill blockquote */
    .blog-body blockquote {
        border-left: 3px solid #0052a3;
        margin-left: 0;
        padding-left: 1.25rem;
        color: #475569;
        font-style: italic;
    }
    /* Headings */
    .blog-body h1,.blog-body h2,.blog-body h3,
    .blog-body h4,.blog-body h5,.blog-body h6 {
        font-family: var(--font-heading);
        font-weight: 800;
        letter-spacing: -0.02em;
        line-height: 1.25;
        margin: 1.6em 0 0.6em;
        color: #0b1f44;
    }
    .blog-body h1 { font-size: 2rem; }
    .blog-body h2 { font-size: 1.5rem; }
    .blog-body h3 { font-size: 1.2rem; }
    .blog-body h4 { font-size: 1rem; }
    .blog-body p  { margin: 0.9em 0; color: #334155; line-height: 1.8; font-size: 1rem; }
    .blog-body a  { color: #0052a3; text-decoration: underline; }
    .blog-body ul,.blog-body ol { padding-left: 1.6rem; margin: 0.8em 0; }
    .blog-body li { margin: 0.3em 0; color: #334155; }
    .blog-body code:not(pre code) {
        background: #eff6ff; color: #1d4ed8;
        padding: 0.1em 0.4em; border-radius: 4px;
        font-size: 0.88em;
    }
    .blog-body pre {
        background: #0f172a; color: #e2e8f0;
        padding: 1rem 1.25rem; border-radius: 0.5rem;
        font-size: 0.85rem; line-height: 1.65;
        margin: 1.2em 0;
    }
    .blog-body table th { background: #f1f5f9; font-weight: 700; }
    .blog-body table th,
    .blog-body table td {
        border: 1px solid #e2e8f0;
        padding: 0.5rem 0.75rem;
        text-align: left;
        font-size: 0.9rem;
    }
    .blog-body table tr:nth-child(even) td { background: #f8fafc; }

    /* ── Comments ── */
    .comment-avatar {
        width: 36px; height: 36px;
        border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        font-weight: 700; font-size: 0.85rem;
        color: #fff;
        flex-shrink: 0;
    }
</style>
@endpush

@section('content')

{{-- ══════════════════════════════
     TITLE HERO — full-width banner with image or gradient fallback
══════════════════════════════ --}}
<div class="relative overflow-hidden" style="min-height:420px; display:flex; flex-direction:column; justify-content:flex-end;">

    {{-- Background: cover image or blue gradient --}}
    @if($post->cover_image)
        <img src="{{ $post->cover_url }}"
             alt="{{ $post->title }}"
             class="absolute inset-0 w-full h-full object-cover"
             style="z-index:0;">
    @else
        <div class="absolute inset-0" style="background:linear-gradient(135deg,#003d7a 0%,#0052a3 55%,#0369c0 100%); z-index:0;">
            {{-- subtle grid pattern --}}
            <div class="absolute inset-0 opacity-10"
                 style="background-image:linear-gradient(rgba(255,255,255,.2) 1px,transparent 1px),linear-gradient(90deg,rgba(255,255,255,.2) 1px,transparent 1px); background-size:40px 40px;"></div>
        </div>
    @endif

    {{-- Dark gradient overlay so text is always readable --}}
    <div class="absolute inset-0" style="background:linear-gradient(to top, rgba(5,15,35,0.88) 0%, rgba(5,15,35,0.55) 50%, rgba(5,15,35,0.15) 100%); z-index:1;"></div>

    {{-- Content on top of image --}}
    <div class="relative z-10 max-w-4xl mx-auto w-full px-4 sm:px-6 lg:px-8 pb-10 pt-24">

        {{-- Breadcrumb --}}
        <nav class="flex items-center gap-2 text-xs text-white/60 mb-5" style="font-family:var(--font-heading);">
            <a href="{{ route('home') }}" class="hover:text-white transition-colors font-semibold">Home</a>
            <span>/</span>
            <a href="{{ route('blog.index') }}" class="hover:text-white transition-colors font-semibold">Blog</a>
            <span>/</span>
            <span class="text-white/80 truncate">{{ Str::limit($post->title, 40) }}</span>
        </nav>

        {{-- Category + meta chips --}}
        <div class="flex flex-wrap items-center gap-2 mb-4">
            <span class="text-[0.6rem] font-bold uppercase tracking-widest bg-white/20 backdrop-blur-sm text-white border border-white/30 px-2.5 py-1 rounded-full">
                {{ $post->category }}
            </span>
            <span class="text-xs text-white/70">{{ $post->reading_time }} min read</span>
            @if($post->published_at)
                <span class="text-xs text-white/70">· {{ $post->published_at->format('d F Y') }}</span>
            @endif
            <span class="text-xs text-white/70">· {{ $post->approvedComments->count() }} comment{{ $post->approvedComments->count() !== 1 ? 's' : '' }}</span>
        </div>

        {{-- Title --}}
        <h1 class="text-3xl sm:text-4xl lg:text-5xl font-black leading-tight text-white mb-4"
            style="font-family:var(--font-heading); letter-spacing:-0.02em; text-shadow:0 2px 12px rgba(0,0,0,.4);">
            {{ $post->title }}
        </h1>

        @if($post->excerpt)
            <p class="text-base sm:text-lg text-white/75 leading-relaxed max-w-2xl">{{ $post->excerpt }}</p>
        @endif

        {{-- Author row --}}
        <div class="flex items-center gap-2.5 mt-5">
            <div class="w-8 h-8 rounded-full flex items-center justify-center text-xs font-bold text-white shrink-0"
                 style="background:rgba(255,255,255,0.25); border:1.5px solid rgba(255,255,255,0.4);">
                {{ strtoupper(mb_substr($post->author, 0, 1)) }}
            </div>
            <span class="text-sm font-semibold text-white/80">{{ $post->author }}</span>
        </div>
    </div>
</div>

<article class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

    {{-- Body – overflow-safe. $body is pre-processed by BlogController (markdown → HTML) --}}
    <div class="blog-body">
        {!! $body !!}
    </div>

    {{-- Footer --}}
    <div class="mt-10 pt-6 border-t border-slate-200 flex items-center justify-between flex-wrap gap-4">
        <span class="text-xs text-slate-400">For research use only &mdash; not for human or veterinary use.</span>
        <a href="{{ route('blog.index') }}"
           class="inline-flex items-center gap-1.5 text-xs font-bold text-blue-700 hover:underline">
            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
            Back to Blog
        </a>
    </div>
</article>

{{-- ══════════════════════════════
     COMMENTS SECTION
══════════════════════════════ --}}
<section class="border-t border-slate-200 bg-slate-50">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">

        <h2 class="text-xl font-bold text-slate-900 mb-8" style="font-family:var(--font-heading);">
            Comments
            @if($post->approvedComments->count())
                <span class="text-slate-400 font-normal text-base">({{ $post->approvedComments->count() }})</span>
            @endif
        </h2>

        {{-- Success flash --}}
        @if(session('comment_success'))
            <div class="mb-6 flex items-start gap-3 rounded-xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-sm text-emerald-800">
                <svg class="w-5 h-5 mt-0.5 shrink-0 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                {{ session('comment_success') }}
            </div>
        @endif

        {{-- Approved comments list --}}
        @if($post->approvedComments->count())
            <div class="space-y-5 mb-10">
                @foreach($post->approvedComments as $comment)
                    @php
                        $colors = ['#0052a3','#059669','#7c3aed','#b45309','#be123c'];
                        $color  = $colors[crc32($comment->name) % count($colors)];
                        $initials = strtoupper(mb_substr($comment->name, 0, 1));
                    @endphp
                    <div class="flex gap-4">
                        <div class="comment-avatar shrink-0" style="background:{{ $color }};">{{ $initials }}</div>
                        <div class="flex-1 min-w-0">
                            <div class="bg-white border border-slate-200 rounded-xl px-5 py-4 shadow-xs">
                                <div class="flex items-center justify-between flex-wrap gap-2 mb-2">
                                    <span class="font-semibold text-sm text-slate-900">{{ $comment->name }}</span>
                                    <span class="text-xs text-slate-400">{{ $comment->created_at->diffForHumans() }}</span>
                                </div>
                                <p class="text-sm text-slate-700 leading-relaxed whitespace-pre-line">{{ $comment->body }}</p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="mb-10 text-center py-10 border border-dashed border-slate-300 rounded-xl bg-white">
                <svg class="w-8 h-8 mx-auto mb-2 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                <p class="text-sm text-slate-400">No comments yet. Be the first to leave one.</p>
            </div>
        @endif

        {{-- Comment form --}}
        <div class="bg-white border border-slate-200 rounded-2xl shadow-xs p-6 sm:p-8">
            <h3 class="text-base font-bold text-slate-900 mb-5" style="font-family:var(--font-heading);">Leave a Comment</h3>

            @if($errors->any())
                <div class="mb-5 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('blog.comments.store', $post->slug) }}" method="POST" class="space-y-4">
                @csrf

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                            Name <span class="text-rose-500">*</span>
                        </label>
                        <input type="text" name="name" value="{{ old('name') }}" required maxlength="100"
                               autocomplete="name"
                               class="w-full rounded-lg border px-3.5 py-2.5 text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('name') border-red-400 bg-red-50 @else border-slate-300 @enderror">
                        @error('name')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                            Email <span class="text-rose-500">*</span>
                            <span class="text-slate-400 font-normal normal-case">(not published)</span>
                        </label>
                        <input type="email" name="email" value="{{ old('email') }}" required maxlength="255"
                               autocomplete="email"
                               class="w-full rounded-lg border px-3.5 py-2.5 text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('email') border-red-400 bg-red-50 @else border-slate-300 @enderror">
                        @error('email')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                        Comment <span class="text-rose-500">*</span>
                    </label>
                    <textarea name="body" rows="5" required maxlength="2000"
                              placeholder="Share your thoughts…"
                              class="w-full rounded-lg border px-3.5 py-2.5 text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent resize-none @error('body') border-red-400 bg-red-50 @else border-slate-300 @enderror">{{ old('body') }}</textarea>
                    @error('body')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                    <p class="mt-1 text-xs text-slate-400">Max 2,000 characters. Comments are moderated before appearing.</p>
                </div>

                <button type="submit"
                        class="inline-flex items-center gap-2 px-6 py-2.5 rounded-lg text-sm font-semibold text-white shadow-sm transition hover:opacity-90"
                        style="background-color:#0052a3;">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
                    Submit Comment
                </button>
            </form>
        </div>

    </div>
</section>

{{-- Related Posts --}}
@if($related->isNotEmpty())
<div class="bg-white border-t border-slate-200">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <h2 class="text-base font-bold text-slate-800 mb-6" style="font-family:var(--font-heading);">Related Articles</h2>
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
            @foreach($related as $r)
                <a href="{{ route('blog.show', $r->slug) }}"
                   class="bg-white rounded-xl border border-slate-200 shadow-xs p-5 hover:shadow-md transition-shadow flex flex-col gap-2">
                    <span class="text-[0.6rem] font-bold uppercase tracking-widest text-blue-700">{{ $r->category }}</span>
                    <span class="font-bold text-slate-900 text-sm leading-snug" style="font-family:var(--font-heading);">{{ $r->title }}</span>
                    <span class="text-xs text-slate-400 mt-auto">{{ $r->published_at ? $r->published_at->format('d M Y') : '' }}</span>
                </a>
            @endforeach
        </div>
    </div>
</div>
@endif

@endsection
