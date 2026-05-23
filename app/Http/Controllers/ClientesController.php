<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cliente;

class ClientesController extends Controller
{
    public function list(){
        $cliente = Cliente::all();
        return view('Clientes/clientes_listar', ['clientes' => $cliente]);
    }


    public function create(){
        return view('Clientes/clientes_criar');
    }


    public function edit($id){
        $c = Cliente::findOrFail($id);
        return view('Clientes/clientes_editar', ['c' => $c]);
    }


    public function save(Request $req, $id=null){
        $novo_cliente_flag = false;

        if ($id){
            $c = Cliente::findOrFail($id);
            $novo_cliente_flag = false;
        } else{
            $c = new Cliente();
            $novo_cliente_flag = true;
        }

        $c->nome = $req->nome; 
        $c->cpf = $req->cpf;
        $c->rg = $req->rg;
        $c->data_nascimento = $req->data_nascimento;
        $c->telefone = $req->telefone;
        $c->email = $req->email;
        $c->senha = $req->senha;
        $c->save();

        if ($novo_cliente_flag){
            return redirect('/pagina_principal')->with('success', 'Cliente cadastrado com sucesso!');
        } else{
            return with('success', 'Cliente atualizado com sucesso!');
        }
    }


    public function deleted($id){
        $c= Cliente::findOrFail($id);
        $c->delete();

        return redirect('/login')->with('success', 'Cliente excluído com sucesso!');
    }


}
