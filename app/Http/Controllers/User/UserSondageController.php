<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Http\Requests\User\UserSondageRequest;
use App\Models\Sondage;
use App\Models\SondageUtilisateur;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserSondageController extends Controller
{
    public function store (UserSondageRequest $request)
    {
        // dd($request->all());

        

        if (!auth()->user()->client) {
            return redirect()->back()->with('alert', [
                'type' => 'danger',
                'message' => 'Les administrateurs ne peuvent pas participer au sondage.'
            ]);
        } else {

            $existingVote = SondageUtilisateur::where('client_id', auth()->user()->client->id)
            ->where('sondage_id', $request->sondage_id)
            ->first();

            if ($existingVote) {
                return redirect()->back()->with('alert', [
                    'type' => 'warning',
                    'message' => 'Vous avez déjà voté pour ce sondage.'
                ]);
            } else {

                SondageUtilisateur::create([
                    'client_id' => auth()->user()->client->id,
                    'sondage_id' => $request->sondage_id,
                    'option_choisie' => $request->choice,
                    'commentaire' => $request->commentaire,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

            }

        }

        $data = $request->validated();

        return redirect()->back()->with('alert', [
            'type' => 'success',
            'message' => 'Réaction ajoutée avec succès. HAYBA FM vous remercie.'
        ]);
    }
}
