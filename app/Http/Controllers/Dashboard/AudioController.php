<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Requests\Media\StoreAudioRequest;
use App\Models\CategorieMedia;
use App\Models\Media;
use App\Models\StatutMedia;
use App\Models\TagsMedia;
use App\Models\TypeMedia;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AudioController extends Controller
{
    public function index()
    {
        $audios = Media::with(['categorieMedia', 'statutMedia', 'tags'])
            ->whereHas('typeMedia', function($query) {
                $query->where('libelle', 'audio');
            })
            ->latest()
            ->paginate(10);

        $categories = CategorieMedia::all();
        $statuts = StatutMedia::all();

        return view('dashboard.audios', compact('audios', 'categories', 'statuts'));
    }

    public function list ()
    {
        $audios = Media::with(['categorieMedia', 'statutMedia', 'tags'])
            ->whereHas('typeMedia', function($query) {
                $query->where('libelle', 'audio');
            })
            ->latest()
            ->paginate(10);

        $categories = CategorieMedia::all();
        $statuts = StatutMedia::all();

        return view('dashboard.audioList', compact('audios', 'categories', 'statuts'));
    }

    public function create()
    {
        $categories = CategorieMedia::all();
        $statuts = StatutMedia::all();

        $audios = Media::with(['categorieMedia', 'statutMedia', 'tags'])
            ->whereHas('typeMedia', function($query) {
                $query->where('libelle', 'audio');
            })
            ->latest()
            ->paginate(10);

        return view('dashboard.audios', compact('audios', 'categories', 'statuts'));
    }

    public function store(StoreAudioRequest $request)
    {
        // dd($request->validated());

        $data = $request->validated();

        // Gestion du fichier audio
        // $urlPath = null;
        // if ($request->hasFile('url')) {
        //     $nextId = \App\Models\Media::max('id') + 1;
        //     $filename = 'audio-' . $nextId . '-' . time() . '.' . $request->file('url')->getClientOriginalExtension();
        //     $urlPath = $request->file('url')->storeAs('audios', $filename, 'public');
        // }

        // Catégorie et statut
        $category = CategorieMedia::firstOrCreate(['libelle' => $data['category']]);
        $status = StatutMedia::firstOrCreate(['libelle' => $data['status']]);

        // type media
        $typeMedia = TypeMedia::firstOrCreate(['libelle' => 'audio']);

        // Création du media
        $audio = Media::create([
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
                    $audio->tags()->syncWithoutDetaching([$tagModel->id]);
                }
            }
        }

        return redirect()->route('dashboard.audios.index')
            ->with('alert', ['type' => 'success', 'message' => 'Audio publié avec succès !']);
    }

    public function edit(Media $audio)
    {
        $categories = CategorieMedia::all();
        $statuts = StatutMedia::all();

        $audios = Media::with(['categorieMedia', 'statutMedia', 'tags'])
            ->whereHas('typeMedia', function($query) {
                $query->where('libelle', 'audio');
            })
            ->latest()
            ->paginate(10);

        return view('dashboard.audios', compact('audios', 'audio', 'categories', 'statuts'));
    }

    public function update(StoreAudioRequest $request, Media $audio)
    {
        $data = $request->validated();

        // Gestion du fichier audio
        // $urlPath = $audio->url;
        // if ($request->hasFile('url')) {
        //     if ($audio->url && Storage::disk('public')->exists($audio->url)) {
        //         Storage::disk('public')->delete($audio->url);
        //     }
        //     $filename = 'audio-' . time() . '.' . $request->file('url')->getClientOriginalExtension();
        //     $urlPath = $request->file('url')->storeAs('audios', $filename, 'public');
        // }

        $typeMedia = TypeMedia::firstOrCreate(['libelle' => 'audio']);

        $audio->update([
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
                $audio->tags()->syncWithoutDetaching([$tagModel->id]);
            }
        }

        return redirect()->route('dashboard.audios.index')
            ->with('alert', ['type' => 'success', 'message' => 'Audio mis à jour avec succès !']);
    }

    public function destroy(Media $audio)
    {
        if ($audio->url && Storage::disk('public')->exists($audio->url)) {
            Storage::disk('public')->delete($audio->url);
        }

        $audio->delete();

        return redirect()->route('dashboard.audios.index')
            ->with('alert', ['type' => 'success', 'message' => 'Audio supprimé avec succès !']);
    }
}