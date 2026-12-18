<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PillarMedia extends Model
{
    protected $fillable = [
        'pillar_id',
        'type',
        'file_path',
        'video_url',
        'sort_order',
    ];

    public function pillar(): BelongsTo
    {
        return $this->belongsTo(Pillar::class);
    }
}