{{-- resources/views/cliente/produtos/listar.blade.php --}}

@extends('cliente.layouts.app')

@section('title', 'NetCurso — Cursos')

@section('content')

<div class="max-w-7xl mx-auto px-6 py-8">

    {{-- Cabeçalho --}}
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-8">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Todos os Cursos</h1>
            <p class="text-sm text-gray-500 mt-1">{{ $produtos->total() }} curso{{ $produtos->total() != 1 ? 's' : '' }} disponível{{ $produtos->total() != 1 ? 'is' : '' }}</p>
        </div>

        {{-- Filtro por categoria --}}
        <form method="GET" action="{{ route('cliente.produtos.listar') }}" class="flex items-center gap-2">
            <label for="categoria" class="text-sm font-semibold text-gray-600 whitespace-nowrap">Filtrar por:</label>
            <select id="categoria" name="categoria"
                    onchange="this.form.submit()"
                    class="rounded-xl border border-gray-300 px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 bg-white text-gray-700">
                <option value="">Todas as categorias</option>
                @foreach($categorias as $cat)
                    <option value="{{ $cat->id }}" {{ request('categoria') == $cat->id ? 'selected' : '' }}>
                        {{ $cat->nome }}
                    </option>
                @endforeach
            </select>
        </form>
    </div>

    {{-- Flash de sucesso --}}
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

    {{-- Grid de produtos --}}
    @if($produtos->count() > 0)
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            @foreach($produtos as $produto)
                @php
                    $capa = $produto->fotos->firstWhere('capa', true) ?? $produto->fotos->first();
                @endphp

                <div class="bg-white rounded-2xl shadow-md overflow-hidden hover:shadow-xl hover:-translate-y-1 transition-all duration-200 flex flex-col group">

                    {{-- Thumbnail --}}
                    <a href="{{ route('cliente.produtos.detalhes', $produto->slug) }}" class="block relative overflow-hidden" style="aspect-ratio: 16/9;">
                        @if($capa)
                            <img src="{{ asset('storage/' . $capa->caminho) }}"
                                 alt="{{ $produto->nome }}"
                                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                        @else
                            <div class="w-full h-full bg-gradient-to-br from-indigo-100 to-indigo-200 flex items-center justify-center text-indigo-600 text-2xl font-bold px-4 text-center">
                                {{ \Illuminate\Support\Str::limit($produto->nome, 20) }}
                            </div>
                        @endif

                        {{-- Overlay ao hover --}}
                        <div class="absolute inset-0 bg-indigo-900/50 opacity-0 group-hover:opacity-100 transition-opacity duration-200 flex items-center justify-center">
                            <span class="bg-white text-indigo-700 text-xs font-bold px-4 py-2 rounded-full shadow">
                                Ver Curso →
                            </span>
                        </div>
                    </a>

                    <div class="p-4 flex flex-col flex-1">

                        @if($produto->categoria)
                            <span class="inline-block bg-indigo-100 text-indigo-700 text-xs px-3 py-1 rounded-full font-medium w-fit mb-2">
                                {{ $produto->categoria->nome }}
                            </span>
                        @endif

                        <h3 class="font-bold text-gray-800 text-sm leading-snug flex-1">
                            <a href="{{ route('cliente.produtos.detalhes', $produto->slug) }}" class="hover:text-indigo-700 transition-colors">
                                {{ $produto->nome }}
                            </a>
                        </h3>

                        <div class="flex justify-between items-center mt-4 pt-3 border-t border-gray-100">
                            <span class="font-extrabold text-base text-gray-900">
                                R$ {{ number_format($produto->valor, 2, ',', '.') }}
                            </span>

                            <form action="{{ route('cliente.carrinho.adicionar', $produto->id) }}" method="POST">
                                @csrf
                                <button type="submit"
                                        class="inline-flex items-center gap-1.5 bg-indigo-600 text-white px-3 py-1.5 rounded-xl text-xs font-semibold hover:bg-indigo-700 transition-colors shadow-sm">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                                    </svg>
                                    Adicionar
                                </button>
                            </form>
                        </div>

                    </div>
                </div>
            @endforeach
        </div>

        {{-- Paginação --}}
        @if($produtos->hasPages())
            <div class="mt-8 flex justify-between items-center flex-wrap gap-2">
                <p class="text-xs text-gray-500">
                    Exibindo {{ $produtos->firstItem() }}–{{ $produtos->lastItem() }} de {{ $produtos->total() }} cursos
                </p>
                {{ $produtos->withQueryString()->links() }}
            </div>
        @endif

    @else
        <div class="bg-white rounded-2xl shadow-md p-12 text-center text-gray-400">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-12 h-12 mx-auto mb-3 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
            </svg>
            <p class="font-medium">Nenhum curso encontrado.</p>
            @if(request('categoria'))
                <a href="{{ route('cliente.produtos.listar') }}" class="text-indigo-600 text-sm mt-2 inline-block hover:underline">Limpar filtro</a>
            @endif
        </div>
    @endif

</div>

@endsection