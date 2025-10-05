<?php

namespace App\Models;

use App\Models\Client;
use App\Models\Sondage;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SondageUtilisateur extends Model
{
    use HasFactory;

    protected $fillable = [
        'client_id',
        'sondage_id',
        'option_choisie',
        'commentaire'
    ];

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    public function sondage(): BelongsTo
    {
        return $this->belongsTo(Sondage::class);
    }

}
