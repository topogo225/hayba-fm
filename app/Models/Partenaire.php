<?php

namespace App\Models;

use App\Models\Publicite;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Partenaire extends Model
{
    use HasFactory;

    protected $fillable = [
        'nom',
        'description',
        'email',
        'contact',
        'site_web',
        'reseaux',
        'adresse',
        'secteur_activite',
        'logo',
        'type_partenariat',
        'date_debut',
        'date_fin',
    ];

    public function publicites(): HasMany
    {
        return $this->hasMany(Publicite::class);
    }
}
