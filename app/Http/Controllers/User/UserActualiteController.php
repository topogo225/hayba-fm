<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\ArticleInteraction;
use App\Models\CategorieArticle;
use App\Models\CategorieMedia;
use App\Models\Contribution;
use App\Models\Media;
use App\Models\Partenaire;
use App\Models\Publicite;
use App\Models\Sondage;
use App\Models\StatutArticle;
use App\Models\StatutMedia;
use App\Models\TypeArticle;
use App\Models\TypeMedia;
use App\Models\YoutubeVideo;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class UserActualiteController extends Controller
{
    private function getYoutubeVideos($channelName, $apiKey)
    {
        try {
            $channelId = $this->getChannelId($channelName, $apiKey);

            $response = Http::withoutVerifying()->get("https://www.googleapis.com/youtube/v3/search", [
                'part' => 'snippet',
                'channelId' => $channelId,
                'type' => 'video',
                'order' => 'date',
                'maxResults' => 10,
                'key' => $apiKey,
            ]);

            $data = $response->json();

            if (!empty($data['items'])) {
                foreach ($data['items'] as $video) {
                    $videoId = $video['id']['videoId'] ?? null;
                    if ($videoId) {
                        $publishedAt = $video['snippet']['publishedAt'] ?? null;
                        if ($publishedAt) {
                            $publishedAt = Carbon::parse($publishedAt)->format('Y-m-d H:i:s');
                        }

                        YoutubeVideo::updateOrCreate(
                            ['youtube_id' => $videoId],
                            [
                                'title'         => $video['snippet']['title'] ?? '',
                                'thumbnail_url' => $video['snippet']['thumbnails']['medium']['url'] ?? null,
                                'channel_name'  => $channelName,
                                'published_at'  => $publishedAt,
                            ]
                        );
                    }
                }
            }

            return YoutubeVideo::orderBy('published_at', 'desc')->get();

        } catch (Exception $e) {
            \Log::error("YouTube API Error: " . $e->getMessage());
            return YoutubeVideo::orderBy('published_at', 'desc')->get();
        }
    }

    public function getData()
    {
        $articles = Article::with(['categorieArticle', 'statutArticle', 'employe'])
            ->orderBy('created_at', 'desc')
            ->latest()->paginate(12);

        $totalArticles = Article::count();
        $publishedArticles = Article::whereHas('statutArticle', fn($q) => $q->where('libelle', 'published'))->count();
        $draftArticles = Article::whereHas('statutArticle', fn($q) => $q->where('libelle', 'draft'))->count();

        $videos = Media::whereHas('typeMedia', fn($q) => $q->where('libelle', 'video'))
            ->with(['categorieMedia', 'statutMedia', 'tags'])
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        $categories = CategorieMedia::all(); // catégorie des médias
        $statuts = StatutMedia::all(); // statut des mémdias

        $typeArticles = TypeArticle::all();
        $typeMedia = TypeMedia::all();

        $categorieArticle = CategorieArticle::all();
        $statutArticle = StatutArticle::all();

        $channelName = "HaYbaJumla";
        $apiKey = env("GOOGLE_CLOUD_APIKEY");

        $youtubevideos = $this->getYoutubeVideos($channelName, $apiKey);

        $youtubevideos = $youtubevideos->take(3);

        $partenaires = Partenaire::all();

        $sondagesAll = Sondage::with('employe.user')->latest()->get();

        $sondagesRecents = Sondage::with('employe.user')
                              ->latest('created_at')
                              ->take(4)
                              ->get();

        $contributions = Contribution::latest()->get();
        $contributionsCount = $contributions->count();

        $pubs = Publicite::all();

        return compact(
            'articles', 'totalArticles', 'publishedArticles', 'draftArticles',
            'videos', 'categories', 'statuts', 'youtubevideos', 'typeArticles', 'typeMedia',
            'categorieArticle', 'statutArticle', 'partenaires', 'sondagesAll', 'sondagesRecents',
            'contributions', 'contributionsCount', 'pubs'
        );
    }

    public function index ()
    {
        return view('user.actualites.index', $this->getData());
    }

    private function getChannelId($channelName, $apiKey)
    {        
        $response = Http::withoutVerifying()->get("https://www.googleapis.com/youtube/v3/search", [
            'part' => 'snippet',
            'type' => 'channel',
            'q' => $channelName,
            'key' => $apiKey,
        ]);

        $data = $response->json();

        if (empty($data['items'][0]['id']['channelId'])) {
            throw new Exception("Chaîne YouTube '$channelName' non trouvée");
        }

        return $data['items'][0]['id']['channelId'];
    }

    public function show($slug)
    {
        $article = Article::where('slug', $slug)->with(['categorieArticle','interactions'])->firstOrFail();

        $articleInteractions = ArticleInteraction::with(['article', 'client.user'])->where('article_id', $article->id)->latest()->get();

        $similaires = Article::where('categorie_article_id', $article->categorie_article_id)
                    ->where('id', '!=', $article->id)
                    ->latest()
                    ->take(4)
                    ->get();

        $contributions = Contribution::latest()->get();
        $contributionsCount = $contributions->count();

        return view('user.actualites.show', compact('article', 'similaires', 'articleInteractions', 'contributions', 'contributionsCount'));
    }
    
}
