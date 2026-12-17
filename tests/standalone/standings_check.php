<?php
// Roda sem Laravel: php tests/standalone/standings_check.php
namespace App\Models {
    class Fluent { public function __construct(public array $rows) {}
        public function where(...$a) { return new self(array_values(array_filter($this->rows, fn ($g) => $g->status === 'finished'))); }
        public function whereNotNull($k) { return new self(array_values(array_filter($this->rows, fn ($g) => $g->$k !== null))); }
        public function get() { return $this->rows; } }
    class Championship { public function __construct(public string $sport, public array $teams, public array $g) {}
        public function games() { return new Fluent($this->g); } }
}
namespace {
    require __DIR__ . '/../../app/Services/StandingsService.php';
    use App\Models\Championship;
    use App\Services\StandingsService;
    $fails = 0;
    function ok($c, $m) { global $fails; echo ($c ? "OK   " : "FALHA ") . $m . "\n"; if (!$c) $fails++; }
    $T = fn ($id, $n) => (object) ['id' => $id, 'name' => $n];
    $G = fn ($h, $a, $x, $y, $s = null) => (object) ['home_team_id' => $h, 'away_team_id' => $a, 'home_score' => $x, 'away_score' => $y, 'status' => 'finished', 'set_scores' => $s];
    $svc = new StandingsService;

    // Futsal: A 3x0 B, B 2x0 C, C 1x0 A -> todos 3 pts; saldo A=+2, B=-1... desempate por saldo
    $c = new Championship('futsal', [$T(1, 'A'), $T(2, 'B'), $T(3, 'C')], [$G(1, 2, 3, 0), $G(2, 3, 2, 0), $G(3, 1, 1, 0)]);
    $r = $svc->for($c);
    ok(array_column($r, 'pts') === [3, 3, 3], 'futsal: vitória vale 3 pontos');
    ok($r[0]['team']->name === 'A' && $r[0]['sg'] === 2, 'futsal: desempate por saldo de gols (A, +2)');
    $c = new Championship('futsal', [$T(1, 'A'), $T(2, 'B')], [$G(1, 2, 1, 1)]);
    $r = $svc->for($c); ok($r[0]['pts'] === 1 && $r[1]['pts'] === 1, 'futsal: empate vale 1 ponto');
    $c = new Championship('futsal', [$T(1, 'A'), $T(2, 'B')], [$G(1, 2, 0, 4)]);
    $r = $svc->for($c); ok($r[0]['team']->name === 'B' && $r[1]['pts'] === 0, 'futsal: derrota vale 0 e vencedor lidera');

    // Vôlei pontos
    foreach ([[3, 0, 3, 0], [3, 1, 3, 0], [3, 2, 2, 1], [2, 3, 1, 2], [1, 3, 0, 3], [0, 3, 0, 3]] as [$x, $y, $pa, $pb]) {
        $c = new Championship('volei', [$T(1, 'A'), $T(2, 'B')], [$G(1, 2, $x, $y)]);
        $m = []; foreach ($svc->for($c) as $row) $m[$row['team']->name] = $row['pts'];
        ok($m['A'] === $pa && $m['B'] === $pb, "vôlei: {$x}x{$y} => A {$pa} / B {$pb}");
    }
    // Vôlei desempate: mesmos pontos e razão de sets; decide razão de pontos
    $c = new Championship('volei', [$T(1, 'A'), $T(2, 'B'), $T(3, 'C')], [
        $G(1, 3, 3, 0, [[25, 10], [25, 10], [25, 10]]),   // A vence C
        $G(2, 3, 3, 0, [[25, 23], [25, 23], [25, 23]]),   // B vence C
        $G(1, 2, 0, 3, [[20, 25], [20, 25], [20, 25]]),   // B vence A
    ]);
    $r = $svc->for($c);
    ok($r[0]['team']->name === 'B', 'vôlei: B lidera (6 pts, melhor razão de sets)');
    // Razão com denominador zero não pode dar erro
    ok(is_infinite($r[0]['set_ratio']), 'vôlei: razão de sets com 0 sets perdidos = infinita (sem divisão por zero)');
    exit($fails ? 1 : 0);
}
