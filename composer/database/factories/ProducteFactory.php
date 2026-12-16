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
            Plataforma::NES->value              => 'NES',
            Plataforma::SNES->value             => 'SNES',
            Plataforma::MEGADRIVE->value        => 'MD',
            Plataforma::GAMEBOY->value          => 'GB',
            Plataforma::N64->value              => 'N64',
            Plataforma::PLAYSTATION->value      => 'PS1',
        ];

        $prefix = fake()->randomElement(array_keys($plataformes));

        return [
            'sku' => strtoupper(fake()->unique()->bothify('SKU-####-???')),
            'nom' => fake()->words(3, true),
            'plataforma' => fake()->randomElement(Plataforma::cases()),
            'preu_venda' => fake()->randomFloat(2, 9.99, 199.99),
            'categoria_id' => Categoria::inRandomOrder()->first()->id,
        ];
    }
}
