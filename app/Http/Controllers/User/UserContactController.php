<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Http\Requests\User\UserContactRequest;
use App\Mail\User\UserContactMail;
use App\Models\ContactMessage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class UserContactController extends Controller
{
    public function index ()
    {
        return view ("user.contact.index");
    }

    public function store(UserContactRequest $request)
    {
        // dd($request->validated());

        $data = $request->validated();

        ContactMessage::create($data);

        try {
            Mail::to('contact@tonsite.com')->queue(new UserContactMail($data));
        } catch (\Exception $e) {
            \Log::error('Erreur envoi mail : ' . $e->getMessage());
        }

        return redirect()->back()->with('alert', [
            'type' => 'success',
            'message' => 'Votre message a bien été envoyé. Nous vous répondrons bientôt.'
        ]);
    }
}
