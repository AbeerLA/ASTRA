<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TourismDestinationMedia extends Model
{
    protected $table = 'tourism_destination_media';

    protected $fillable = [
        'tourism_destination_id',
        'type',
        'file_path',
        'video_url',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
        ];
    }

    public function destination(): BelongsTo
    {
        return $this->belongsTo(TourismDestination::class, 'tourism_destination_id');
    }
}