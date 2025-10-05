<?php

namespace App\Models;

use App\Models\ArticleInteraction;
use App\Models\CategorieArticle;
use App\Models\Employe;
use App\Models\StatutArticle;
use App\Models\TagsArticle;
use App\Models\TypeArticle;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Article extends Model
{
    use HasFactory;

    protected $fillable = [
        'titre',
        'slug',
        'subtitle',
        'description',
        'image',
        'statut_article_id',
        'categorie_article_id',
        'type_article_id',
        'employe_id'
    ];

    protected $casts = [
        'created_at' => 'datetime',
    ];


    public function statutArticle(): BelongsTo
    {
        return $this->belongsTo(StatutArticle::class);
    }

    public function categorieArticle(): BelongsTo
    {
        return $this->belongsTo(CategorieArticle::class);
    }

    public function typeArticle(): BelongsTo
    {
        return $this->belongsTo(TypeArticle::class);
    }

    public function employe(): BelongsTo
    {
        return $this->belongsTo(Employe::class);
    }

    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(TagsArticle::class, 'article_tags', 'article_id', 'tag_article_id');
    }

    public function interactions(): HasMany
    {
        return $this->hasMany(ArticleInteraction::class);
    }

}
