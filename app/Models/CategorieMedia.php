<?php

namespace App\Models;

use App\Models\Media;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CategorieMedia extends Model
{
    use HasFactory;

    protected $table = 'categorie_media';
    
    protected $fillable = [
        'libelle',
        'description'
    ];

    public function media(): HasMany
    {
        return $this->hasMany(Media::class);
    }
}
