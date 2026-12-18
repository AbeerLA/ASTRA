<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TourismDestination extends Model
{
    protected $fillable = [
        'name',
        'category',
        'short_description',
        'description',
        'cover_image',
        'address',
        'maps_url',
        'opening_hours',
        'entrance_fee',
        'price_per_person',
        'booking_contact',
        'sort_order',
        'is_active',
        'video_path',
        'video_url',
    ];

    protected function casts(): array
    {
        return [
            'entrance_fee' => 'decimal:2',
            'price_per_person' => 'decimal:2',
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function media(): HasMany
    {
        return $this->hasMany(TourismDestinationMedia::class)
            ->orderBy('sort_order')
            ->orderBy('id');
    }
}