<?php

namespace App\Models;

use App\Models\Article;
use App\Models\Client;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ArticleInteraction extends Model
{
    use HasFactory;

    protected $fillable = [
        'article_id',
        'client_id',
        'type',
        'contenu'
    ];

    public function article(): BelongsTo
    {
        return $this->belongsTo(Article::class);
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

}
