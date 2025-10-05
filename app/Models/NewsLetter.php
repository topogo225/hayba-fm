<?php

namespace App\Models;

use App\Models\NewsletterAbonne;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class NewsLetter extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'subject',
        'content',
        'category',
        'send_date',
        'cover_image',
        'employe_id'
    ];


    protected $casts = [
        'date_envoi' => 'date',
        'envoye' => 'boolean',
    ];

    public function employe(): BelongsTo {
        return $this->belongsTo(Employe::class);
    }

    public function abonnes(): HasMany
    {
        return $this->hasMany(NewsletterAbonne::class);
    }

}
