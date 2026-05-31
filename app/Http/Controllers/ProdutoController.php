<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use App\Models\Produto;
use App\Models\CategoriaProduto;

class ProdutoController extends Controller
{


    // =========================================================
    // ADMIN
    // =========================================================

    // Listar todos os produtos
    public function list(): View{
        $produtos = Produto::with('categoria')->paginate(10);
        return view('admin.produtos.listar', compact('produtos'));
    }

    // Criar
    public function create(): View{
        $categorias = CategoriaProduto::orderBy('nome')->get();
        return view('admin.produtos.criar', compact('categorias'));
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'nome'         => ['required', 'string', 'max:150'],
            'descricao'    => ['required', 'string'],
            'quantidade'   => ['required', 'integer', 'min:0'],
            'valor'        => ['required', 'numeric', 'min:0'],
            'id_categoria' => ['required', 'exists:categorias_produto,id'],
        ]);

        Produto::create([
            'nome'         => $request->nome,
            'descricao'    => $request->descricao,
            'quantidade'   => $request->quantidade,
            'slug'         => Produto::gerarSlugUnico($request->nome),
            'valor'        => $request->valor,
            'id_categoria' => $request->id_categoria,
        ]);

        return redirect()->route('admin.produtos.listar')->with('sucesso', 'Produto cadastrado com sucesso!');
    }

    // Editar
    public function edit(int $id): View{
        $produto    = Produto::findOrFail($id);
        $categorias = CategoriaProduto::orderBy('nome')->get();

        return view('admin.produtos.editar', compact('produto', 'categorias'));
    }

    public function update(Request $request, int $id): RedirectResponse{
        $produto = Produto::findOrFail($id);

        $request->validate([
            'nome'         => ['required', 'string', 'max:150'],
            'descricao'    => ['required', 'string'],
            'quantidade'   => ['required', 'integer', 'min:0'],
            'valor'        => ['required', 'numeric', 'min:0'],
            'id_categoria' => ['required', 'exists:categorias_produto,id'],
        ]);

        // Regenera o slug apenas se o nome foi alterado
        $slug = ($request->nome !== $produto->nome)
            ? Produto::gerarSlugUnico($request->nome, $produto->id)
            : $produto->slug;

        $produto->update([
            'nome'         => $request->nome,
            'descricao'    => $request->descricao,
            'quantidade'   => $request->quantidade,
            'slug'         => $slug,
            'valor'        => $request->valor,
            'id_categoria' => $request->id_categoria,
        ]);

        return redirect()->route('admin.produtos.listar')->with('sucesso', 'Produto atualizado com sucesso!');
    }

    // Deletar
    public function destroy(int $id): RedirectResponse
    {
        $produto = Produto::findOrFail($id);
        $produto->delete();

        return redirect()->route('admin.produtos.listar')
                         ->with('sucesso', 'Produto removido com sucesso!');
    }

    // =========================================================
    // CLIENTE
    // =========================================================

    // Listar
    public function listCliente(): View{
        $produtos = Produto::with('categoria')->where('quantidade', '>', 0)->paginate(12);

        return view('cliente.produtos.listar', compact('produtos'));
    }

    public function showCliente(string $slug): View{
        $produto = Produto::with('categoria')->where('slug', $slug)->firstOrFail();

        return view('cliente.produtos.detalhes', compact('produto'));
    }
}
