<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    /** A home precisa abrir (com estados vazios) mesmo sem nenhum dado cadastrado. */
    public function test_home_abre_sem_dados(): void
    {
        $this->get('/')->assertOk()->assertSee('Triumphus');
        $this->get('/ao-vivo')->assertOk();
    }
}
