<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Post extends Model
{
    protected $fillable = [
        'title', 'slug', 'excerpt', 'content', 'image', 'category', 'tags',
        'author_name', 'author_role', 'author_image', 'status', 'published_at',
        'meta_title', 'meta_description',
    ];

    protected function casts(): array
    {
        return ['tags' => 'array', 'published_at' => 'datetime'];
    }

    protected static function booted(): void
    {
        static::saving(function (Post $post) {
            if (blank($post->slug)) {
                $post->slug = Str::slug($post->title);
            }
            // keep slugs unique
            $base = $post->slug = Str::slug($post->slug);
            $i = 2;
            while (static::where('slug', $post->slug)->where('id', '!=', $post->id ?? 0)->exists()) {
                $post->slug = $base . '-' . $i++;
            }
            if ($post->status === 'published' && ! $post->published_at) {
                $post->published_at = now();
            }
        });
    }

    public function scopePublished(Builder $q): Builder
    {
        return $q->where('status', 'published')->where('published_at', '<=', now());
    }

    public function url(): string
    {
        return route('blog.show', $this->slug);
    }

    public function imageUrl(): string
    {
        return cms_img($this->image ?: 'assets/images/blog/blog-1.png');
    }

    public function authorImageUrl(): string
    {
        return cms_img($this->author_image ?: 'assets/images/author/author__one.png');
    }

    public function summary(int $words = 22): string
    {
        return $this->excerpt ?: Str::words(strip_tags((string) $this->content), $words);
    }
}
