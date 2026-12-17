<?php
namespace App\Services;

use App\Models\Championship;

/** Classificação calculada só a partir de jogos FINALIZADOS cadastrados. */
class StandingsService
{
    public function for(Championship $c): array
    {
        $rows = [];
        foreach ($c->teams as $t) {
            $rows[$t->id] = ['team' => $t, 'pts' => 0, 'j' => 0, 'v' => 0, 'gp' => 0, 'gc' => 0, 'sp' => 0, 'sc' => 0, 'pp' => 0, 'pc' => 0];
        }
        $games = $c->games()->where('status', 'finished')->whereNotNull('home_team_id')->whereNotNull('away_team_id')->get();
        foreach ($games as $g) {
            $h = $g->home_team_id; $a = $g->away_team_id;
            if (!isset($rows[$h], $rows[$a])) continue;
            $x = (int) $g->home_score; $y = (int) $g->away_score;
            $rows[$h]['j']++; $rows[$a]['j']++;
            $rows[$h]['gp'] += $x; $rows[$h]['gc'] += $y; $rows[$a]['gp'] += $y; $rows[$a]['gc'] += $x;
            if ($c->sport === 'futsal') {
                if ($x > $y) { $rows[$h]['pts'] += 3; $rows[$h]['v']++; }
                elseif ($y > $x) { $rows[$a]['pts'] += 3; $rows[$a]['v']++; }
                else { $rows[$h]['pts']++; $rows[$a]['pts']++; }
            } else {
                [$w, $l] = $x > $y ? [$h, $a] : [$a, $h];
                $loserSets = min($x, $y);
                $rows[$w]['v']++;
                $rows[$w]['pts'] += $loserSets === 2 ? 2 : 3; // 3–2 = 2 pts; 3–0/3–1 = 3 pts
                $rows[$l]['pts'] += $loserSets === 2 ? 1 : 0; // 2–3 = 1 pt
                foreach ($g->set_scores ?? [] as [$ph, $pa]) {
                    $rows[$h]['pp'] += $ph; $rows[$h]['pc'] += $pa;
                    $rows[$a]['pp'] += $pa; $rows[$a]['pc'] += $ph;
                }
            }
        }
        foreach ($rows as &$r) {
            $r['sg'] = $r['gp'] - $r['gc'];                                  // saldo de gols
            $r['set_ratio'] = $r['gc'] ? $r['gp'] / $r['gc'] : ($r['gp'] ? INF : 0);   // vôlei: gp/gc = sets
            $r['pt_ratio'] = $r['pc'] ? $r['pp'] / $r['pc'] : ($r['pp'] ? INF : 0);
        }
        unset($r);
        $rows = array_values($rows);
        usort($rows, $c->sport === 'futsal'
            ? fn ($a, $b) => [$b['pts'], $b['sg'], $b['gp']] <=> [$a['pts'], $a['sg'], $a['gp']]
            : fn ($a, $b) => [$b['pts'], $b['set_ratio'], $b['pt_ratio'], $b['gp'], $b['pp']] <=> [$a['pts'], $a['set_ratio'], $a['pt_ratio'], $a['gp'], $a['pp']]);
        return $rows;
    }
}
