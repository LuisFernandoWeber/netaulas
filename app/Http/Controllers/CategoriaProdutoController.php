<?php

namespace App\Http\Controllers;

use App\Models\CategoriaProduto;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CategoriaProdutoController extends Controller
{
    // Listar
    public function list(): View{
        $categorias = CategoriaProduto::with('categoriaPai')->orderBy('nome')->paginate(10);

        return view('admin.categorias_produto.listar', compact('categorias'));
    }


    // Criar
    public function create(): View{
        $categorias = CategoriaProduto::orderBy('nome')->get();

        return view('admin.categorias_produto.criar', compact('categorias'));
    }

    public function store(Request $request): RedirectResponse{
        $request->validate([
            'nome' => 'required|max:255',
            'id_categoria_pai' => 'nullable|exists:categorias_produto,id'
        ]);

        CategoriaProduto::create([
            'nome' => $request->nome,
            'id_categoria_pai' => $request->id_categoria_pai
        ]);

        return redirect()->route('admin.categorias_produto.listar')->with('success', 'Categoria criada com sucesso.');
    }

    // Editar
    public function edit(CategoriaProduto $categoriaProduto): View{
        $categorias = CategoriaProduto::where('id','!=',$categoriaProduto->id)->orderBy('nome')->get();

        return view('admin.categorias_produto.editar', compact('categoriaProduto', 'categorias'));
    }

    public function update(Request $request, CategoriaProduto $categoriaProduto): RedirectResponse{
        $request->validate([
            'nome' => 'required|max:255',
            'id_categoria_pai' => 'nullable|exists:categorias_produto,id'
        ]);

        // Empedir que uma categoria se relaciona com ela mesma
        if ($request->id_categoria_pai == $categoriaProduto->id) {
            return back()->withErrors([
                'id_categoria_pai' =>'A categoria não pode ser filha dela mesma.'
            ]);
        }

        $categoriaProduto->update([
            'nome' => $request->nome,
            'id_categoria_pai' => $request->id_categoria_pai
        ]);

        return redirect()->route('admin.categorias_produto.listar')->with('success', 'Categoria atualizada.');
    }



    // Excluir
    public function destroy(CategoriaProduto $categoriaProduto): RedirectResponse{
        // Impede excluir categorias Pais
        if ($categoriaProduto->categoriaFilhas()->count() > 0) {
            return back()->withErrors([
                'erro' => 'Remova as subcategorias antes de excluir esta categoria.'
            ]);
        }

        $categoriaProduto->delete();

        return redirect()->route('admin.categorias_produto.listar')->with('success', 'Categoria removida.');
    }

}
