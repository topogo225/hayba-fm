<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Requests\Media\StoreMediaRequest;
use App\Models\CategorieMedia;
use App\Models\Media;
use App\Models\StatutMedia;
use App\Models\TagsMedia;
use App\Models\TypeMedia;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class VideoController extends Controller
{
    public function index()
    {
        $videos = Media::whereHas('typeMedia', function ($q) {
            $q->where('libelle', 'videos');
        })->with(['categorieMedia', 'statutMedia', 'tags'])
            ->latest()
            ->paginate(10);;

        $categories = CategorieMedia::all();
        $statuts = StatutMedia::all();

        return view('dashboard.videos', compact('videos', 'categories', 'statuts'));
    }

    public function list()
    {
        $videos = Media::whereHas('typeMedia', function ($q) {
            $q->where('libelle', 'videos');
        })->with(['categorieMedia', 'statutMedia', 'tags'])
            ->latest()
            ->paginate(10);;

        $categories = CategorieMedia::all();
        $statuts = StatutMedia::all();

        return view('dashboard.videoList', compact('videos', 'categories', 'statuts'));
    }

    public function create()
    {
        $categories = CategorieMedia::all();
        $statuts = StatutMedia::all();

        $videos = Media::whereHas('typeMedia', function ($q) {
            $q->where('libelle', 'video');
        })->with(['categorieMedia', 'statutMedia', 'tags'])
            ->latest()
            ->paginate(10);;

        return view('dashboard.videos', compact('videos', 'categories', 'statuts'));
    }

    public function store(StoreMediaRequest $request)
    {
        // dd($request->validated());
        
        $data = $request->validated();

        // Gestion du fichier vidéo
        // $urlPath = null;
        // if ($request->hasFile('url')) {
        //     $filename = 'video-' . time() . '.' . $request->file('url')->getClientOriginalExtension();
        //     $urlPath = $request->file('url')->storeAs('videos', $filename, 'public');
        // }

        // Catégorie et statut
        $category = CategorieMedia::firstOrCreate(['libelle' => $data['category']]);
        $status = StatutMedia::firstOrCreate(['libelle' => $data['status']]);

        // type media
        $typeMedia = TypeMedia::firstOrCreate(['libelle' => 'videos']);

        // Création du media
        $video = Media::create([
            'titre' => $data['title'],
            'slug' => Str::slug($data['title']),
            'subtitle' => $data['subtitle'] ?? null,
            'description' => $data['content'] ?? null,
            'url' => $data['url'],
            'type_media_id' => $typeMedia->id,
            'categorie_media_id' => $category->id,
            'statut_media_id' => $status->id,
            'employe_id' => Auth::id(),
        ]);


        // Tags
        if (!empty($data['tags'])) {
            $tags = explode(',', $data['tags']);
            foreach ($tags as $tag) {
                $tag = trim($tag);
                if($tag) {
                    $tagModel = TagsMedia::firstOrCreate(['libelle' => trim($tag)]);
                    $video->tags()->syncWithoutDetaching([$tagModel->id]);
                }
            }
        }

        return redirect()->route('dashboard.videos.index')
            ->with('alert', ['type' => 'success', 'message' => 'Vidéo publiée avec succès !']);
    }

    public function edit(Media $video)
    {
        $categories = CategorieMedia::all();
        $statuts = StatutMedia::all();

        $videos = Media::whereHas('typeMedia', function ($q) {
            $q->where('libelle', 'videos');
        })->with(['categorieMedia', 'statutMedia', 'tags'])
            ->latest()
            ->paginate(10);;

        return view('dashboard.videos', compact('videos', 'video', 'categories', 'statuts'));
    }

    public function update(StoreMediaRequest $request, Media $video)
    {
        $data = $request->validated();

        // Gestion du fichier vidéo
        // $urlPath = $video->url;
        // if ($request->hasFile('url')) {
        //     if ($video->url && Storage::disk('public')->exists($video->url)) {
        //         Storage::disk('public')->delete($video->url);
        //     }
        //     $filename = 'video-' . time() . '.' . $request->file('url')->getClientOriginalExtension();
        //     $urlPath = $request->file('url')->storeAs('videos', $filename, 'public');
        // }

        $typeMedia = TypeMedia::firstOrCreate(['libelle' => 'videos']);

        $video->update([
            'titre' => $data['title'],
            'slug' => Str::slug($data['title']),
            'subtitle' => $data['subtitle'] ?? null,
            'description' => $data['content'] ?? null,
            'url' => $data['url'],
            'type_media_id' => $typeMedia->id,
            'categorie_media_id' => CategorieMedia::firstOrCreate(['libelle' => $data['category']])->id,
            'statut_media_id' => StatutMedia::firstOrCreate(['libelle' => $data['status']])->id,
            'employe_id' => Auth::id(),
        ]);

        // Tags
        if (!empty($data['tags'])) {
            $tags = explode(',', $data['tags']);
            foreach ($tags as $tag) {
                $tagModel = TagsMedia::firstOrCreate(['libelle' => trim($tag)]);
                $video->tags()->syncWithoutDetaching([$tagModel->id]);
            }
        }

        return redirect()->route('dashboard.videos.index')->with('alert', [
            'type' => 'success',
            'message' => 'Vidéo mise à jour avec succès !'
        ]);
    }

    public function destroy(Media $video)
    {
        if ($video->url && Storage::disk('public')->exists($video->url)) {
            Storage::disk('public')->delete($video->url);
        }

        $video->delete();

        return redirect()->route('dashboard.videos.index')
            ->with('alert', ['type' => 'success', 'message' => 'Vidéo supprimée avec succès !']);
    }
}
