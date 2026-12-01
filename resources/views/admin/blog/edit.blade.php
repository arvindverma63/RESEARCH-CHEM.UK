@extends('admin.layouts.app')

@section('title', 'Edit Post')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

    <div class="mb-6 flex items-start justify-between">
        <div>
            <a href="{{ route('admin.blog.index') }}" class="inline-flex items-center gap-1.5 text-sm text-slate-500 hover:text-slate-800 transition mb-3">
                <i data-lucide="arrow-left" class="w-4 h-4"></i> Back to Posts
            </a>
            <h1 class="text-2xl font-bold text-slate-900" style="font-family: var(--font-heading);">Edit Post</h1>
        </div>
        @if($post->is_published)
            <a href="{{ route('blog.show', $post->slug) }}" target="_blank"
               class="inline-flex items-center gap-1.5 text-sm text-blue-600 hover:underline mt-6">
                <i data-lucide="external-link" class="w-4 h-4"></i> View live
            </a>
        @endif
    </div>

    @if(session('success'))
        <div class="mb-5 flex items-center gap-2 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">
            <i data-lucide="check-circle" class="w-4 h-4 shrink-0"></i> {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="mb-5 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
            <ul class="list-disc list-inside space-y-1">
                @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.blog.update', $post) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf @method('PUT')
        @include('admin.blog._form')
        <div class="flex items-center gap-3 pt-2">
            <button type="submit" name="is_published" value="0"
                    class="px-5 py-2.5 rounded-lg border border-slate-300 bg-white text-sm font-semibold text-slate-700 hover:bg-slate-50 transition">
                Save as Draft
            </button>
            <button type="submit" name="is_published" value="1"
                    class="px-5 py-2.5 rounded-lg text-sm font-semibold text-white shadow-sm transition hover:opacity-90"
                    style="background-color:#0052a3;">
                {{ $post->is_published ? 'Update & Keep Published' : 'Publish Now' }}
            </button>
        </div>
    </form>
</div>
@endsection
