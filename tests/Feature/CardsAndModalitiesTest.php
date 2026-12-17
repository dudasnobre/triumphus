<?php

namespace Tests\Feature;

use App\Models\{Championship, Game, Player, Team, User};
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CardsAndModalitiesTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User { $u = User::factory()->create(); $u->role = 'admin'; $u->save(); return $u; }

    public function test_admin_cadastra_o_proprio_time_sem_campeonato_e_cria_cards(): void
    {
        $this->actingAs($this->admin());
        $this->post('/admin/teams', ['name' => 'Meu Time FC', 'sport' => 'futsal', 'gender' => 'feminino', 'color' => '#890620'])
            ->assertRedirect();
        $team = Team::where('name', 'Meu Time FC')->firstOrFail();
        $this->assertNull($team->championship_id);
        $this->assertSame('feminino', $team->gender);

        $this->get("/admin/cards?team_id={$team->id}")->assertOk()->assertSee('Novo jogador');
        $this->post('/admin/players', ['team_id' => $team->id, 'from_cards' => 1, 'name' => 'Ana Souza', 'nickname' => 'Aninha', 'number' => 10, 'position' => 'Ala', 'role' => 'Jogador', 'status' => 'active'])
            ->assertRedirect(route('admin.cards.index', ['team_id' => $team->id]));
        $this->get("/admin/cards?team_id={$team->id}")->assertSee('Ana Souza')->assertSee('Aninha');

        // aparece no site público, na modalidade certa
        $this->get('/times?modalidade=futsal-feminino')->assertSee('Meu Time FC');
        $this->get('/times?modalidade=volei-masculino')->assertDontSee('Meu Time FC');
        $this->get('/jogadores?modalidade=futsal-feminino')->assertSee('Ana Souza');
        $this->get('/jogadores?modalidade=futsal-masculino')->assertDontSee('Ana Souza');
    }

    public function test_torcedor_nao_acessa_cards_do_admin(): void
    {
        $this->actingAs(User::factory()->create())->get('/admin/cards')->assertForbidden();
        $this->post('/admin/players', ['team_id' => 1, 'name' => 'X', 'status' => 'active'])->assertForbidden();
    }

    public function test_jogos_filtrados_por_esporte_e_genero(): void
    {
        $this->seed(DatabaseSeeder::class);
        $fem = $this->get('/jogos?modalidade=futsal-feminino')->assertOk();
        $fem->assertSee('Estrelas FC')->assertSee('Pantera Rosa');
        $this->get('/jogos?modalidade=volei-masculino')->assertSee('Ventania')->assertDontSee('Estrelas FC');
        $this->get('/jogos?modalidade=volei-feminino')->assertDontSee('Ventania');
    }

    public function test_premios_saem_de_gols_assistencias_e_votos_reais(): void
    {
        $this->seed(DatabaseSeeder::class);
        $r = $this->get('/premios?modalidade=futsal-feminino')->assertOk();
        $r->assertSee('Artilheiro')->assertSee('Marina Costa')->assertSee('Craque da torcida');
        // sem dados na modalidade -> estado vazio, nunca inventado
        $this->get('/premios?modalidade=volei-masculino')->assertSee('Ainda sem dados');
    }
}
