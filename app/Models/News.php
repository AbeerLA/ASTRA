<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class News extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'category',
        'excerpt',
        'content',
        'featured_image',
        'author',
        'published_at',
        'status',
        'video_path',
        'video_url',
    ];

    protected function casts(): array
    {
        return [
            'published_at' => 'datetime',
        ];
    }

    public function media(): HasMany
    {
        return $this->hasMany(NewsMedia::class)
            ->orderBy('sort_order')
            ->orderBy('id');
    }
}