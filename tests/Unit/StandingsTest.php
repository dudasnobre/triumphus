<?php
namespace Tests\Unit;

use App\Models\{Championship, Game, Team};
use App\Services\StandingsService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StandingsTest extends TestCase
{
    use RefreshDatabase;

    private function setupC(string $sport): array
    {
        $c = Championship::create(['name' => 'T', 'sport' => $sport, 'status' => 'published']);
        $t = fn ($n) => Team::create(['championship_id' => $c->id, 'name' => $n]);
        return [$c, $t('A'), $t('B')];
    }
    private function game($c, $h, $a, $x, $y, $sets = null): void
    {
        Game::create(['championship_id' => $c->id, 'home_team_id' => $h->id, 'away_team_id' => $a->id, 'status' => 'finished', 'home_score' => $x, 'away_score' => $y, 'set_scores' => $sets]);
    }

    public function test_futsal_pontos(): void
    {
        [$c, $a, $b] = $this->setupC('futsal');
        $this->game($c, $a, $b, 2, 2);
        $r = (new StandingsService)->for($c->load('teams'));
        $this->assertSame([1, 1], [$r[0]['pts'], $r[1]['pts']]);
    }

    public function test_volei_3x2_da_2_e_1(): void
    {
        [$c, $a, $b] = $this->setupC('volei');
        $this->game($c, $a, $b, 3, 2);
        $r = (new StandingsService)->for($c->load('teams'));
        $this->assertSame([2, 1], [$r[0]['pts'], $r[1]['pts']]);
    }

    public function test_volei_3x0_da_3_e_0(): void
    {
        [$c, $a, $b] = $this->setupC('volei');
        $this->game($c, $a, $b, 0, 3);
        $r = (new StandingsService)->for($c->load('teams'));
        $this->assertSame([3, 0], [$r[0]['pts'], $r[1]['pts']]);
        $this->assertSame('B', $r[0]['team']->name);
    }
}
