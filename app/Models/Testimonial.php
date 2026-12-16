<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Testimonial extends Model
{
    protected $fillable = ['name', 'role', 'company', 'content', 'avatar', 'rating', 'is_active', 'sort_order'];

    protected $casts = ['is_active' => 'boolean'];

    /**
     * @param  Builder<Testimonial>  $q
     * @return Builder<Testimonial>
     */
    public function scopeActive(Builder $q): Builder
    {
        return $q->where('is_active', true)->orderBy('sort_order');
    }
}
