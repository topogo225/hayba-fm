<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\ArticleInteraction;
use App\Models\MediaInteraction;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $commentArticle = ArticleInteraction::with(['client', 'article'])->latest()->get();
        $commentMedia = MediaInteraction::with(['client', 'media'])->latest()->get();

        $allComments = $commentArticle->merge($commentMedia)->sortByDesc('created_at');
        $allCommentsCount = $commentArticle->merge($commentMedia)->count();

        return view ("dashboard.comments", compact('allComments', 'allCommentsCount'));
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
    public function store(Request $request)
    {
        //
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
