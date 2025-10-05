<?php

namespace App\Models;

use App\Models\Client;
use App\Models\Media;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MediaInteraction extends Model
{
    use HasFactory;

    protected $fillable = [
        'media_id',
        'client_id',
        'type',
        'contenu'
    ];

    public function media(): BelongsTo
    {
        return $this->belongsTo(Media::class);
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

}
