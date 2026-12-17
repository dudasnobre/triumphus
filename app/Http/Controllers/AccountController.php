<?php

namespace App\Http\Controllers;

use App\Models\{Game, GameEvent, Player, Vote};

class AccountController extends Controller
{
    /** Painel do usuário: seus times, jogos e destaques. Perfil de consulta. */
    public function dashboard()
    {
        $user = auth()->user();
        $valid = fn () => Game::query()->with(['championship', 'home', 'away'])->whereHas('championship')->whereHas('home')->whereHas('away');
        $teams = $user->favoriteTeams()->with('championship')->withCount('players')->orderBy('name')->get();
        $ids = $teams->pluck('id');
        $ofMyTeams = fn ($q) => $q->whereIn('home_team_id', $ids)->orWhereIn('away_team_id', $ids);

        return view('account.dashboard', [
            'user' => $user,
            'teams' => $teams,
            'live' => $valid()->where('status', 'live')->get(),
            'myNext' => $ids->isEmpty() ? collect() : $valid()->where('status', 'scheduled')->where($ofMyTeams)->orderBy('scheduled_at')->take(4)->get(),
            'myResults' => $ids->isEmpty() ? collect() : $valid()->where('status', 'finished')->where($ofMyTeams)->latest('updated_at')->take(4)->get(),
            'upcoming' => $valid()->where('status', 'scheduled')->whereNotNull('scheduled_at')->orderBy('scheduled_at')->take(4)->get(),
            'votes' => Vote::where('user_id', $user->id)->count(),
            'topScorers' => Player::withStats()->with('team')->orderByDesc('goals')->orderBy('name')->take(3)->get()->filter(fn ($p) => $p->goals > 0),
            'suggested' => \App\Models\Team::active()->whereNotIn('id', $ids)->withCount('players')->orderByDesc('players_count')->take(4)->get(),
        ]);
    }
}
