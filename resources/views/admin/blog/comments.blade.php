@extends('admin.layouts.app')

@section('title', 'Blog Comments')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-slate-900" style="font-family: var(--font-heading);">Blog Comments</h1>
            <p class="mt-1 text-sm text-slate-500">Review, approve or delete reader comments.</p>
        </div>
        <a href="{{ route('admin.blog.index') }}" class="text-sm text-slate-500 hover:text-slate-800 transition inline-flex items-center gap-1.5">
            <i data-lucide="arrow-left" class="w-4 h-4"></i> Back to Posts
        </a>
    </div>

    @if(session('success'))
        <div class="mb-5 flex items-center gap-2 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">
            <i data-lucide="check-circle" class="w-4 h-4 shrink-0"></i> {{ session('success') }}
        </div>
    @endif

    {{-- ── Pending ── --}}
    <section class="mb-10">
        <h2 class="text-sm font-bold text-slate-700 uppercase tracking-wider mb-3 flex items-center gap-2">
            Awaiting Moderation
            @if($pending->count())
                <span class="bg-amber-400 text-amber-950 text-[10px] font-mono font-bold px-2 py-0.5 rounded-full">{{ $pending->count() }}</span>
            @endif
        </h2>

        @forelse($pending as $c)
            <div class="bg-amber-50 border border-amber-200 rounded-xl p-5 mb-3 flex flex-col sm:flex-row sm:items-start gap-4">
                <div class="flex-1 min-w-0">
                    <div class="flex flex-wrap items-center gap-2 mb-1">
                        <span class="font-semibold text-sm text-slate-900">{{ $c->name }}</span>
                        <span class="text-xs text-slate-400">{{ $c->email }}</span>
                        <span class="text-xs text-slate-400">·</span>
                        <a href="{{ route('blog.show', $c->post->slug) }}" target="_blank" class="text-xs text-blue-600 hover:underline truncate max-w-xs">{{ $c->post->title }}</a>
                        <span class="text-xs text-slate-400">· {{ $c->created_at->diffForHumans() }}</span>
                    </div>
                    <p class="text-sm text-slate-700 leading-relaxed">{{ $c->body }}</p>
                </div>
                <div class="flex items-center gap-2 shrink-0">
                    <form action="{{ route('admin.blog-comments.approve', $c) }}" method="POST">
                        @csrf @method('PATCH')
                        <button class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold text-white bg-emerald-600 hover:bg-emerald-700 transition">
                            <i data-lucide="check" class="w-3.5 h-3.5"></i> Approve
                        </button>
                    </form>
                    <form action="{{ route('admin.blog-comments.destroy', $c) }}" method="POST"
                          onsubmit="return confirm('Delete this comment?')">
                        @csrf @method('DELETE')
                        <button class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold text-red-700 border border-red-200 hover:bg-red-50 transition">
                            <i data-lucide="trash-2" class="w-3.5 h-3.5"></i> Delete
                        </button>
                    </form>
                </div>
            </div>
        @empty
            <p class="text-sm text-slate-400 py-6 text-center border border-dashed border-slate-200 rounded-xl">No comments awaiting moderation.</p>
        @endforelse
    </section>

    {{-- ── Approved ── --}}
    <section>
        <h2 class="text-sm font-bold text-slate-700 uppercase tracking-wider mb-3">Approved Comments</h2>

        @forelse($approved as $c)
            <div class="bg-white border border-slate-200 rounded-xl p-5 mb-3 flex flex-col sm:flex-row sm:items-start gap-4">
                <div class="flex-1 min-w-0">
                    <div class="flex flex-wrap items-center gap-2 mb-1">
                        <span class="font-semibold text-sm text-slate-900">{{ $c->name }}</span>
                        <span class="text-xs text-slate-400">{{ $c->email }}</span>
                        <span class="text-xs text-slate-400">·</span>
                        <a href="{{ route('blog.show', $c->post->slug) }}" target="_blank" class="text-xs text-blue-600 hover:underline truncate max-w-xs">{{ $c->post->title }}</a>
                        <span class="text-xs text-slate-400">· {{ $c->created_at->format('d M Y') }}</span>
                    </div>
                    <p class="text-sm text-slate-700 leading-relaxed">{{ $c->body }}</p>
                </div>
                <form action="{{ route('admin.blog-comments.destroy', $c) }}" method="POST"
                      onsubmit="return confirm('Delete this comment?')" class="shrink-0">
                    @csrf @method('DELETE')
                    <button class="p-1.5 rounded-md text-slate-400 hover:text-red-600 hover:bg-red-50 transition">
                        <i data-lucide="trash-2" class="w-4 h-4"></i>
                    </button>
                </form>
            </div>
        @empty
            <p class="text-sm text-slate-400 py-6 text-center border border-dashed border-slate-200 rounded-xl">No approved comments yet.</p>
        @endforelse

        @if($approved->hasPages())
            <div class="mt-5">{{ $approved->links() }}</div>
        @endif
    </section>
</div>
@endsection
