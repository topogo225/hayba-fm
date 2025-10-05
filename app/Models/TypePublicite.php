<?php

namespace App\Models;

use App\Models\Publicite;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TypePublicite extends Model
{
    use HasFactory;

    protected $fillable = [
        'libelle',
        'description'
    ];

    public function publicites(): HasMany
    {
        return $this->hasMany(Publicite::class);
    }

}
