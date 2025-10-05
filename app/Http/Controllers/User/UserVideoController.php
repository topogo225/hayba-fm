<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\CategorieMedia;
use App\Models\Media;
use App\Models\StatutMedia;
use App\Models\YoutubeVideo;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class UserVideoController extends Controller
{
    public function index()
    {
        $videos = Media::whereHas('typeMedia', function ($q) {
            $q->where('libelle', 'media');
        })->with(['categorieMedia', 'statutMedia', 'tags'])
        ->orderBy('created_at', 'desc')
        ->limit(10)
        ->get();       

        return view("user.actualites.index", compact('videos', 'categories', 'statuts'));
    }

}