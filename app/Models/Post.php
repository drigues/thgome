<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Sluggable\HasSlug;
use Spatie\Sluggable\SlugOptions;

class Post extends Model
{
    use HasSlug, SoftDeletes;

    protected $fillable = ['title', 'slug', 'excerpt', 'content', 'cover', 'is_published', 'published_at', 'meta_title', 'meta_description', 'sort_order'];

    protected $casts = ['is_published' => 'boolean', 'published_at' => 'datetime'];

    public function getSlugOptions(): SlugOptions
    {
        return SlugOptions::create()->generateSlugsFrom('title')->saveSlugsTo('slug')->doNotGenerateSlugsOnUpdate();
    }

    /**
     * @param  Builder<Post>  $q
     * @return Builder<Post>
     */
    public function scopePublished(Builder $q): Builder
    {
        return $q->where('is_published', true)->orderByDesc('published_at');
    }
}
