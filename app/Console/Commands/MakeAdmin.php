<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

class MakeAdmin extends Command
{
    protected $signature = 'triumphus:make-admin {email} {--revoke : Volta o usuário a torcedor}';
    protected $description = 'Promove um usuário a administrador (ou revoga com --revoke).';

    public function handle(): int
    {
        $user = User::where('email', $this->argument('email'))->first();
        if (! $user) {
            $this->error('Usuário não encontrado: '.$this->argument('email'));
            return self::FAILURE;
        }
        $user->role = $this->option('revoke') ? 'user' : 'admin';
        $user->save();
        $this->info($user->email.' agora é '.$user->roleLabel().'.');
        return self::SUCCESS;
    }
}
