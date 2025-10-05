<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Http\Requests\User\UserNewsletterRequest;
use App\Models\NewsletterAbonne;
use Illuminate\Http\Request;

class UserNewsletterController extends Controller
{
    public function store (UserNewsletterRequest $request)
    {
        // dd($request->validated());

        $data = $request->validated();

        NewsletterAbonne::firstOrCreate(
            ['email' => $data['email']],
            [
                'date_abonnement' => now(),
                'actif' => true
            ]
        );

        return redirect()->back()->with('alert', [
            'type' => 'success',
            'message' => 'Votre mail a bien été enregistré vous recevrez les dernières informations.'
        ]);
    }
}
