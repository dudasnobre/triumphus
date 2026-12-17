<?php
namespace App\Models\Concerns;

trait HasRole
{
    public function isAdmin(): bool { return $this->role === 'admin'; }

    public function roleLabel(): string { return $this->isAdmin() ? 'Administrador' : 'Torcedor'; }
}
