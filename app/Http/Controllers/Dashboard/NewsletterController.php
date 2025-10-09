<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreNewsLetterRequest;
use App\Mail\NewsLetterMail;
use App\Models\Abonnement;
use App\Models\Client;
use App\Models\NewsLetter;
use App\Models\NewsletterAbonne;
use Carbon\Carbon;
use DateTime;
use DateTimeZone;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class NewsletterController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $newsletters = NewsLetter::paginate(10);
        $newlettersCount = NewsLetter::count();

        return view ("dashboard.newsletter", compact('newsletters', 'newlettersCount'));
    }

    public function list()
    {
        $newsletters = NewsLetter::paginate(10);
        $newlettersCount = NewsLetter::count();

        return view ("dashboard.newsletterList", compact('newsletters', 'newlettersCount'));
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
    public function store(StoreNewsLetterRequest $request)
    {        
        $data = $request->validated();

        // dd([
        //     'employe_id' => Auth::id(),
        //     'validated_data' => $request->validated(),
        //     'files' => $request->allFiles(),
        //     'cover_image' => $request->hasFile('cover_image'),
        //     'image_file' => $request->file('cover_image')
        // ]);

        // Gestion de l’image
        if ($request->hasFile('cover_image')) {
            $extension = $request->file('cover_image')->getClientOriginalExtension();
            $filename = 'newsletter-' . time() . '.' . $extension;
            $data['cover_image'] = $request->file('cover_image')->storeAs('newsletters', $filename, 'public');
        }

        $date = Carbon::now('Africa/Abidjan');

        $newsletter = Newsletter::create([
            'employe_id' => Auth::id(),
            'title' => $data['title'],
            'subject' => $data['subject'],
            'content' => $data['content'],
            'category' => $data['category'],
            'send_date' => $date,
            'cover_image' => $data['cover_image'],
        ]);

        foreach (NewsletterAbonne::where('actif', true)->get() as $abonne) {
            // dd($abonne);
            Mail::to($abonne->email)->queue(new NewsLetterMail($newsletter));
        }

        return redirect()->back()->with('alert', [
            'type' => 'success',
            'message' => 'Newsletter enregistrée et envoyée avec succès.'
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
    public function destroy(NewsLetter $newsletter)
    {
        $newsletter->delete();

        return redirect()->back()->with('alert', [
            'type' => 'success',
            'message' => 'Opération réussie'
        ]);
    }
}
