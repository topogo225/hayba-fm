<?php

namespace App\Models;

use App\Models\CategorieMedia;
use App\Models\Employe;
use App\Models\MediaInteraction;
use App\Models\StatutMedia;
use App\Models\TagsMedia;
use App\Models\TypeMedia;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Media extends Model
{
    use HasFactory;

    protected $fillable = [
        'titre',
        'slug',
        'subtitle',
        'description',
        'url',
        'type_media',
        'statut_media_id',
        'categorie_media_id',
        'employe_id',
        'type_media_id'
    ];

    protected $casts = [
        'created_at' => 'datetime',
    ];

    public function typeMedia(): BelongsTo
    {
        return $this->belongsTo(TypeMedia::class);
    }

    public function statutMedia(): BelongsTo
    {
        return $this->belongsTo(StatutMedia::class);
    }

    public function categorieMedia(): BelongsTo
    {
        return $this->belongsTo(CategorieMedia::class);
    }

    public function employe(): BelongsTo
    {
        return $this->belongsTo(Employe::class);
    }

    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(TagsMedia::class, 'media_tags', 'media_id', 'tag_media_id');
    }

    public function interactions(): HasMany
    {
        return $this->hasMany(MediaInteraction::class);
    }

    // Méthodes utiles
    public function vues()
    {
        return $this->interactions()->where('type', 'vue');
    }

    public function likes()
    {
        return $this->interactions()->where('type', 'like');
    }

    public function commentaires()
    {
        return $this->interactions()->where('type', 'commentaire');
    }

    public function scopeVideos($query)
    {
        return $query->whereHas('typeMedia', function ($q) {
            $q->where('libelle', 'video'); 
        });
    }
}
