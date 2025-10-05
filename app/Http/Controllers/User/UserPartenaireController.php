<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Partenaire;
use App\Models\Publicite;
use Illuminate\Http\Request;

class UserPartenaireController extends Controller
{
    public function index ()
    {
        $partenaires = Partenaire::latest()->paginate(10);
        $publicites = Publicite::with(['employe', 'partenaire'])->latest()->paginate(10);
        return view ("user.partenaires.index", compact('partenaires', 'publicites'));
    }
}
