<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Database\Seeders\CategoriaSeeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'xavi',
            'email' => 'xavi@example.com',
            'password' => bcrypt('xavi281205')
        ]);
        $this->call([CategoriaSeeder::class, ProducteSeeder::class,]);
    }
}
