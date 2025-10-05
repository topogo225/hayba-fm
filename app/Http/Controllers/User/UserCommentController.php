<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Http\Requests\User\UserCommentRequest;
use App\Models\ArticleInteraction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserCommentController extends Controller
{
    public function store (UserCommentRequest $request)
    {
        // dd($request->validated());
        // dd($request->all());

        $data = $request->validated();

        if (!auth()->user()->client) {
            return redirect()->back()->with('alert', [
                'type' => 'danger',
                'message' => 'Les administrateurs ne peuvent pas commenter.'
            ]);
        } else {

            $comment = ArticleInteraction::create([
                "article_id" => $request->article_id,
                "client_id" => auth()->user()->client->id,
                "type" => "commentaire",
                "contenu" => $data['comment']
            ]);

            return redirect()->back()->with('alert', [
                'type' => 'success',
                'message'=> 'votre commentaire a bien été ajouté.'
            ]);

        }
        
    }

    public function delete (ArticleInteraction $comment)
    {
        $comment->delete();

        return redirect()->back()->with('alert', [
            'type' => 'success',
            'message'=> 'votre commentaire a bien été supprimé.'
        ]);
    }
}
