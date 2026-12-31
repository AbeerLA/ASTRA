<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Relations\HasMany;

use Illuminate\Database\Eloquent\Model;

class Facility extends Model
{
    protected $fillable = [
        'name',
        'category',
        'short_description',
        'description',
        'image_path',
        'address',
        'operating_hours',
        'contact',
        'sort_order',
        'is_active',
        'video_path',
        'video_url',
        'slug',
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
    return $this->hasMany(FacilityMedia::class)
        ->orderBy('sort_order')
        ->orderBy('id');
}

public function getRouteKeyName(): string
{
    return 'slug';
}
}