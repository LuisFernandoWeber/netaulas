<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\NivelAcesso;
use Illuminate\Support\Facades\Hash;


class UsuarioAdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::firstOrCreate([
            'email' => 'admin@gmail.com', 
            'name' => 'Administrador', 
            'cpf' => '000.000.000-00', 
            'rg' => '', 
            'data_nascimento' => '2000-01-01', 
            'telefone' => '', 
            'password' => Hash::make('123456789'), 
            'id_nivel_acesso' => 1, 
        ]);
    }
}
