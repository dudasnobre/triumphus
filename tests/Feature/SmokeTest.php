<?php

namespace Tests\Feature;

use App\Models\{Championship, Game, Player, Team, User};
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SmokeTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        config(['app.debug' => true]);
        $this->seed(DatabaseSeeder::class);
    }

    private function admin(): User { return User::where('role', 'admin')->firstOrFail(); }

    public function test_paginas_publicas_carregam(): void
    {
        $c = Championship::first(); $g = Game::first();
        foreach (['/', '/ao-vivo', '/ao-vivo/json', '/times', '/jogos', '/jogadores', '/premios', '/busca?q=a', '/jogos?modalidade=futsal-feminino', '/jogos?modalidade=volei-masculino', '/premios?modalidade=futsal-feminino', '/jogadores?modalidade=volei-feminino', '/times?modalidade=futsal-masculino', "/jogos/{$g->id}", "/campeonatos/{$c->id}", "/campeonatos/{$c->id}/grafico", '/login', '/register'] as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_paginas_admin_carregam(): void
    {
        $a = $this->admin(); $c = Championship::first(); $t = Team::first(); $p = Player::first(); $g = Game::first();
        $urls = ['/admin', '/admin/games', '/admin/cards', '/admin/championships', '/admin/championships/create', "/admin/championships/{$c->id}/edit",
            "/admin/championships/{$c->id}/teams", "/admin/championships/{$c->id}/games", "/admin/championships/{$c->id}/gallery",
            '/admin/teams', '/admin/teams/create', "/admin/teams/{$t->id}/edit", "/admin/teams/{$t->id}/players",
            '/admin/players', '/admin/players/create', "/admin/players/{$p->id}/edit",
            "/admin/games/{$g->id}/edit", "/admin/games/{$g->id}/live"];
        foreach ($urls as $url) {
            $this->actingAs($a)->get($url)->assertOk();
        }
    }

    public function test_login_e_registro_vao_para_dashboard_oficial(): void
    {
        $this->post('/login', ['email' => env('ADMIN_EMAIL', 'admin@triumphus.com'), 'password' => env('ADMIN_PASSWORD', 'Triumphus@2026')])->assertRedirect('/admin');
        auth()->logout();
        $this->post('/register', ['name' => 'Torcedor', 'email' => 't@x.com', 'password' => 'senha-forte-123', 'password_confirmation' => 'senha-forte-123'])->assertRedirect(route('account.dashboard'));
        $this->get('/dashboard')->assertRedirect(route('account.dashboard'));
        $this->get(route('account.dashboard'))->assertOk()->assertSee('Meu painel');
    }

    public function test_usuario_comum_nao_entra_no_admin(): void
    {
        $this->actingAs(User::factory()->create())->get('/admin')->assertForbidden();
    }
}
