<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DemandeDevis extends Model
{
    use HasFactory;

    protected $fillable = [
        'entreprise',
        'nom',
        'email',
        'telephone',
        'secteur',
        'offre',
        'message',
    ];

}
