<?php

namespace Tests\Feature;

use App\Models\{Team, User};
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExperienceTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_rica_com_dados_e_sem_dados(): void
    {
        $this->get('/')->assertOk()->assertSee('Disciplina.')->assertSee('Ainda não há jogadores cadastrados');
        $this->seed(DatabaseSeeder::class);
        $this->get('/')->assertOk()->assertSee('Craques em campo')->assertSee('Marina Costa');
    }

    public function test_torcedor_segue_time_e_ve_no_painel(): void
    {
        $this->seed(DatabaseSeeder::class);
        $fan = User::where('email', 'torcedor@triumphus.com')->first();
        $team = Team::where('name', 'Estrelas FC')->first();
        $this->get("/times/{$team->id}")->assertOk()->assertSee('Entre para seguir')->assertSee('Marina Costa');
        $this->actingAs($fan)->post("/times/{$team->id}/seguir")->assertRedirect();
        $this->get("/times/{$team->id}")->assertSee('Seguindo');
        $this->get('/minha-conta')->assertOk()->assertSee('Estrelas FC')->assertSee('O que você pode fazer');
        $this->post("/times/{$team->id}/seguir");
        $this->assertSame(0, $fan->favoriteTeams()->count());
    }

    public function test_busca_acha_time_jogador_e_campeonato(): void
    {
        $this->seed(DatabaseSeeder::class);
        $this->get('/busca?q=Marina')->assertOk()->assertSee('Marina Costa');
        $this->get('/busca?q=Estrelas')->assertSee('Estrelas FC');
        $this->get('/busca?q=Feminina')->assertSee('Copa Triumphus Feminina');
        $this->get('/busca?q=zzzzzz')->assertSee('Nada encontrado');
    }

    public function test_dashboards_nao_ficam_vazios(): void
    {
        $this->get('/minha-conta')->assertRedirect('/login');
        $admin = User::factory()->create(); $admin->role = 'admin'; $admin->save();
        $this->actingAs($admin)->get('/admin')->assertOk()->assertSee('O que o Triumphus oferece')->assertSee('Primeiros passos')->assertSee('Cadastrar o primeiro time');
        $this->get('/admin/games')->assertOk();
        $this->seed(DatabaseSeeder::class);
        $this->get('/admin')->assertOk()->assertSee('Por modalidade')->assertSee('Marina Costa');
        $this->actingAs(User::where('email', 'torcedor@triumphus.com')->first())->get('/minha-conta')->assertOk()->assertSee('Você ainda não segue nenhum time');
    }
}
