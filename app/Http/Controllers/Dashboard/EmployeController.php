<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Requests\Dashboard\StoreEmployeeRequest;
use App\Mail\NewEmployeePassword;
use App\Models\Employe;
use App\Models\Genre;
use App\Models\Localite;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class EmployeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $employes = Employe::with(['user'])->paginate(10);
        return view ("dashboard.employes")->with("employes", $employes);
    }

    public function list()
    {
        $employes = Employe::with(['user'])->paginate(10);
        return view ("dashboard.employesList")->with("employes", $employes);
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
    public function store(StoreEmployeeRequest $request)
    {
        $password = Str::random(10);

        $genre = Genre::firstOrCreate(['libelle' => $request->genre]);
        $localite = Localite::firstOrCreate(['libelle' => $request->localite]);

        // Création du user
        $user = User::create([
            'genre_id' => $genre->id,
            'localite_id' => $localite->id,
            'nom' => $request->nom,
            'prenom' => $request->prenom,
            'email' => $request->email,
            'password' => Hash::make($password),
            'role' => 'employe',
            'date_naissance' => $request->date_naissance,
            'telephone' => $request->telephone,
            'profession' => $request->profession,
            'actif' => $request->statut === 'actif' ? 1 : 0,
        ]);

        // Création de l'employé
        Employe::create([
            'user_id' => $user->id,
            'statut' => $request->statut ?? "actif",
        ]);

        // Envoi du mail avec le mot de passe
        Mail::to($user->email)->send(new NewEmployeePassword($user, $password));

        return redirect()->route('dashboard.employes')->with('alert', [
            'type' => 'success',
            'message' => 'Employé créé avec succès. Un email a été envoyé avec le mot de passe.'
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
    public function destroy(string $id)
    {
        //
    }
}
