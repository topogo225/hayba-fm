<?php

namespace App\Models;

use App\Models\Employe;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Sondage extends Model
{
    use HasFactory;

    protected $fillable = [
        'employe_id',
        'titre',
        'description',
        'option1',
        'option2',
        'option3',
        'option4',
        'date_debut',
        'date_fin',
        'actif'
    ];

    protected $casts = [
        'choix_multiple' => 'boolean',
        'date_debut' => 'datetime',
        'date_fin' => 'datetime',
        'actif' => 'boolean',
    ];

    public function employe(): BelongsTo
    {
        return $this->belongsTo(Employe::class);
    }

    public function reponses(): HasMany
    {
        return $this->hasMany(SondageUtilisateur::class);
    }

    public function getOptionsAttribute()
    {
        return collect([
            'option1' => $this->option1,
            'option2' => $this->option2,
            'option3' => $this->option3,
            'option4' => $this->option4,
        ])->filter()->toArray();
    }

    public function isActif(): bool
    {
        return $this->actif && 
               $this->date_debut <= now() && 
               ($this->date_fin === null || $this->date_fin >= now());
    }

    public function participations()
    {
        return $this->hasMany(SondageUtilisateur::class, 'sondage_id');
    }


}
