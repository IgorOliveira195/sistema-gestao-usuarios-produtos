<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ProductControllerTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    protected function setUp(): void
    {
        parent::setUp();
        // Criar usuário autenticado para os testes
        $this->user = User::factory()->create();
        Sanctum::actingAs($this->user);
    }

    /**
     * Teste para listar produtos do usuário logado
     */
    public function test_index_lista_produtos_do_usuario_logado(): void
    {
        // Criar produtos para o usuário logado
        $produtosDoUsuario = Product::factory()->count(3)->create([
            'user_id' => $this->user->id
        ]);

        // Criar produtos de outro usuário
        $outroUsuario = User::factory()->create();
        Product::factory()->count(2)->create([
            'user_id' => $outroUsuario->id
        ]);

        $response = $this->getJson('/api/products');

        $response->assertStatus(200)
            ->assertJson([
                'success' => true
            ])
            ->assertJsonCount(3, 'data') // Deve retornar apenas os 3 produtos do usuário logado
            ->assertJsonPath('data.0.user_id', $this->user->id)
            ->assertJsonPath('data.1.user_id', $this->user->id)
            ->assertJsonPath('data.2.user_id', $this->user->id);
    }

    /**
     * Teste para filtrar produtos por nome
     */
    public function test_index_filtra_produtos_por_nome(): void
    {
        // Criar produtos com nomes específicos
        Product::factory()->create([
            'user_id' => $this->user->id,
            'nome' => 'Smartphone Samsung Galaxy'
        ]);

        Product::factory()->create([
            'user_id' => $this->user->id,
            'nome' => 'Notebook Dell Inspiron'
        ]);

        Product::factory()->create([
            'user_id' => $this->user->id,
            'nome' => 'Mouse Gamer'
        ]);

        // Filtrar por "Samsung"
        $response = $this->getJson('/api/products?nome=Samsung');

        $response->assertStatus(200)
            ->assertJson([
                'success' => true
            ])
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.nome', 'Smartphone Samsung Galaxy');

        // Filtrar por "gamer" (case insensitive)
        $response = $this->getJson('/api/products?nome=gamer');

        $response->assertStatus(200)
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.nome', 'Mouse Gamer');
    }

    /**
     * Teste para criar produto com sucesso
     */
    public function test_store_cria_produto_com_sucesso(): void
    {
        $dadosProduto = [
            'nome' => 'Produto Teste',
            'preco' => 299.99,
            'descricao' => 'Descrição do produto teste'
        ];

        $response = $this->postJson('/api/products', $dadosProduto);

        $response->assertStatus(201)
            ->assertJson([
                'success' => true,
                'message' => 'Produto criado com sucesso.'
            ])
            ->assertJsonStructure([
                'success',
                'message',
                'data' => [
                    'id',
                    'nome',
                    'preco',
                    'descricao',
                    'user_id',
                    'created_at',
                    'updated_at',
                    'user' => [
                        'id',
                        'nome',
                        'email'
                    ]
                ]
            ]);

        // Verificar se o produto foi criado no banco
        $this->assertDatabaseHas('produtos', [
            'nome' => 'Produto Teste',
            'preco' => 299.99,
            'user_id' => $this->user->id
        ]);
    }

    /**
     * Teste para validação de campos obrigatórios na criação
     */
    public function test_store_valida_campos_obrigatorios(): void
    {
        $response = $this->postJson('/api/products', []);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['nome', 'preco']);
    }

    /**
     * Teste para validação de preço inválido
     */
    public function test_store_valida_preco_invalido(): void
    {
        $dadosProduto = [
            'nome' => 'Produto Teste',
            'preco' => -10.50, // Preço negativo
            'descricao' => 'Descrição teste'
        ];

        $response = $this->postJson('/api/products', $dadosProduto);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['preco']);
    }

    /**
     * Teste para exibir produto específico
     */
    public function test_show_exibe_produto_do_usuario(): void
    {
        $produto = Product::factory()->create([
            'user_id' => $this->user->id
        ]);

        $response = $this->getJson("/api/products/{$produto->id}");

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'data' => [
                    'id' => $produto->id,
                    'nome' => $produto->nome,
                    'preco' => $produto->preco,
                    'user_id' => $this->user->id
                ]
            ]);
    }

    /**
     * Teste para não permitir ver produto de outro usuário
     */
    public function test_show_nao_exibe_produto_de_outro_usuario(): void
    {
        $outroUsuario = User::factory()->create();
        $produto = Product::factory()->create([
            'user_id' => $outroUsuario->id
        ]);

        $response = $this->getJson("/api/products/{$produto->id}");

        $response->assertStatus(404)
            ->assertJson([
                'success' => false,
                'message' => 'Produto não encontrado.'
            ]);
    }

    /**
     * Teste para atualizar produto
     */
    public function test_update_atualiza_produto_do_usuario(): void
    {
        $produto = Product::factory()->create([
            'user_id' => $this->user->id
        ]);

        $dadosAtualizados = [
            'nome' => 'Produto Atualizado',
            'preco' => 599.99,
            'descricao' => 'Nova descrição'
        ];

        $response = $this->putJson("/api/products/{$produto->id}", $dadosAtualizados);

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'message' => 'Produto atualizado com sucesso.',
                'data' => [
                    'id' => $produto->id,
                    'nome' => 'Produto Atualizado',
                    'preco' => '599.99'
                ]
            ]);

        // Verificar se foi atualizado no banco
        $this->assertDatabaseHas('produtos', [
            'id' => $produto->id,
            'nome' => 'Produto Atualizado',
            'preco' => 599.99
        ]);
    }

    /**
     * Teste para não permitir atualizar produto de outro usuário
     */
    public function test_update_nao_atualiza_produto_de_outro_usuario(): void
    {
        $outroUsuario = User::factory()->create();
        $produto = Product::factory()->create([
            'user_id' => $outroUsuario->id
        ]);

        $dadosAtualizados = [
            'nome' => 'Tentativa de Atualização',
            'preco' => 999.99
        ];

        $response = $this->putJson("/api/products/{$produto->id}", $dadosAtualizados);

        $response->assertStatus(500)
            ->assertJson([
                'success' => false,
                'message' => 'Erro ao atualizar produto.'
            ]);
    }

    /**
     * Teste para excluir produto
     */
    public function test_destroy_exclui_produto_do_usuario(): void
    {
        $produto = Product::factory()->create([
            'user_id' => $this->user->id
        ]);

        $response = $this->deleteJson("/api/products/{$produto->id}");

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'message' => 'Produto excluído com sucesso.'
            ]);

        // Verificar se foi excluído do banco
        $this->assertDatabaseMissing('produtos', [
            'id' => $produto->id
        ]);
    }

    /**
     * Teste para não permitir excluir produto de outro usuário
     */
    public function test_destroy_nao_exclui_produto_de_outro_usuario(): void
    {
        $outroUsuario = User::factory()->create();
        $produto = Product::factory()->create([
            'user_id' => $outroUsuario->id
        ]);

        $response = $this->deleteJson("/api/products/{$produto->id}");

        $response->assertStatus(500)
            ->assertJson([
                'success' => false,
                'message' => 'Erro ao excluir produto.'
            ]);

        // Verificar se o produto ainda existe no banco
        $this->assertDatabaseHas('produtos', [
            'id' => $produto->id
        ]);
    }

    /**
     * Teste para validar que produtos são ordenados por data de criação
     */
    public function test_index_ordena_produtos_por_data_criacao(): void
    {
        // Criar produtos em momentos diferentes
        $produto1 = Product::factory()->create([
            'user_id' => $this->user->id,
            'created_at' => now()->subHours(2)
        ]);

        $produto2 = Product::factory()->create([
            'user_id' => $this->user->id,
            'created_at' => now()->subHours(1)
        ]);

        $produto3 = Product::factory()->create([
            'user_id' => $this->user->id,
            'created_at' => now()
        ]);

        $response = $this->getJson('/api/products');

        $response->assertStatus(200);

        $produtos = $response->json('data');

        // Verificar se estão ordenados por data decrescente (mais recente primeiro)
        $this->assertEquals($produto3->id, $produtos[0]['id']);
        $this->assertEquals($produto2->id, $produtos[1]['id']);
        $this->assertEquals($produto1->id, $produtos[2]['id']);
    }

    /**
     * Teste para validar que preço tem formato correto
     */
    public function test_store_valida_formato_preco(): void
    {
        $dadosProduto = [
            'nome' => 'Produto Teste',
            'preco' => 'abc', // Preço inválido
            'descricao' => 'Descrição teste'
        ];

        $response = $this->postJson('/api/products', $dadosProduto);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['preco']);
    }

    /**
     * Teste para validar que descrição é opcional
     */
    public function test_store_aceita_produto_sem_descricao(): void
    {
        $dadosProduto = [
            'nome' => 'Produto Sem Descrição',
            'preco' => 99.99
            // descricao não fornecida
        ];

        $response = $this->postJson('/api/products', $dadosProduto);

        $response->assertStatus(201)
            ->assertJson([
                'success' => true,
                'message' => 'Produto criado com sucesso.'
            ]);

        $this->assertDatabaseHas('produtos', [
            'nome' => 'Produto Sem Descrição',
            'preco' => 99.99,
            'descricao' => null,
            'user_id' => $this->user->id
        ]);
    }
}
