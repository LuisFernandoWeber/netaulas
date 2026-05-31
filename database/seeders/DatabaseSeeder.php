<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {

        $this->call(NivelAcessoSeeder::class);
        $this->call(UsuarioAdminSeeder::class);
        $this->call(EstadoSeeder::class);


        // User::factory(10)->create();

        #Gerado pelo BREEZE
        /* 
        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);
        */

    }
}
