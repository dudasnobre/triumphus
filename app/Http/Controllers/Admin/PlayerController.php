<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{Player, Team};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class PlayerController extends Controller
{
    /** Painel de atletas: busca e filtros por equipe, função e situação. */
    public function indexAll(Request $request)
    {
        $players = Player::with('team.championship')
            ->when($request->filled('q'), fn ($q) => $q->where(fn ($x) => $x->where('name', 'like', '%'.$request->q.'%')->orWhere('nickname', 'like', '%'.$request->q.'%')))
            ->when($request->filled('team_id'), fn ($q) => $q->where('team_id', $request->team_id))
            ->when($request->filled('role'), fn ($q) => $q->where(fn ($x) => $x->where('role', $request->role)->orWhere('position', $request->role)))
            ->when(in_array($request->status, ['active', 'injured', 'suspended']), fn ($q) => $q->where('status', $request->status))
            ->orderBy('name')->paginate(30)->withQueryString();

        return view('admin.players.manage', [
            'players' => $players,
            'teams' => Team::with('championship')->orderBy('name')->get(),
            'counts' => ['total' => Player::count(), 'active' => Player::where('status', 'active')->count(), 'injured' => Player::where('status', 'injured')->count(), 'suspended' => Player::where('status', 'suspended')->count()],
            'roles' => Player::query()->whereNotNull('role')->distinct()->orderBy('role')->pluck('role'),
        ]);
    }

    public function createAll()
    {
        return view('admin.players.create', ['teams' => Team::with('championship')->orderBy('name')->get(), 'player' => new Player]);
    }

    public function storeDirect(Request $request)
    {
        $data = $this->data($request);
        $teamId = (int) $data['team_id'];
        unset($data['team_id']);
        if ($request->hasFile('photo')) $data['photo_path'] = $request->file('photo')->store('players', 'public');
        unset($data['photo']);
        Team::findOrFail($teamId)->players()->create($data);
        if ($request->boolean('from_cards')) {
            return redirect()->route('admin.cards.index', ['team_id' => $teamId])->with('success', 'Jogador cadastrado: o card já está no time.');
        }
        return redirect()->route('admin.players.index')->with('success', 'Atleta cadastrado.');
    }

    public function index(Team $team)
    {
        return view('admin.players.index', ['team' => $team->load('championship'), 'players' => $team->players()->orderBy('number')->get()]);
    }

    public function store(Request $r, Team $team)
    {
        $r->merge(['team_id' => $team->id, 'status' => $r->input('status', 'active')]);
        $d = $this->data($r);
        unset($d['team_id']);
        if ($r->hasFile('photo')) $d['photo_path'] = $r->file('photo')->store('players', 'public');
        unset($d['photo']);
        $team->players()->create($d);
        return back()->with('success', 'Atleta cadastrado.');
    }

    public function edit(Player $player)
    {
        return view('admin.players.edit', ['player' => $player->load('team'), 'teams' => Team::with('championship')->orderBy('name')->get()]);
    }

    public function update(Request $r, Player $player)
    {
        $r->merge([
            'team_id' => $r->input('team_id', $player->team_id),
            'status' => $r->input('status', 'active'),
        ]);
        $d = $this->data($r);
        $teamId = (int) $d['team_id'];
        unset($d['team_id']);
        if ($r->hasFile('photo')) {
            if ($player->photo_path) Storage::disk('public')->delete($player->photo_path);
            $d['photo_path'] = $r->file('photo')->store('players', 'public');
        }
        unset($d['photo']);
        $player->update(array_merge($d, ['team_id' => $teamId]));
        return redirect()->route('admin.players.index')->with('success', 'Atleta atualizado.');
    }

    public function destroy(Player $player)
    {
        if ($player->photo_path) Storage::disk('public')->delete($player->photo_path);
        $player->delete();
        return back()->with('success', 'Atleta excluído.');
    }

    private function data(Request $r): array
    {
        return $r->validate([
            'team_id' => ['required', 'integer', Rule::exists('teams', 'id')],
            'name' => ['required', 'string', 'max:80'],
            'nickname' => ['nullable', 'string', 'max:60'],
            'number' => ['nullable', 'integer', 'between:0,99'],
            'position' => ['nullable', 'string', 'max:30'],
            'role' => ['nullable', 'string', 'max:30'],
            'status' => ['required', Rule::in(['active', 'injured', 'suspended'])],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);
    }
}
