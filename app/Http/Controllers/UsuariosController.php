<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;
use App\Models\Usuario;
use App\Models\NivelAcesso;
use Error;

class UsuariosController extends Controller
{
    // Função para validar os campos
    public function validarCampos(Request $req){
        $validacao = Validator::make($req->all(), [
            'nome' => 'required|string|max:150',
            'cpf' => 'required|string|max:14|unique:usuarios,cpf',
            'rg' => 'nullable|string|max:20|unique:usuarios,rg',
            'data_nascimento' => 'required|date',
            'telefone' => 'nullable|string|max:15',
            'email' => 'required|email|max:200|unique:usuarios,email',
            'senha' => 'required|string|min:6|max:50',
            'id_nivel_acesso' => 'required|integer|exists:niveis_acesso,id' 
        ]);

        if ($validacao->fails()) {
            return $validacao->errors(); // Retorna a lista de campos com erro
        }
    }
    

    // Apenas usuários ADMIN podem listar
    public function list(){
        // Se usuário não estiver logado OU nivel de acesso for diferente de ADMIN
        if (!session('usuario') || session('usuario')['id_nivel_acesso'] != 1){
            return redirect('login')->with('error', 'Acesso negado.');
        } else{
            $usuario = Usuario::all();
            return view('usuarios', ['usuarios' => $usuario]);
        }
    }


    public function save(Request $req, $id = null){
        $usuarioLogado = session('usuario');
        $flagNovoUsuario = false;

        //Edicao
        if($id){
            //Se usuário não estiver logado
            if(!$usuarioLogado){
                return redirect('/login')->with('error', 'Faça login para continuar.');
            }

            // Se o usuário não for ADMIN e não ser seu mesmo id
            if ($usuarioLogado['id_nivel_acesso'] != 1 && $usuarioLogado['id'] != $id) {
                return redirect('/')->with('error', 'Você só pode editar sua própria conta.');
            }

            $usuario = Usuario::findOrFail($id);
        } else{ //Criação
            $usuario = new Usuario();
            $flagNovoUsuario = true;
        }

    
        //Validação de campos
        $validar = $this->validarCampos($req);

        if ($validar) {
            return back()->withErrors($validar)->withInput(); //Retorna os erros para a view
        }
        

        if (!$validar){
            return redirect('/alterar')->with('error', 'Alguns campos não foram preenchidos corretamente.');
        }

        // Impedir que usuários que não seja ADM alterar nivel de acesso
        if ($usuarioLogado['id_nivel_acesso'] != 1) {
            $usuario->id_nivel_acesso = 2;
        } else {
            $usuario->id_nivel_acesso = $req->id_nivel_acesso;
        }

        // ALterar as variais 
        $usuario->nome = $req->nome;
        $usuario->cpf = $req->cpf;
        $usuario->rg = $req->rg;
        $usuario->data_nascimento = $req->data_nascimento;
        $usuario->telefone = $req->telefone;
        $usuario->email = $req->email;
        $usuario->senha = $req->senha;
        $usuario->id_nivel_acesso = $req->id_nivel_acesso;

        try{
            $usuario->save();

            if ($flagNovoUsuario){
                if($usuarioLogado['id_nivel_acesso'] == 1){
                    return redirect('usuarios')->with('success', 'Conta criada com sucesso');
                } else{
                    return redirect('login')->with('success', 'Conta criada com sucesso! Faça seu login');
                }
            } else{ // 
                if($usuarioLogado['id_nivel_acesso'] == 1){
                    return redirect('usuarios')->with('success', 'Conta alterada com sucesso');
                } else{
                    return redirect('pagina_principal')->with('success', 'Conta alterada com sucesso');
                }
            }

        } catch(\Exception $e){
            return back()->with('error', 'Erro ao salvar: ' . $e->getMessage());
        }

    }


    // Usuários Clientes podem criar usando o menu Registrar, onde o acesso será de Cliente
    // Usuários ADM podem criar usuários Clientes e Admin usando o menu /listar/criar usuarios
    public function create(){
        // Usuário 1 = ADMIN
        // Usuário 2 = Clientes

        $niveis_acesso = NivelAcesso::all();
        
        // Se o usuário logado ter nivel admin redicionar a página de cadastro de usuários
        if (session('usuario') && session('usuario')['id_nivel_acesso'] == 1){
            return view('usuarios/criar', ['niveis_acesso' => $niveis_acesso]);
        } else{
            return view('usuarios/criar');
        }
    }


    //
    public function edit($id){
        $usuario_logado = session('usuario');
        $usuario = Usuario::findOrFail($id);

        if (!$usuario_logado){
            return redirect('/login')->with('error', 'Faça login para continuar.');
        }
        
        if($usuario_logado['id_nivel_acesso'] == 1){
            return view('usuarios/alterar', ['usuario' => $usuario]);
        } else{
            return view('cliente/alterar', ['usuario' => $usuario]);
        }
    }



}
