@extends('layouts.app')

@section('title', 'Research Blog | Research-Chem.uk')
@section('meta_description', 'Research articles, compound guides, COA explainers, compliance updates and laboratory science insights from the Research-Chem.uk team in the UK.')
@section('canonical', route('blog.index'))

@push('head')
<style>
    .bl-hero { position: relative; overflow: hidden; background: linear-gradient(135deg, #031a3d 0%, #003d7a 55%, #0052a3 100%); color: #fff; }
    .bl-hero::before { content: ""; position: absolute; inset: 0; opacity: .08; background-image: linear-gradient(rgba(255,255,255,.5) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,.5) 1px, transparent 1px); background-size: 44px 44px; }
    .bl-hero-inner { position: relative; max-width: 1200px; margin: 0 auto; padding: 56px 20px 48px; }
    .bl-crumb { font-size: .75rem; font-weight: 600; color: rgba(255,255,255,.7); display: flex; gap: 8px; align-items: center; margin-bottom: 18px; }
    .bl-crumb a { color: rgba(255,255,255,.7); text-decoration: none; }
    .bl-crumb a:hover { color: #fff; }
    .bl-eyebrow { display: inline-block; font-size: .65rem; font-weight: 800; letter-spacing: .18em; text-transform: uppercase; color: #9cc4f5; margin-bottom: 12px; }
    .bl-hero h1 { font-family: var(--font-heading); font-size: clamp(2rem, 4.5vw, 3rem); font-weight: 900; letter-spacing: -.025em; line-height: 1.1; margin: 0 0 14px; color: #fff; }
    .bl-hero p { font-size: 1.02rem; line-height: 1.65; color: rgba(255,255,255,.78); max-width: 600px; margin: 0 0 28px; }
    .bl-search { display: flex; max-width: 520px; background: #fff; border-radius: 10px; padding: 5px; box-shadow: 0 10px 30px rgba(0,0,0,.25); }
    .bl-search input { flex: 1; min-width: 0; border: 0; outline: 0; padding: 10px 14px; font-size: .92rem; color: #0f172a; background: transparent; }
    .bl-search button { border: 0; cursor: pointer; background: #0052a3; color: #fff; font-weight: 700; font-size: .85rem; padding: 0 20px; border-radius: 7px; transition: background .15s; }
    .bl-search button:hover { background: #003d7a; }

    .bl-wrap { max-width: 1200px; margin: 0 auto; padding: 0 20px; }
    .bl-filters { background: #fff; border-bottom: 1px solid #e2e8f0; }
    .bl-filters-inner { display: flex; gap: 8px; overflow-x: auto; padding: 14px 0; scrollbar-width: none; }
    .bl-filters-inner::-webkit-scrollbar { display: none; }
    .bl-pill { flex-shrink: 0; font-size: .78rem; font-weight: 600; padding: 7px 16px; border-radius: 999px; border: 1px solid #e2e8f0; color: #475569; background: #fff; text-decoration: none; transition: all .15s; white-space: nowrap; }
    .bl-pill:hover { border-color: #0052a3; color: #0052a3; }
    .bl-pill.is-active { background: #0052a3; border-color: #0052a3; color: #fff; }

    .bl-status { display: flex; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap; margin: 28px 0 0; font-size: .85rem; color: #64748b; }
    .bl-status a { color: #0052a3; font-weight: 600; text-decoration: none; }

    .bl-cat { display: inline-block; font-size: .64rem; font-weight: 800; letter-spacing: .12em; text-transform: uppercase; color: #0052a3; }
    .bl-meta { display: flex; align-items: center; gap: 8px; font-size: .78rem; color: #64748b; }
    .bl-dot { width: 3px; height: 3px; border-radius: 50%; background: #cbd5e1; }
    .bl-avatar { width: 28px; height: 28px; border-radius: 50%; background: linear-gradient(135deg, #0052a3, #003d7a); color: #fff; font-size: .7rem; font-weight: 800; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }

    .bl-thumb { position: relative; overflow: hidden; background: linear-gradient(135deg, #003d7a, #0052a3); }
    .bl-thumb img { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; transition: transform .5s ease; }
    .bl-thumb-ph { position: absolute; inset: 0; display: flex; align-items: center; justify-content: center; }
    .bl-thumb-ph::before { content: ""; position: absolute; inset: 0; opacity: .12; background-image: linear-gradient(rgba(255,255,255,.6) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,.6) 1px, transparent 1px); background-size: 24px 24px; }
    .bl-thumb-ph span { position: relative; font-family: var(--font-heading); font-weight: 900; font-size: 1.1rem; letter-spacing: .04em; color: rgba(255,255,255,.85); text-transform: uppercase; }

    .bl-featured { display: grid; grid-template-columns: 1fr; gap: 0; margin-top: 32px; border: 1px solid #e2e8f0; border-radius: 18px; overflow: hidden; background: #fff; text-decoration: none; transition: box-shadow .2s, transform .2s; }
    .bl-featured:hover { box-shadow: 0 20px 40px -12px rgba(15,23,42,.18); transform: translateY(-2px); }
    .bl-featured:hover .bl-thumb img { transform: scale(1.04); }
    .bl-featured .bl-thumb { aspect-ratio: 16 / 9; }
    .bl-featured-body { padding: 28px; display: flex; flex-direction: column; justify-content: center; }
    .bl-featured-tag { display: inline-flex; align-items: center; gap: 6px; font-size: .64rem; font-weight: 800; letter-spacing: .12em; text-transform: uppercase; color: #b45309; margin-bottom: 12px; }
    .bl-featured h2 { font-family: var(--font-heading); font-size: clamp(1.4rem, 2.6vw, 2rem); font-weight: 900; letter-spacing: -.02em; line-height: 1.2; color: #0b1f44; margin: 10px 0 12px; }
    .bl-featured p { font-size: .98rem; line-height: 1.7; color: #475569; margin: 0 0 22px; display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden; }
    @media (min-width: 900px) {
        .bl-featured { grid-template-columns: 1.15fr 1fr; }
        .bl-featured .bl-thumb { aspect-ratio: 16 / 9; }
        .bl-featured-body { padding: 44px; }
    }

    .bl-grid { display: grid; grid-template-columns: 1fr; gap: 28px; margin: 36px 0 0; }
    @media (min-width: 640px) { .bl-grid { grid-template-columns: repeat(2, 1fr); } }
    @media (min-width: 1024px) { .bl-grid { grid-template-columns: repeat(3, 1fr); } }

    .bl-card { display: flex; flex-direction: column; background: #fff; border: 1px solid #e2e8f0; border-radius: 14px; overflow: hidden; text-decoration: none; transition: box-shadow .2s, transform .2s, border-color .2s; }
    .bl-card:hover { box-shadow: 0 16px 32px -14px rgba(15,23,42,.2); transform: translateY(-3px); border-color: #cbd5e1; }
    .bl-card:hover .bl-thumb img { transform: scale(1.05); }
    .bl-card:hover h3 { color: #0052a3; }
    .bl-card .bl-thumb { aspect-ratio: 16 / 9; }
    .bl-card-body { flex: 1; display: flex; flex-direction: column; padding: 20px 20px 18px; }
    .bl-card h3 { font-family: var(--font-heading); font-size: 1.08rem; font-weight: 800; line-height: 1.35; letter-spacing: -.01em; color: #0b1f44; margin: 8px 0 10px; transition: color .15s; display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden; }
    .bl-card p { font-size: .88rem; line-height: 1.65; color: #64748b; margin: 0 0 18px; display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden; }
    .bl-card-foot { margin-top: auto; padding-top: 14px; border-top: 1px solid #f1f5f9; display: flex; align-items: center; justify-content: space-between; gap: 10px; }
    .bl-read { font-size: .78rem; font-weight: 700; color: #0052a3; display: inline-flex; align-items: center; gap: 4px; }

    .bl-empty { text-align: center; padding: 80px 20px; border: 1px dashed #cbd5e1; border-radius: 16px; margin-top: 36px; color: #64748b; }
    .bl-empty h2 { font-family: var(--font-heading); font-size: 1.2rem; font-weight: 800; color: #0b1f44; margin: 12px 0 6px; }

    .bl-pager { margin: 48px 0 0; }
</style>
@endpush

@section('content')
@php
    $isFiltered = $category !== '' || $search !== '';
    $featured   = (!$isFiltered && $posts->onFirstPage() && $posts->count() > 0) ? $posts->first() : null;
    $gridPosts  = $featured ? $posts->slice(1) : $posts;
@endphp

{{-- Hero --}}
<section class="bl-hero">
    <div class="bl-hero-inner">
        <nav class="bl-crumb" aria-label="Breadcrumb">
            <a href="{{ route('home') }}">Home</a><span>/</span><span style="color:#fff;">Blog</span>
        </nav>
        <span class="bl-eyebrow">Research-Chem.uk Journal</span>
        <h1>Research Blog</h1>
        <p>Compound guides, COA explainers, compliance updates and laboratory science insights from our UK team.</p>

        <form action="{{ route('blog.index') }}" method="GET" class="bl-search" role="search">
            @if($category !== '')<input type="hidden" name="category" value="{{ $category }}">@endif
            <input type="search" name="q" value="{{ $search }}" placeholder="Search articles…" aria-label="Search articles">
            <button type="submit">Search</button>
        </form>
    </div>
</section>

{{-- Category filter --}}
@if($categories->isNotEmpty())
<div class="bl-filters">
    <div class="bl-wrap">
        <div class="bl-filters-inner">
            <a href="{{ route('blog.index', array_filter(['q' => $search])) }}" class="bl-pill {{ $category === '' ? 'is-active' : '' }}">All articles</a>
            @foreach($categories as $cat)
                <a href="{{ route('blog.index', array_filter(['category' => $cat, 'q' => $search])) }}"
                   class="bl-pill {{ $category === $cat ? 'is-active' : '' }}">{{ $cat }}</a>
            @endforeach
        </div>
    </div>
</div>
@endif

<div class="bl-wrap" style="padding-bottom: 72px;">

    @if($isFiltered)
        <div class="bl-status">
            <span>
                {{ $posts->total() }} {{ Str::plural('article', $posts->total()) }}
                @if($category !== '') in <strong style="color:#0b1f44;">{{ $category }}</strong>@endif
                @if($search !== '') matching “<strong style="color:#0b1f44;">{{ $search }}</strong>”@endif
            </span>
            <a href="{{ route('blog.index') }}">Clear filters</a>
        </div>
    @endif

    @if($posts->isEmpty())
        <div class="bl-empty">
            <svg width="40" height="40" fill="none" viewBox="0 0 24 24" stroke="#94a3b8" stroke-width="1.5" style="margin:0 auto;"><path stroke-linecap="round" stroke-linejoin="round" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
            <h2>{{ $isFiltered ? 'No articles found' : 'No articles yet' }}</h2>
            <p style="margin:0;">{{ $isFiltered ? 'Try a different search or category.' : 'Check back soon for new research articles.' }}</p>
        </div>
    @else

        {{-- Featured post --}}
        @if($featured)
            <a href="{{ route('blog.show', $featured->slug) }}" class="bl-featured">
                <div class="bl-thumb">
                    @if($featured->cover_image)
                        <img src="{{ $featured->cover_url }}" alt="{{ $featured->title }}" fetchpriority="high" onerror="this.remove()">
                    @else
                        <div class="bl-thumb-ph"><span>{{ $featured->category ?: 'Research' }}</span></div>
                    @endif
                </div>
                <div class="bl-featured-body">
                    <div>
                        <span class="bl-featured-tag">
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                            Latest article
                        </span>
                    </div>
                    <span class="bl-cat">{{ $featured->category }}</span>
                    <h2>{{ $featured->title }}</h2>
                    @if($featured->excerpt)<p>{{ $featured->excerpt }}</p>@endif
                    <div class="bl-meta">
                        <span class="bl-avatar">{{ strtoupper(mb_substr($featured->author ?: 'R', 0, 1)) }}</span>
                        <span style="font-weight:600; color:#334155;">{{ $featured->author }}</span>
                        <span class="bl-dot"></span>
                        <span>{{ $featured->published_at?->format('d M Y') }}</span>
                        <span class="bl-dot"></span>
                        <span>{{ $featured->reading_time }} min read</span>
                    </div>
                </div>
            </a>
        @endif

        {{-- Grid --}}
        @if($gridPosts->isNotEmpty())
            <div class="bl-grid">
                @foreach($gridPosts as $post)
                    <a href="{{ route('blog.show', $post->slug) }}" class="bl-card">
                        <div class="bl-thumb">
                            @if($post->cover_image)
                                <img src="{{ $post->cover_url }}" alt="{{ $post->title }}" loading="lazy" decoding="async" onerror="this.remove()">
                            @else
                                <div class="bl-thumb-ph"><span>{{ $post->category ?: 'Research' }}</span></div>
                            @endif
                        </div>
                        <div class="bl-card-body">
                            <div class="bl-meta">
                                <span class="bl-cat">{{ $post->category }}</span>
                                <span class="bl-dot"></span>
                                <span>{{ $post->reading_time }} min read</span>
                            </div>
                            <h3>{{ $post->title }}</h3>
                            @if($post->excerpt)<p>{{ $post->excerpt }}</p>@endif
                            <div class="bl-card-foot">
                                <span class="bl-meta">{{ $post->published_at?->format('d M Y') }}</span>
                                <span class="bl-read">
                                    Read article
                                    <svg width="13" height="13" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5-5 5M6 12h12"/></svg>
                                </span>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        @endif

        @if($posts->hasPages())
            <div class="bl-pager">{{ $posts->links() }}</div>
        @endif
    @endif
</div>
@endsection
