<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Categoria;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'admin',
            'email' => 'admin@gmail.com',
            'password' => bcrypt('123456789'),
            'codigo_referido' => '123456',
            'numero_referido' => '0',
            'rol' => 'admin',
            'medical' => true,
            'migracion' => true,
        ]);

        Categoria::create([
            'nombre' => 'cita general',
        ]);


    }
}
