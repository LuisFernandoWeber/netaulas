<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use App\Models\FotoProduto;
use App\Models\Produto;

class FotosProdutoController extends Controller
{
     // =========================================================
    // ADMINISTRADOR
    // =========================================================

    // Listar fotos de um produto
    public function list(int $idProduto): View{
        $produto = Produto::findOrFail($idProduto);
        $fotos   = FotoProduto::where('id_produto', $idProduto)->get();

        return view('admin.fotos_produto.listar', compact('produto', 'fotos'));
    }

    // Criar
    public function create(int $idProduto){
        $produto     = Produto::findOrFail($idProduto);
        $totalFotos  = FotoProduto::where('id_produto', $idProduto)->count();

        // Máximo de 5 fotos por produto
        if ($totalFotos >= 5) {
            return redirect()->route('admin.fotos_produto.listar', $idProduto)->with('erro', 'Este produto já atingiu o limite de 5 fotos.');
        }

        return view('admin.fotos_produto.criar', compact('produto', 'totalFotos'));
    }

    // Salvar nova foto
    public function store(Request $request, int $idProduto): RedirectResponse
    {
        $produto = Produto::findOrFail($idProduto);

        // Verifica o limite antes de salvar
        $totalFotos = FotoProduto::where('id_produto', $idProduto)->count();

        if ($totalFotos >= 5) {
            return redirect()->route('admin.fotos_produto.listar', $idProduto)
                             ->with('erro', 'Este produto já atingiu o limite de 5 fotos.');
        }

        $request->validate([
            'foto' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $arquivo = $request->file('foto');
        $nome    = $arquivo->getClientOriginalName();
        $caminho = $arquivo->store('fotos_produtos', 'public');

        // Se for a primeira foto, já define como capa automaticamente
        $capa = ($totalFotos === 0);

        FotoProduto::create([
            'nome'       => $nome,
            'caminho'    => $caminho,
            'capa'       => $capa,
            'id_produto' => $idProduto,
        ]);

        return redirect()->route('admin.fotos_produto.listar', $idProduto)
                         ->with('sucesso', 'Foto adicionada com sucesso!');
    }

    // Definir uma foto como capa
    public function definirCapa(int $idProduto, int $id): RedirectResponse
    {
        // Garante que a foto pertence ao produto
        $foto = FotoProduto::where('id_produto', $idProduto)->findOrFail($id);

        // Desmarca todas as fotos do produto
        FotoProduto::where('id_produto', $idProduto)->update(['capa' => false]);

        // Marca a escolhida como capa
        $foto->update(['capa' => true]);

        return redirect()->route('admin.fotos_produto.listar', $idProduto)
                         ->with('sucesso', 'Foto de capa definida com sucesso!');
    }

    // Excluir foto
    public function destroy(int $idProduto, int $id): RedirectResponse
    {
        $foto = FotoProduto::where('id_produto', $idProduto)->findOrFail($id);

        $eraACapa = $foto->capa;

        // Remove o arquivo físico do storage
        \Storage::disk('public')->delete($foto->caminho);

        $foto->delete();

        // Se a foto excluída era a capa, define a próxima disponível como capa
        if ($eraACapa) {
            $proxima = FotoProduto::where('id_produto', $idProduto)->first();
            $proxima?->update(['capa' => true]);
        }

        return redirect()->route('admin.fotos_produto.listar', $idProduto)->with('sucesso', 'Foto removida com sucesso!');
    }
}
