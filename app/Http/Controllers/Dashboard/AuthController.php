<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Requests\Dashboard\LoginRequest;
use App\Http\Requests\User\RegisterRequest;
use App\Mail\WelcomeEmail;
use App\Models\Client;
use App\Models\Employe;
use App\Models\Genre;
use App\Models\Localite;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use \Log;
use Illuminate\Support\Facades\Mail;

class AuthController extends Controller
{
    public function showLoginForm ()
    {
        if (!User::where('email', 'admin@haybafm.com')->exists()) {

            $genre = Genre::firstOrCreate(['libelle' => 'admin']);

            $localite = Localite::firstOrCreate(['libelle' => 'abidjan']);

            $user = User::create([
                'genre_id' => $genre->id,
                'localite_id' => $localite->id,
                'nom' => 'admin',
                'prenom' => 'super admin',
                'email' => 'admin@haybafm.com',
                'password' => Hash::make(env("ADMIN_PASSWORD")),
                'role' => 'admin',
                'date_naissance' => "2000-01-01",
                'telephone' => '0101010101',
                'profession' => 'administrateur principale',
                'actif' => true
            ]);

            $employe = Employe::firstOrCreate([
                "user_id" => $user->id,
                "statut" => "actif"
            ]);
            
        }

        return view("login");        
    }

    public function login(LoginRequest $request)
    {
        $credentials = $request->only('email', 'password');
        $remember = $request->boolean('remember');

        if (Auth::attempt($credentials, $remember)) {
            $user = Auth::user();

            // dd($user);

            $request->session()->regenerate();

            if ($user->hasRole('admin') || $user->hasRole('employe')) {
                return redirect()->intended(route('dashboard.audios.index'))->with('alert', [
                    'type' => 'success',
                    'message' => 'Bienvenue ' . $user->nom
                ]);
            }

            if ($user->hasRole('user')) {
                return redirect()->intended(route('user.index'))->with('alert', [
                    'type' => 'success',
                    'message' => 'Bienvenue ' . $user->nom
                ]);
            }

            Auth::logout();
            return back()->withErrors([
                'email' => 'Accès refusé. Rôle non autorisé.',
            ]);
        }

        return back()->withErrors([
            'email' => 'Les informations de connexion ne correspondent pas.',
        ])->withInput();
    }

    public function showRegisterForm ()
    {
        return view ("register");
    }

    public function register (RegisterRequest $request)
    {
        // dd($request->validated());
        
        $data = $request->validated();

        $genre = Genre::firstOrCreate(['libelle' => $data['genre']]);

        $localite = Localite::firstOrCreate(['libelle' => $data['localite']]);

        $user = User::create([
            'genre_id' => $genre->id,
            'localite_id' => $localite->id,
            'nom' => $data['nom'],
            'prenom' => $data['prenom'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role' => 'user',
            'date_naissance' => $data["date_naissance"],
            'telephone' => $data['contact'],
            'profession' => $data["profession"],
            'actif' => true
        ]);

        $client = Client::firstOrCreate([
            "user_id" => $user->id,
        ]);

        Mail::to($user->email)->send(new WelcomeEmail($user));

        auth()->login($user);

        return to_route("user.index")->with('alert', [
            'type' => 'success',
            'message' => 'Votre compte a été créé avec succès ! Bienvenue sur HAYBA FM.'
        ]);
    }

    public function logout(Request $request)
    {
        Auth::logout();

        // Invalider la session
        $request->session()->invalidate();

        // Régénérer le token CSRF
        $request->session()->regenerateToken();

        return to_route("user.index")->with('alert', [
            'type' => 'warning',
            'message' => 'Vous êtes actuellement déconnecté'
        ]);
    }

}
