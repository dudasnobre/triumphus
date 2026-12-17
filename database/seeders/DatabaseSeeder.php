<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Vote;
use App\Models\Championship;
use App\Models\Game;
use App\Models\Player;
use App\Models\Team;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(AdminSeeder::class);

        $this->command?->call('triumphus:limpar-orfaos');

        $copa = Championship::updateOrCreate(['name' => 'Copa Triumphus de Futsal'], ['sport' => 'futsal', 'status' => 'published', 'starts_on' => now()->subDays(12)->toDateString(), 'ends_on' => now()->addDays(18)->toDateString()]);
        $liga = Championship::updateOrCreate(['name' => 'Liga Verde de Vôlei'], ['sport' => 'volei', 'status' => 'published', 'starts_on' => now()->subDays(8)->toDateString(), 'ends_on' => now()->addDays(24)->toDateString()]);

        $futsalTeams = [];
        foreach ([
            ['Águias FC', 'AFC', 'Adulto', 'Rafael Costa', '#c6ff1a'],
            ['Leões do Sul', 'LDS', 'Adulto', 'Marcos Lima', '#63d3ff'],
            ['Dragões Urbanos', 'DUC', 'Adulto', 'Paulo Souza', '#ff9f43'],
        ] as $index => $teamData) {
            [$name, $acronym, $category, $coach, $color] = $teamData;
            $team = Team::updateOrCreate(['championship_id' => $copa->id, 'name' => $name], ['acronym' => $acronym, 'category' => $category, 'sport' => 'futsal', 'coach' => $coach, 'color' => $color, 'status' => 'active']);
            $futsalTeams[] = $team;
            Player::updateOrCreate(['team_id' => $team->id, 'name' => 'Lucas '.($index + 1).' Silva'], ['nickname' => 'Luquinhas', 'number' => 10, 'position' => 'Atacante', 'role' => 'Capitão', 'status' => 'active']);
            Player::updateOrCreate(['team_id' => $team->id, 'name' => 'Bruno '.($index + 1).' Santos'], ['nickname' => 'Bruno', 'number' => 1, 'position' => 'Goleiro', 'role' => 'Jogador', 'status' => 'active']);
        }

        $voleiTeams = [];
        foreach ([
            ['Vôlei Imperial', 'VIM', 'Adulto', 'Carla Mendes', '#f06bff'],
            ['Praia Norte', 'PNO', 'Adulto', 'Diego Rocha', '#57d6c7'],
            ['Vermelhos do Leste', 'VDL', 'Adulto', 'Fernanda Alves', '#ff5e62'],
        ] as $index => $teamData) {
            [$name, $acronym, $category, $coach, $color] = $teamData;
            $team = Team::updateOrCreate(['championship_id' => $liga->id, 'name' => $name], ['acronym' => $acronym, 'category' => $category, 'sport' => 'volei', 'coach' => $coach, 'color' => $color, 'status' => 'active']);
            $voleiTeams[] = $team;
            Player::updateOrCreate(['team_id' => $team->id, 'name' => 'Ana '.($index + 1).' Oliveira'], ['nickname' => 'Aninha', 'number' => 5, 'position' => 'Levantadora', 'role' => 'Capitão', 'status' => 'active']);
            Player::updateOrCreate(['team_id' => $team->id, 'name' => 'Camila '.($index + 1).' Costa'], ['nickname' => 'Camis', 'number' => 12, 'position' => 'Ponta', 'role' => 'Jogador', 'status' => 'active']);
        }

        $live = Game::updateOrCreate(['championship_id' => $copa->id, 'home_team_id' => $futsalTeams[0]->id, 'away_team_id' => $futsalTeams[1]->id, 'round' => 3], ['scheduled_at' => now(), 'venue' => 'Ginásio Central', 'status' => 'live', 'period' => '1º Tempo', 'minute' => 18, 'home_score' => 2, 'away_score' => 1]);
        Game::updateOrCreate(['championship_id' => $copa->id, 'home_team_id' => $futsalTeams[2]->id, 'away_team_id' => $futsalTeams[0]->id, 'round' => 4], ['scheduled_at' => now()->addDays(3)->setTime(20, 30), 'venue' => 'Arena Triumphus', 'status' => 'scheduled', 'period' => null, 'minute' => null, 'home_score' => null, 'away_score' => null]);
        Game::updateOrCreate(['championship_id' => $liga->id, 'home_team_id' => $voleiTeams[1]->id, 'away_team_id' => $voleiTeams[2]->id, 'round' => 2], ['scheduled_at' => now()->addDays(2)->setTime(19, 0), 'venue' => 'Arena Verde', 'status' => 'scheduled', 'period' => null, 'minute' => null, 'home_score' => null, 'away_score' => null]);
        $finishedOne = Game::updateOrCreate(['championship_id' => $copa->id, 'home_team_id' => $futsalTeams[1]->id, 'away_team_id' => $futsalTeams[2]->id, 'round' => 1], ['scheduled_at' => now()->subDays(5)->setTime(20, 0), 'venue' => 'Ginásio Central', 'status' => 'finished', 'period' => 'Encerrado', 'minute' => 40, 'home_score' => 4, 'away_score' => 2]);
        $finishedTwo = Game::updateOrCreate(['championship_id' => $liga->id, 'home_team_id' => $voleiTeams[0]->id, 'away_team_id' => $voleiTeams[1]->id, 'round' => 1], ['scheduled_at' => now()->subDays(4)->setTime(18, 0), 'venue' => 'Quadra Olímpica', 'status' => 'finished', 'period' => 'Encerrado', 'minute' => 0, 'home_score' => 3, 'away_score' => 1, 'set_scores' => [[25,18],[23,25],[25,21],[25,19]]]);

        $live->events()->delete();
        $live->events()->create(['team_id' => $futsalTeams[0]->id, 'player_id' => $futsalTeams[0]->players()->first()?->id, 'type' => 'goal', 'minute' => 8, 'detail' => 'Gol de finalização']);
        $live->events()->create(['team_id' => $futsalTeams[1]->id, 'player_id' => $futsalTeams[1]->players()->first()?->id, 'type' => 'goal', 'minute' => 12, 'detail' => 'Gol de contra-ataque']);
        $live->events()->create(['team_id' => $futsalTeams[0]->id, 'player_id' => $futsalTeams[0]->players()->first()?->id, 'type' => 'goal', 'minute' => 18, 'detail' => 'Gol de cabeça']);

        $finishedOne->events()->delete();
        $finishedOne->events()->create(['team_id' => $futsalTeams[1]->id, 'type' => 'goal', 'minute' => 40, 'detail' => 'Resultado final']);

        $this->seedModalidades($copa, $liga);
    }

    /** Dados de exemplo para ver futsal/vôlei, masculino/feminino, cards e prêmios. Apague pelo painel quando quiser. */
    private function seedModalidades(Championship $copa, Championship $liga): void
    {
        $liga->update(['gender' => 'feminino']);
        Team::where('championship_id', $liga->id)->update(['gender' => 'feminino']);

        $mk = function (string $champName, string $sport, string $gender, string $status, array $teams) {
            $c = Championship::updateOrCreate(['name' => $champName], ['sport' => $sport, 'gender' => $gender, 'status' => $status]);
            $out = [];
            foreach ($teams as [$name, $acr, $color, $players]) {
                $t = Team::updateOrCreate(['championship_id' => $c->id, 'name' => $name], ['acronym' => $acr, 'color' => $color, 'sport' => $sport, 'gender' => $gender, 'status' => 'active', 'category' => 'Adulto']);
                foreach ($players as [$pn, $nick, $num, $pos]) {
                    Player::updateOrCreate(['team_id' => $t->id, 'name' => $pn], ['nickname' => $nick, 'number' => $num, 'position' => $pos, 'role' => 'Jogador', 'status' => 'active']);
                }
                $out[] = $t->load('players');
            }
            return [$c, $out];
        };

        [$cf, [$est, $pan]] = $mk('Copa Triumphus Feminina de Futsal', 'futsal', 'feminino', 'published', [
            ['Estrelas FC', 'EST', '#890620', [['Marina Costa', 'Mari', 10, 'Ala'], ['Júlia Ramos', 'Ju', 7, 'Pivô'], ['Bia Nogueira', null, 1, 'Goleira']]],
            ['Pantera Rosa', 'PAN', '#a29587', [['Letícia Alves', 'Lê', 9, 'Pivô'], ['Camila Duarte', 'Cami', 5, 'Fixa'], ['Tati Moraes', null, 12, 'Goleira']]],
        ]);
        $g1 = Game::updateOrCreate(['championship_id' => $cf->id, 'home_team_id' => $est->id, 'away_team_id' => $pan->id, 'round' => 1], ['scheduled_at' => now()->subDays(3)->setTime(19, 0), 'venue' => 'Ginásio Central', 'status' => 'finished', 'period' => 'Encerrado', 'minute' => 40, 'home_score' => 3, 'away_score' => 1]);
        $g1->events()->delete();
        foreach ([[$est, 0, 'goal', 6], [$est, 0, 'goal', 15], [$est, 1, 'goal', 22], [$pan, 0, 'goal', 30], [$est, 1, 'assist', 6], [$est, 0, 'assist', 22]] as [$t, $i, $type, $min]) {
            $g1->events()->create(['team_id' => $t->id, 'player_id' => $t->players[$i]->id, 'type' => $type, 'minute' => $min]);
        }

        [$cm, [$ven, $fal]] = $mk('Liga Masculina de Vôlei', 'volei', 'masculino', 'published', [
            ['Ventania', 'VEN', '#2c0703', [['Rafael Lima', 'Rafa', 8, 'Levantador'], ['Pedro Santos', 'Pedrão', 3, 'Central']]],
            ['Falcões', 'FAL', '#890620', [['Diego Martins', 'Dig', 11, 'Ponteiro'], ['Lucas Prado', null, 6, 'Líbero']]],
        ]);
        Game::updateOrCreate(['championship_id' => $cm->id, 'home_team_id' => $ven->id, 'away_team_id' => $fal->id, 'round' => 1], ['scheduled_at' => now()->addDays(4)->setTime(20, 0), 'venue' => 'Quadra Olímpica', 'status' => 'scheduled']);

        // Torcedor de teste (perfil somente consulta) e votos de craque
        $fan = User::firstOrNew(['email' => 'torcedor@triumphus.com']);
        $fan->name = 'Torcedor Teste';
        $fan->password = \Illuminate\Support\Facades\Hash::make('Torcedor@2026');
        $fan->email_verified_at = now();
        $fan->save();
        Vote::updateOrCreate(['game_id' => $g1->id, 'user_id' => $fan->id], ['player_id' => $est->players[0]->id]);
    }
}
