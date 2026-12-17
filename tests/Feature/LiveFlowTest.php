<?php

namespace Tests\Feature;

use App\Models\{Championship, Game, Player, Team, User};
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LiveFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_fluxo_completo_da_mesa_ao_vivo(): void
    {
        $admin = User::factory()->create(); $admin->role = 'admin'; $admin->save();
        $c = Championship::create(['name' => 'Copa', 'sport' => 'futsal', 'status' => 'published']);
        $a = Team::create(['championship_id' => $c->id, 'name' => 'A']); $b = Team::create(['championship_id' => $c->id, 'name' => 'B']);
        $p = Player::create(['team_id' => $a->id, 'name' => 'Atleta A']);
        $g = Game::create(['championship_id' => $c->id, 'home_team_id' => $a->id, 'away_team_id' => $b->id, 'status' => 'scheduled', 'scheduled_at' => now()]);
        $this->actingAs($admin);

        $this->get('/ao-vivo/json')->assertOk()->assertJsonCount(0, 'games');
        $this->post("/admin/games/{$g->id}/live/start")->assertRedirect();
        $this->get('/ao-vivo/json')->assertOk()->assertJsonCount(1, 'games');

        $this->postJson("/admin/games/{$g->id}/live/score", ['side' => 'home', 'delta' => 1])->assertJson(['home_score' => 1]);
        $this->post("/admin/games/{$g->id}/eventos", ['type' => 'goal', 'team_id' => $b->id, 'minute' => 9]);
        $this->post("/admin/games/{$g->id}/eventos", ['type' => 'yellow', 'team_id' => $a->id, 'player_id' => $p->id, 'minute' => 10]);
        $g->refresh();
        $this->assertSame([1, 1], [$g->home_score, $g->away_score]); // cartão não mexe no placar

        $this->post("/admin/games/{$g->id}/live/finish")->assertRedirect();
        $this->assertSame('finished', $g->fresh()->status);
        $this->get("/campeonatos/{$c->id}")->assertOk()->assertSee('A');
        $this->get('/ao-vivo/json')->assertJsonCount(0, 'games');
    }

    public function test_voleibol_nao_finaliza_com_placar_invalido(): void
    {
        $admin = User::factory()->create(); $admin->role = 'admin'; $admin->save();
        $c = Championship::create(['name' => 'Liga', 'sport' => 'volei', 'status' => 'published']);
        $a = Team::create(['championship_id' => $c->id, 'name' => 'A']); $b = Team::create(['championship_id' => $c->id, 'name' => 'B']);
        $g = Game::create(['championship_id' => $c->id, 'home_team_id' => $a->id, 'away_team_id' => $b->id, 'status' => 'live', 'home_score' => 2, 'away_score' => 1]);
        $this->actingAs($admin)->post("/admin/games/{$g->id}/live/finish")->assertStatus(422);
    }

    public function test_comando_limpa_partidas_orfas(): void
    {
        $c = Championship::create(['name' => 'Copa', 'sport' => 'futsal', 'status' => 'published']);
        Game::create(['championship_id' => $c->id, 'status' => 'scheduled']); // sem times, fora de chaveamento
        $this->artisan('triumphus:limpar-orfaos')->assertSuccessful();
        $this->assertDatabaseCount('games', 0);
    }
}
