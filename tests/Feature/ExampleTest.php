<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_aplicacao_retorna_resposta_com_sucesso(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }
}
