<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Don extends Model
{
    use HasFactory;

    protected $fillable = [
        'client_id',
        'montant',
        'devise',
        'moyen_paiement',
        'reference',
        'statut',
        'date_confirmation',
        'date_dons',
    ];

    public function client () : BelongsTo
    {
        return $this->belongsTo(Client::class);
    }
}
