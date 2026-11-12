<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class CustomPage extends Model
{
    protected $fillable = [
        'title', 'slug', 'subtitle', 'content', 'status', 'show_in_menu', 'menu_order',
        'meta_title', 'meta_description',
    ];

    protected function casts(): array
    {
        return ['show_in_menu' => 'boolean'];
    }

    protected static function booted(): void
    {
        static::saving(function (CustomPage $page) {
            $page->slug = Str::slug($page->slug ?: $page->title);
        });
    }

    public function scopePublished(Builder $q): Builder
    {
        return $q->where('status', 'published');
    }

    public function scopeInMenu(Builder $q): Builder
    {
        return $q->published()->where('show_in_menu', true)->orderBy('menu_order')->orderBy('title');
    }

    /** Slugs that would collide with existing routes or system paths. */
    public static function reservedSlugs(): array
    {
        $paths = collect(app('router')->getRoutes()->getRoutes())
            ->map(fn ($r) => explode('/', trim($r->uri(), '/'))[0])
            ->filter()->unique()->values()->all();

        return array_merge($paths, ['admin', 'storage', 'assets', 'login', 'logout', 'api', 'up', 'livewire', 'filament']);
    }

    public function url(): string
    {
        return url($this->slug);
    }
}
