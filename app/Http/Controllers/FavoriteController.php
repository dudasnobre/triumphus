<?php

namespace App\Http\Controllers;

use App\Models\Team;

class FavoriteController extends Controller
{
    /** Torcedor segue ou deixa de seguir um time. */
    public function toggle(Team $team)
    {
        $res = auth()->user()->favoriteTeams()->toggle($team->id);

        return back()->with('success', $res['attached'] ? 'Você agora segue '.$team->name.'.' : 'Você deixou de seguir '.$team->name.'.');
    }
}
