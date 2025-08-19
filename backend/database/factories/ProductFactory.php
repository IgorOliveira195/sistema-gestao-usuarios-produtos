<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Product>
 */
class ProductFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $produtos = [
            'Smartphone Samsung Galaxy',
            'Notebook Dell Inspiron',
            'Smart TV LG 55 Polegadas',
            'Fone de Ouvido JBL',
            'Mouse Gamer Logitech',
            'Teclado Mecânico Corsair',
            'Monitor 24 Polegadas AOC',
            'Tablet Apple iPad',
            'Console PlayStation 5',
            'Smartwatch Apple Watch'
        ];

        return [
            'nome' => fake()->randomElement($produtos) . ' ' . fake()->word(),
            'preco' => fake()->randomFloat(2, 10, 5000),
            'descricao' => fake()->optional(0.7)->sentence(10),
            'user_id' => \App\Models\User::factory(),
        ];
    }
}
