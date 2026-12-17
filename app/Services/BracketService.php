<?php
namespace App\Services;

use App\Models\Championship;
use App\Models\Game;
use Illuminate\Support\Facades\DB;

/** Mata-mata simples. Equipes sem adversário na 1ª fase passam direto (bye). */
class BracketService
{
    /** @param int[] $teamIds equipes na ordem de cabeça de chave */
    public function generate(Championship $c, array $teamIds): void
    {
        $n = count($teamIds);
        abort_if($n < 2, 422, 'Escolha ao menos duas equipes.');
        $size = 1; while ($size < $n) $size *= 2;
        $rounds = (int) log($size, 2);
        DB::transaction(function () use ($c, $teamIds, $size, $rounds) {
            $c->games()->whereNotNull('round')->delete();
            for ($r = 1; $r <= $rounds; $r++) {
                for ($s = 0; $s < $size / (2 ** $r); $s++) {
                    Game::create(['championship_id' => $c->id, 'round' => $r, 'slot' => $s]);
                }
            }
            $slots = $size / 2; // 1ª fase: melhor cabeça enfrenta o pior
            for ($s = 0; $s < $slots; $s++) {
                $g = Game::where(['championship_id' => $c->id, 'round' => 1, 'slot' => $s])->first();
                $g->home_team_id = $teamIds[$s] ?? null;
                $g->away_team_id = $teamIds[$size - 1 - $s] ?? null;
                $g->save();
                if ($g->home_team_id && !$g->away_team_id) { // bye
                    $g->update(['status' => 'finished']);
                    $this->advanceTeam($g, $g->home_team_id);
                }
            }
        });
    }

    /** Chame ao finalizar um jogo de mata-mata. */
    public function advance(Game $g): void
    {
        if ($g->round === null || $g->status !== 'finished') return;
        $w = $g->winnerId();
        abort_if($w === null, 422, 'Mata-mata não admite empate.');
        $this->advanceTeam($g, $w);
    }

    private function advanceTeam(Game $g, int $teamId): void
    {
        $next = Game::where(['championship_id' => $g->championship_id, 'round' => $g->round + 1, 'slot' => intdiv($g->slot, 2)])->first();
        if (!$next) return; // final
        $next->{$g->slot % 2 === 0 ? 'home_team_id' : 'away_team_id'} = $teamId;
        $next->save();
    }
}
