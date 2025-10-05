<?php

namespace App\Models;

use App\Models\Article;
use App\Models\Evenement;
use App\Models\Media;
use App\Models\Publicite;
use App\Models\Sondage;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Employe extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'matricule',
        'date_embauche',
        'poste',
        'salaire',
        'statut'
    ];

    protected $casts = [
        'date_embauche' => 'date',
        'salaire' => 'decimal:2',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function articles(): HasMany
    {
        return $this->hasMany(Article::class);
    }

    public function media(): HasMany
    {
        return $this->hasMany(Media::class);
    }

    public function publicites(): HasMany
    {
        return $this->hasMany(Publicite::class);
    }

    public function sondages(): HasMany
    {
        return $this->hasMany(Sondage::class);
    }

    public function evenements(): HasMany
    {
        return $this->hasMany(Evenement::class);
    }
}
