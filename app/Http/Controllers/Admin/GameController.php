<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{Championship, Game};
use App\Services\BracketService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class GameController extends Controller
{
    /** Todas as partidas, com filtro por situação e modalidade. */
    public function indexAll(Request $request)
    {
        $mod = \App\Support\Modality::current($request->query('modalidade'));
        $games = Game::with(['championship', 'home', 'away'])
            ->whereHas('championship', fn ($c) => \App\Support\Modality::scope($c, $mod))
            ->when(in_array($request->status, ['scheduled', 'live', 'finished']), fn ($q) => $q->where('status', $request->status))
            ->orderByRaw("CASE status WHEN 'live' THEN 1 WHEN 'scheduled' THEN 2 ELSE 3 END")->orderByDesc('scheduled_at')->paginate(25)->withQueryString();

        return view('admin.games.manage', ['games' => $games, 'mod' => $mod, 'championships' => Championship::orderBy('name')->get()]);
    }

    public function index(Championship $championship)
    {
        return view('admin.games.index', [
            'c' => $championship->load('teams'),
            'games' => $championship->games()->whereHas('home')->whereHas('away')->with('home', 'away')->orderByRaw('scheduled_at is null')->orderBy('scheduled_at')->get(),
        ]);
    }

    public function store(Request $r, Championship $championship)
    {
        $ids = $championship->teams()->pluck('id')->all();
        $d = $r->validate([
            'home_team_id' => ['required', Rule::in($ids)],
            'away_team_id' => ['required', Rule::in($ids), 'different:home_team_id'],
            'scheduled_at' => ['nullable', 'date'],
            'venue' => ['nullable', 'string', 'max:120'],
        ]);
        $d['status'] = 'scheduled';
        $championship->games()->create($d);
        return back()->with('success', 'Partida agendada.');
    }

    public function edit(Game $game)
    {
        return view('admin.games.edit', ['game' => $game->load('home.players', 'away.players', 'events.player', 'championship')]);
    }

    public function live(Game $game)
    {
        abort_unless($game->home && $game->away && $game->championship, 404);
        return view('admin.games.live', ['game' => $game->load('home.players', 'away.players', 'events.player', 'events.team', 'championship')]);
    }

    public function start(Game $game)
    {
        abort_unless($game->home_team_id && $game->away_team_id, 422, 'A partida precisa das duas equipes.');
        $game->update(['status' => 'live', 'period' => '1º Tempo', 'minute' => 0]);
        return back()->with('success', 'Partida iniciada.');
    }

    public function control(Request $request, Game $game)
    {
        $data = $request->validate([
            'period' => ['nullable', 'string', 'max:30'],
            'minute' => ['nullable', 'integer', 'between:0,120'],
            'home_score' => ['nullable', 'integer', 'between:0,99'],
            'away_score' => ['nullable', 'integer', 'between:0,99'],
        ]);
        $game->update(array_filter($data, fn ($value) => $value !== null));
        return back()->with('success', 'Painel ao vivo atualizado.');
    }

    public function adjustScore(Request $request, Game $game)
    {
        $data = $request->validate([
            'side' => ['required', Rule::in(['home', 'away'])],
            'delta' => ['required', 'integer', Rule::in([-1, 1])],
        ]);
        $field = $data['side'].'_score';
        $game->update([$field => max(0, (int) ($game->{$field} ?? 0) + $data['delta'])]);
        return response()->json(['success' => true, 'home_score' => $game->home_score, 'away_score' => $game->away_score]);
    }

    public function finish(Game $game, BracketService $bracket)
    {
        abort_if($game->home_score === null || $game->away_score === null, 422, 'Informe o placar antes de finalizar.');
        $h = (int) $game->home_score; $a = (int) $game->away_score;
        if ($game->championship?->sport === 'volei') {
            abort_unless(($h === 3 && $a <= 2) || ($a === 3 && $h <= 2), 422, 'No vôlei, uma equipe vence com 3 sets e a outra faz de 0 a 2.');
        }
        abort_if($game->round !== null && $h === $a, 422, 'Mata-mata não admite empate.');
        $game->update(['status' => 'finished', 'period' => 'Encerrado']);
        $bracket->advance($game->fresh());
        return redirect()->route('admin.games.edit', $game)->with('success', 'Partida finalizada.');
    }

    public function update(Request $r, Game $game, BracketService $bracket)
    {
        $d = $r->validate([
            'status' => ['required', Rule::in(['scheduled', 'live', 'finished'])],
            'scheduled_at' => ['nullable', 'date'],
            'venue' => ['nullable', 'string', 'max:120'],
            'period' => ['nullable', 'string', 'max:30'],
            'minute' => ['nullable', 'integer', 'between:0,120'],
            'home_score' => ['nullable', 'integer', 'min:0', 'max:99'],
            'away_score' => ['nullable', 'integer', 'min:0', 'max:99'],
            'set_scores' => ['nullable', 'array', 'max:5'],
            'set_scores.*' => ['array', 'size:2'],
            'set_scores.*.*' => ['nullable', 'integer', 'min:0', 'max:99'],
        ]);
        $d['set_scores'] = array_values(array_filter($d['set_scores'] ?? [], fn ($s) => ($s[0] ?? null) !== null && ($s[1] ?? null) !== null)) ?: null;
        if ($d['status'] === 'finished') {
            abort_if($d['home_score'] === null || $d['away_score'] === null, 422, 'Informe o placar para finalizar.');
            abort_if(!$game->home_team_id || !$game->away_team_id, 422, 'A partida ainda não tem as duas equipes.');
        }
        $game->update($d);
        $bracket->advance($game->fresh());
        return back()->with('success', 'Partida atualizada.');
    }

    public function destroy(Game $game)
    {
        $cid = $game->championship_id;
        $game->delete();
        return redirect()->route('admin.championships.games.index', $cid)->with('success', 'Partida excluída.');
    }
}
