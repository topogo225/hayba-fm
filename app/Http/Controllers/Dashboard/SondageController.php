<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreSondageRequest;
use App\Models\Sondage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SondageController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $sondagesCount = Sondage::count();
        $sondagesAll = Sondage::withCount('participations')->latest()->paginate(10);
        return view ("dashboard.sondage", compact('sondagesCount', 'sondagesAll'));
    }

    public function list()
    {
        $sondagesCount = Sondage::count();
        $sondagesAll = Sondage::withCount('participations')->latest()->paginate(10);
        return view ("dashboard.sondageList", compact('sondagesCount', 'sondagesAll'));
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
    public function store(StoreSondageRequest $request)
    {
        // dd($request->validated());

        $data = $request->validated();

        Sondage::create([
            'employe_id' => Auth::id(),
            'titre' => $data['title'],
            'description' => $data['description'] ?? null,
            'option1' => $data['option1'],
            'option2' => $data['option2'],
            'option3' => $data['option3'] ?? null,
            'option4' => $data['option4'] ?? null,
            'date_debut' => $data['start_date'] ?? null,
            'date_fin' => $data['end_date'] ?? null,
        ]);

        return redirect()->back()->with('alert', [
            'type' => 'success',
            'message' => 'Sondage créé avec succès'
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
    public function destroy(Sondage $sondage)
    {
        $sondage->delete();

        return redirect()->back()->with('alert', [
            'type' => 'success',
            'message' => 'sondage supprimé avec succès'
        ]);
    }
}
