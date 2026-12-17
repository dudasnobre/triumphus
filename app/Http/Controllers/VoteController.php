<?php
namespace App\Http\Controllers;

use App\Models\{Game, Player, Vote};
use Illuminate\Http\Request;
use Illuminate\Database\QueryException;

class VoteController extends Controller
{
    /** Usuário logado vota uma vez por partida no craque do jogo. */
    public function store(Request $request, Game $game)
    {
        abort_unless(in_array($game->status, ['live', 'finished']), 403, 'A votação abre quando a partida começa.');
        $data = $request->validate(['player_id' => ['required', 'integer']]);
        $player = Player::whereIn('team_id', array_filter([$game->home_team_id, $game->away_team_id]))->findOrFail($data['player_id']);
        try {
            Vote::create(['game_id' => $game->id, 'player_id' => $player->id, 'user_id' => $request->user()->id]);
        } catch (QueryException) {
            return back()->with('error', 'Você já votou nesta partida.');
        }
        return back()->with('success', 'Voto registrado.');
    }
}
