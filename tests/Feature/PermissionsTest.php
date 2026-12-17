<?php
namespace Tests\Feature;

use App\Models\{Championship, Game, Player, Team, User};
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PermissionsTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User { $u = User::factory()->create(); $u->role = 'admin'; $u->save(); return $u; }

    public function test_visitante_vai_para_login_no_painel(): void
    {
        $this->get('/admin')->assertRedirect('/login');
    }

    public function test_usuario_comum_nao_acessa_admin(): void
    {
        $this->actingAs(User::factory()->create())->get('/admin')->assertForbidden();
        $this->actingAs(User::factory()->create())->post('/admin/championships', ['name' => 'X', 'sport' => 'futsal', 'status' => 'draft'])->assertForbidden();
    }

    public function test_admin_cria_campeonato(): void
    {
        $this->actingAs($this->admin())->post('/admin/championships', ['name' => 'Copa', 'sport' => 'futsal', 'status' => 'published'])->assertRedirect();
        $this->assertDatabaseHas('championships', ['name' => 'Copa']);
    }

    public function test_cadastro_nao_permite_virar_admin(): void
    {
        $this->post('/register', ['name' => 'Eu', 'email' => 'eu@x.com', 'password' => 'senha-forte-123', 'password_confirmation' => 'senha-forte-123', 'role' => 'admin']);
        $this->assertSame('user', User::where('email', 'eu@x.com')->first()->role);
    }

    public function test_rascunho_nao_e_publico(): void
    {
        $c = Championship::create(['name' => 'Oculto', 'sport' => 'futsal', 'status' => 'draft']);
        $response = $this->get("/campeonatos/{$c->id}");
        dump(['status_modelo' => $c->status, 'status_http' => $response->status(), 'location' => $response->headers->get('Location')]);
        $response->assertNotFound();
    }

    public function test_voto_unico_por_partida(): void
    {
        $c = Championship::create(['name' => 'Copa', 'sport' => 'futsal', 'status' => 'published']);
        $a = Team::create(['championship_id' => $c->id, 'name' => 'A']); $b = Team::create(['championship_id' => $c->id, 'name' => 'B']);
        $p = Player::create(['team_id' => $a->id, 'name' => 'Atleta']);
        $g = Game::create(['championship_id' => $c->id, 'home_team_id' => $a->id, 'away_team_id' => $b->id, 'status' => 'live']);
        $u = User::factory()->create();
        $this->actingAs($u)->post("/jogos/{$g->id}/votar", ['player_id' => $p->id])->assertSessionHas('success');
        $this->actingAs($u)->post("/jogos/{$g->id}/votar", ['player_id' => $p->id])->assertSessionHas('error');
        $this->assertDatabaseCount('votes', 1);
    }

    public function test_visitante_nao_vota(): void
    {
        $this->post('/jogos/1/votar', ['player_id' => 1])->assertRedirect('/login');
    }
}
