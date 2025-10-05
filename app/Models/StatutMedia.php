<?php

namespace App\Models;

use App\Models\Media;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class StatutMedia extends Model
{
    use HasFactory;

    protected $fillable = ['libelle'];

    public function media(): HasMany
    {
        return $this->hasMany(Media::class);
    }
}
