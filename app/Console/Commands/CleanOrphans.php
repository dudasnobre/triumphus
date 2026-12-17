<?php

namespace App\Console\Commands;

use App\Models\Game;
use Illuminate\Console\Command;

class CleanOrphans extends Command
{
    protected $signature = 'triumphus:limpar-orfaos';
    protected $description = 'Remove partidas sem campeonato ou sem equipes (fora do chaveamento).';

    public function handle(): int
    {
        $n = Game::query()
            ->where(fn ($q) => $q->whereDoesntHave('championship')
                ->orWhere(fn ($q) => $q->whereNull('round')->where(fn ($x) => $x->whereDoesntHave('home')->orWhereDoesntHave('away'))))
            ->delete();
        $this->info("Partidas órfãs removidas: {$n}");
        return self::SUCCESS;
    }
}
