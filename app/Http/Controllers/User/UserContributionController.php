<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Http\Requests\User\UserContributionRequest;
use App\Models\Contribution;
use Illuminate\Http\Request;

class UserContributionController extends Controller
{
    public function store (UserContributionRequest $request)
    {
        // dd($request->validated());

        $data = $request->validated();
        $paths = [];

        if ($request->hasFile('media')) {
            foreach ($request->file('media') as $index => $file) {
                $extension = $file->getClientOriginalExtension();
                $filename = 'contribution-' . ($index + 1) . '.' . $extension;
                $paths[] = $file->storeAs('contributions', $filename, 'public');
            }
        }

        $contribution = Contribution::create([
            'nom' => $data['nom'],
            'sujet' => $data['sujet'],
            'description' => $data['description'],
            'media_paths' => json_encode($paths),
        ]);

        return redirect()->back()->with('alert', [
            'type' => 'success',
            'message' => 'HAYBA FM vous remercie de votre participation.'
        ]);

    }
}
