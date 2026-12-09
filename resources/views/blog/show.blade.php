@extends('layouts.app')

@php
    // Brand suffix only when the whole title stays within ~60 characters (long post titles are shown as-is).
    $postTitle = $post->meta_title ?: $post->title;
    $postPageTitle = mb_strlen($postTitle) + 19 <= 60 ? $postTitle . ' | Research-Chem.uk' : $postTitle;
    // Meta description: the admin field if set; otherwise the excerpt, extended when it is too short for search results.
    $postDescription = $post->meta_description ?: trim((string) $post->excerpt);
    if (!$post->meta_description && mb_strlen($postDescription) < 110) {
        $postDescription = rtrim($postDescription, '. ') . '. A research article from the Research-Chem.uk blog.';
    }
@endphp
@section('title', $postPageTitle)
@section('meta_description', $postDescription)

@section('json_ld')
@php
    $postSchema = [
        '@context' => 'https://schema.org',
        '@graph' => [
            array_filter([
                '@type' => 'BlogPosting',
                '@id' => route('blog.show', $post->slug) . '#article',
                'headline' => $post->title,
                'description' => $postDescription,
                'url' => route('blog.show', $post->slug),
                'mainEntityOfPage' => route('blog.show', $post->slug),
                'image' => $post->cover_image ? $post->cover_url : null,
                'datePublished' => optional($post->published_at ?? $post->created_at)->toAtomString(),
                'dateModified' => optional($post->updated_at)->toAtomString(),
                'author' => $post->author
                    ? ['@type' => 'Person', 'name' => $post->author]
                    : ['@id' => url('/') . '/#organization'],
                'publisher' => ['@id' => url('/') . '/#organization'],
                'isPartOf' => ['@id' => url('/') . '/#website'],
            ]),
            [
                '@type' => 'BreadcrumbList',
                'itemListElement' => [
                    ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => url('/')],
                    ['@type' => 'ListItem', 'position' => 2, 'name' => 'Blog', 'item' => route('blog.index')],
                    ['@type' => 'ListItem', 'position' => 3, 'name' => $post->title, 'item' => route('blog.show', $post->slug)],
                ],
            ],
        ],
    ];
@endphp
<script type="application/ld+json">
@json($postSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_PRETTY_PRINT)
</script>
@endsection
@section('canonical', route('blog.show', $post->slug))
@section('og_type', 'article')
@section('og_title', $post->title)
@if($post->cover_image)
@section('og_image', $post->cover_url)
@endif


@push('head')
<style>
    /* ── Reading progress ── */
    .bp-progress { position: fixed; top: 0; left: 0; height: 3px; width: 0; background: linear-gradient(90deg, #0052a3, #3b8beb); z-index: 60; transition: width .1s linear; }

    /* ── Header ── */
    .bp-head { background: linear-gradient(180deg, #f4f8fd 0%, #ffffff 100%); border-bottom: 1px solid #eef2f7; }
    .bp-head-inner { max-width: 820px; margin: 0 auto; padding: 44px 20px 36px; text-align: center; }
    .bp-crumb { display: flex; justify-content: center; flex-wrap: wrap; gap: 8px; font-size: .75rem; font-weight: 600; color: #64748b; margin-bottom: 22px; }
    .bp-crumb a { color: #64748b; text-decoration: none; }
    .bp-crumb a:hover { color: #0052a3; }
    .bp-cat { display: inline-block; font-size: .66rem; font-weight: 800; letter-spacing: .14em; text-transform: uppercase; color: #0052a3; background: #e6effa; padding: 5px 12px; border-radius: 999px; text-decoration: none; }
    .bp-title { font-family: var(--font-heading); font-size: clamp(1.9rem, 4.6vw, 3rem); font-weight: 900; letter-spacing: -.025em; line-height: 1.12; color: #0b1f44; margin: 18px 0 16px; }
    .bp-lead { font-size: clamp(1rem, 1.6vw, 1.18rem); line-height: 1.65; color: #475569; margin: 0 auto 26px; max-width: 680px; }
    .bp-byline { display: inline-flex; align-items: center; flex-wrap: wrap; justify-content: center; gap: 10px; font-size: .85rem; color: #64748b; }
    .bp-avatar { width: 38px; height: 38px; border-radius: 50%; background: linear-gradient(135deg, #0052a3, #003d7a); color: #fff; font-weight: 800; font-size: .85rem; display: flex; align-items: center; justify-content: center; }
    .bp-dot { width: 3px; height: 3px; border-radius: 50%; background: #cbd5e1; }

    /* ── Cover ── */
    .bp-cover { max-width: 1040px; margin: 36px auto 0; padding: 0 20px; }
    .bp-cover img { width: 100%; max-height: 560px; object-fit: cover; border-radius: 16px; display: block; box-shadow: 0 24px 48px -20px rgba(15,23,42,.35); }

    /* ── Layout ── */
    .bp-layout { max-width: 1160px; margin: 0 auto; padding: 48px 20px 24px; display: grid; grid-template-columns: minmax(0, 1fr); gap: 48px; }
    @media (min-width: 1100px) { .bp-layout { grid-template-columns: 220px minmax(0, 720px) 1fr; } }
    .bp-aside { display: none; }
    @media (min-width: 1100px) { .bp-aside { display: block; } }
    .bp-aside-inner { position: sticky; top: 110px; max-height: calc(100vh - 130px); overflow-y: auto; overflow-x: hidden; scrollbar-width: thin; padding-right: 6px; }
    .bp-aside-label { font-size: .66rem; font-weight: 800; letter-spacing: .14em; text-transform: uppercase; color: #94a3b8; margin: 0 0 12px; }
    .bp-toc { list-style: none; padding: 0; margin: 0 0 32px; border-left: 2px solid #eef2f7; }
    .bp-toc a { display: block; padding: 6px 0 6px 14px; margin-left: -2px; border-left: 2px solid transparent; font-size: .82rem; line-height: 1.4; color: #64748b; text-decoration: none; transition: color .15s, border-color .15s; }
    .bp-toc a:hover { color: #0b1f44; }
    .bp-toc a.is-active { color: #0052a3; border-left-color: #0052a3; font-weight: 600; }
    .bp-toc .lvl-3 a { padding-left: 26px; font-size: .78rem; }
    .bp-share { display: flex; gap: 8px; }
    .bp-share a, .bp-share button { width: 36px; height: 36px; border-radius: 50%; border: 1px solid #e2e8f0; background: #fff; color: #475569; display: inline-flex; align-items: center; justify-content: center; cursor: pointer; transition: all .15s; text-decoration: none; }
    .bp-share a:hover, .bp-share button:hover { border-color: #0052a3; color: #0052a3; background: #f4f8fd; }

    /* ── Article body typography ── */
    .blog-body { overflow-wrap: break-word; word-break: break-word; font-size: 1.075rem; line-height: 1.85; color: #273449; }
    .blog-body > *:first-child { margin-top: 0; }
    .blog-body p { margin: 0 0 1.35em; }
    .blog-body h1, .blog-body h2, .blog-body h3, .blog-body h4 { font-family: var(--font-heading); color: #0b1f44; letter-spacing: -.015em; line-height: 1.25; scroll-margin-top: 110px; }
    .blog-body h1, .blog-body h2 { font-size: 1.7rem; font-weight: 800; margin: 2.1em 0 .7em; }
    .blog-body h3 { font-size: 1.32rem; font-weight: 800; margin: 1.8em 0 .6em; }
    .blog-body h4 { font-size: 1.1rem; font-weight: 700; margin: 1.6em 0 .5em; }
    .blog-body a { color: #0052a3; text-decoration: underline; text-decoration-thickness: 1px; text-underline-offset: 3px; }
    .blog-body a:hover { text-decoration-thickness: 2px; }
    .blog-body strong { color: #0b1f44; font-weight: 700; }
    .blog-body ul, .blog-body ol { margin: 0 0 1.4em; padding-left: 1.5em; }
    .blog-body ul { list-style: disc; }
    .blog-body ol { list-style: decimal; }
    .blog-body li { margin: .45em 0; padding-left: .25em; }
    .blog-body li::marker { color: #0052a3; }
    .blog-body blockquote { margin: 2em 0; padding: 1.1em 1.5em; border-left: 4px solid #0052a3; background: #f4f8fd; border-radius: 0 12px 12px 0; color: #334155; font-size: 1.1rem; font-style: italic; }
    .blog-body blockquote p:last-child { margin-bottom: 0; }
    .blog-body img, .blog-body video, .blog-body iframe { max-width: 100% !important; height: auto; border-radius: 12px; }
    .blog-body iframe { aspect-ratio: 16 / 9; width: 100%; height: auto; }
    .blog-body figure { margin: 2.2em 0; }
    .blog-body figure img { display: block; margin: 0 auto; }
    .blog-body figcaption { text-align: center; font-size: .85rem; color: #64748b; margin-top: .7em; }
    .blog-body hr { border: 0; height: 1px; background: #e2e8f0; margin: 2.5em 0; }
    .blog-body code { background: #eef4fc; color: #0b4a8f; padding: .12em .4em; border-radius: 5px; font-size: .88em; }
    .blog-body pre { background: #0f172a; color: #e2e8f0; padding: 1.1rem 1.3rem; border-radius: 12px; overflow-x: auto; font-size: .88rem; line-height: 1.7; margin: 1.8em 0; }
    .blog-body pre code { background: none; color: inherit; padding: 0; }
    .blog-body table { display: block; overflow-x: auto; width: 100%; border-collapse: collapse; margin: 1.8em 0; font-size: .92rem; }
    .blog-body th, .blog-body td { border: 1px solid #e2e8f0; padding: .65rem .85rem; text-align: left; }
    .blog-body th { background: #f4f8fd; color: #0b1f44; font-weight: 700; }
    .blog-body tr:nth-child(even) td { background: #fafcff; }

    /* ── Article footer ── */
    .bp-notice { margin-top: 48px; display: flex; gap: 14px; align-items: flex-start; padding: 18px 20px; border: 1px solid #fde68a; background: #fffbeb; border-radius: 12px; font-size: .85rem; line-height: 1.6; color: #78350f; }
    .bp-endbar { margin-top: 28px; padding-top: 24px; border-top: 1px solid #e2e8f0; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 16px; }
    .bp-back { display: inline-flex; align-items: center; gap: 6px; font-size: .85rem; font-weight: 700; color: #0052a3; text-decoration: none; }
    .bp-back:hover { text-decoration: underline; }

    /* ── Related ── */
    .bp-related { background: #f8fafc; border-top: 1px solid #e2e8f0; }
    .bp-related-inner { max-width: 1160px; margin: 0 auto; padding: 56px 20px; }
    .bp-sec-title { font-family: var(--font-heading); font-size: 1.4rem; font-weight: 900; letter-spacing: -.02em; color: #0b1f44; margin: 0 0 24px; }
    .bp-rgrid { display: grid; grid-template-columns: 1fr; gap: 24px; }
    @media (min-width: 720px) { .bp-rgrid { grid-template-columns: repeat(3, 1fr); } }
    .bp-rcard { background: #fff; border: 1px solid #e2e8f0; border-radius: 14px; overflow: hidden; text-decoration: none; display: flex; flex-direction: column; transition: box-shadow .2s, transform .2s; }
    .bp-rcard:hover { box-shadow: 0 16px 32px -14px rgba(15,23,42,.2); transform: translateY(-3px); }
    .bp-rthumb { aspect-ratio: 16 / 9; position: relative; overflow: hidden; background: linear-gradient(135deg, #003d7a, #0052a3); }
    .bp-rthumb img { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; }
    .bp-rthumb span { position: absolute; inset: 0; display: flex; align-items: center; justify-content: center; color: rgba(255,255,255,.85); font-family: var(--font-heading); font-weight: 900; text-transform: uppercase; letter-spacing: .05em; }
    .bp-rbody { padding: 18px; }
    .bp-rbody h3 { font-family: var(--font-heading); font-size: 1rem; font-weight: 800; line-height: 1.35; color: #0b1f44; margin: 8px 0 8px; }
    .bp-rmeta { font-size: .75rem; color: #64748b; }

    /* ── Comments ── */
    .bp-comments { max-width: 760px; margin: 0 auto; padding: 56px 20px 72px; }
    .comment-avatar { width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: .9rem; color: #fff; flex-shrink: 0; }
    .bp-input { width: 100%; border: 1px solid #cbd5e1; border-radius: 10px; padding: 11px 14px; font-size: .92rem; color: #0f172a; background: #fff; transition: border-color .15s, box-shadow .15s; }
    .bp-input:focus { outline: 0; border-color: #0052a3; box-shadow: 0 0 0 3px rgba(0,82,163,.15); }
    .bp-input.is-invalid { border-color: #f87171; background: #fef2f2; }
    .bp-label { display: block; font-size: .78rem; font-weight: 700; color: #334155; margin-bottom: 6px; }
    .bp-btn { display: inline-flex; align-items: center; gap: 8px; background: #0052a3; color: #fff; font-weight: 700; font-size: .9rem; padding: 12px 24px; border: 0; border-radius: 10px; cursor: pointer; transition: background .15s; }
    .bp-btn:hover { background: #003d7a; }
</style>
@endpush

@section('content')
@php
    $shareUrl   = urlencode(route('blog.show', $post->slug));
    $shareTitle = urlencode($post->title);
    $commentCount = $post->approvedComments->count();
@endphp

<div class="bp-progress" id="bp-progress" aria-hidden="true"></div>

{{-- ── Header ── --}}
<header class="bp-head">
    <div class="bp-head-inner">
        <nav class="bp-crumb" aria-label="Breadcrumb">
            <a href="{{ route('home') }}">Home</a><span>/</span>
            <a href="{{ route('blog.index') }}">Blog</a>
            @if($post->category)
                <span>/</span><a href="{{ route('blog.index', ['category' => $post->category]) }}">{{ $post->category }}</a>
            @endif
        </nav>

        @if($post->category)
            <a href="{{ route('blog.index', ['category' => $post->category]) }}" class="bp-cat">{{ $post->category }}</a>
        @endif

        <h1 class="bp-title">{{ $post->title }}</h1>

        @if($post->excerpt)
            <p class="bp-lead">{{ $post->excerpt }}</p>
        @endif

        <div class="bp-byline">
            <span class="bp-avatar">{{ strtoupper(mb_substr($post->author ?: 'R', 0, 1)) }}</span>
            <span style="font-weight:700; color:#0b1f44;">{{ $post->author }}</span>
            @if($post->published_at)
                <span class="bp-dot"></span>
                <time datetime="{{ $post->published_at->toDateString() }}">{{ $post->published_at->format('d F Y') }}</time>
            @endif
            <span class="bp-dot"></span>
            <span>{{ $post->reading_time }} min read</span>
            @if($commentCount)
                <span class="bp-dot"></span>
                <a href="#comments" style="color:#64748b; text-decoration:none;">{{ $commentCount }} {{ Str::plural('comment', $commentCount) }}</a>
            @endif
        </div>
    </div>
</header>

@if($post->cover_image)
    <div class="bp-cover">
        <img src="{{ $post->cover_url }}" alt="{{ $post->title }}" fetchpriority="high" onerror="this.parentElement.remove()">
    </div>
@endif

{{-- ── Article ── --}}
<div class="bp-layout">
    <aside class="bp-aside" aria-label="Table of contents">
        <div class="bp-aside-inner">
            <div id="bp-toc-wrap" style="display:none;">
                <p class="bp-aside-label">On this page</p>
                <ul class="bp-toc" id="bp-toc"></ul>
            </div>
            <p class="bp-aside-label">Share</p>
            <div class="bp-share">
                <a href="https://twitter.com/intent/tweet?url={{ $shareUrl }}&text={{ $shareTitle }}" target="_blank" rel="noopener" aria-label="Share on X">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
                </a>
                <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ $shareUrl }}" target="_blank" rel="noopener" aria-label="Share on LinkedIn">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor"><path d="M20.45 20.45h-3.56v-5.57c0-1.33-.02-3.04-1.85-3.04-1.85 0-2.14 1.45-2.14 2.94v5.67H9.34V9h3.42v1.56h.05c.48-.9 1.64-1.85 3.38-1.85 3.61 0 4.28 2.38 4.28 5.47v6.27zM5.34 7.43a2.06 2.06 0 110-4.13 2.06 2.06 0 010 4.13zM7.12 20.45H3.56V9h3.56v11.45zM22.22 0H1.77C.79 0 0 .77 0 1.73v20.54C0 23.23.79 24 1.77 24h20.45c.98 0 1.78-.77 1.78-1.73V1.73C24 .77 23.2 0 22.22 0z"/></svg>
                </a>
                <a href="https://www.facebook.com/sharer/sharer.php?u={{ $shareUrl }}" target="_blank" rel="noopener" aria-label="Share on Facebook">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor"><path d="M24 12.07C24 5.41 18.63 0 12 0S0 5.4 0 12.07C0 18.1 4.39 23.1 10.13 24v-8.44H7.08v-3.49h3.04V9.41c0-3.02 1.8-4.7 4.54-4.7 1.31 0 2.68.24 2.68.24v2.97h-1.5c-1.5 0-1.96.93-1.96 1.89v2.26h3.32l-.53 3.5h-2.8V24C19.62 23.1 24 18.1 24 12.07z"/></svg>
                </a>
                <button type="button" aria-label="Copy link" onclick="navigator.clipboard.writeText(window.location.href).then(()=>{this.style.color='#059669';this.style.borderColor='#059669';setTimeout(()=>{this.style.color='';this.style.borderColor='';},1500)})">
                    <svg width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/></svg>
                </button>
            </div>
        </div>
    </aside>

    <article id="bp-article">
        {{-- $body is pre-processed by BlogController (legacy markdown → HTML) --}}
        <div class="blog-body" id="bp-body">
            {!! $body !!}
        </div>

        <div class="bp-notice" role="note">
            <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="#d97706" stroke-width="2" style="flex-shrink:0; margin-top:1px;"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/></svg>
            <span><strong>For research use only.</strong> Products referenced in this article are supplied strictly for laboratory research and are not for human or veterinary use.</span>
        </div>

        <div class="bp-endbar">
            <a href="{{ route('blog.index') }}" class="bp-back">
                <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M11 17l-5-5 5-5M18 12H6"/></svg>
                All articles
            </a>
            <div class="bp-share">
                <a href="https://twitter.com/intent/tweet?url={{ $shareUrl }}&text={{ $shareTitle }}" target="_blank" rel="noopener" aria-label="Share on X">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
                </a>
                <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ $shareUrl }}" target="_blank" rel="noopener" aria-label="Share on LinkedIn">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor"><path d="M20.45 20.45h-3.56v-5.57c0-1.33-.02-3.04-1.85-3.04-1.85 0-2.14 1.45-2.14 2.94v5.67H9.34V9h3.42v1.56h.05c.48-.9 1.64-1.85 3.38-1.85 3.61 0 4.28 2.38 4.28 5.47v6.27zM5.34 7.43a2.06 2.06 0 110-4.13 2.06 2.06 0 010 4.13zM7.12 20.45H3.56V9h3.56v11.45zM22.22 0H1.77C.79 0 0 .77 0 1.73v20.54C0 23.23.79 24 1.77 24h20.45c.98 0 1.78-.77 1.78-1.73V1.73C24 .77 23.2 0 22.22 0z"/></svg>
                </a>
                <a href="https://www.facebook.com/sharer/sharer.php?u={{ $shareUrl }}" target="_blank" rel="noopener" aria-label="Share on Facebook">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor"><path d="M24 12.07C24 5.41 18.63 0 12 0S0 5.4 0 12.07C0 18.1 4.39 23.1 10.13 24v-8.44H7.08v-3.49h3.04V9.41c0-3.02 1.8-4.7 4.54-4.7 1.31 0 2.68.24 2.68.24v2.97h-1.5c-1.5 0-1.96.93-1.96 1.89v2.26h3.32l-.53 3.5h-2.8V24C19.62 23.1 24 18.1 24 12.07z"/></svg>
                </a>
            </div>
        </div>
    </article>

    <div aria-hidden="true"></div>
</div>

{{-- ── Related ── --}}
@if($related->isNotEmpty())
<section class="bp-related">
    <div class="bp-related-inner">
        <h2 class="bp-sec-title">Keep reading</h2>
        <div class="bp-rgrid">
            @foreach($related as $r)
                <a href="{{ route('blog.show', $r->slug) }}" class="bp-rcard">
                    <div class="bp-rthumb">
                        @if($r->cover_image)
                            <img src="{{ $r->cover_url }}" alt="{{ $r->title }}" loading="lazy" decoding="async" onerror="this.remove()">
                        @else
                            <span>{{ $r->category ?: 'Research' }}</span>
                        @endif
                    </div>
                    <div class="bp-rbody">
                        <span class="bp-cat" style="font-size:.6rem; padding:4px 10px;">{{ $r->category }}</span>
                        <h3>{{ $r->title }}</h3>
                        <span class="bp-rmeta">{{ $r->published_at?->format('d M Y') }} · {{ $r->reading_time }} min read</span>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- ── Comments ── --}}
<section id="comments" style="border-top:1px solid #e2e8f0;">
    <div class="bp-comments">
        <h2 class="bp-sec-title">
            Discussion
            @if($commentCount)<span style="color:#94a3b8; font-weight:600; font-size:1rem;">({{ $commentCount }})</span>@endif
        </h2>

        @if(session('comment_success'))
            <div style="margin-bottom:24px; display:flex; gap:12px; align-items:flex-start; border:1px solid #a7f3d0; background:#ecfdf5; color:#065f46; padding:14px 18px; border-radius:12px; font-size:.9rem;">
                <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="#059669" stroke-width="2" style="flex-shrink:0;"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                {{ session('comment_success') }}
            </div>
        @endif

        @if($commentCount)
            <div style="display:flex; flex-direction:column; gap:22px; margin-bottom:40px;">
                @foreach($post->approvedComments as $comment)
                    @php
                        $colors = ['#0052a3','#059669','#7c3aed','#b45309','#be123c'];
                        $color  = $colors[crc32($comment->name) % count($colors)];
                    @endphp
                    <div style="display:flex; gap:14px;">
                        <div class="comment-avatar" style="background:{{ $color }};">{{ strtoupper(mb_substr($comment->name, 0, 1)) }}</div>
                        <div style="flex:1; min-width:0; padding-bottom:22px; border-bottom:1px solid #f1f5f9;">
                            <div style="display:flex; align-items:baseline; gap:10px; flex-wrap:wrap; margin-bottom:6px;">
                                <span style="font-weight:700; font-size:.92rem; color:#0b1f44;">{{ $comment->name }}</span>
                                <span style="font-size:.78rem; color:#94a3b8;">{{ $comment->created_at->diffForHumans() }}</span>
                            </div>
                            <p style="margin:0; font-size:.92rem; line-height:1.7; color:#334155; white-space:pre-line;">{{ $comment->body }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <p style="margin:0 0 32px; font-size:.92rem; color:#64748b;">No comments yet — start the discussion.</p>
        @endif

        <div style="border:1px solid #e2e8f0; border-radius:16px; padding:28px; background:#fff; box-shadow:0 1px 2px rgba(15,23,42,.04);">
            <h3 style="font-family:var(--font-heading); font-size:1.1rem; font-weight:800; color:#0b1f44; margin:0 0 4px;">Leave a comment</h3>
            <p style="margin:0 0 20px; font-size:.82rem; color:#64748b;">Your email won't be published. Comments are moderated before appearing.</p>

            @if($errors->any())
                <div style="margin-bottom:18px; border:1px solid #fecaca; background:#fef2f2; color:#b91c1c; padding:12px 16px; border-radius:10px; font-size:.85rem;">
                    <ul style="margin:0; padding-left:1.1em;">
                        @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('blog.comments.store', $post->slug) }}" method="POST" style="display:flex; flex-direction:column; gap:16px;">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="bp-label" for="c-name">Name <span style="color:#e11d48;">*</span></label>
                        <input id="c-name" type="text" name="name" value="{{ old('name') }}" required maxlength="100" autocomplete="name" class="bp-input @error('name') is-invalid @enderror">
                    </div>
                    <div>
                        <label class="bp-label" for="c-email">Email <span style="color:#e11d48;">*</span></label>
                        <input id="c-email" type="email" name="email" value="{{ old('email') }}" required maxlength="255" autocomplete="email" class="bp-input @error('email') is-invalid @enderror">
                    </div>
                </div>
                <div>
                    <label class="bp-label" for="c-body">Comment <span style="color:#e11d48;">*</span></label>
                    <textarea id="c-body" name="body" rows="5" required maxlength="2000" placeholder="Share your thoughts…" class="bp-input @error('body') is-invalid @enderror" style="resize:vertical;">{{ old('body') }}</textarea>
                    <p style="margin:6px 0 0; font-size:.75rem; color:#94a3b8;">Max 2,000 characters.</p>
                </div>
                <div>
                    <button type="submit" class="bp-btn">
                        Post comment
                        <svg width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5-5 5M6 12h12"/></svg>
                    </button>
                </div>
            </form>
        </div>
    </div>
</section>

<script>
(function () {
    const body = document.getElementById('bp-body');
    const bar  = document.getElementById('bp-progress');
    const article = document.getElementById('bp-article');

    // Reading progress
    function onScroll() {
        const rect = article.getBoundingClientRect();
        const total = article.offsetHeight - window.innerHeight;
        const pct = total > 0 ? Math.min(100, Math.max(0, (-rect.top / total) * 100)) : 0;
        bar.style.width = pct + '%';
    }
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();

    // Table of contents from h2/h3
    const heads = body.querySelectorAll('h2, h3');
    if (heads.length < 2) return;
    const toc = document.getElementById('bp-toc');
    const used = {};
    heads.forEach(h => {
        if (!h.id) {
            let id = (h.textContent || '').toLowerCase().trim().replace(/[^a-z0-9\s-]/g, '').replace(/\s+/g, '-').slice(0, 60) || 'section';
            if (used[id]) id += '-' + (++used[id]); else used[id] = 1;
            h.id = id;
        }
        const li = document.createElement('li');
        li.className = h.tagName === 'H3' ? 'lvl-3' : 'lvl-2';
        const a = document.createElement('a');
        a.href = '#' + h.id;
        a.textContent = h.textContent;
        li.appendChild(a);
        toc.appendChild(li);
    });
    document.getElementById('bp-toc-wrap').style.display = '';

    const links = toc.querySelectorAll('a');
    const obs = new IntersectionObserver(entries => {
        entries.forEach(e => {
            if (e.isIntersecting) {
                links.forEach(l => l.classList.toggle('is-active', l.getAttribute('href') === '#' + e.target.id));
            }
        });
    }, { rootMargin: '-100px 0px -70% 0px' });
    heads.forEach(h => obs.observe(h));
})();
</script>

@endsection
