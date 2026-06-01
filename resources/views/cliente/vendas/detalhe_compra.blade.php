{{-- resources/views/cliente/vendas/detalhe_compra.blade.php --}}

@extends('cliente.layouts.app')

@section('title', 'NetCurso — Pedido #' . str_pad($venda->id, 6, '0', STR_PAD_LEFT))

@section('content')

<div class="max-w-7xl mx-auto px-6 py-8">

    {{-- Breadcrumb --}}
    <nav class="flex items-center gap-2 text-sm text-gray-500 mb-6">
        <a href="{{ route('cliente.vendas.minhas_compras') }}" class="hover:text-indigo-600 transition-colors">Minhas Compras</a>
        <span class="text-gray-300">/</span>
        <span class="text-gray-800 font-medium">Pedido #{{ str_pad($venda->id, 6, '0', STR_PAD_LEFT) }}</span>
    </nav>

    @php
        $primeiroProduto = $venda->produtos->first();
        $fotosHero = $primeiroProduto?->fotos ?? collect();
        $capaHero = $fotosHero->firstWhere('capa', true) ?? $fotosHero->first();
    @endphp

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

        {{-- COLUNA PRINCIPAL --}}
        <div class="lg:col-span-2 space-y-6">

            {{-- Foto hero do primeiro produto --}}
            <div class="bg-white rounded-2xl shadow-md overflow-hidden">
                @if($capaHero)
                    <img src="{{ asset('storage/' . $capaHero->caminho) }}"
                         alt="{{ $primeiroProduto->nome }}"
                         id="fotoHero"
                         class="w-full object-cover"
                         style="max-height: 380px;">
                @else
                    <div class="w-full h-56 bg-gradient-to-br from-indigo-100 to-indigo-200 flex items-center justify-center text-indigo-600 text-4xl">
                        🎓
                    </div>
                @endif

                {{-- Miniaturas --}}
                @if($fotosHero->count() > 1)
                    <div class="flex gap-2 p-4 flex-wrap border-t border-gray-100">
                        @foreach($fotosHero as $foto)
                            <button type="button"
                                    onclick="trocarFoto('{{ asset('storage/' . $foto->caminho) }}', this)"
                                    class="w-20 h-14 rounded-xl overflow-hidden border-2 transition-all duration-150 focus:outline-none {{ $foto->capa ? 'border-indigo-600' : 'border-transparent opacity-60 hover:opacity-100' }}">
                                <img src="{{ asset('storage/' . $foto->caminho) }}"
                                     alt="{{ $foto->nome }}"
                                     class="w-full h-full object-cover">
                            </button>
                        @endforeach
                    </div>
                @endif
            </div>

            {{-- Título e status --}}
            <div class="flex flex-wrap items-center gap-2">
                <span class="bg-indigo-100 text-indigo-700 text-xs font-bold px-3 py-1 rounded-full">
                    Pedido #{{ str_pad($venda->id, 6, '0', STR_PAD_LEFT) }}
                </span>
                <span class="bg-green-100 text-green-700 text-xs font-bold px-3 py-1 rounded-full flex items-center gap-1">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" />
                    </svg>
                    Compra confirmada
                </span>
            </div>

            <div>
                <h1 class="text-xl font-bold text-gray-800">
                    @if($venda->produtos->count() === 1)
                        {{ $primeiroProduto->nome }}
                    @else
                        {{ $venda->produtos->count() }} cursos adquiridos
                    @endif
                </h1>
                <p class="text-sm text-gray-400 mt-1">
                    Comprado em {{ \Carbon\Carbon::parse($venda->created_at)->format('d/m/Y \à\s H:i') }}
                </p>
            </div>

            {{-- Cursos do pedido --}}
            <div class="bg-white rounded-2xl shadow-md p-6">
                <h2 class="font-bold text-gray-800 text-base mb-4 flex items-center gap-2">
                    <span class="w-1 h-4 bg-indigo-600 rounded-full inline-block"></span>
                    Cursos deste pedido
                </h2>

                <div class="space-y-2">
                    @foreach($venda->produtos as $produto)
                        @php
                            $capa = $produto->fotos->firstWhere('capa', true) ?? $produto->fotos->first();
                        @endphp
                        <a href="{{ route('cliente.produtos.detalhes', $produto->slug) }}"
                           class="flex items-center gap-3 p-3 rounded-xl border border-gray-100 hover:border-indigo-300 hover:bg-indigo-50 transition-all duration-150 group">

                            @if($capa)
                                <img src="{{ asset('storage/' . $capa->caminho) }}"
                                     alt="{{ $produto->nome }}"
                                     class="w-16 h-11 rounded-lg object-cover shrink-0">
                            @else
                                <div class="w-16 h-11 rounded-lg bg-gradient-to-br from-indigo-200 to-indigo-400 flex items-center justify-center text-white shrink-0">▶</div>
                            @endif

                            <div class="flex-1 min-w-0">
                                <p class="font-semibold text-gray-800 text-sm group-hover:text-indigo-700 transition-colors truncate">{{ $produto->nome }}</p>
                                @if($produto->categoria)
                                    <p class="text-gray-400 text-xs">{{ $produto->categoria->nome }}</p>
                                @endif
                            </div>

                            <div class="text-right shrink-0">
                                <p class="font-bold text-indigo-700 text-sm">R$ {{ number_format($produto->pivot->subtotal, 2, ',', '.') }}</p>
                                <p class="text-gray-400 text-xs">{{ $produto->pivot->quantidade }}x</p>
                            </div>

                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-gray-300 group-hover:text-indigo-400 transition-colors shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                            </svg>
                        </a>
                    @endforeach
                </div>
            </div>

            {{-- Endereço de entrega --}}
            <div class="bg-white rounded-2xl shadow-md p-6">
                <h2 class="font-bold text-gray-800 text-base mb-3 flex items-center gap-2">
                    <span class="w-1 h-4 bg-indigo-600 rounded-full inline-block"></span>
                    Endereço de entrega
                </h2>
                <div class="bg-indigo-50 border-l-4 border-indigo-600 rounded-xl px-4 py-3">
                    <p class="font-semibold text-gray-800 text-sm">{{ $venda->endereco->descricao }}</p>
                    <p class="text-gray-500 text-xs mt-0.5">
                        {{ $venda->endereco->logradouro }}, {{ $venda->endereco->numero }} — {{ $venda->endereco->bairro }}<br>
                        {{ $venda->endereco->cidade->nome }} / {{ $venda->endereco->cidade->estado->sigla }}
                    </p>
                </div>
            </div>

        </div>

        {{-- COLUNA LATERAL --}}
        <div class="lg:col-span-1">
            <div class="bg-white rounded-2xl shadow-md p-6 sticky top-20">

                <h2 class="font-bold text-gray-800 text-base mb-4">Resumo do Pedido</h2>

                {{-- Lista resumida --}}
                <div class="space-y-3 mb-4">
                    @foreach($venda->produtos as $produto)
                        @php $capa = $produto->fotos->firstWhere('capa', true) ?? $produto->fotos->first(); @endphp
                        <div class="flex items-center gap-2.5 pb-3 border-b border-gray-100 last:border-0 last:pb-0">
                            @if($capa)
                                <img src="{{ asset('storage/' . $capa->caminho) }}"
                                     alt="{{ $produto->nome }}"
                                     class="w-10 h-10 rounded-lg object-cover shrink-0">
                            @else
                                <div class="w-10 h-10 rounded-lg bg-gradient-to-br from-indigo-200 to-indigo-400 flex items-center justify-center text-white text-xs shrink-0">▶</div>
                            @endif
                            <div class="flex-1 min-w-0">
                                <p class="text-xs font-semibold text-gray-800 truncate">{{ $produto->nome }}</p>
                                <p class="text-xs text-gray-400">{{ $produto->pivot->quantidade }}x</p>
                            </div>
                            <span class="text-xs font-bold text-indigo-700 shrink-0">
                                R$ {{ number_format($produto->pivot->subtotal, 2, ',', '.') }}
                            </span>
                        </div>
                    @endforeach
                </div>

                <div class="flex justify-between text-sm text-gray-500 mb-1">
                    <span>Itens ({{ $venda->produtos->sum('pivot.quantidade') }})</span>
                    <span>R$ {{ number_format($venda->valor_total, 2, ',', '.') }}</span>
                </div>

                <hr class="my-3 border-gray-100">

                <div class="flex justify-between font-extrabold text-gray-900 mb-6">
                    <span>Total pago</span>
                    <span class="text-indigo-700 text-lg">R$ {{ number_format($venda->valor_total, 2, ',', '.') }}</span>
                </div>

                <a href="{{ route('cliente.vendas.minhas_compras') }}"
                   class="w-full border border-gray-300 text-gray-600 py-2.5 rounded-xl font-semibold hover:bg-gray-50 transition-colors flex items-center justify-center gap-2 text-sm mb-3">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                    </svg>
                    Voltar às Compras
                </a>

                <a href="{{ route('cliente.produtos.listar') }}"
                   class="w-full bg-indigo-600 text-white py-2.5 rounded-xl font-bold hover:bg-indigo-700 transition-colors flex items-center justify-center gap-2 text-sm shadow-sm">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                    </svg>
                    Ver mais cursos
                </a>

            </div>
        </div>

    </div>

</div>

@endsection

@push('scripts')
<script>
    function trocarFoto(src, btn) {
        document.getElementById('fotoHero').src = src;
        document.querySelectorAll('[onclick^="trocarFoto"]').forEach(b => {
            b.classList.remove('border-indigo-600');
            b.classList.add('border-transparent', 'opacity-60');
        });
        btn.classList.add('border-indigo-600');
        btn.classList.remove('border-transparent', 'opacity-60');
    }
</script>
@endpush