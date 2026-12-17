<?php
namespace App\Http\Controllers;

use App\Models\{Championship, Game, GameEvent, Player, Team, Vote};
use App\Support\Modality;
use Illuminate\Http\Request;
use App\Services\StandingsService;

class PublicController extends Controller
{
    public function home()
    {
        $validGames = Game::query()->whereHas('championship')->whereHas('home')->whereHas('away');

        return view('home', [
            'championships' => Championship::public()->latest()->take(6)->get(),
            'liveGames' => (clone $validGames)->with(['championship', 'home', 'away', 'events.player'])->where('status', 'live')->orderByDesc('updated_at')->take(3)->get(),
            'upcoming' => (clone $validGames)->with(['championship', 'home', 'away'])->where('status', 'scheduled')->whereNotNull('scheduled_at')->orderBy('scheduled_at')->take(5)->get(),
            'results' => (clone $validGames)->with(['championship', 'home', 'away'])->where('status', 'finished')->latest('updated_at')->take(5)->get(),
            'stats' => [
                'Times' => Team::active()->count(), 'Jogadores' => Player::count(),
                'Campeonatos' => Championship::public()->count(), 'Jogos' => (clone $validGames)->count(),
            ],
            'featured' => Player::withStats()->with('team')->whereHas('team', fn ($t) => $t->where('status', 'active'))
                ->orderByDesc('goals')->orderByDesc('votes_total')->orderBy('name')->take(10)->get(),
            'modalities' => collect(Modality::OPTIONS)->map(fn ($o, $key) => [
                'key' => $key, 'label' => $o[0], 'sport' => $o[1],
                'games' => Game::whereHas('championship', fn ($c) => Modality::scope($c, $key))->whereHas('home')->whereHas('away')->count(),
                'teams' => Modality::scope(Team::query(), $key)->active()->count(),
            ])->values(),
        ]);
    }

    public function team(Team $team)
    {
        abort_if($team->status === 'inactive', 404);
        $team->load('championship');
        $players = $team->players()->withStats()->orderByRaw('number is null')->orderBy('number')->get()->each->setRelation('team', $team);
        $games = Game::with(['championship', 'home', 'away'])->whereHas('home')->whereHas('away')
            ->where(fn ($q) => $q->where('home_team_id', $team->id)->orWhere('away_team_id', $team->id))
            ->orderByRaw("CASE status WHEN 'live' THEN 1 WHEN 'scheduled' THEN 2 ELSE 3 END")->orderByDesc('scheduled_at')->take(8)->get();

        return view('teams.show', [
            'team' => $team, 'players' => $players, 'games' => $games,
            'following' => auth()->check() && auth()->user()->favoriteTeams()->whereKey($team->id)->exists(),
            'followers' => $team->followers()->count(),
        ]);
    }

    /** Busca geral: times, jogadores e campeonatos. */
    public function search(Request $request)
    {
        $q = trim((string) $request->query('q'));
        $like = '%'.$q.'%';
        $found = $q === '' ? null : [
            'teams' => Team::active()->where(fn ($x) => $x->where('name', 'like', $like)->orWhere('acronym', 'like', $like))->orderBy('name')->take(12)->get(),
            'players' => Player::withStats()->with('team')->where(fn ($x) => $x->where('name', 'like', $like)->orWhere('nickname', 'like', $like))->orderBy('name')->take(12)->get(),
            'championships' => Championship::public()->where('name', 'like', $like)->orderBy('name')->take(8)->get(),
        ];

        return view('search.index', compact('q', 'found'));
    }

    public function championship(Championship $championship, StandingsService $s)
    {
        $this->visible($championship);
        $championship->load(['teams.players', 'games.home', 'games.away', 'gallery']);
        return view('championships.show', ['c' => $championship, 'standings' => $s->for($championship)]);
    }

    public function chart(Championship $championship, StandingsService $s)
    {
        $this->visible($championship);
        $rows = $s->for($championship->load('teams'));
        return response()->json([
            'labels' => array_map(fn ($r) => $r['team']->name, $rows),
            'points' => array_column($rows, 'pts'),
        ]);
    }

    public function game(Game $game)
    {
        $game->load('championship', 'home.players', 'away.players', 'events.player', 'events.team');

        abort_unless($game->championship && $game->home && $game->away, 404);
        $this->visible($game->championship);

        $votes = $game->votes()->selectRaw('player_id, count(*) as total')->groupBy('player_id')->orderByDesc('total')->get();
        return view('games.show', compact('game', 'votes'));
    }

    public function teams(Request $request)
    {
        $mod = Modality::current($request->query('modalidade'));
        $teams = Modality::scope(Team::query(), $mod)->with(['championship', 'players'])->active()->orderBy('name')->get();

        return view('teams.index', compact('teams', 'mod'));
    }

    public function games(Request $request)
    {
        $mod = Modality::current($request->query('modalidade'));
        $games = Game::with(['championship', 'home', 'away'])
            ->whereHas('championship', fn ($c) => Modality::scope($c, $mod))->whereHas('home')->whereHas('away')
            ->orderByRaw("CASE status WHEN 'live' THEN 1 WHEN 'scheduled' THEN 2 ELSE 3 END")
            ->orderBy('scheduled_at')
            ->get();

        return view('games.index', compact('games', 'mod'));
    }

    /** Cards de todos os jogadores dos times cadastrados. */
    public function players(Request $request)
    {
        $mod = Modality::current($request->query('modalidade'));
        $players = Player::query()->withStats()->with('team')
            ->whereHas('team', fn ($t) => Modality::scope($t, $mod)->where('status', 'active'))
            ->when($request->filled('q'), fn ($q) => $q->where(fn ($x) => $x->where('name', 'like', '%'.$request->q.'%')->orWhere('nickname', 'like', '%'.$request->q.'%')))
            ->when($request->filled('time'), fn ($q) => $q->where('team_id', $request->time))
            ->orderBy('name')->paginate(24)->withQueryString();

        return view('players.index', [
            'players' => $players, 'mod' => $mod,
            'teams' => Modality::scope(Team::query(), $mod)->active()->orderBy('name')->get(),
        ]);
    }

    /** Premiações calculadas só de gols, assistências e votos reais cadastrados. */
    public function awards(Request $request)
    {
        $mod = Modality::current($request->query('modalidade'));
        $inMod = fn ($q) => $q->whereHas('game.championship', fn ($c) => Modality::scope($c, $mod));

        $rank = function ($query, string $col = 'player_id') {
            $rows = $query->whereNotNull($col)->selectRaw("$col as pid, count(*) as total")->groupBy($col)->orderByDesc('total')->take(3)->get();
            $players = Player::with('team')->find($rows->pluck('pid'))->keyBy('id');

            return $rows->map(fn ($r) => ['player' => $players[$r->pid] ?? null, 'total' => (int) $r->total])->filter(fn ($r) => $r['player'])->values();
        };

        $awards = [
            ['Artilheiro', 'Mais gols marcados', 'gols', $rank($inMod(GameEvent::query()->where('type', 'goal')))],
            ['Rei das assistências', 'Mais passes para gol', 'assistências', $rank($inMod(GameEvent::query()->where('type', 'assist')))],
            ['Craque da torcida', 'Mais votos de craque da partida', 'votos', $rank($inMod(Vote::query()))],
        ];

        return view('awards.index', compact('awards', 'mod'));
    }

    public function live()
    {
        $games = $this->liveGames();
        return view('live.index', compact('games'));
    }

    public function liveJson()
    {
        $games = $this->liveGames();

        return response()->json(['games' => $games->map(fn (Game $game) => [
            'id' => $game->id,
            'home' => $game->home->name,
            'away' => $game->away->name,
            'home_score' => $game->home_score,
            'away_score' => $game->away_score,
            'period' => $game->period,
            'minute' => $game->minute,
            'updated_at' => $game->updated_at?->toIso8601String(),
            'events' => $game->events->sortByDesc('minute')->take(8)->map(fn ($event) => [
                'id' => $event->id,
                'minute' => $event->minute,
                'type' => $event->type,
                'detail' => $event->detail,
                'team' => $event->team?->name,
                'player' => $event->player?->name,
            ])->values(),
        ])]);
    }

    private function liveGames()
    {
        return Game::with(['championship', 'home', 'away', 'events.player', 'events.team'])
            ->where('status', 'live')
            ->whereHas('championship')->whereHas('home')->whereHas('away')
            ->orderByDesc('updated_at')->get();
    }

    private function visible(?Championship $c): void
    {
        if (! $c) {
            abort(404);
        }

        if ($c->status === 'draft') {
            $user = auth()->user();
            abort_unless($user !== null && $user->isAdmin(), 404);
        }
    }
}
