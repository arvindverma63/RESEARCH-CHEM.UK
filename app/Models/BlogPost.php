<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use League\CommonMark\CommonMarkConverter;

class BlogPost extends Model
{
    protected $fillable = [
        'title', 'slug', 'excerpt', 'body', 'cover_image',
        'author', 'category', 'is_published', 'published_at',
        'meta_title', 'meta_description',
    ];

    protected $casts = [
        'is_published' => 'boolean',
        'published_at' => 'datetime',
    ];

    public static function generateSlug(string $title): string
    {
        $slug = Str::slug($title);
        $original = $slug;
        $count = 1;
        while (static::where('slug', $slug)->exists()) {
            $slug = $original . '-' . $count++;
        }
        return $slug;
    }

    public function scopePublished($query)
    {
        return $query->where('is_published', true)
                     ->orderBy('published_at', 'desc');
    }

    public function comments()
    {
        return $this->hasMany(BlogComment::class);
    }

    public function approvedComments()
    {
        return $this->hasMany(BlogComment::class)->where('is_approved', true)->orderBy('created_at', 'asc');
    }

    /**
     * Body as clean HTML. Legacy Quill posts stored typed markdown (## / - ) as plain
     * paragraphs and joined words with &nbsp;; posts with structural HTML are kept as-is.
     */
    public function getNormalizedBodyAttribute(): string
    {
        $body = (string) $this->body;
        if ($body === '') {
            return '';
        }

        if (!preg_match('/<(h[1-6]|table|img|figure|pre|iframe)\b/i', $body)) {
            $text = preg_replace('/<\/p>\s*<p[^>]*>/i', "\n\n", $body);
            $text = preg_replace('/<br\s*\/?>/i', "\n", $text);
            $text = preg_replace('/<\/p>/i', "\n\n", $text);
            $text = html_entity_decode(trim(strip_tags($text)), ENT_QUOTES | ENT_HTML5, 'UTF-8');
            $text = str_replace("\u{00A0}", ' ', $text);

            if (preg_match('/^#{1,6} |^[-*] |\*\*/m', $text)) {
                $converter = new CommonMarkConverter([
                    'html_input'         => 'strip',
                    'allow_unsafe_links' => false,
                ]);
                $body = $converter->convert($text)->getContent();
            }
        }

        return str_replace(['&nbsp;', "\u{00A0}"], ' ', $body);
    }

    public function getReadingTimeAttribute(): int
    {
        $words = str_word_count(strip_tags($this->body));
        return max(1, (int) ceil($words / 200));
    }

    /**
     * Return a cover image URL without using Flysystem (avoids VisibilityConverter
     * interface error on shared hosting with outdated league/flysystem).
     */
    public function getCoverUrlAttribute(): ?string
    {
        if (empty($this->cover_image)) {
            return null;
        }
        // cover_image is stored as "blog/filename.jpg"
        return url('/blog-cover/' . ltrim($this->cover_image, '/'));
    }
}
