<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{Player, Team};
use Illuminate\Http\Request;

class CardController extends Controller
{
    /** Cards dos jogadores de um time: o admin escolhe o time e cadastra os jogadores ali mesmo. */
    public function index(Request $request)
    {
        $teams = Team::withCount('players')->orderBy('name')->get();
        $team = $teams->firstWhere('id', (int) $request->query('team_id')) ?? $teams->first();
        $players = $team
            ? Player::withStats()->where('team_id', $team->id)->orderByRaw('number is null')->orderBy('number')->orderBy('name')->get()
            : collect();

        return view('admin.cards.index', compact('teams', 'team', 'players'));
    }
}
