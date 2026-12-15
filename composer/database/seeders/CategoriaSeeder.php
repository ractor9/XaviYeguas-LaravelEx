<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Categoria;

class CategoriaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
        'Informàtica',
        'Fotografia',
        'Àudio',
        'Accessoris',
        'Gaming',
    ];

        foreach ($categories as $nom) {
            Categoria::firstOrCreate([
                'nom' => $nom,
            ]);
        }
    }
}
