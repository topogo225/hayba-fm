<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Article;
use Illuminate\Http\Request;

class UserSearchController extends Controller
{
    public function index(Request $request)
    {
        $query = $request->input('q');

        $articles = Article::query()
            ->when($query, function ($q) use ($query) {
                $q->where('titre', 'LIKE', "%{$query}%")
                ->orWhere('description', 'LIKE', "%{$query}%")
                ->orWhere('slug', 'LIKE', "%{$query}%");
            })
            ->when(!$query, function ($q) {
                $q->whereRaw('0 = 1');
            })
            ->orderByDesc('created_at')
            ->paginate(10);

        return view('user.search.index', compact('articles', 'query'));
    }
    
}
