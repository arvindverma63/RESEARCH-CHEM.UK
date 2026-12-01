@extends('layouts.app')

@section('title', 'Research Blog — ResearchChem.uk')
@section('meta_description', 'Research articles, compound guides, compliance updates and science insights from the ResearchChem.uk team.')
@section('canonical', route('blog.index'))

@section('content')

{{-- ── Hero ── --}}
<div style="background-color:#0052a3; padding:36px 16px 32px;">
    <div style="max-width:1200px; margin:0 auto;">
        <a href="{{ route('home') }}"
           style="color:rgba(255,255,255,.75); font-size:.72rem; font-weight:700; text-decoration:none; display:inline-flex; align-items:center; gap:4px; margin-bottom:14px;">
            &larr; Home
        </a>
        <span style="display:block; width:fit-content; background:rgba(255,255,255,.18); color:#fff; font-size:.58rem; font-weight:800; letter-spacing:.16em; text-transform:uppercase; padding:3px 10px; border-radius:2px; margin-bottom:10px;">
            Research-Chem.uk
        </span>
        <h1 style="color:#fff; font-size:clamp(1.8rem,4vw,2.6rem); font-weight:900; letter-spacing:-.02em; margin:0 0 10px; font-family:var(--font-heading);">
            Research Blog
        </h1>
        <p style="color:rgba(255,255,255,.78); font-size:.95rem; max-width:560px; margin:0; line-height:1.6;">
            Science articles, compound guides, compliance updates and research insights from our team.
        </p>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

    @if($posts->isEmpty())
        <div class="text-center py-24 text-slate-400">
            <svg class="w-10 h-10 mx-auto mb-3 opacity-40" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                      d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
            </svg>
            <p class="text-sm">No articles published yet. Check back soon.</p>
        </div>
    @else
        {{-- ── 4-column grid ── --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5">
            @foreach($posts as $post)
                @php
                    $colors = ['#0052a3','#065f46','#4c1d95','#92400e','#881337'];
                    $bg     = $colors[crc32($post->slug) % count($colors)];
                @endphp

                <article class="group bg-white rounded-2xl border border-slate-200 shadow-xs hover:shadow-md transition-all duration-200 overflow-hidden flex flex-col">

                    {{-- Thumbnail --}}
                    <a href="{{ route('blog.show', $post->slug) }}"
                       class="block relative overflow-hidden shrink-0"
                       style="height:160px;">

                        @if($post->cover_image)
                            <img src="{{ $post->cover_url }}"
                                 alt="{{ $post->title }}"
                                 class="absolute inset-0 w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
                        @else
                            {{-- Coloured placeholder --}}
                            <div class="absolute inset-0 flex flex-col items-center justify-center gap-2"
                                 style="background: linear-gradient(135deg, {{ $bg }}dd, {{ $bg }}99);">
                                <div class="opacity-30"
                                     style="background-image:linear-gradient(rgba(255,255,255,.2) 1px,transparent 1px),linear-gradient(90deg,rgba(255,255,255,.2) 1px,transparent 1px); background-size:20px 20px; position:absolute; inset:0;"></div>
                                <svg class="w-9 h-9 text-white/50 relative z-10" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.2"
                                          d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                </svg>
                            </div>
                        @endif

                        {{-- Category badge --}}
                        <span class="absolute top-2.5 left-2.5 z-10 text-[0.55rem] font-bold uppercase tracking-widest bg-white/95 backdrop-blur-sm px-2 py-0.5 rounded-full shadow-sm"
                              style="color:{{ $bg }};">
                            {{ $post->category }}
                        </span>
                    </a>

                    {{-- Card body --}}
                    <div class="flex flex-col flex-1 p-3.5">

                        {{-- Date · reading time --}}
                        <div class="flex items-center gap-1.5 text-[0.65rem] text-slate-400 mb-2">
                            <span>{{ $post->published_at?->format('d M Y') }}</span>
                            <span>·</span>
                            <span>{{ $post->reading_time }} min read</span>
                        </div>

                        {{-- Title --}}
                        <h3 class="font-bold text-slate-900 text-sm leading-snug mb-2 group-hover:text-blue-700 transition-colors line-clamp-3"
                            style="font-family:var(--font-heading);">
                            <a href="{{ route('blog.show', $post->slug) }}">{{ $post->title }}</a>
                        </h3>

                        {{-- Excerpt --}}
                        @if($post->excerpt)
                            <p class="text-xs text-slate-500 leading-relaxed line-clamp-2 mb-3">{{ $post->excerpt }}</p>
                        @endif

                        {{-- Footer --}}
                        <div class="mt-auto flex items-center justify-between pt-3 border-t border-slate-100">
                            <div class="flex items-center gap-1.5 min-w-0">
                                <div class="w-5 h-5 rounded-full flex items-center justify-center text-[0.55rem] font-bold text-white shrink-0"
                                     style="background:{{ $bg }};">
                                    {{ strtoupper(mb_substr($post->author, 0, 1)) }}
                                </div>
                                <span class="text-[0.68rem] font-medium text-slate-500 truncate">{{ $post->author }}</span>
                            </div>
                            <a href="{{ route('blog.show', $post->slug) }}"
                               class="shrink-0 inline-flex items-center gap-0.5 text-[0.68rem] font-bold text-blue-700 hover:gap-1.5 transition-all">
                                Read
                                <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                                </svg>
                            </a>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>

        {{-- Pagination --}}
        @if($posts->hasPages())
            <div class="mt-10">{{ $posts->links() }}</div>
        @endif
    @endif
</div>
@endsection
