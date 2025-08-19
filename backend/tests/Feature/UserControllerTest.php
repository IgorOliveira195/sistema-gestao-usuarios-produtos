<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

class UserControllerTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Testa listagem de usuários
     */
    public function test_index_lista_usuarios()
    {
        User::factory()->count(3)->create();

        $response = $this->getJson('/api/users');

        $response->assertStatus(200)
                ->assertJsonStructure([
                    'success',
                    'message',
                    'data' => [
                        'current_page',
                        'data',
                        'total',
                        'per_page'
                    ]
                ]);
    }

    /**
     * Testa filtro por nome
     */
    public function test_index_filtra_por_nome()
    {
        User::factory()->create(['nome' => 'João Silva']);

        $response = $this->getJson('/api/users?nome=João');

        $response->assertStatus(200)
                ->assertJson([
                    'success' => true,
                    'data' => [
                        'data' => [
                            ['nome' => 'João Silva']
                        ]
                    ]
                ]);
    }

    /**
     * Testa filtro por CPF
     */
    public function test_index_filtra_por_cpf()
    {
        User::factory()->create(['cpf' => '123.456.789-01']);

        $response = $this->getJson('/api/users?cpf=123.456.789-01');

        $response->assertStatus(200)
                ->assertJson([
                    'success' => true,
                    'data' => [
                        'data' => [
                            ['cpf' => '123.456.789-01']
                        ]
                    ]
                ]);
    }

    /**
     * Testa retorno vazio
     */
    public function test_index_retorna_vazio()
    {
        $response = $this->getJson('/api/users');

        $response->assertStatus(404)
                ->assertJson([
                    'success' => false,
                    'message' => 'Nenhum usuário encontrado'
                ]);
    }

    /**
     * Testa criação de usuário
     */
    public function test_store_cria_usuario()
    {
        $userData = [
            'nome' => 'João Silva',
            'cpf' => '008.397.672-12',
            'email' => 'joao@teste.com',
            'senha' => 'Teste123!'
        ];

        $response = $this->postJson('/api/users', $userData);

        $response->assertStatus(201)
                ->assertJson([
                    'success' => true,
                    'message' => 'Usuário criado com sucesso.'
                ]);
    }

    /**
     * Testa validação de campos obrigatórios
     */
    public function test_store_valida_campos_obrigatorios()
    {
        $response = $this->postJson('/api/users', []);

        $response->assertStatus(422)
                ->assertJsonValidationErrors(['nome', 'cpf', 'email', 'senha']);
    }

    /**
     * Testa busca de usuário para edição
     */
    public function test_show_busca_usuario()
    {
        $user = User::factory()->create();

        $response = $this->getJson("/api/users/{$user->id}");

        $response->assertStatus(200)
                ->assertJson([
                    'success' => true,
                    'data' => [
                        'id' => $user->id,
                        'nome' => $user->nome
                    ]
                ]);
    }

    /**
     * Testa atualização de usuário
     */
    public function test_update_atualiza_usuario()
    {
        $user = User::factory()->create();
        $updateData = [
            'nome' => 'João Silva Atualizado',
            'email' => 'joao.novo@teste.com'
        ];

        $response = $this->putJson("/api/users/{$user->id}", $updateData);

        $response->assertStatus(200)
                ->assertJson([
                    'success' => true,
                    'message' => 'Usuário atualizado com sucesso.'
                ]);
    }

    /**
     * Testa remoção de usuário
     */
    public function test_destroy_remove_usuario()
    {
        $user = User::factory()->create();

        $response = $this->deleteJson("/api/users/{$user->id}");

        $response->assertStatus(200)
                ->assertJson([
                    'success' => true,
                    'message' => 'Usuário removido com sucesso.'
                ]);
    }
}
