<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use App\Models\Endereco;
use App\Models\Cidade;
use App\Models\Estado;

class EnderecoController extends Controller
{
    // Criar
    public function create(): View{
        $estados = Estado::orderBy('nome')->get();

        return view('cliente.enderecos.criar', compact('estados'));
    }

    public function buscarCidades(int $estado){ 
        $cidades = Cidade::where('id_estado', $estado)->orderBy('nome')->get(); 
        
        return response()->json($cidades); 
    }

    public function store(Request $request): RedirectResponse{ 
        $request->validate([ 
            'descricao' => ['required', 'string', 'max:100'], 
            'logradouro' => ['required', 'string', 'max:200'], 
            'numero' => ['required', 'string', 'max:10'], 
            'bairro' => ['required', 'string', 'max:100'], 
            'id_cidade' => ['required', 'exists:cidades,id'],
        ]); 
        
        Endereco::create([ 
            'descricao' => $request->descricao, 
            'logradouro' => $request->logradouro, 
            'numero' => $request->numero, 
            'bairro' => $request->bairro, 
            'id_cidade' => $request->id_cidade, 
            'user_id' => auth()->id()
        ]); 
        
        return redirect()->route('cliente.enderecos.listar')->with('sucesso', 'Endereço cadastrado com sucesso!'); 
    }


    // Listar
    public function list(): View{
        $enderecos = Endereco::with('cidade.estado')->where('user_id', auth()->id()) ->paginate(10);

        return view('cliente.enderecos.listar', compact('enderecos'));
    }


    // Excluir
    public function destroy(int $id): RedirectResponse{ 
        $endereco = Endereco::where('user_id', auth()->id())->findOrFail($id); 
        
        $endereco->delete(); 
        
        return redirect()->route('cliente.enderecos.listar')->with('sucesso', 'Endereço removido com sucesso!'); 
    }


    // Editar
    public function edit(int $id): View{ 
        $endereco = Endereco::where('user_id', auth()->id())->findOrFail($id); 
        
        $estados = Estado::orderBy('nome')->get(); 
        
        return view('cliente.enderecos.editar', compact('endereco', 'estados')); 
    }

    public function update(Request $request, int $id): RedirectResponse{ 
        $endereco = Endereco::where('user_id', auth()->id())->findOrFail($id); 
        
        $request->validate([ 
            'descricao' => ['required', 'string', 'max:100'], 
            'logradouro' => ['required', 'string', 'max:200'], 
            'numero' => ['required', 'string', 'max:10'], 
            'bairro' => ['required', 'string', 'max:100'], 
            'id_cidade' => ['required', 'exists:cidades,id'], 
        ]); 
        
        $endereco->update([ 
            'descricao' => $request->descricao, 
            'logradouro' => $request->logradouro, 
            'numero' => $request->numero, 
            'bairro' => $request->bairro, 
            'id_cidade' => $request->id_cidade, 
        ]); 
        
        return redirect()->route('cliente.enderecos.listar')->with('sucesso', 'Endereço atualizado com sucesso!'); 
    }
}
