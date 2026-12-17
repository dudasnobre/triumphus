<?php

namespace Tests\Feature;

use App\Models\{Championship, Team, User};
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RolesTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User { $u = User::factory()->create(); $u->role = 'admin'; $u->save(); return $u; }

    public function test_torcedor_so_consulta_e_nao_cadastra_time_nem_jogador(): void
    {
        $fan = User::factory()->create();
        $c = Championship::create(['name' => 'Copa', 'sport' => 'futsal', 'status' => 'published']);
        $t = Team::create(['championship_id' => $c->id, 'name' => 'A']);
        $this->actingAs($fan);
        foreach (['/admin/teams', '/admin/teams/create', '/admin/players', '/admin/players/create', '/admin/users'] as $url) $this->get($url)->assertForbidden();
        $this->post('/admin/teams', ['name' => 'X', 'championship_id' => $c->id])->assertForbidden();
        $this->post('/admin/players', ['name' => 'Y', 'team_id' => $t->id])->assertForbidden();
        $this->assertDatabaseCount('teams', 1);
        $this->assertDatabaseCount('players', 0);
        $this->get('/admin/teams')->assertSee('somente consulta');   // 403 explica o motivo
    }

    public function test_torcedor_ve_selo_de_consulta_e_admin_ve_selo_de_admin(): void
    {
        $this->actingAs(User::factory()->create())->get('/minha-conta')->assertOk()->assertSee('só consulta');
        $this->actingAs($this->admin())->get('/admin')->assertOk()->assertSee('Administrador');
    }

    public function test_admin_promove_e_rebaixa_usuarios_com_protecoes(): void
    {
        $admin = $this->admin(); $fan = User::factory()->create();
        $this->actingAs($admin)->get('/admin/users')->assertOk()->assertSee($fan->email);
        $this->patch("/admin/users/{$fan->id}/role", ['role' => 'admin'])->assertRedirect();
        $this->assertTrue($fan->fresh()->isAdmin());
        $this->patch("/admin/users/{$admin->id}/role", ['role' => 'user'])->assertForbidden();      // não altera a si mesmo
        $this->patch("/admin/users/{$fan->id}/role", ['role' => 'user'])->assertRedirect();         // ainda restam 1 admin (você)
        $this->assertFalse($fan->fresh()->isAdmin());
    }

    public function test_cadastro_publico_nunca_cria_admin_e_comando_promove(): void
    {
        $this->post('/register', ['name' => 'Eu', 'email' => 'eu@x.com', 'password' => 'senha-forte-123', 'password_confirmation' => 'senha-forte-123', 'role' => 'admin']);
        $u = User::where('email', 'eu@x.com')->first();
        $this->assertSame('user', $u->role);
        $this->artisan('triumphus:make-admin eu@x.com')->assertSuccessful();
        $this->assertTrue($u->fresh()->isAdmin());
        $this->artisan('triumphus:make-admin eu@x.com --revoke')->assertSuccessful();
        $this->assertFalse($u->fresh()->isAdmin());
    }

    public function test_painel_de_atletas_filtra(): void
    {
        $this->seed(\Database\Seeders\DatabaseSeeder::class);
        $this->actingAs(User::where('role', 'admin')->first())->get('/admin/players?status=active&q=Lucas')->assertOk()->assertSee('Lucas');
    }
}
