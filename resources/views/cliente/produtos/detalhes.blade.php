{{-- resources/views/cliente/produtos/detalhes.blade.php --}}

@extends('cliente.layouts.app')

@section('title', 'NetCurso — ' . $produto->nome)

@section('content')

<div class="max-w-7xl mx-auto px-6 py-8">

    {{-- Breadcrumb --}}
    <nav class="flex items-center gap-2 text-sm text-gray-500 mb-6">
        <a href="{{ route('cliente.produtos.listar') }}" class="hover:text-indigo-600 transition-colors">Cursos</a>
        @if($produto->categoria)
            <span class="text-gray-300">/</span>
            <span>{{ $produto->categoria->nome }}</span>
        @endif
        <span class="text-gray-300">/</span>
        <span class="text-gray-800 font-medium truncate max-w-xs">{{ $produto->nome }}</span>
    </nav>

    {{-- Flash --}}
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

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

        {{-- COLUNA PRINCIPAL --}}
        <div class="lg:col-span-2 space-y-6">

            {{-- Foto principal --}}
            @php
                $capa = $produto->fotos->firstWhere('capa', true) ?? $produto->fotos->first();
            @endphp

            <div class="bg-white rounded-2xl shadow-md overflow-hidden">
                @if($capa)
                    <img src="{{ asset('storage/' . $capa->caminho) }}"
                         alt="{{ $produto->nome }}"
                         id="fotoPrincipal"
                         class="w-full object-cover"
                         style="max-height: 420px;">
                @else
                    <div class="w-full h-64 bg-gradient-to-br from-indigo-100 to-indigo-200 flex items-center justify-center text-indigo-600 text-3xl font-bold px-8 text-center">
                        {{ $produto->nome }}
                    </div>
                @endif

                {{-- Miniaturas --}}
                @if($produto->fotos->count() > 1)
                    <div class="flex gap-2 p-4 flex-wrap border-t border-gray-100">
                        @foreach($produto->fotos as $foto)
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

            {{-- Título e categoria --}}
            <div>
                @if($produto->categoria)
                    <span class="inline-block bg-indigo-100 text-indigo-700 text-xs px-3 py-1 rounded-full font-medium mb-3">
                        {{ $produto->categoria->nome }}
                    </span>
                @endif
                <h1 class="text-2xl font-bold text-gray-800 leading-snug">{{ $produto->nome }}</h1>
            </div>

            {{-- Descrição --}}
            <div class="bg-white rounded-2xl shadow-md p-6">
                <h2 class="font-bold text-gray-800 text-base mb-3 flex items-center gap-2">
                    <span class="w-1 h-4 bg-indigo-600 rounded-full inline-block"></span>
                    Sobre o curso
                </h2>
                <p class="text-gray-600 leading-relaxed text-sm">{{ $produto->descricao }}</p>
            </div>

            {{-- O que você vai aprender (decorativo) --}}
            <div class="bg-white rounded-2xl shadow-md p-6">
                <h2 class="font-bold text-gray-800 text-base mb-4 flex items-center gap-2">
                    <span class="w-1 h-4 bg-indigo-600 rounded-full inline-block"></span>
                    O que você vai ganhar
                </h2>
                <ul class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-sm text-gray-600">
                    <li class="flex items-start gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-green-500 mt-0.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                        Acesso imediato após a compra
                    </li>
                    <li class="flex items-start gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-green-500 mt-0.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                        Conteúdo em vídeo online
                    </li>
                    <li class="flex items-start gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-green-500 mt-0.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                        Aprenda no seu próprio ritmo
                    </li>
                    <li class="flex items-start gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-green-500 mt-0.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                        Suporte da plataforma
                    </li>
                </ul>
            </div>

        </div>

        {{-- COLUNA LATERAL --}}
        <div class="lg:col-span-1">
            <div class="bg-white rounded-2xl shadow-md p-6 sticky top-20">

                <div class="text-3xl font-extrabold text-gray-900 mb-1">
                    R$ {{ number_format($produto->valor, 2, ',', '.') }}
                </div>

                <p class="text-sm text-gray-500 mb-5">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 inline-block mr-1 text-indigo-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                    {{ $produto->quantidade }} vaga{{ $produto->quantidade != 1 ? 's' : '' }} disponível{{ $produto->quantidade != 1 ? 'is' : '' }}
                </p>

                {{-- Adicionar ao carrinho --}}
                <form action="{{ route('cliente.carrinho.adicionar', $produto->id) }}" method="POST" class="mb-3">
                    @csrf
                    <button type="submit"
                            class="w-full bg-indigo-600 text-white py-3 rounded-xl font-bold hover:bg-indigo-700 transition-colors shadow-sm flex items-center justify-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                        Adicionar ao Carrinho
                    </button>
                </form>

                {{-- Ir para checkout direto --}}
                <a href="{{ route('cliente.vendas.checkout') }}"
                   class="w-full border-2 border-indigo-600 text-indigo-700 py-3 rounded-xl font-bold hover:bg-indigo-50 transition-colors flex items-center justify-center gap-2 text-sm">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                    </svg>
                    Ir para o Checkout
                </a>

                <hr class="my-4 border-gray-100">

                <a href="{{ route('cliente.produtos.listar') }}"
                   class="flex items-center gap-1 text-sm text-gray-400 hover:text-indigo-600 transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                    </svg>
                    Voltar para os cursos
                </a>

            </div>
        </div>

    </div>

</div>

@endsection

@push('scripts')
<script>
    function trocarFoto(src, btn) {
        document.getElementById('fotoPrincipal').src = src;
        document.querySelectorAll('[onclick^="trocarFoto"]').forEach(b => {
            b.classList.remove('border-indigo-600');
            b.classList.add('border-transparent', 'opacity-60');
        });
        btn.classList.add('border-indigo-600');
        btn.classList.remove('border-transparent', 'opacity-60');
    }
</script>
@endpush