<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{Game, GameEvent, Player};
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class GameEventController extends Controller
{
    public function store(Request $r, Game $game)
    {
        $teams = array_filter([$game->home_team_id, $game->away_team_id]);
        $d = $r->validate([
            'type' => ['required', Rule::in(['goal', 'assist', 'yellow', 'red', 'substitution'])],
            'team_id' => ['required', Rule::in($teams)],
            'player_id' => ['nullable', 'integer'],
            'minute' => ['required', 'integer', 'between:0,120'],
            'detail' => ['nullable', 'string', 'max:120'],
        ]);
        if (!empty($d['player_id'])) {
            abort_unless(Player::where('team_id', $d['team_id'])->whereKey($d['player_id'])->exists(), 422, 'O atleta não pertence a essa equipe.');
        }
        $game->events()->create($d);
        if ($d['type'] === 'goal') $this->bump($game, (int) $d['team_id'], 1);
        return back()->with('success', 'Evento registrado.');
    }

    public function destroy(GameEvent $event)
    {
        $game = Game::findOrFail($event->game_id);
        $event->delete();
        if ($event->type === 'goal') $this->bump($game, (int) $event->team_id, -1);
        return back()->with('success', 'Evento removido.');
    }

    /** Gol lançado soma ao placar; gol removido desfaz. Não recontamos tudo, para não apagar ajustes manuais da mesa ao vivo. */
    private function bump(Game $game, int $teamId, int $delta): void
    {
        if ($game->championship?->sport !== 'futsal') return;
        $field = $teamId === $game->home_team_id ? 'home_score' : 'away_score';
        $game->update([$field => max(0, (int) $game->{$field} + $delta)]);
    }
}
