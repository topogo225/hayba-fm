<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\CategorieArticle;
use App\Models\CategorieMedia;
use App\Models\Contribution;
use App\Models\Media;
use App\Models\Partenaire;
use App\Models\Publicite;
use App\Models\StatutArticle;
use App\Models\StatutMedia;
use App\Models\TypeArticle;
use App\Models\TypeMedia;
use App\Models\YoutubeVideo;
use Carbon\Carbon;
use Exception;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class UserContentController extends Controller
{
    public function getData()
    {
        $articles = Article::with(['categorieArticle', 'statutArticle', 'employe'])
            ->orderBy('created_at', 'desc')
            ->limit(4)
            ->get();

        $totalArticles = Article::count();
        $publishedArticles = Article::whereHas('statutArticle', fn($q) => $q->where('libelle', 'brouillon'))->count();

        $videos = Media::whereHas('typeMedia', fn($q) => $q->where('libelle', 'videos'))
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

        $channelName = "UCZdoFD-ysmHhuuZYsU_GNDQ";
        $apiKey = env("GOOGLE_CLOUD_APIKEY");

        $youtubevideos = $this->getYoutubeVideos($channelName, $apiKey);

        $youtubevideos = $youtubevideos->take(3);

        $partenaires = Partenaire::all();

        $contributions = Contribution::latest()->get();
        $contributionsCount = $contributions->count();

        $podcasts = Media::whereHas('typeMedia', function ($query) {
            $query->where('libelle', 'audio');
        })->latest()->take(4)->get();

        return compact(
            'articles', 'totalArticles', 'publishedArticles',
            'videos', 'categories', 'statuts', 'youtubevideos', 'typeArticles', 'typeMedia',
            'categorieArticle', 'statutArticle', 'partenaires', 'podcasts', 'contributions', 'contributionsCount'
        );
    }

    public function index () 
    {
        return view('user.acceuil.index', $this->getData());
    }

    private function getYoutubeVideos($channelId, $apiKey)
    {
        try {
            $hasVideos = YoutubeVideo::exists();
            
            if ($hasVideos) {
                \Log::info("Vidéos déjà en cache, pas d'appel API");
                return YoutubeVideo::orderBy('published_at', 'desc')->get();
            }

            \Log::info("Table vide, interrogation de l'API YouTube pour la chaîne $channelId");

            $response = Http::withoutVerifying()->get("https://www.googleapis.com/youtube/v3/search", [
                'part' => 'snippet',
                'channelId' => $channelId,
                'type' => 'video',
                'order' => 'date',
                'maxResults' => 10,
                'key' => $apiKey,
            ]);

            $data = $response->json();

            if (isset($data['error'])) {
                throw new Exception("YouTube API Error: " . $data['error']['message']);
            }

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
                                'channel_name'  => $video['snippet']['channelTitle'] ?? '',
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

    public function fetchYoutubeVideos()
    {
        $apiKey = env('GOOGLE_CLOUD_APIKEY');
        $channelId = 'UCZdoFD-ysmHhuuZYsU_GNDQ';
        
        return $this->getYoutubeVideos($channelId, $apiKey);
    }
}
