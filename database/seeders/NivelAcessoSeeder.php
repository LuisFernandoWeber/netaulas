<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Http\Controllers\NiveisAcesssoController;


class NivelAcessoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $n = new NiveisAcesssoController();
        $n->save(request()->merge(['nome' => 'Administrador']));
        $n->save(request()->merge(['nome' => 'Cliente']));
    }
}
