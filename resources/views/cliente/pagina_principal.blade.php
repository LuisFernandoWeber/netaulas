@extends('cliente.layouts.app')

@section('title', 'NetCurso — Aprenda sem sair de casa')

@section('content')

    {{-- ===== HERO ===== --}}
    <section class="max-w-7xl mx-auto px-6 py-8">
        <div class="bg-gradient-to-r from-indigo-900 to-indigo-700 rounded-2xl overflow-hidden shadow-lg">
            <div class="grid grid-cols-1 md:grid-cols-2 items-center">

                <div class="p-10 md:p-14 text-white">
                    <h1 class="text-4xl md:text-5xl font-extrabold leading-tight mb-6">
                        Aprenda novas habilidades sem sair de casa
                    </h1>
                    <p class="text-indigo-200 text-lg mb-8">
                        Cursos online com acesso imediato, conteúdos práticos e aprendizado no seu ritmo.
                    </p>
                    <a href="#cursos"
                       class="inline-block bg-white text-indigo-700 px-8 py-4 rounded-xl font-bold hover:bg-gray-100 transition shadow-md">
                        Explorar Cursos
                    </a>
                </div>

                <div class="hidden md:flex justify-center p-10">
                    <div class="w-80 h-56 bg-white/10 rounded-2xl flex items-center justify-center border border-white/20">
                        <div class="text-center text-white">
                            <div class="text-6xl mb-4">▶</div>
                            <p class="text-indigo-200 font-medium">Estude onde quiser</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    
    {{-- ===== CATEGORIAS POPULARES ===== --}}
    <section class="max-w-7xl mx-auto px-6 py-8">
        <h2 class="text-3xl font-bold text-gray-800 mb-8">Categorias Populares</h2>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
            @forelse($categorias->take(4) as $categoria)
                <a href="#"
                   class="bg-white rounded-2xl shadow-md p-6 text-center hover:shadow-lg hover:-translate-y-1 transition-all duration-200">
                    <div class="w-16 h-16 bg-indigo-100 text-indigo-700 rounded-full flex items-center justify-center mx-auto mb-4 text-2xl">
                        📚
                    </div>
                    <h3 class="font-bold text-gray-800">{{ $categoria->nome }}</h3>
                    <p class="text-sm text-gray-500 mt-1">
                        {{ $categoria->categoriaFilhas->count() }} subcategorias
                    </p>
                </a>
            @empty
                <div class="col-span-4 bg-white rounded-xl p-6 text-center text-gray-400">
                    Nenhuma categoria cadastrada.
                </div>
            @endforelse
        </div>
    </section>

    {{-- ===== CURSOS EM DESTAQUE ===== --}}
    <section id="cursos" class="max-w-7xl mx-auto px-6 py-10">

        <div class="flex justify-between items-center mb-8">
            <h2 class="text-3xl font-bold text-gray-800">Cursos em Destaque</h2>
            <a href="{{ route('cliente.produtos.listar') }}"
               class="text-indigo-600 font-semibold hover:text-indigo-800 transition-colors">
                Ver todos →
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            @forelse($produtos as $produto)
                @php
                    $fotoCapa = $produto->fotos->firstWhere('capa', true) ?? $produto->fotos->first();
                @endphp

                <div class="bg-white rounded-2xl shadow-md overflow-hidden hover:shadow-xl hover:-translate-y-1 transition-all duration-200 flex flex-col">

                    {{-- Imagem / Placeholder --}}
                    @if($fotoCapa)
                        <img src="{{ asset('storage/' . $fotoCapa->caminho) }}"
                             alt="{{ $produto->nome }}"
                             class="w-full h-40 object-cover">
                    @else
                        <div class="h-40 bg-gradient-to-br from-indigo-100 to-indigo-200 flex items-center justify-center text-indigo-600 text-2xl font-bold px-4 text-center">
                            {{ \Illuminate\Support\Str::limit($produto->nome, 20) }}
                        </div>
                    @endif

                    <div class="p-5 flex flex-col flex-1">

                        <span class="inline-block bg-indigo-100 text-indigo-700 text-xs px-3 py-1 rounded-full font-medium w-fit">
                            {{ $produto->categoria->nome ?? 'Sem categoria' }}
                        </span>

                        <h3 class="font-bold text-gray-800 text-base mt-3 leading-snug">
                            {{ $produto->nome }}
                        </h3>

                        <p class="text-gray-500 text-sm mt-2 flex-1">
                            {{ \Illuminate\Support\Str::limit($produto->descricao, 80) }}
                        </p>

                        <div class="flex justify-between items-center mt-5 pt-4 border-t border-gray-100">
                            <span class="font-extrabold text-lg text-gray-900">
                                R$ {{ number_format($produto->valor, 2, ',', '.') }}
                            </span>
                            <a href="{{ route('cliente.produtos.detalhes', $produto->slug) }}"
                               class="bg-indigo-600 text-white px-4 py-2 rounded-xl text-sm font-semibold hover:bg-indigo-700 transition-colors">
                                Ver Curso
                            </a>
                        </div>

                    </div>
                </div>
            @empty
                <div class="col-span-4 bg-white rounded-xl p-8 text-center text-gray-400">
                    Nenhum curso cadastrado ainda.
                </div>
            @endforelse
        </div>

    </section>

@endsection