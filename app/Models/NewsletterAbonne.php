<?php

namespace App\Models;

use App\Models\NewsLetter;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class NewsletterAbonne extends Model
{
    use HasFactory;

    protected $fillable = [
        'email',
        'date_abonnement',
        'actif'
    ];

    protected $casts = [
        'date_abonnement' => 'datetime',
        'actif' => 'boolean',
    ];
    
}
