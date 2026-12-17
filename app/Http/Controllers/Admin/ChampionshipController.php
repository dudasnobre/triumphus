<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{Championship, Game, Player, Team, Vote};
use App\Services\BracketService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ChampionshipController extends Controller
{
    public function dashboard()
    {
        $g = fn () => \App\Models\Game::query()->whereHas('championship')->whereHas('home')->whereHas('away');
        $counts = [
            'championships' => \App\Models\Championship::count(), 'published' => \App\Models\Championship::public()->count(),
            'teams' => \App\Models\Team::count(), 'players' => \App\Models\Player::count(),
            'games' => $g()->count(), 'live' => $g()->where('status', 'live')->count(),
            'scheduled' => $g()->where('status', 'scheduled')->count(), 'finished' => $g()->where('status', 'finished')->count(),
            'users' => \App\Models\User::count(), 'fans' => \App\Models\User::where('role', 'user')->count(),
            'votes' => \App\Models\Vote::count(), 'events' => \App\Models\GameEvent::count(),
            'follows' => \Illuminate\Support\Facades\DB::table('favorite_teams')->count(),
        ];
        $steps = [
            ['Cadastrar o primeiro time', $counts['teams'] > 0, route('admin.teams.create')],
            ['Cadastrar jogadores (cards)', $counts['players'] > 0, route('admin.cards.index')],
            ['Criar um campeonato', $counts['championships'] > 0, route('admin.championships.create')],
            ['Publicar um campeonato', $counts['published'] > 0, route('admin.championships.index')],
            ['Agendar uma partida', $counts['games'] > 0, route('admin.games.index')],
            ['Registrar um resultado', $counts['finished'] > 0, route('admin.games.index')],
        ];

        return view('admin.dashboard', [
            'counts' => $counts,
            'steps' => $steps,
            'progress' => (int) round(collect($steps)->where(1, true)->count() / count($steps) * 100),
            'modalities' => collect(\App\Support\Modality::OPTIONS)->map(fn ($o, $k) => [
                'label' => $o[0],
                'teams' => \App\Support\Modality::scope(\App\Models\Team::query(), $k)->count(),
                'games' => \App\Models\Game::whereHas('championship', fn ($c) => \App\Support\Modality::scope($c, $k))->count(),
            ])->values(),
            'liveGames' => $g()->with(['home', 'away', 'championship'])->where('status', 'live')->get(),
            'nextGames' => $g()->with(['home', 'away', 'championship'])->where('status', 'scheduled')->orderBy('scheduled_at')->take(5)->get(),
            'recentEvents' => \App\Models\GameEvent::with(['player', 'team', 'game.home', 'game.away'])->latest()->take(6)->get(),
            'newUsers' => \App\Models\User::latest()->take(5)->get(),
            'topScorers' => \App\Models\Player::withStats()->with('team')->orderByDesc('goals')->orderBy('name')->take(3)->get()->filter(fn ($p) => $p->goals > 0),
        ]);
    }

    public function index(Request $r)
    {
        $q = Championship::query()->when($r->q, fn ($x) => $x->where('name', 'like', '%' . $r->q . '%'))->latest();
        return view('admin.championships.index', ['items' => $q->paginate(15)->withQueryString()]);
    }

    public function create() { return view('admin.championships.form', ['c' => new Championship]); }

    public function store(Request $r)
    {
        $c = Championship::create($this->data($r));
        return redirect()->route('admin.championships.edit', $c)->with('success', 'Campeonato criado.');
    }

    public function edit(Championship $championship) { return view('admin.championships.form', ['c' => $championship]); }

    public function update(Request $r, Championship $championship)
    {
        $championship->update($this->data($r));
        return back()->with('success', 'Campeonato atualizado.');
    }

    public function destroy(Championship $championship)
    {
        $championship->delete();
        return redirect()->route('admin.championships.index')->with('success', 'Campeonato excluído.');
    }

    public function bracket(Request $r, Championship $championship, BracketService $b)
    {
        $ids = $r->validate([
            'teams' => ['required', 'array', 'min:2'],
            'teams.*' => ['integer', Rule::exists('teams', 'id')->where('championship_id', $championship->id)],
        ])['teams'];
        $b->generate($championship, $ids);
        return back()->with('success', 'Chaveamento gerado.');
    }

    private function data(Request $r): array
    {
        $r->merge(['gender' => $r->input('gender', 'masculino')]);
        return $r->validate([
            'name' => ['required', 'string', 'max:120'],
            'sport' => ['required', Rule::in(['futsal', 'volei'])],
            'gender' => ['required', Rule::in(['masculino', 'feminino'])],
            'status' => ['required', Rule::in(['draft', 'published', 'finished'])],
            'starts_on' => ['nullable', 'date'],
            'ends_on' => ['nullable', 'date', 'after_or_equal:starts_on'],
        ]);
    }
}
