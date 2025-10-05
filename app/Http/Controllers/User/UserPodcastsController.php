<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Media;
use Illuminate\Http\Request;

class UserPodcastsController extends Controller
{
    public function AudioPodcasts ()
    {
        $podcasts = Media::whereHas('typeMedia', function ($query) {
            $query->where('libelle', 'audio');
        })->latest()->get();

        return view ("user.podcasts.audio", compact('podcasts'));
    }

    public function VideoPodasts ()
    {
        $podcasts = Media::whereHas('typeMedia', function ($query) {
            $query->where('libelle', 'videos');
        })->latest()->get();

        return view ("user.podcasts.video", compact('podcasts'));
    }
}
