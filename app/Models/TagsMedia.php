<?php

namespace App\Models;

use App\Models\Media;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class TagsMedia extends Model
{
    use HasFactory;

    protected $fillable = [
        'libelle',
        'slug',
        'description'
    ];

    public function media(): BelongsToMany
    {
        return $this->belongsToMany(Media::class, 'media_tags', 'tag_media_id', 'media_id');
    }
}
