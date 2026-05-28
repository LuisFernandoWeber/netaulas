<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\NivelAcesso;

class NiveisAcessoController extends Controller
{
    // Função responsável por salvar a $req no banco de dados
    public function save(Request $req){
        $n = new NivelAcesso();

        $n->nome = $req->nome;
        try{
            $n->save();
            print('Dados craiados com sucesso');
        } catch (\Exception $e){
            print("Erro: $e");
        }
    }
}
