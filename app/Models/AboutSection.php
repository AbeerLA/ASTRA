<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AboutSection extends Model
{
    protected $fillable = [
        'image_path',
        'badge_text',
        'title',
        'description',
        'vision_title',
        'vision_content',
        'mission_title',
        'mission_content',
        'video_path',
        'video_url',
    ];

    public function media(): HasMany
    {
        return $this->hasMany(AboutMedia::class)
            ->orderBy('sort_order')
            ->orderBy('id');
    }
}