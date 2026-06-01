{{-- resources/views/cliente/vendas/sucesso.blade.php --}}

@extends('cliente.layouts.app')

@section('title', 'NetCurso — Compra Realizada!')

@section('content')

<div class="max-w-2xl mx-auto px-6 py-10">

    <div class="bg-white rounded-2xl shadow-md overflow-hidden">

        {{-- Cabeçalho de sucesso --}}
        <div class="bg-gradient-to-r from-green-500 to-green-400 px-6 py-10 text-center">
            <div class="w-20 h-20 rounded-full bg-white/20 flex items-center justify-center mx-auto mb-4"
                 style="animation: popIn 0.5s cubic-bezier(0.175,0.885,0.32,1.275) forwards;">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-10 h-10 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" />
                </svg>
            </div>
            <h1 class="text-2xl font-extrabold text-white mb-1">Compra realizada com sucesso!</h1>
            <p class="text-green-100 text-sm">
                Obrigado pela sua compra, <strong>{{ auth()->user()->name }}</strong>!
            </p>
            <span class="inline-block mt-3 bg-white/20 text-white text-xs font-bold px-4 py-1.5 rounded-full">
                Pedido #{{ str_pad($venda->id, 6, '0', STR_PAD_LEFT) }}
            </span>
        </div>

        {{-- Itens adquiridos --}}
        <div class="px-6 py-5">
            <h2 class="font-bold text-gray-800 text-sm mb-4 flex items-center gap-2">
                <span class="w-1 h-4 bg-indigo-600 rounded-full inline-block"></span>
                Itens adquiridos
            </h2>

            <div class="space-y-3">
                @foreach($venda->produtos as $produto)
                    @php
                        $capa = $produto->fotos->firstWhere('capa', true) ?? $produto->fotos->first();
                    @endphp
                    <div class="flex items-center gap-3 pb-3 border-b border-gray-100 last:border-0 last:pb-0">
                        @if($capa)
                            <img src="{{ asset('storage/' . $capa->caminho) }}"
                                 alt="{{ $produto->nome }}"
                                 class="w-12 h-12 rounded-xl object-cover shrink-0">
                        @else
                            <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-indigo-200 to-indigo-400 flex items-center justify-center text-white shrink-0">▶</div>
                        @endif
                        <div class="flex-1 min-w-0">
                            <p class="font-semibold text-gray-800 text-sm truncate">{{ $produto->nome }}</p>
                            <p class="text-gray-400 text-xs">
                                {{ $produto->pivot->quantidade }}x R$ {{ number_format($produto->pivot->subtotal / $produto->pivot->quantidade, 2, ',', '.') }}
                            </p>
                        </div>
                        <span class="font-bold text-indigo-700 text-sm shrink-0">
                            R$ {{ number_format($produto->pivot->subtotal, 2, ',', '.') }}
                        </span>
                    </div>
                @endforeach
            </div>

            <div class="flex justify-between font-extrabold text-gray-900 mt-4 pt-4 border-t border-gray-100">
                <span>Total pago</span>
                <span class="text-indigo-700 text-lg">R$ {{ number_format($venda->valor_total, 2, ',', '.') }}</span>
            </div>
        </div>

        <hr class="border-gray-100">

        {{-- Endereço de entrega --}}
        <div class="px-6 py-5">
            <h2 class="font-bold text-gray-800 text-sm mb-3 flex items-center gap-2">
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

        {{-- Ações --}}
        <div class="px-6 pb-6 flex flex-col sm:flex-row gap-3">
            <a href="{{ route('cliente.vendas.minhas_compras') }}"
               class="flex-1 border border-gray-300 text-gray-600 py-2.5 rounded-xl font-semibold hover:bg-gray-50 transition-colors flex items-center justify-center gap-2 text-sm">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                </svg>
                Minhas Compras
            </a>
            <a href="{{ route('home') }}"
               class="flex-1 bg-indigo-600 text-white py-2.5 rounded-xl font-bold hover:bg-indigo-700 transition-colors flex items-center justify-center gap-2 text-sm shadow-sm">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                </svg>
                Voltar à Página Inicial
            </a>
        </div>

    </div>

</div>

@push('head')
<style>
    @keyframes popIn {
        0%   { transform: scale(0); opacity: 0; }
        100% { transform: scale(1); opacity: 1; }
    }
</style>
@endpush

@endsection