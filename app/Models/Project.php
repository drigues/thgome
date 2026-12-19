<?php

namespace App\Models;

use Database\Factories\ProjectFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Image\Enums\Fit;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;
use Spatie\Sluggable\HasSlug;
use Spatie\Sluggable\SlugOptions;

class Project extends Model implements HasMedia
{
    /** @use HasFactory<ProjectFactory> */
    use HasFactory, HasSlug, InteractsWithMedia, SoftDeletes;

    protected $fillable = [
        'title', 'slug', 'excerpt', 'description', 'description_two', 'image_block_layout', 'client', 'url',
        'app_store_url', 'google_play_url',
        'year', 'category_id', 'is_featured', 'is_active',
        'sort_order', 'meta_title', 'meta_description', 'video_embeds',
    ];

    protected $casts = [
        'is_featured' => 'boolean',
        'is_active' => 'boolean',
        'video_embeds' => 'array',
    ];

    public function getSlugOptions(): SlugOptions
    {
        return SlugOptions::create()
            ->generateSlugsFrom('title')
            ->saveSlugsTo('slug')
            ->doNotGenerateSlugsOnUpdate();
    }

    /**
     * @return BelongsTo<Category, $this>
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('cover')->singleFile();
        $this->addMediaCollection('thumbnail')->singleFile();
        $this->addMediaCollection('pitch')->singleFile();
        $this->addMediaCollection('gallery');
        $this->addMediaCollection('image_block');
        $this->addMediaCollection('videos');
    }

    public function registerMediaConversions(?Media $media = null): void
    {
        $this->addMediaConversion('hero')
            ->performOnCollections('cover')
            ->fit(Fit::Max, 2880, 2880)
            ->format('webp')
            ->quality(95)
            ->nonQueued();

        $this->addMediaConversion('hero-md')
            ->performOnCollections('cover')
            ->fit(Fit::Max, 1440, 1440)
            ->format('webp')
            ->quality(95)
            ->nonQueued();
    }

    public function getCoverUrlAttribute(): string
    {
        return $this->getFirstMediaUrl('cover') ?: asset('images/placeholder.jpg');
    }

    public function getThumbnailUrlAttribute(): string
    {
        return $this->getFirstMediaUrl('thumbnail')
            ?: $this->getFirstMediaUrl('cover')
            ?: asset('images/placeholder.jpg');
    }

    /**
     * @param  Builder<Project>  $q
     * @return Builder<Project>
     */
    public function scopeActive(Builder $q): Builder
    {
        return $q->where('is_active', true);
    }

    /**
     * @param  Builder<Project>  $q
     * @return Builder<Project>
     */
    public function scopeFeatured(Builder $q): Builder
    {
        return $q->where('is_featured', true);
    }

    /**
     * @param  Builder<Project>  $q
     * @return Builder<Project>
     */
    public function scopeOrdered(Builder $q): Builder
    {
        return $q->orderBy('sort_order')->orderByDesc('year');
    }
}
