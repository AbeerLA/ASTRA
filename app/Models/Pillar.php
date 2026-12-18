<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pillar extends Model
{
    protected $fillable = [
        'name',
        'category',
        'short_description',
        'description',
        'icon',
        'cover_image',
        'activities',
        'achievements',
        'sort_order',
        'is_active',
        'video_path',
        'video_url',
    ];

    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function media(): HasMany
{
    return $this->hasMany(PillarMedia::class)
        ->orderBy('sort_order')
        ->orderBy('id');
}
}