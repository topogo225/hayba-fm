<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Contribution;
use Illuminate\Http\Request;

class UserArticleController extends Controller
{
    public function index()
    {
        $articles = Article::with(['categorieArticle', 'statutArticle', 'employe'])
            ->orderBy('created_at', 'desc')->limit(10)->get();

        // Statistiques
        $totalArticles = Article::count();
        $publishedArticles = Article::whereHas('statutArticle', fn($q) => $q->where('libelle', 'published'))->count();

        return view('user.acceuil.index', compact('articles', 'totalArticles', 'publishedArticles',));
    }
}
