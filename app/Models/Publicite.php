<?php

namespace App\Models;

use App\Models\Employe;
use App\Models\Partenaire;
use App\Models\TypePublicite;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Publicite extends Model
{
    use HasFactory;

    protected $fillable = [
        'partenaire_id',
        'employe_id',
        'titre',
        'description',
        'fichier',
        'date_debut',
        'date_fin',
    ];


    protected $casts = [
        'duree' => 'integer',
        'date_debut' => 'date',
        'date_fin' => 'date',
    ];

    public function partenaire(): BelongsTo
    {
        return $this->belongsTo(Partenaire::class);
    }

    public function typePublicite(): BelongsTo
    {
        return $this->belongsTo(TypePublicite::class);
    }

    public function employe(): BelongsTo
    {
        return $this->belongsTo(Employe::class);
    }

    public function isActive(): bool
    {
        return $this->statut === 'active' && 
               $this->date_debut <= now() && 
               $this->date_fin >= now();
    }

}
