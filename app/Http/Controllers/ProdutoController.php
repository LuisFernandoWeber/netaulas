<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use App\Models\Produto;
use App\Models\CategoriaProduto;
use App\Models\FotoProduto;
use Illuminate\Support\Facades\Storage;

class ProdutoController extends Controller
{
    // =========================================================
    // ADMIN
    // =========================================================

    // Listar todos os produtos
    public function list(): View
    {
        $produtos = Produto::with(['categoria', 'fotos'])->paginate(10);

        return view('admin.produtos.listar', compact('produtos'));
    }

    // Exibir formulário de criação
    public function create(): View
    {
        $categorias = CategoriaProduto::orderBy('nome')->get();

        return view('admin.produtos.criar', compact('categorias'));
    }

    // Salvar novo produto + fotos
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'nome'         => ['required', 'string', 'max:150'],
            'descricao'    => ['required', 'string'],
            'quantidade'   => ['required', 'integer', 'min:0'],
            'valor'        => ['required', 'numeric', 'min:0'],
            'url_video' => ['nullable', 'url', 'max:500'],
            'id_categoria' => ['required', 'exists:categorias_produto,id'],
            'fotos'        => ['nullable', 'array', 'max:5'],
            'fotos.*'      => ['image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'foto_capa'    => ['nullable', 'integer'], // índice da foto escolhida como capa
        ]);

        // Cria o produto
        $produto = Produto::create([
            'nome'         => $request->nome,
            'descricao'    => $request->descricao,
            'quantidade'   => $request->quantidade,
            'slug'         => Produto::gerarSlugUnico($request->nome),
            'valor'        => $request->valor,
            'url_video' => $request->url_video,
            'id_categoria' => $request->id_categoria,
        ]);

        // Faz o upload das fotos se houver
        if ($request->hasFile('fotos')) {
            $indiceCapaEscolhido = $request->input('foto_capa', 0); // padrão: primeira foto

            foreach ($request->file('fotos') as $indice => $arquivo) {
                FotoProduto::create([
                    'nome'       => $arquivo->getClientOriginalName(),
                    'caminho'    => $arquivo->store('fotos_produtos', 'public'),
                    'capa'       => ($indice == $indiceCapaEscolhido),
                    'id_produto' => $produto->id,
                ]);
            }
        }

        return redirect()->route('admin.produtos.listar')->with('sucesso', 'Produto cadastrado com sucesso!');
    }

    // Exibir formulário de edição
    public function edit(int $id): View
    {
        $produto    = Produto::with('fotos')->findOrFail($id);
        $categorias = CategoriaProduto::orderBy('nome')->get();

        return view('admin.produtos.editar', compact('produto', 'categorias'));
    }

    // Atualizar produto + gerenciar fotos
    public function update(Request $request, int $id): RedirectResponse
    {
        $produto = Produto::with('fotos')->findOrFail($id);

        $totalFotosAtuais  = $produto->fotos->count();
        $totalFotosNovas   = $request->hasFile('fotos') ? count($request->file('fotos')) : 0;
        $totalAposUpdate   = $totalFotosAtuais + $totalFotosNovas;

        $request->validate([
            'nome'         => ['required', 'string', 'max:150'],
            'descricao'    => ['required', 'string'],
            'quantidade'   => ['required', 'integer', 'min:0'],
            'valor'        => ['required', 'numeric', 'min:0'],
            'url_video' => ['nullable', 'url', 'max:500'],
            'id_categoria' => ['required', 'exists:categorias_produto,id'],
            'fotos'        => ['nullable', 'array'],
            'fotos.*'      => ['image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'foto_capa'    => ['nullable'], // pode ser id de foto existente ou índice de nova
        ], [
            'fotos.max' => "O produto já possui {$totalFotosAtuais} foto(s). Limite de 5 fotos.",
        ]);

        // Valida o limite de 5 manualmente (existentes + novas)
        if ($totalAposUpdate > 5) {
            return back()->withErrors([
                'fotos' => "Limite de 5 fotos excedido. O produto já possui {$totalFotosAtuais} foto(s) e você está tentando adicionar {$totalFotosNovas}.",
            ])->withInput();
        }

        // Atualiza os dados do produto
        $slug = ($request->nome !== $produto->nome)
            ? Produto::gerarSlugUnico($request->nome, $produto->id)
            : $produto->slug;

        $produto->update([
            'nome'         => $request->nome,
            'descricao'    => $request->descricao,
            'quantidade'   => $request->quantidade,
            'slug'         => $slug,
            'valor'        => $request->valor,
            'url_video' => $request->url_video,
            'id_categoria' => $request->id_categoria,
        ]);

        $fotoCapa = $request->input('foto_capa'); // ex: "existente_3" ou "nova_0"

        // Define capa entre as fotos já existentes
        foreach ($produto->fotos as $foto) {
            $foto->update(['capa' => ($fotoCapa === 'existente_' . $foto->id)]);
        }

        // Faz upload das novas fotos
        if ($request->hasFile('fotos')) {
            foreach ($request->file('fotos') as $indice => $arquivo) {
                FotoProduto::create([
                    'nome'       => $arquivo->getClientOriginalName(),
                    'caminho'    => $arquivo->store('fotos_produtos', 'public'),
                    'capa'       => ($fotoCapa === 'nova_' . $indice),
                    'id_produto' => $produto->id,
                ]);
            }
        }

        // Se nenhuma capa foi definida, garante que a primeira foto seja a capa
        $temCapa = FotoProduto::where('id_produto', $produto->id)->where('capa', true)->exists();
        if (!$temCapa) {
            FotoProduto::where('id_produto', $produto->id)->first()?->update(['capa' => true]);
        }

        return redirect()->route('admin.produtos.listar')
                         ->with('sucesso', 'Produto atualizado com sucesso!');
    }

    // Excluir foto individual (chamado via botão no formulário de edição)
    public function destroyFoto(int $idProduto, int $idFoto): RedirectResponse
    {
        $foto = FotoProduto::where('id_produto', $idProduto)->findOrFail($idFoto);

        $eraACapa = $foto->capa;

        Storage::disk('public')->delete($foto->caminho);
        $foto->delete();

        // Se era a capa, promove a próxima foto
        if ($eraACapa) {
            FotoProduto::where('id_produto', $idProduto)->first()?->update(['capa' => true]);
        }

        return redirect()->route('admin.produtos.editar', $idProduto)
                         ->with('sucesso', 'Foto removida com sucesso!');
    }

    // Soft delete do produto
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

    // Vitrine: lista produtos com estoque disponível
    public function listCliente(Request $request): View{
        $categorias = CategoriaProduto::orderBy('nome')->get();

        $query = Produto::with(['categoria', 'fotos' => fn($q) => $q->where('capa', true)])
                        ->where('quantidade', '>', 0);

        if ($request->filled('categoria')) {
            // Coleta o ID da categoria selecionada + IDs de todas as filhas
            $ids = $categorias
                ->where('id', $request->categoria)
                ->merge($categorias->where('id_categoria_pai', $request->categoria))
                ->pluck('id');

            $query->whereIn('id_categoria', $ids);
        }

        $produtos = $query->paginate(12);

        return view('cliente.produtos.listar', compact('produtos', 'categorias'));
    }

    // Detalhe do produto pelo slug
    public function showCliente(string $slug): View
    {
        $produto = Produto::with(['categoria', 'fotos'])
                          ->where('slug', $slug)
                          ->firstOrFail();

        return view('cliente.produtos.detalhes', compact('produto'));
    }
}
