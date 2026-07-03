@extends('cliente.layouts.app')

@section('title', 'NetCurso — Minhas Compras')

@section('content')

<div class="max-w-7xl mx-auto px-6 py-8">

    {{-- Cabeçalho --}}
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-8">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Minhas Compras</h1>
            <p class="text-sm text-gray-500 mt-1">
                {{ $vendas->total() }} pedido{{ $vendas->total() != 1 ? 's' : '' }} encontrado{{ $vendas->total() != 1 ? 's' : '' }}
            </p>
        </div>

        {{-- Filtros de período --}}
        <div class="flex flex-wrap items-center gap-2">
            <span class="text-sm font-semibold text-gray-500 mr-1">Filtrar por:</span>

            @foreach([null => 'Todas', 7 => '7 dias', 30 => '30 dias', 90 => '90 dias', 365 => '1 ano'] as $valor => $label)
                <a href="{{ $valor ? route('cliente.vendas.minhas_compras', ['periodo' => $valor]) : route('cliente.vendas.minhas_compras') }}"
                   class="px-4 py-1.5 rounded-full text-xs font-semibold border-2 transition-all duration-150
                          {{ ($periodo == $valor) ? 'bg-indigo-900 border-indigo-900 text-white' : 'bg-white border-gray-200 text-gray-600 hover:border-indigo-400 hover:text-indigo-700' }}">
                    {{ $label }}
                </a>
            @endforeach
        </div>
    </div>

    {{-- Mensagens --}}
    @if(session('erro'))
        <div class="bg-red-50 border border-red-200 text-red-800 rounded-xl px-4 py-3 mb-6">
            {{ session('erro') }}
        </div>
    @endif

    @if(session('success'))
        <div class="bg-green-50 border border-green-200 text-green-800 rounded-xl px-4 py-3 mb-6">
            {{ session('success') }}
        </div>
    @endif

    {{-- Grid de compras --}}
    @if($vendas->count() > 0)
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-5">
            @foreach($vendas as $venda)
                @php
                    $primeiroProduto = $venda->produtos->first();
                    $capa = $primeiroProduto?->fotos->first();
                    $totalCursos = $venda->produtos->count();

                    $status = $venda->status_pagamento ?? 'pendente';

                    $statusLabel = match ($status) {
                        'aprovado' => 'Adquirido',
                        'negado' => 'Negado',
                        'erro' => 'Erro',
                        'pendente' => 'Pendente',
                        default => 'Não informado',
                    };

                    $statusClasse = match ($status) {
                        'aprovado' => 'bg-green-500/90 text-white',
                        'negado' => 'bg-red-500/90 text-white',
                        'erro' => 'bg-orange-500/90 text-white',
                        'pendente' => 'bg-yellow-500/90 text-white',
                        default => 'bg-gray-500/90 text-white',
                    };

                    $iconeStatus = match ($status) {
                        'aprovado' => '✓',
                        'negado' => '×',
                        'erro' => '!',
                        'pendente' => '…',
                        default => '?',
                    };
                @endphp

                <a href="{{ route('cliente.vendas.detalhe_compra', $venda->id) }}"
                   class="bg-white rounded-2xl shadow-md overflow-hidden hover:shadow-xl hover:-translate-y-1 transition-all duration-200 flex flex-col group">

                    {{-- Thumbnail --}}
                    <div class="relative overflow-hidden" style="aspect-ratio: 16/9;">
                        @if($capa && $primeiroProduto)
                            <img src="{{ asset('storage/' . $capa->caminho) }}"
                                 alt="{{ $primeiroProduto->nome }}"
                                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                        @else
                            <div class="w-full h-full bg-gradient-to-br from-indigo-200 to-indigo-400 flex items-center justify-center text-white text-2xl">
                                🎓
                            </div>
                        @endif

                        {{-- Badge status pagamento --}}
                        <span class="absolute top-2 left-2 {{ $statusClasse }} text-xs font-bold px-2.5 py-1 rounded-full flex items-center gap-1 backdrop-blur-sm">
                            <span class="font-extrabold">{{ $iconeStatus }}</span>
                            {{ $statusLabel }}
                        </span>

                        {{-- Badge múltiplos cursos --}}
                        @if($totalCursos > 1)
                            <span class="absolute bottom-2 right-2 bg-indigo-900/80 text-white text-xs font-bold px-2.5 py-1 rounded-full backdrop-blur-sm">
                                +{{ $totalCursos - 1 }} curso{{ $totalCursos - 1 != 1 ? 's' : '' }}
                            </span>
                        @endif
                    </div>

                    {{-- Infos --}}
                    <div class="p-3 flex flex-col flex-1">
                        <div class="flex items-center justify-between mb-1.5 gap-2">
                            <span class="bg-indigo-100 text-indigo-700 text-xs font-bold px-2 py-0.5 rounded-full">
                                #{{ str_pad($venda->id, 6, '0', STR_PAD_LEFT) }}
                            </span>

                            <span class="text-gray-400 text-xs">
                                {{ \Carbon\Carbon::parse($venda->created_at)->format('d/m/Y') }}
                            </span>
                        </div>

                        <p class="font-bold text-gray-800 text-sm leading-snug line-clamp-2 flex-1">
                            @if($totalCursos === 1 && $primeiroProduto)
                                {{ $primeiroProduto->nome }}
                            @elseif($totalCursos > 1)
                                {{ $totalCursos }} cursos no pedido
                            @else
                                Pedido sem cursos vinculados
                            @endif
                        </p>

                        @if($status === 'negado')
                            <p class="text-red-500 text-xs mt-2 font-semibold">
                                Pagamento negado pelo Caçapay.
                            </p>
                        @elseif($status === 'erro')
                            <p class="text-orange-500 text-xs mt-2 font-semibold">
                                Erro ao consultar pagamento.
                            </p>
                        @elseif($status === 'pendente')
                            <p class="text-yellow-600 text-xs mt-2 font-semibold">
                                Pagamento pendente.
                            </p>
                        @else
                            <p class="text-green-600 text-xs mt-2 font-semibold">
                                Curso liberado.
                            </p>
                        @endif

                        <div class="flex justify-between items-center mt-3 pt-2.5 border-t border-gray-100">
                            <span class="font-extrabold text-indigo-700 text-sm">
                                R$ {{ number_format($venda->valor_total, 2, ',', '.') }}
                            </span>

                            <span class="text-gray-400 text-xs">
                                {{ $totalCursos }} item{{ $totalCursos != 1 ? 's' : '' }}
                            </span>
                        </div>
                    </div>

                </a>
            @endforeach
        </div>

        {{-- Paginação --}}
        @if($vendas->hasPages())
            <div class="mt-8 flex justify-between items-center flex-wrap gap-2">
                <p class="text-xs text-gray-500">
                    Exibindo {{ $vendas->firstItem() }}–{{ $vendas->lastItem() }} de {{ $vendas->total() }} pedidos
                </p>

                {{ $vendas->withQueryString()->links() }}
            </div>
        @endif

    @else
        <div class="bg-white rounded-2xl shadow-md p-12 text-center text-gray-400">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-12 h-12 mx-auto mb-3 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
            </svg>

            @if($periodo)
                <p class="font-medium">Nenhuma compra encontrada nos últimos {{ $periodo }} dias.</p>

                <a href="{{ route('cliente.vendas.minhas_compras') }}"
                   class="text-indigo-600 text-sm mt-2 inline-block hover:underline">
                    Ver todas as compras
                </a>
            @else
                <p class="font-medium">Você ainda não realizou nenhuma compra.</p>

                <a href="{{ route('cliente.produtos.listar') }}"
                   class="inline-flex items-center gap-2 bg-indigo-600 text-white px-5 py-2 rounded-xl font-semibold hover:bg-indigo-700 transition-colors shadow-sm text-sm mt-4">
                    Ver Cursos
                </a>
            @endif
        </div>
    @endif

</div>

@endsection