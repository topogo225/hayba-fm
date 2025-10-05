<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Client extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'news_letter_id',
    ];

    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }

    public function newsletter(): BelongsTo
    {
        return $this->belongsTo(NewsLetter::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function abonnements(): HasMany
    {
        return $this->hasMany(Abonnement::class);
    }

    public function mediaInteractions(): HasMany
    {
        return $this->hasMany(MediaInteraction::class);
    }

    public function articleInteractions(): HasMany
    {
        return $this->hasMany(ArticleInteraction::class);
    }

    public function sondageReponses(): HasMany
    {
        return $this->hasMany(SondageUtilisateur::class);
    }

    public function abonnementActif()
    {
        return $this->abonnements()->where('statut', 'actif')
                   ->where('date_fin', '>=', now())
                   ->first();
    }

    public function newsletterabonne(): HasOne
    {
        return $this->hasOne(NewsletterAbonne::class);
    }

    public function dons () : HasMany
    {
        return $this->hasMany(Don::class);
    }
}

