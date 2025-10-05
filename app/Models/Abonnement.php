<?php

namespace App\Models;

use App\Models\Client;
use App\Models\Transaction;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Abonnement extends Model
{
    use HasFactory;

    protected $fillable = [
        'client_id',
        'type_abonnement',
        'date_debut',
        'date_fin',
        'statut',
        'montant',
        'transaction_id',
        'auto_renewal'
    ];

    protected $casts = [
        'date_debut' => 'date',
        'date_fin' => 'date',
        'montant' => 'decimal:2',
        'auto_renewal' => 'boolean',
    ];

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    public function transaction(): BelongsTo
    {
        return $this->belongsTo(Transaction::class);
    }

    public function isActif(): bool
    {
        return $this->statut === 'actif' && $this->date_fin >= now();
    }

}
