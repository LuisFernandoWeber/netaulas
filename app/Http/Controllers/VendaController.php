<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use App\Models\Venda;
use App\Models\Produto;
use App\Models\Endereco;
use App\Services\CacapayService;
use Throwable;

class VendaController extends Controller
{
    public function checkout(): View|RedirectResponse
    {
        $carrinho = session('carrinho', []);

        if (empty($carrinho)) {
            return redirect()->route('cliente.carrinho.index')
                ->with('erro', 'Seu carrinho está vazio.');
        }

        $enderecos = Endereco::with('cidade.estado')
            ->where('user_id', auth()->id())
            ->get();

        if ($enderecos->isEmpty()) {
            return redirect()->route('cliente.enderecos.create')
                ->with('erro', 'Cadastre um endereço antes de finalizar a compra.');
        }

        $idsJaComprados = Venda::where('user_id', auth()->id())
            ->where('status_pagamento', 'aprovado')
            ->with('produtos')
            ->get()
            ->flatMap(fn($venda) => $venda->produtos->pluck('id'))
            ->unique();

        $cursosRepetidos = collect($carrinho)
            ->filter(fn($item, $id) => $idsJaComprados->contains($id))
            ->pluck('nome')
            ->values();

        $total = collect($carrinho)->sum(fn($item) => $item['preco'] * $item['quantidade']);

        return view('cliente.vendas.checkout', compact('carrinho', 'enderecos', 'total', 'cursosRepetidos'));
    }

    public function finalizar(Request $request): RedirectResponse
    {
        $request->validate([
            'id_endereco' => ['required', 'exists:enderecos,id'],
        ]);

        $carrinho = session('carrinho', []);

        if (empty($carrinho)) {
            return redirect()->route('cliente.carrinho.index')
                ->with('erro', 'Seu carrinho está vazio.');
        }

        $endereco = Endereco::where('user_id', auth()->id())
            ->findOrFail($request->id_endereco);

        $idsJaComprados = Venda::where('user_id', auth()->id())
            ->where('status_pagamento', 'aprovado')
            ->with('produtos')
            ->get()
            ->flatMap(fn($venda) => $venda->produtos->pluck('id'))
            ->unique();

        foreach ($carrinho as $id => $item) {
            if ($idsJaComprados->contains($id)) {
                return redirect()->route('cliente.carrinho.index')
                    ->with('erro', "Você já comprou o curso \"{$item['nome']}\" anteriormente. Remova-o do carrinho para continuar.");
            }
        }

        foreach ($carrinho as $id => $item) {
            $produto = Produto::find($id);

            if (!$produto || $produto->quantidade < $item['quantidade']) {
                $nome = $produto->nome ?? "ID {$id}";

                return redirect()->route('cliente.carrinho.index')
                    ->with('erro', "Estoque insuficiente para \"{$nome}\". Ajuste a quantidade e tente novamente.");
            }
        }

        $valorTotal = collect($carrinho)->sum(fn($item) => $item['preco'] * $item['quantidade']);

        $venda = Venda::create([
            'user_id' => auth()->id(),
            'id_endereco' => $endereco->id,
            'valor_total' => $valorTotal,
            'status_pagamento' => 'pendente',
        ]);

        foreach ($carrinho as $id => $item) {
            $subtotal = $item['preco'] * $item['quantidade'];

            $venda->produtos()->attach($id, [
                'quantidade' => $item['quantidade'],
                'subtotal' => $subtotal,
            ]);
        }

        try {
            $resultadoPagamento = app(CacapayService::class)->consultarPagamento(
                auth()->user()->cpf,
                auth()->user()->email,
                $valorTotal,
                $venda->id
            );
        } catch (Throwable $e) {
            $venda->update([
                'status_pagamento' => 'erro',
            ]);

            return redirect()->route('cliente.vendas.minhas_compras')
                ->with('erro', 'Não foi possível consultar o Caçapay. A tentativa foi registrada.');
        }

        if (!($resultadoPagamento['aprovado'] ?? false)) {
            $venda->update([
                'status_pagamento' => 'negado',
                'cacapay_transaction_id' => $resultadoPagamento['transaction_id'] ?? null,
            ]);

            return redirect()->route('cliente.vendas.minhas_compras')
                ->with('erro', $resultadoPagamento['mensagem'] ?? 'Pagamento negado pelo Caçapay.');
        }

        $venda->update([
            'status_pagamento' => 'aprovado',
            'cacapay_transaction_id' => $resultadoPagamento['transaction_id'] ?? null,
        ]);

        foreach ($carrinho as $id => $item) {
            Produto::where('id', $id)->decrement('quantidade', $item['quantidade']);
        }

        session()->forget('carrinho');

        return redirect()->route('cliente.vendas.sucesso', $venda->id);
    }

    public function sucesso(int $id): View
    {
        $venda = Venda::with(['produtos.fotos', 'endereco.cidade.estado'])
            ->where('user_id', auth()->id())
            ->where('status_pagamento', 'aprovado')
            ->findOrFail($id);

        return view('cliente.vendas.sucesso', compact('venda'));
    }

    public function minhasCompras(Request $request): View
    {
        $periodo = $request->query('periodo');

        $query = Venda::with([
                'produtos' => fn($q) => $q->with([
                    'fotos' => fn($f) => $f->where('capa', true)
                ])
            ])
            ->where('user_id', auth()->id())
            ->orderByDesc('created_at');

        if ($periodo && is_numeric($periodo)) {
            $query->where('created_at', '>=', now()->subDays((int) $periodo));
        }

        $vendas = $query->paginate(12)->withQueryString();

        return view('cliente.vendas.minhas_compras', compact('vendas', 'periodo'));
    }

    public function meusCursos(): View
    {
        $produtos = Produto::with(['fotos', 'categoria'])
            ->whereHas('vendas', function ($q) {
                $q->where('user_id', auth()->id())
                  ->where('status_pagamento', 'aprovado');
            })
            ->get();

        return view('cliente.vendas.meus_cursos', compact('produtos'));
    }

    public function assistirCurso(string $slug): View
    {
        $produto = Produto::where('slug', $slug)
            ->whereHas('vendas', function ($q) {
                $q->where('user_id', auth()->id())
                  ->where('status_pagamento', 'aprovado');
            })
            ->firstOrFail();

        return view('cliente.vendas.assistir', compact('produto'));
    }

    public function detalheCompra(int $id): View
    {
        $venda = Venda::with(['produtos.fotos', 'endereco.cidade.estado'])
            ->where('user_id', auth()->id())
            ->findOrFail($id);

        return view('cliente.vendas.detalhe_compra', compact('venda'));
    }
}