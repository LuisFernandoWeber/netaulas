{{-- resources/views/cliente/vendas/assistir.blade.php --}}

@extends('cliente.layouts.app')

@section('title', 'NetCurso — ' . $produto->nome)

@section('content')

<div class="max-w-7xl mx-auto px-6 py-8">

    {{-- Breadcrumb --}}
    <nav class="flex items-center gap-2 text-sm text-gray-500 mb-6">
        <a href="{{ route('cliente.vendas.meus_cursos') }}" class="hover:text-indigo-600 transition-colors">Meus Cursos</a>
        <span class="text-gray-300">/</span>
        <span class="text-gray-800 font-medium truncate max-w-xs">{{ $produto->nome }}</span>
    </nav>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

        {{-- COLUNA PRINCIPAL --}}
        <div class="lg:col-span-2 space-y-6">

            {{-- Player --}}
            <div class="bg-black rounded-2xl overflow-hidden shadow-lg">
                @if(!empty($produto->url_video))
                    @php
                        // Converte qualquer formato de URL do YouTube para embed
                        $url = $produto->url_video;
                        $videoId = null;

                        if (preg_match('/(?:youtube\.com\/watch\?v=|youtu\.be\/|youtube\.com\/embed\/)([a-zA-Z0-9_-]{11})/', $url, $matches)) {
                            $videoId = $matches[1];
                        }
                    @endphp

                    @if($videoId)
                        <div class="relative w-full" style="aspect-ratio: 16/9;">
                            <iframe
                                src="https://www.youtube.com/embed/{{ $videoId }}?rel=0&modestbranding=1"
                                title="{{ $produto->nome }}"
                                frameborder="0"
                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                allowfullscreen
                                class="absolute inset-0 w-full h-full">
                            </iframe>
                        </div>
                    @else
                        {{-- URL inválida ou formato não reconhecido --}}
                        <div class="flex flex-col items-center justify-center gap-3 text-white py-16" style="aspect-ratio: 16/9;">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-12 h-12 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 9v2m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <p class="text-gray-400 text-sm">Não foi possível carregar o vídeo.</p>
                            <a href="{{ $produto->url_video }}" target="_blank"
                               class="inline-flex items-center gap-2 bg-red-600 text-white px-4 py-2 rounded-xl text-sm font-semibold hover:bg-red-700 transition-colors">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                                </svg>
                                Abrir no YouTube
                            </a>
                        </div>
                    @endif
                @else
                    {{-- Sem vídeo cadastrado --}}
                    <div class="flex flex-col items-center justify-center gap-3 text-white py-16" style="aspect-ratio: 16/9;">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-14 h-14 text-gray-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <p class="text-gray-300 font-semibold">Conteúdo em breve</p>
                        <p class="text-gray-500 text-sm text-center max-w-xs">
                            O vídeo deste curso ainda está sendo preparado. Volte em breve!
                        </p>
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

        </div>

        {{-- COLUNA LATERAL --}}
        <div class="lg:col-span-1">
            <div class="bg-white rounded-2xl shadow-md p-6 sticky top-20 space-y-4">

                {{-- Status --}}
                <div class="flex items-center gap-2 bg-green-50 border border-green-200 rounded-xl px-4 py-3">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-green-500 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <div>
                        <p class="text-xs font-bold text-green-700">Curso adquirido</p>
                        <p class="text-xs text-green-600">Você tem acesso completo a este curso.</p>
                    </div>
                </div>

                {{-- Fotos do curso --}}
                @php
                    $capa = $produto->fotos->firstWhere('capa', true) ?? $produto->fotos->first();
                @endphp
                @if($capa)
                    <div>
                        <img src="{{ asset('storage/' . $capa->caminho) }}"
                             alt="{{ $produto->nome }}"
                             class="w-full rounded-xl object-cover"
                             style="max-height: 160px;">
                    </div>
                @endif

                {{-- Abrir no YouTube --}}
                @if(!empty($produto->url_video))
                    <a href="{{ $produto->url_video }}" target="_blank"
                       class="w-full flex items-center justify-center gap-2 bg-red-600 text-white py-2.5 rounded-xl font-semibold hover:bg-red-700 transition-colors text-sm shadow-sm">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M23.495 6.205a3.007 3.007 0 00-2.088-2.088c-1.87-.501-9.396-.501-9.396-.501s-7.507-.01-9.396.501A3.007 3.007 0 00.527 6.205a31.247 31.247 0 00-.522 5.805 31.247 31.247 0 00.522 5.783 3.007 3.007 0 002.088 2.088c1.868.502 9.396.502 9.396.502s7.506 0 9.396-.502a3.007 3.007 0 002.088-2.088 31.247 31.247 0 00.5-5.783 31.247 31.247 0 00-.5-5.805zM9.609 15.601V8.408l6.264 3.602z"/>
                        </svg>
                        Abrir no YouTube
                    </a>
                @endif

                <hr class="border-gray-100">

                <a href="{{ route('cliente.vendas.meus_cursos') }}"
                   class="flex items-center gap-1.5 text-sm text-gray-400 hover:text-indigo-600 transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                    </svg>
                    Voltar para Meus Cursos
                </a>

            </div>
        </div>

    </div>

</div>

@endsection