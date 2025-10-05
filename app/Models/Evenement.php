<?php

namespace App\Models;

use App\Models\Employe;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Evenement extends Model
{
    use HasFactory;

    protected $fillable = [
        'employe_id',
        'titre',
        'description',
        'objectif',
        'statut'
    ];

    public function employe(): BelongsTo
    {
        return $this->belongsTo(Employe::class);
    }

}
