<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\User;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Limpar tabela de produtos antes de inserir novos dados
        $this->command->info('Limpando tabela de produtos...');
        Product::truncate();

        // Buscar usuários existentes
        $users = User::all();

        if ($users->isEmpty()) {
            $this->command->error('Nenhum usuário encontrado. Execute primeiro o UserSeeder.');
            return;
        }

        // Criar produtos para usuários existentes
        $produtos = [
            [
                'nome' => 'Smartphone Samsung Galaxy S23',
                'preco' => 2499.99,
                'descricao' => 'Smartphone premium com câmera de 200MP e tela AMOLED de 6.8 polegadas.',
                'user_id' => $users->random()->id
            ],
            [
                'nome' => 'Notebook Dell Inspiron 15',
                'preco' => 3299.00,
                'descricao' => 'Notebook com processador Intel i7, 16GB RAM e SSD 512GB.',
                'user_id' => $users->random()->id
            ],
            [
                'nome' => 'Smart TV LG 55 Polegadas 4K',
                'preco' => 1899.90,
                'descricao' => 'Smart TV com resolução 4K, HDR e sistema webOS.',
                'user_id' => $users->random()->id
            ],
            [
                'nome' => 'Fone de Ouvido JBL Tune 750BTNC',
                'preco' => 299.99,
                'descricao' => 'Fone Bluetooth com cancelamento de ruído ativo.',
                'user_id' => $users->random()->id
            ],
            [
                'nome' => 'Mouse Gamer Logitech G502',
                'preco' => 259.00,
                'descricao' => 'Mouse gamer com sensor óptico de alta precisão e 11 botões programáveis.',
                'user_id' => $users->random()->id
            ],
            [
                'nome' => 'Teclado Mecânico Corsair K70',
                'preco' => 689.90,
                'descricao' => 'Teclado mecânico com switches Cherry MX e iluminação RGB.',
                'user_id' => $users->random()->id
            ],
            [
                'nome' => 'Monitor AOC 24 Polegadas Full HD',
                'preco' => 599.00,
                'descricao' => 'Monitor Full HD com taxa de atualização de 75Hz.',
                'user_id' => $users->random()->id
            ],
            [
                'nome' => 'Tablet Apple iPad 10ª Geração',
                'preco' => 2199.00,
                'descricao' => 'Tablet com tela Liquid Retina de 10.9 polegadas e chip A14 Bionic.',
                'user_id' => $users->random()->id
            ],
            [
                'nome' => 'Console PlayStation 5',
                'preco' => 4199.99,
                'descricao' => 'Console de videogame de nova geração com SSD ultra-rápido.',
                'user_id' => $users->random()->id
            ],
            [
                'nome' => 'Smartwatch Apple Watch Series 8',
                'preco' => 2899.00,
                'descricao' => 'Smartwatch com monitoramento de saúde avançado e GPS.',
                'user_id' => $users->random()->id
            ],
            [
                'nome' => 'Câmera Canon EOS Rebel T100',
                'preco' => 1599.90,
                'descricao' => 'Câmera DSLR para iniciantes com sensor APS-C de 18MP.',
                'user_id' => $users->random()->id
            ],
            [
                'nome' => 'Caixa de Som JBL Charge 5',
                'preco' => 449.99,
                'descricao' => 'Caixa de som Bluetooth portátil com bateria de longa duração.',
                'user_id' => $users->random()->id
            ]
        ];

        foreach ($produtos as $produto) {
            Product::create($produto);
        }

        $totalProdutos = count($produtos);
        $this->command->info("$totalProdutos produtos de teste criados com sucesso!");
    }
}
