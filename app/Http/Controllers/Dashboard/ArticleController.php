<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Requests\Articles\StoreArticleRequest;
use App\Mail\ArticlePublishMail;
use App\Mail\NewsLetterMail;
use App\Models\Article;
use App\Models\ArticleInteraction;
use App\Models\CategorieArticle;
use App\Models\NewsletterAbonne;
use App\Models\StatutArticle;
use App\Models\TagsArticle;
use App\Models\TypeArticle;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ArticleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $articles = Article::with(['categorieArticle', 'statutArticle', 'employe', 'typeArticle'])
            ->latest()
            ->whereNotNull('type_article_id')
            ->paginate(10);

        // Statistiques
        $totalArticles = Article::count();
        $publishedArticles = Article::whereHas('statutArticle', fn($q) => $q->where('libelle', 'published'))->count();
        $draftArticles = Article::whereHas('statutArticle', fn($q) => $q->where('libelle', 'draft'))->count();

        return view('dashboard.articles', compact('articles', 'totalArticles', 'publishedArticles', 'draftArticles'));
    }

    public function list()
    {
        $articles = Article::with(['categorieArticle', 'statutArticle', 'employe', 'typeArticle'])
            ->latest()
            ->whereNotNull('type_article_id')
            ->paginate(10);

        // Statistiques
        $totalArticles = Article::count();
        $publishedArticles = Article::whereHas('statutArticle', fn($q) => $q->where('libelle', 'published'))->count();
        $draftArticles = Article::whereHas('statutArticle', fn($q) => $q->where('libelle', 'draft'))->count();

        return view('dashboard.articlesList', compact('articles', 'totalArticles', 'publishedArticles', 'draftArticles'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = CategorieArticle::all();
        $statuts = StatutArticle::all();

        return view('dashboard.articles', [
            'categories' => $categories,
            'statuts' => $statuts,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreArticleRequest $request)
    {
        $data = $request->validated();

        // dd($request->validated("image"));

        $imagePath = null;
        if ($request->hasFile('image')) {
            $extension = $request->file('image')->getClientOriginalExtension();
            $nextId = Article::max('id') + 1;
            $filename = 'article-' . $nextId . '-' . time() . '.' . $extension;
            $imagePath = $request->file('image')->storeAs('articles', $filename, 'public');
        }

        $category = CategorieArticle::firstOrCreate([
            "libelle" => $data["category"]
        ]);

        $statusValue = $data['status'];
        $statut = StatutArticle::firstOrCreate([
            "libelle" => $statusValue
        ]);

        $slug = Str::slug($data['title']);

        $typearticle = TypeArticle::firstOrCreate([
            'libelle' => $data['type_article']
        ]);

        $article = Article::create([
            'statut_article_id' => $statut->id,
            'categorie_article_id' => $category->id,
            'employe_id' => Auth::id(),
            'titre' => $data['title'],
            'subtitle' => $data['subtitle'],
            'slug' => $slug,
            'description' => $data['content'],
            'image' => $imagePath,
            'type_article_id' => $typearticle->id
        ]);

        if ($request->filled('tags')) {
            $tags = explode(',', $request->tags);
            foreach ($tags as $tag) {
                $tag = trim($tag);
                if ($tag) {
                    $tagModel = TagsArticle::firstOrCreate(['libelle' => $tag]);
                    $article->tags()->syncWithoutDetaching([$tagModel->id]);
                }
            }
        }

        $abonnes = NewsletterAbonne::where('actif', true)->pluck('email');
        foreach ($abonnes as $email) {
            Mail::to($email)->queue(new ArticlePublishMail($article));
        }

        return redirect()->route('dashboard.articles.index')->with('alert', [
            'type' => 'success', 
            'message' => 'Article publié avec succès !'
        ]);
    }


    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Article $article)
    {
        $categories = CategorieArticle::all();
        $statuts = StatutArticle::all();

        $articles = Article::with(['categorieArticle', 'statutArticle', 'employe'])
            ->latest()
            ->paginate(10);

        $articles = Article::with(['categorieArticle', 'statutArticle', 'employe'])
            ->latest()
            ->paginate(10);

        // Statistiques
        $totalArticles = Article::count();
        $publishedArticles = Article::whereHas('statutArticle', fn($q) => $q->where('libelle', 'published'))->count();
        $draftArticles = Article::whereHas('statutArticle', fn($q) => $q->where('libelle', 'draft'))->count();

        return view('dashboard.articles', compact('articles', 'article', 'categories', 'statuts', 'totalArticles', 'publishedArticles', 'draftArticles'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Article $article)
    {
        $validated = $request->validate([
            'title'        => 'required|string|max:255',
            'subtitle'     => 'nullable|string|max:255',
            'content'      => 'required|string',
            'tags'         => 'nullable|string|max:255',
            'image'        => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:10048',
            'category'     => 'required|string',
            'status' => 'nullable|string|in:brouillon,publie,archive',
            'publish_date' => 'nullable|date',
        ]);

        $imagePath = $article->image;

        if ($request->hasFile('image')) {

            if ($imagePath && Storage::disk('public')->exists($imagePath)) {
                Storage::disk('public')->delete($imagePath);
            }

            $extension = $request->file('image')->getClientOriginalExtension();
            $filename = 'article-' . $article->id . '-' . time() . '.' . $extension;
            $imagePath = $request->file('image')->storeAs('articles', $filename, 'public');
        }

        // Création de la catégorie
        $category = CategorieArticle::firstOrCreate([
            "libelle" => $validated["category"]
        ]);

        // Création du statut
        $statusValue = $validated['status'];
        $statut = StatutArticle::firstOrCreate([
            "libelle" => $statusValue
        ]);

        // Mise à jour
        $article->update([
            'titre' => $validated['title'],
            'subtitle' => $validated['subtitle'] ?? null,
            'slug' => Str::slug($validated['title']),
            'description' => $validated['content'],
            'publish_date' => $validated['publish_date'] ?? $article->publish_date,
            'categorie_article_id' => $category->id,
            'statut_article_id' => $statut->id,
            'image' => $imagePath,
        ]);

        return redirect()->route('dashboard.articles.index')
            ->with('alert', [
                'type' => 'success',
                'message' => 'Article mis à jour avec succès !'
            ]);
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Article $article)
    {
        if ($article->image && Storage::disk('public')->exists($article->image)) {
            Storage::disk('public')->delete($article->image);
        }

        $article->delete();

        return redirect()->route('dashboard.articles.index')
            ->with('alert', [
                'type' => 'success',
                'message' => 'Article supprimé avec succès !'
            ]);
    }
}
