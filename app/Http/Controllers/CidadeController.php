<?php

namespace App\Http\Controllers;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use App\Models\Cidade;
use App\Models\Estado;

class CidadeController extends Controller
{
    // Criar - Apenas usuários ADMIN
    public function create(): View{
        $estados = Estado::orderBy('nome')->get();
        return view('admin.cidades.criar', compact('estados'));
    }

    public function store(Request $req): RedirectResponse{
        $req->validate([
            'nome' => ['required', 'string', 'max:150'],
            'id_estado' => ['required', 'exists:estados,id'],
        ]);
        
        Cidade::create([
            'nome' => $req->nome,
            'id_estado' => $req->id_estado,
        ]);

        return redirect()->route('admin.cidades.listar')->with('sucesso', 'Cidade criado com sucesso!');
    }

    // Listar
    public function list(): View{
        $cidades = Cidade::with('estado')->orderBy('nome')->paginate(20);
        
        return view('admin.cidades.listar', compact('cidades'));
    }

    // Deletar
    public function destroy(int $id): RedirectResponse{
        $cidade = Cidade::findOrFail($id);
        
        $cidade->delete();

        return redirect()->route('admin.cidades.listar')->with('sucesso', 'Cidade excluída com sucesso!');
    }

    // Editar
    public function edit(int $id): View{
        $cidade = Cidade::findOrFail($id);
        
        $estados = Estado::orderBy('nome')->get();

        return view('admin.cidades.editar', compact('cidade', 'estados'));
    }

    public function update(Request $req, int $id): RedirectResponse{
        $cidade = Cidade::findOrFail($id);

        $req->validate([
            'nome' => ['required', 'string', 'max:150'],
            'id_estado' => ['required', 'exists:estados,id'],
        ]);

        $cidade->update([
            'nome' => $req->nome,
            'id_estado' => $req->id_estado,
        ]);

        return redirect()->route('admin.cidades.listar')->with('sucesso', 'Cidade atualizada com sucesso!');
    }
}