<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Limpar tabela de usuários antes de inserir novos dados
        $this->command->info('Limpando tabela de usuários...');
        User::truncate();

        // Usuários de teste
        $usuarios = [
            [
                'nome' => 'João Silva',
                'cpf' => '123.456.789-00',
                'email' => 'joao.silva@email.com',
                'senha' => '123456'
            ],
            [
                'nome' => 'Maria Santos',
                'cpf' => '987.654.321-00',
                'email' => 'maria.santos@email.com',
                'senha' => '123456'
            ],
            [
                'nome' => 'Pedro Oliveira',
                'cpf' => '456.789.123-00',
                'email' => 'pedro.oliveira@email.com',
                'senha' => '123456'
            ],
            [
                'nome' => 'Ana Costa',
                'cpf' => '789.123.456-00',
                'email' => 'ana.costa@email.com',
                'senha' => '123456'
            ],
            [
                'nome' => 'Carlos Ferreira',
                'cpf' => '321.654.987-00',
                'email' => 'carlos.ferreira@email.com',
                'senha' => '123456'
            ],
            [
                'nome' => 'Lucia Rodrigues',
                'cpf' => '654.321.987-00',
                'email' => 'lucia.rodrigues@email.com',
                'senha' => '123456'
            ],
            [
                'nome' => 'Roberto Almeida',
                'cpf' => '147.258.369-00',
                'email' => 'roberto.almeida@email.com',
                'senha' => '123456'
            ],
            [
                'nome' => 'Fernanda Lima',
                'cpf' => '258.369.147-00',
                'email' => 'fernanda.lima@email.com',
                'senha' => '123456'
            ]
        ];

        foreach ($usuarios as $usuario) {
            User::create([
                'nome' => $usuario['nome'],
                'cpf' => $usuario['cpf'],
                'email' => $usuario['email'],
                'senha' => Hash::make($usuario['senha'])
            ]);
        }

        $totalUsuarios = count($usuarios);
        $this->command->info("$totalUsuarios usuários de teste criados com sucesso!");
    }
}
