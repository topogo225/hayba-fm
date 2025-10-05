<?php

namespace App\Http\Controllers\Devis;

use App\Http\Controllers\Controller;
use App\Http\Requests\Devis\DevisRequest;
use App\Mail\DemandeDevisMail;
use App\Models\DemandeDevis;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class DevisController extends Controller
{
    public function send (DevisRequest $request)
    {
        // @dd($request->validated());

        $data = $request->validated();

        $demandedevis = DemandeDevis::create([
            'entreprise' => $data['entreprise'],
            'nom' => $data['nom'],
            'email' => $data['email'],
            'telephone' => $data['telephone'],
            'secteur' => $data['secteur'],
            'offre' => $data['offre'],
            'message' => $data['message']
        ]);

        try {
            Mail::to('haybafm41@gmail.com')->queue(new DemandeDevisMail($data));
        } catch (\Exception $e) {
            Log::error($e);
        }

        return redirect()->back()->with('alert', [
            'type' => 'success',
            'message' => 'Votre demande a bien été envoyée. Vous serez contacté(e) bientôt.'
        ]);
    }
}
