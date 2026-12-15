<?php

namespace Database\Factories;

use App\Models\Producte;
use App\Models\Categoria;
use App\Enums\Plataforma;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Producte>
 */
class ProducteFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $plataformes = [
            Plataforma::NES         => 'NES',
            Plataforma::SNES        => 'SNES',
            Plataforma::MEGADRIVE   => 'MD',
            Plataforma::GAMEBOY     => 'GB',
            Plataforma::N64         => 'N64',
            Plataforma::PLAYSTATION => 'PS1',
        ];

        $prefix = fake()->randomElement(array_keys($plataformes));

        return [
            'sku' => strtoupper(fake()->unique()->bothify('SKU-####-???')),
            'nom' => fake()->words(3, true),
            'plataforma' => fake()->randomElement([Plataforma::cases()]),
            'preu' => fake()->randomFloat(2, 9.99, 199.99),
            'categoria_id' => Categoria::inRandomOrder()->first()->id,
        ];
    }
}
