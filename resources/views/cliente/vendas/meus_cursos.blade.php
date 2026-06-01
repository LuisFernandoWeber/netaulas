{{-- resources/views/cliente/vendas/meus_cursos.blade.php --}}

@extends('cliente.layouts.app')

@section('title', 'NetCurso — Meus Cursos')

@section('content')

<div class="max-w-7xl mx-auto px-6 py-8">

    {{-- Cabeçalho --}}
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-8">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Meus Cursos</h1>
            <p class="text-sm text-gray-500 mt-1">
                {{ $produtos->count() }} curso{{ $produtos->count() != 1 ? 's' : '' }} adquirido{{ $produtos->count() != 1 ? 's' : '' }}
            </p>
        </div>

        <a href="{{ route('cliente.produtos.listar') }}"
           class="inline-flex items-center gap-2 bg-indigo-600 text-white px-5 py-2.5 rounded-xl font-semibold hover:bg-indigo-700 transition-colors shadow-sm text-sm">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            Adquirir mais cursos
        </a>
    </div>

    {{-- Grid de cursos --}}
    @if($produtos->count() > 0)
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            @foreach($produtos as $produto)
                @php
                    $capa = $produto->fotos->firstWhere('capa', true) ?? $produto->fotos->first();
                    $temVideo = !empty($produto->url_video);
                @endphp

                <a href="{{ route('cliente.vendas.assistir', $produto->slug) }}"
                   class="bg-white rounded-2xl shadow-md overflow-hidden hover:shadow-xl hover:-translate-y-1 transition-all duration-200 flex flex-col group">

                    {{-- Thumbnail --}}
                    <div class="relative overflow-hidden" style="aspect-ratio: 16/9;">
                        @if($capa)
                            <img src="{{ asset('storage/' . $capa->caminho) }}"
                                 alt="{{ $produto->nome }}"
                                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                        @else
                            <div class="w-full h-full bg-gradient-to-br from-indigo-200 to-indigo-400 flex items-center justify-center text-white text-3xl">
                                🎓
                            </div>
                        @endif

                        {{-- Overlay com botão de play --}}
                        <div class="absolute inset-0 bg-indigo-900/50 opacity-0 group-hover:opacity-100 transition-opacity duration-200 flex items-center justify-center">
                            <div class="w-14 h-14 rounded-full bg-white flex items-center justify-center shadow-lg">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-indigo-700 ml-1" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M8 5v14l11-7z"/>
                                </svg>
                            </div>
                        </div>

                        {{-- Badge adquirido --}}
                        <span class="absolute top-2 left-2 bg-green-500/90 text-white text-xs font-bold px-2.5 py-1 rounded-full flex items-center gap-1 backdrop-blur-sm">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" />
                            </svg>
                            Adquirido
                        </span>

                        {{-- Badge sem vídeo --}}
                        @if(!$temVideo)
                            <span class="absolute bottom-2 right-2 bg-yellow-500/90 text-white text-xs font-bold px-2.5 py-1 rounded-full backdrop-blur-sm">
                                Em breve
                            </span>
                        @endif
                    </div>

                    {{-- Infos --}}
                    <div class="p-4 flex flex-col flex-1">
                        @if($produto->categoria)
                            <span class="inline-block bg-indigo-100 text-indigo-700 text-xs px-3 py-1 rounded-full font-medium w-fit mb-2">
                                {{ $produto->categoria->nome }}
                            </span>
                        @endif

                        <p class="font-bold text-gray-800 text-sm leading-snug flex-1 line-clamp-2">
                            {{ $produto->nome }}
                        </p>

                        <div class="flex items-center gap-1.5 mt-3 pt-3 border-t border-gray-100">
                            @if($temVideo)
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-indigo-500 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                <span class="text-xs font-semibold text-indigo-600">Assistir agora</span>
                            @else
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-yellow-500 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                <span class="text-xs font-semibold text-yellow-600">Conteúdo em breve</span>
                            @endif
                        </div>
                    </div>

                </a>
            @endforeach
        </div>

    @else
        <div class="bg-white rounded-2xl shadow-md p-12 text-center text-gray-400">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-12 h-12 mx-auto mb-3 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
            </svg>
            <p class="font-medium text-gray-500">Você ainda não possui nenhum curso.</p>
            <p class="text-sm text-gray-400 mt-1 mb-4">Explore nosso catálogo e comece a aprender hoje!</p>
            <a href="{{ route('cliente.produtos.listar') }}"
               class="inline-flex items-center gap-2 bg-indigo-600 text-white px-5 py-2.5 rounded-xl font-semibold hover:bg-indigo-700 transition-colors shadow-sm text-sm">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                </svg>
                Ver Cursos Disponíveis
            </a>
        </div>
    @endif

</div>

@endsection