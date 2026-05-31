<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use App\Models\Produto;

class CarrinhoController extends Controller
{
    // Exibir o carrinho
    public function index(): View
    {
        $carrinho = session('carrinho', []);

        $total = collect($carrinho)->sum(fn($item) => $item['preco'] * $item['quantidade']);

        return view('cliente.carrinho.index', compact('carrinho', 'total'));
    }

    // Adicionar produto ao carrinho
    public function adicionar(Request $request, int $id): RedirectResponse
    {
        $produto = Produto::with('fotos')->where('quantidade', '>', 0)->findOrFail($id);

        $carrinho = session('carrinho', []);

        $quantidadeAtual = $carrinho[$id]['quantidade'] ?? 0;

        // Limita a quantidade ao estoque disponível
        if ($quantidadeAtual >= $produto->quantidade) {
            return back()->with('erro', "Estoque insuficiente para \"{$produto->nome}\".");
        }

        if (isset($carrinho[$id])) {
            $carrinho[$id]['quantidade']++;
        } else {
            $capa = $produto->fotos->firstWhere('capa', true) ?? $produto->fotos->first();

            $carrinho[$id] = [
                'id'        => $produto->id,
                'nome'      => $produto->nome,
                'slug'      => $produto->slug,
                'preco'     => (float) $produto->valor,
                'quantidade' => 1,
                'estoque'   => $produto->quantidade,
                'capa'      => $capa?->caminho,
            ];
        }

        session(['carrinho' => $carrinho]);

        return back()->with('sucesso', "\"{$produto->nome}\" adicionado ao carrinho!");
    }

    // Atualizar quantidade de um item
    public function atualizar(Request $request, int $id): RedirectResponse
    {
        $request->validate([
            'quantidade' => ['required', 'integer', 'min:1'],
        ]);

        $carrinho = session('carrinho', []);

        if (!isset($carrinho[$id])) {
            return redirect()->route('cliente.carrinho.index');
        }

        $produto = Produto::findOrFail($id);

        $novaQtd = (int) $request->quantidade;

        if ($novaQtd > $produto->quantidade) {
            return back()->with('erro', "Estoque máximo disponível: {$produto->quantidade} unidade(s).");
        }

        $carrinho[$id]['quantidade'] = $novaQtd;
        $carrinho[$id]['estoque']    = $produto->quantidade;

        session(['carrinho' => $carrinho]);

        return back()->with('sucesso', 'Carrinho atualizado!');
    }

    // Remover um item do carrinho
    public function remover(int $id): RedirectResponse
    {
        $carrinho = session('carrinho', []);

        unset($carrinho[$id]);

        session(['carrinho' => $carrinho]);

        return back()->with('sucesso', 'Item removido do carrinho.');
    }

    // Limpar todo o carrinho
    public function limpar(): RedirectResponse
    {
        session()->forget('carrinho');

        return redirect()->route('cliente.carrinho.index')->with('sucesso', 'Carrinho esvaziado.');
    }
}