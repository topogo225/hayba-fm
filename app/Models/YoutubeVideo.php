<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class YoutubeVideo extends Model
{
    use HasFactory;

    protected $fillable = [
        'youtube_id',
        'title',
        'thumbnail_url',
        'channel_name',
        'published_at'
    ];
}
