@extends('admin.layouts.app')

@section('title', 'Blog Posts')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

    <!-- Header -->
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-slate-900" style="font-family: var(--font-heading);">Blog Posts</h1>
            <p class="mt-1 text-sm text-slate-500">Manage your research blog articles.</p>
        </div>
        <a href="{{ route('admin.blog.create') }}"
           class="inline-flex items-center gap-2 px-4 py-2.5 rounded-lg text-sm font-semibold text-white shadow-sm transition hover:opacity-90"
           style="background-color:#0052a3;">
            <i data-lucide="plus" class="w-4 h-4"></i> New Post
        </a>
    </div>

    <!-- Flash -->
    @if(session('success'))
        <div class="mb-5 flex items-center gap-2 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">
            <i data-lucide="check-circle" class="w-4 h-4 shrink-0"></i> {{ session('success') }}
        </div>
    @endif

    <!-- Filters -->
    <form method="GET" class="mb-5 flex flex-wrap gap-3">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search posts…"
               class="rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 w-64">
        <select name="status" class="rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
            <option value="">All statuses</option>
            <option value="published" @selected(request('status')==='published')>Published</option>
            <option value="draft" @selected(request('status')==='draft')>Draft</option>
        </select>
        <button class="px-4 py-2 rounded-lg border border-slate-300 bg-white text-sm font-medium hover:bg-slate-50 transition">Filter</button>
        @if(request()->anyFilled(['search','status']))
            <a href="{{ route('admin.blog.index') }}" class="px-4 py-2 rounded-lg text-sm text-slate-500 hover:text-slate-800 transition">Clear</a>
        @endif
    </form>

    <!-- Table -->
    <div class="bg-white rounded-xl border border-slate-200 shadow-xs overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 text-xs uppercase tracking-wider text-slate-500 border-b border-slate-200">
                <tr>
                    <th class="px-5 py-3 text-left">Title</th>
                    <th class="px-5 py-3 text-left hidden md:table-cell">Category</th>
                    <th class="px-5 py-3 text-left hidden lg:table-cell">Published</th>
                    <th class="px-5 py-3 text-left">Status</th>
                    <th class="px-5 py-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($posts as $post)
                    <tr class="hover:bg-slate-50 transition">
                        <td class="px-5 py-3.5 font-medium text-slate-900 max-w-xs">
                            <span class="line-clamp-1">{{ $post->title }}</span>
                            <span class="text-xs text-slate-400 font-normal">/blog/{{ $post->slug }}</span>
                        </td>
                        <td class="px-5 py-3.5 text-slate-600 hidden md:table-cell">{{ $post->category }}</td>
                        <td class="px-5 py-3.5 text-slate-500 hidden lg:table-cell text-xs">
                            {{ $post->published_at ? $post->published_at->format('d M Y') : '—' }}
                        </td>
                        <td class="px-5 py-3.5">
                            @if($post->is_published)
                                <span class="inline-flex items-center gap-1 text-xs font-semibold text-emerald-700 bg-emerald-50 border border-emerald-200 rounded-full px-2.5 py-0.5">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 inline-block"></span> Published
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1 text-xs font-semibold text-slate-500 bg-slate-100 border border-slate-200 rounded-full px-2.5 py-0.5">
                                    <span class="w-1.5 h-1.5 rounded-full bg-slate-400 inline-block"></span> Draft
                                </span>
                            @endif
                        </td>
                        <td class="px-5 py-3.5 text-right">
                            <div class="inline-flex items-center gap-2">
                                <form action="{{ route('admin.blog.toggle', $post) }}" method="POST">
                                    @csrf @method('PATCH')
                                    <button title="{{ $post->is_published ? 'Unpublish' : 'Publish' }}"
                                            class="p-1.5 rounded-md text-slate-400 hover:text-amber-600 hover:bg-amber-50 transition">
                                        <i data-lucide="{{ $post->is_published ? 'eye-off' : 'eye' }}" class="w-4 h-4"></i>
                                    </button>
                                </form>
                                <a href="{{ route('admin.blog.edit', $post) }}"
                                   class="p-1.5 rounded-md text-slate-400 hover:text-blue-600 hover:bg-blue-50 transition">
                                    <i data-lucide="pencil" class="w-4 h-4"></i>
                                </a>
                                <form action="{{ route('admin.blog.destroy', $post) }}" method="POST"
                                      onsubmit="return confirm('Delete this post permanently?')">
                                    @csrf @method('DELETE')
                                    <button class="p-1.5 rounded-md text-slate-400 hover:text-red-600 hover:bg-red-50 transition">
                                        <i data-lucide="trash-2" class="w-4 h-4"></i>
                                    </button>
                                </form>
                                @if($post->is_published)
                                    <a href="{{ route('blog.show', $post->slug) }}" target="_blank"
                                       class="p-1.5 rounded-md text-slate-400 hover:text-slate-700 hover:bg-slate-100 transition">
                                        <i data-lucide="external-link" class="w-4 h-4"></i>
                                    </a>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-5 py-12 text-center text-slate-400">
                            <i data-lucide="file-text" class="w-8 h-8 mx-auto mb-2 opacity-40"></i>
                            <p class="text-sm">No posts yet. <a href="{{ route('admin.blog.create') }}" class="text-blue-600 hover:underline">Create your first post</a>.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($posts->hasPages())
        <div class="mt-5">{{ $posts->links() }}</div>
    @endif
</div>
@endsection
