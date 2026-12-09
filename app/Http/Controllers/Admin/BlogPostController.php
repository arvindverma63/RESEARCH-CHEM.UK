<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BlogPost;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class BlogPostController extends Controller
{
    public function index(Request $request)
    {
        $query = BlogPost::orderBy('created_at', 'desc');
        if ($request->filled('status')) {
            $query->where('is_published', $request->status === 'published');
        }
        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }
        $posts = $query->paginate(15)->withQueryString();
        return view('admin.blog.index', compact('posts'));
    }

    public function create()
    {
        $categories = $this->getCategories();
        return view('admin.blog.create', compact('categories'));
    }

    public function store(Request $request)
    {
        // Guard: PHP silently empties POST when post_max_size is exceeded
        if (empty($request->all()) && $request->server('CONTENT_LENGTH') > 0) {
            return back()->withErrors(['body' => 'The post content is too large. Please reduce the content size or remove embedded images.']);
        }

        $data = $request->validate([
            'title'            => 'required|string|max:255',
            'slug'             => 'nullable|string|max:255',
            'excerpt'          => 'nullable|string|max:500',
            'body'             => 'required|string',
            'author'           => 'nullable|string|max:100',
            'category'         => 'nullable|string|max:100',
            'cover_image'      => 'nullable|image|max:5120',
            'is_published'     => 'nullable|boolean',
            'published_at'     => 'nullable|date',
            'meta_title'       => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:300',
        ]);

        // Use user-provided slug or auto-generate from title
        $rawSlug = !empty($data['slug']) ? Str::slug($data['slug']) : null;
        $data['slug'] = $rawSlug
            ? (BlogPost::where('slug', $rawSlug)->exists() ? BlogPost::generateSlug($rawSlug) : $rawSlug)
            : BlogPost::generateSlug($data['title']);
        $data['is_published'] = $request->boolean('is_published');
        if ($data['is_published'] && empty($data['published_at'])) {
            $data['published_at'] = now();
        }

        if ($request->hasFile('cover_image')) {
            $data['cover_image'] = $this->storeCoverImage($request->file('cover_image'));
        }

        BlogPost::create($data);
        return redirect()->route('admin.blog.index')->with('success', 'Post created successfully.');
    }

    public function edit(BlogPost $blog)
    {
        $categories = $this->getCategories();
        return view('admin.blog.edit', ['post' => $blog, 'categories' => $categories]);
    }

    public function update(Request $request, BlogPost $blog)
    {
        if (empty($request->all()) && $request->server('CONTENT_LENGTH') > 0) {
            return back()->withErrors(['body' => 'The post content is too large. Please reduce the content size or remove embedded images.']);
        }

        $data = $request->validate([
            'title'            => 'required|string|max:255',
            'slug'             => 'nullable|string|max:255',
            'excerpt'          => 'nullable|string|max:500',
            'body'             => 'required|string',
            'author'           => 'nullable|string|max:100',
            'category'         => 'nullable|string|max:100',
            'cover_image'      => 'nullable|image|max:5120',
            'is_published'     => 'nullable|boolean',
            'published_at'     => 'nullable|date',
            'meta_title'       => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:300',
        ]);

        $data['is_published'] = $request->boolean('is_published');
        if ($data['is_published'] && empty($blog->published_at) && empty($data['published_at'])) {
            $data['published_at'] = now();
        }

        // Slug: use provided if changed, else keep existing
        if (!empty($data['slug'])) {
            $newSlug = Str::slug($data['slug']);
            if ($newSlug !== $blog->slug) {
                if (BlogPost::where('slug', $newSlug)->where('id', '!=', $blog->id)->exists()) {
                    $newSlug = BlogPost::generateSlug($newSlug);
                }
                $data['slug'] = $newSlug;
            } else {
                unset($data['slug']);
            }
        } else {
            unset($data['slug']);
        }

        if ($request->hasFile('cover_image')) {
            if ($blog->cover_image) {
                $this->deleteCoverImage($blog->cover_image);
            }
            $data['cover_image'] = $this->storeCoverImage($request->file('cover_image'));
        }

        $blog->update($data);
        return redirect()->route('admin.blog.index')->with('success', 'Post updated successfully.');
    }

    public function destroy(BlogPost $blog)
    {
        if ($blog->cover_image) {
            $this->deleteCoverImage($blog->cover_image);
        }
        $blog->delete();
        return redirect()->route('admin.blog.index')->with('success', 'Post deleted.');
    }

    public function uploadImage(Request $request)
    {
        $request->validate([
            'file' => 'required|image|mimes:jpeg,jpg,png,webp,gif|max:5120',
        ]);

        $path = $this->storeCoverImage($request->file('file'), 'img_');

        return response()->json(['location' => url('/blog-cover/' . ltrim($path, '/'))]);
    }

    /**
     * Store cover image with Flysystem fallback for older shared-hosting setups.
     */
    private function storeCoverImage(\Illuminate\Http\UploadedFile $file, string $prefix = 'cover_'): string
    {
        $filename = 'blog/' . uniqid($prefix) . '.' . ($file->extension() ?: 'jpg');

        try {
            return $file->storeAs('blog', basename($filename), 'public');
        } catch (\Throwable $e) {
            // Flysystem interface missing on host — write directly to storage/app/public/
            Log::warning('Flysystem fallback for cover image: ' . $e->getMessage());
            $dir = storage_path('app/public/blog');
            if (!is_dir($dir)) {
                mkdir($dir, 0755, true);
            }
            $file->move($dir, basename($filename));
            return $filename;
        }
    }

    private function deleteCoverImage(string $path): void
    {
        try {
            Storage::disk('public')->delete($path);
        } catch (\Throwable $e) {
            $abs = storage_path('app/public/' . $path);
            if (file_exists($abs)) {
                @unlink($abs);
            }
        }
    }

    private function getCategories(): array
    {
        $defaults = ['Research', 'Peptides', 'SARMs', 'Science', 'Compliance', 'Company News'];
        $db = BlogPost::distinct()->whereNotNull('category')->pluck('category')->sort()->values()->toArray();
        $merged = array_unique(array_merge($defaults, $db));
        sort($merged);
        return array_values($merged);
    }

    public function togglePublish(BlogPost $blog)
    {
        $blog->is_published = !$blog->is_published;
        if ($blog->is_published && !$blog->published_at) {
            $blog->published_at = now();
        }
        $blog->save();
        return back()->with('success', $blog->is_published ? 'Post published.' : 'Post unpublished.');
    }
}
