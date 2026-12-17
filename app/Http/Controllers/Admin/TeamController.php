<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{Championship, Team};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class TeamController extends Controller
{
    public function indexAll()
    {
        return view('admin.teams.manage', [
            'teams' => Team::with(['championship', 'players'])->orderBy('name')->get(),
            'championships' => Championship::orderBy('name')->get(),
        ]);
    }

    public function createAll()
    {
        return view('admin.teams.create', ['championships' => Championship::orderBy('name')->get(), 'team' => new Team]);
    }

    /** O admin cadastra o próprio time (campeonato é opcional) e já segue para o card dos jogadores. */
    public function storeDirect(Request $request)
    {
        $championship = $request->filled('championship_id') ? Championship::findOrFail($request->input('championship_id')) : null;
        $data = $this->data($request, $championship);
        $team = Team::create($data + ['championship_id' => $championship?->id]);

        return redirect()->route('admin.cards.index', ['team_id' => $team->id])
            ->with('success', 'Time cadastrado! Agora cadastre os jogadores para criar os cards.');
    }

    public function index(Championship $championship)
    {
        return view('admin.teams.index', ['c' => $championship, 'teams' => $championship->teams()->withCount('players')->orderBy('name')->get()]);
    }

    public function store(Request $r, Championship $championship)
    {
        $team = Team::create($this->data($r, $championship) + ['championship_id' => $championship->id]);

        return back()->with('success', 'Equipe cadastrada.');
    }

    public function edit(Team $team)
    {
        return view('admin.teams.edit', ['team' => $team->load('championship'), 'championships' => Championship::orderBy('name')->get()]);
    }

    public function update(Request $r, Team $team)
    {
        $championship = $r->filled('championship_id') ? Championship::findOrFail($r->input('championship_id')) : null;
        $d = $this->data($r, $championship, $team);
        if (isset($d['shield_path']) && $team->shield_path) Storage::disk('public')->delete($team->shield_path);
        $team->update($d + ['championship_id' => $championship?->id]);

        return redirect()->route('admin.teams.index')->with('success', 'Equipe atualizada.');
    }

    public function destroy(Team $team)
    {
        if ($team->shield_path) Storage::disk('public')->delete($team->shield_path);
        $team->delete();

        return redirect()->route('admin.teams.index')->with('success', 'Equipe excluída.');
    }

    private function data(Request $r, ?Championship $c, ?Team $team = null): array
    {
        $d = $r->validate([
            'name' => ['required', 'string', 'max:60', Rule::unique('teams')->where(fn ($q) => $c ? $q->where('championship_id', $c->id) : $q->whereNull('championship_id'))->ignore($team?->id)],
            'acronym' => ['nullable', 'string', 'max:10'],
            'category' => ['nullable', 'string', 'max:30'],
            'sport' => [$c ? 'nullable' : 'required', Rule::in(['futsal', 'volei'])],
            'gender' => [$c ? 'nullable' : 'required', Rule::in(['masculino', 'feminino'])],
            'coach' => ['nullable', 'string', 'max:80'],
            'color' => ['nullable', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'status' => ['nullable', Rule::in(['active', 'inactive'])],
            'shield' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);
        $d['sport'] ??= $c?->sport;
        $d['gender'] ??= $c?->gender ?? 'masculino';
        $d['status'] ??= 'active';
        if ($r->hasFile('shield')) $d['shield_path'] = $r->file('shield')->store('shields', 'public');
        unset($d['shield']);

        return $d;
    }
}
