<?php

namespace App\Http\Controllers;

use App\Models\BlogPost;
use Illuminate\Http\Request;
use League\CommonMark\CommonMarkConverter;

class BlogController extends Controller
{
    public function index()
    {
        $posts = BlogPost::published()->paginate(9);
        $categories = BlogPost::published()->distinct()->pluck('category')->sort()->values();
        return view('blog.index', compact('posts', 'categories'));
    }

    public function show(string $slug)
    {
        $post = BlogPost::where('slug', $slug)->where('is_published', true)->firstOrFail();

        // Convert markdown-typed blog content (## headings, - bullets) to proper HTML.
        // Detect by looking for markdown patterns in the extracted text, not HTML tags —
        // Quill may add <ul>/<li> for some items while other headings were typed as "## ".
        $body = $post->body ?? '';
        if ($body !== '') {
            // Preserve paragraph/line structure before stripping HTML
            $text = preg_replace('/<\/p>\s*<p[^>]*>/i', "\n\n", $body);
            $text = preg_replace('/<br\s*\/?>/i', "\n", $text);
            $text = preg_replace('/<\/p>/i', "\n\n", $text);
            $text = strip_tags($text);
            $text = html_entity_decode(trim($text), ENT_QUOTES | ENT_HTML5, 'UTF-8');
            // Quill uses &nbsp; (U+00A0) instead of regular spaces — normalize so
            // CommonMark can parse "## heading" and "- bullet" correctly.
            $text = str_replace("\u{00A0}", ' ', $text);

            // Markdown patterns: ATX headings (## ), bullets, bold
            if (preg_match('/^#{1,6} |^[-*] |\*\*/m', $text)) {
                $converter = new CommonMarkConverter([
                    'html_input'          => 'strip',
                    'allow_unsafe_links'  => false,
                ]);
                $body = $converter->convert($text)->getContent();
            }
            // No markdown detected → $body keeps the original Quill HTML
        }

        $related = BlogPost::published()
            ->where('id', '!=', $post->id)
            ->where('category', $post->category)
            ->take(3)
            ->get();
        return view('blog.show', compact('post', 'related', 'body'));
    }
}
