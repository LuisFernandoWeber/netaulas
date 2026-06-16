@extends('cliente.layouts.app')

@section('title', 'NetCurso — Meu Carrinho')

@section('content')

<div class="max-w-7xl mx-auto px-6 py-8">

    <!-- Parte Superior -->
    <h1 class="text-2xl font-bold text-gray-800 mb-6 flex items-center gap-2">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
        </svg>
        Meu Carrinho
    </h1>

    <!-- Alertas -->
    @if(session('sucesso'))
        <div class="bg-green-50 border border-green-200 text-green-800 rounded-xl px-4 py-3 mb-6 flex items-center gap-2">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-green-500 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            {{ session('sucesso') }}
        </div>
    @endif

    @if(session('erro'))
        <div class="bg-red-50 border border-red-200 text-red-800 rounded-xl px-4 py-3 mb-6 flex items-center gap-2">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-red-500 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M12 2a10 10 0 110 20A10 10 0 0112 2z" />
            </svg>
            {{ session('erro') }}
        </div>
    @endif

    <!-- Listar os produtos apenas em casos em que tenha algo no carrinho -->
    @if(count($carrinho) > 0)
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

            <!-- LISTA DE ITENS -->
            <div class="lg:col-span-2 space-y-3">

                @foreach($carrinho as $id => $item)
                    <div class="bg-white rounded-2xl shadow-md p-4 flex items-center gap-4">

                        <!-- Capa Curso -->
                        @if($item['capa'])
                            <img src="{{ asset('storage/' . $item['capa']) }}"
                                 alt="{{ $item['nome'] }}"
                                 class="w-18 h-18 rounded-xl object-cover shrink-0"
                                 style="width:72px;height:72px;">
                        @else
                            <div class="shrink-0 rounded-xl bg-gradient-to-br from-indigo-200 to-indigo-400 flex items-center justify-center text-white text-xl"
                                 style="width:72px;height:72px;">
                                ▶
                            </div>
                        @endif

                        <!-- Informação Curso -->
                        <div class="flex-1 min-w-0">
                            <a href="{{ route('produtos.detalhes.publico', $item['slug']) }}"
                               class="font-semibold text-gray-800 hover:text-indigo-700 transition-colors text-sm leading-snug line-clamp-2">
                                {{ $item['nome'] }}
                            </a>
                            <p class="text-indigo-600 font-bold mt-1 text-sm">
                                R$ {{ number_format($item['preco'], 2, ',', '.') }}
                            </p>
                            <p class="text-xs text-gray-400">Estoque: {{ $item['estoque'] }}</p>
                        </div>

                        <!-- Subtotal -->
                        <div class="text-right shrink-0 min-w-[80px]">
                            <span class="font-extrabold text-gray-900 text-sm">
                                R$ {{ number_format($item['preco'] * $item['quantidade'], 2, ',', '.') }} <!-- Para não dar divergência no valor final (Na atividade especifica quantidade) -->
                            </span>
                        </div>

                        <!-- Lixeira -->
                        <form action="{{ route('cliente.carrinho.remover', $id) }}" method="POST"
                              onsubmit="return confirm('Remover este item?')" class="shrink-0">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    class="w-8 h-8 flex items-center justify-center rounded-lg text-red-400 hover:bg-red-50 hover:text-red-600 transition-colors"
                                    title="Remover">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                </svg>
                            </button>
                        </form>

                    </div>
                @endforeach

                <!-- Botão Esvaziar carrinho -->
                <form action="{{ route('cliente.carrinho.limpar') }}" method="POST"
                      onsubmit="return confirm('Deseja esvaziar o carrinho?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                            class="inline-flex items-center gap-1.5 text-sm text-gray-400 hover:text-red-500 transition-colors mt-1">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                        </svg>
                        Esvaziar carrinho
                    </button>
                </form>

            </div>

            <!-- RESUMO DO PEDIDO -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-2xl shadow-md p-6 sticky top-20">

                    <h2 class="font-bold text-gray-800 text-base mb-4">Resumo do Pedido</h2>

                    <div class="flex justify-between text-sm text-gray-500 mb-2">
                        <span>Subtotal ({{ collect($carrinho)->sum('quantidade') }} item{{ collect($carrinho)->sum('quantidade') != 1 ? 's' : '' }})</span>
                        <span>R$ {{ number_format($total, 2, ',', '.') }}</span> 
                    </div>

                    <hr class="my-3 border-gray-100">

                    <div class="flex justify-between font-extrabold text-gray-900 mb-6">
                        <span>Total</span>
                        <span class="text-indigo-700 text-lg">R$ {{ number_format($total, 2, ',', '.') }}</span>
                    </div>

                    <a href="{{ route('cliente.vendas.checkout') }}"
                       class="w-full bg-indigo-600 text-white py-3 rounded-xl font-bold hover:bg-indigo-700 transition-colors shadow-sm flex items-center justify-center gap-2 mb-3">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                        </svg>
                        Finalizar Compra
                    </a>

                    <a href="{{ route('produtos.listar.publico') }}"
                       class="w-full border border-gray-300 text-gray-600 py-2.5 rounded-xl font-semibold hover:bg-gray-50 transition-colors flex items-center justify-center gap-2 text-sm">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                        </svg>
                        Continuar Comprando
                    </a>

                </div>
            </div>

        </div>

    @else
        <!-- Caso o Carrinho estiver vazio -->
        <div class="bg-white rounded-2xl shadow-md p-12 text-center text-gray-400">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-14 h-14 mx-auto mb-4 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
            </svg>
            <p class="font-semibold text-gray-500 mb-4">Seu carrinho está vazio.</p>
            <a href="{{ route('produtos.listar.publico') }}"
               class="inline-flex items-center gap-2 bg-indigo-600 text-white px-6 py-2.5 rounded-xl font-semibold hover:bg-indigo-700 transition-colors shadow-sm">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                </svg>
                Ver Cursos
            </a>
        </div>
    @endif

</div>

@endsection