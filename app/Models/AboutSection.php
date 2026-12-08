<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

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
    ];
}