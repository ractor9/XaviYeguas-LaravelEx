<?php

namespace Database\Seeders;

use App\Models\Producte;
use Illuminate\Database\Seeder;

class ProducteSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Producte::factory()->count(30)->create();
    }
}
