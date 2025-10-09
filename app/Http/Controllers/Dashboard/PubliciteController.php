<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Requests\Publicites\StorePubliciteRequest;
use App\Models\Partenaire;
use App\Models\Publicite;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PubliciteController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $partenaires = Partenaire::all();

        $publicites = Publicite::paginate();

        $totalPublicite = Publicite::count();

        return view ("dashboard.publicites", compact('partenaires', 'publicites', 'totalPublicite'));
    }

    public function list()
    {
        $partenaires = Partenaire::all();

        $publicites = Publicite::paginate();

        $totalPublicite = Publicite::count();

        return view ("dashboard.publicitesList", compact('partenaires', 'publicites', 'totalPublicite'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StorePubliciteRequest $request)
    {
        // dd($request->validated());
        
        $data = $request->validated();

        if ($request->hasFile('fichier')) {

            $extension = $request->file('fichier')->getClientOriginalExtension();
            $nextId = Publicite::max('id') + 1;
            $fileName = 'pub-' . $nextId . '-' . time() . '.' . $extension;
            $data['fichier'] = $request->file('fichier')->storeAs('publicites', $fileName, 'public');

        }

        Publicite::create([
            'partenaire_id' => $data['partenaire_id'],
            'employe_id' => Auth::id(),
            'titre' => $data['titre'],
            'description' => $data['description'],
            'fichier' => $data['fichier'],
            'date_debut' => $data['date_debut'],
            'date_fin' => $data['date_fin']
        ]);

        return redirect()->back()->with('alert', [
            'type' => 'success',
            'message' => 'Publicité enregistrée avec succès.'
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
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Publicite $publicite)
    {
        $publicite->delete();

        return redirect()->back()->with('alert', [
            'type' => 'success',
            'message' => 'Publicité supprimée avec succès.'
        ]);
    }
}
