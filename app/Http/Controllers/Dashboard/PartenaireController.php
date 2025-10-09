<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Requests\Partenaires\StorePartenaireRequest;
use App\Models\Partenaire;
use Illuminate\Http\Request;

class PartenaireController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $partenaires = Partenaire::paginate(10);
        return view ("dashboard.partenaires")->with('partenaires', $partenaires);
    }

    public function list()
    {
        $partenaires = Partenaire::paginate(10);
        return view ("dashboard.partenairesList")->with('partenaires', $partenaires);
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
    public function store(StorePartenaireRequest $request)
    {
        $data = $request->validated();

        $logoPath = null;
        if ($request->hasFile('logo')) {
            $extension = $request->file('logo')->getClientOriginalExtension();
            $nextId = Partenaire::max('id') + 1;
            $logoName = 'logo-' . $nextId . '-' . time() . '.' . $extension;
            $logoPath = $request->file('logo')->storeAs('partenaires', $logoName, 'public');
        }

        $partenaire = Partenaire::create([
            'nom' => $request->nom,
            'description' => $request->description,
            'email' => $request->email,
            'contact' => $request->contact,
            'site_web' => $request->site_web,
            'reseaux' => $request->reseaux,
            'adresse' => $request->adresse,
            'secteur_activite' => $request->secteur_activite,
            'logo' => $logoPath,
            'type_partenariat' => $request->type_partenariat,
            'date_debut' => $request->date_debut,
            'date_fin' => $request->date_fin,
        ]);

        return redirect()->back()->with('alert', [
            'type' => 'success',
            'message' => 'Partenaire ajouté avec succès'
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
    public function edit(Partenaire $partenaire)
    {
        $partenaires = Partenaire::paginate(10);
        return view ("dashboard.partenaires", compact('partenaires', 'partenaire'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Partenaire $partenaire, StorePartenaireRequest $request)
    {
        if ($request->hasFile('logo')) {

            if ($partenaire->logo && \Storage::disk('public')->exists('partenaires/'.$partenaire->logo)) {
                \Storage::disk('public')->delete('partenaires/'.$partenaire->logo);
            }

            $file     = $request->file('logo');
            $ext      = $file->getClientOriginalExtension();
            $filename = 'logo-' . $partenaire->id . '-' . time() . '.' . $ext;

            $file->storeAs('partenaires', $filename, 'public');

            $partenaire->logo = $filename;
        }

        $partenaire->update([
            'nom'              => $request->nom,
            'description'      => $request->description,
            'email'            => $request->email,
            'contact'          => $request->contact,
            'site_web'         => $request->site_web,
            'reseaux'          => $request->reseaux,
            'adresse'          => $request->adresse,
            'secteur_activite' => $request->secteur_activite,
            'type_partenariat' => $request->type_partenariat,
            'date_debut'       => $request->date_debut,
            'date_fin'         => $request->date_fin,
        ]);

        return redirect()->route('dashboard.partenaires.index', $partenaire->id)
        ->with('alert', [
            'type' => 'success',
            'message' => 'Partenaire mis à jour avec succès'
        ]);

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Partenaire $partenaire)
    {
        $partenaire->publicites()->delete();   

        $partenaire->delete();

        return redirect()->back()->with('alert', [
            'type' => 'success',
            'message' => 'Partenaire supprimé avec succes'
        ]);
    }
}
