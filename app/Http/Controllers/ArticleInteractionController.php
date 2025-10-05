<?php

namespace App\Http\Controllers;

use App\Models\ArticleInteraction;
use Illuminate\Http\Request;

class ArticleInteractionController extends Controller
{
    public function delete(ArticleInteraction $articleinteraction)
    {
        $articleinteraction->delete();

        return redirect()->back()->with('alert', [
            'type' => 'success',
            'media' => 'article supprimé avec succès'
        ]);
    }
}
