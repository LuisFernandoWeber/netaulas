<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NetCurso - Aprenda sem sair de casa</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-50 text-gray-900">

    {{-- NAVBAR --}}
    <nav class="bg-white shadow-sm border-b sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-6">
            <div class="flex justify-between items-center h-16">

                {{-- LOGO --}}
                <a href="{{ route('home') }}" class="text-2xl font-bold text-indigo-700">
                    NetCurso
                </a>

                {{-- MENU ESQUERDO --}}
                <div class="hidden md:flex items-center gap-8">

                    <a href="{{ route('home') }}" class="text-gray-700 hover:text-indigo-600 font-medium">
                        Início
                    </a>

                    <a href="#cursos" class="text-gray-700 hover:text-indigo-600 font-medium">
                        Cursos
                    </a>

                    {{-- CATEGORIAS --}}
                    <div class="relative group">

                        <button class="flex items-center gap-1 text-gray-700 hover:text-indigo-600 font-medium">
                            Categorias

                            <svg xmlns="http://www.w3.org/2000/svg"
                                 class="w-4 h-4"
                                 fill="none"
                                 viewBox="0 0 24 24"
                                 stroke="currentColor">
                                <path stroke-linecap="round"
                                      stroke-linejoin="round"
                                      stroke-width="2"
                                      d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>

                        <div class="absolute hidden group-hover:block bg-white shadow-xl rounded-xl mt-3 w-80 z-50 border">

                            @forelse($categorias as $categoria)

                                <div class="border-b border-gray-100 py-2">

                                    <a href="#"
                                       class="block px-4 py-2 font-semibold text-gray-800 hover:text-indigo-600 hover:bg-gray-50">
                                        {{ $categoria->nome }}
                                    </a>

                                    @if($categoria->categoriaFilhas->count() > 0)

                                        @foreach($categoria->categoriaFilhas as $subcategoria)

                                            <a href="#"
                                               class="block px-8 py-1.5 text-sm text-gray-600 hover:text-indigo-600 hover:bg-gray-50">
                                                {{ $subcategoria->nome }}
                                            </a>

                                        @endforeach

                                    @else

                                        <p class="px-8 py-1 text-sm text-gray-400">
                                            Sem subcategorias
                                        </p>

                                    @endif

                                </div>

                            @empty

                                <p class="px-4 py-3 text-gray-500 text-sm">
                                    Nenhuma categoria cadastrada.
                                </p>

                            @endforelse

                        </div>

                    </div>

                </div>

                {{-- MENU DIREITO --}}
                <div class="flex items-center gap-4">

                    @guest

                        <a href="{{ route('login') }}"
                           class="text-indigo-700 font-semibold hover:text-indigo-900">
                            Entrar
                        </a>

                        <a href="{{ route('register') }}"
                           class="bg-indigo-600 text-white px-4 py-2 rounded-lg font-semibold hover:bg-indigo-700 transition">
                            Criar Conta
                        </a>

                    @endguest

                    @auth

                        @if(auth()->user()->isAdmin())

                            {{-- MENU GERENCIAR ADMIN --}}
                            <div class="relative group">

                                <button class="px-4 py-2 border border-indigo-600 text-indigo-700 rounded-lg font-semibold hover:bg-indigo-50 transition">
                                    Gerenciar
                                </button>

                                <div class="absolute right-0 hidden group-hover:block bg-white shadow-xl rounded-xl mt-3 w-72 z-50 border">

                                    <div class="px-4 py-3 border-b">
                                        <p class="text-sm text-gray-500">
                                            Administração
                                        </p>

                                        <p class="font-semibold text-gray-800">
                                            NetCurso
                                        </p>
                                    </div>

                                    <div class="py-2">

                                        <p class="px-4 py-2 text-xs uppercase text-gray-400 font-bold">
                                            Categorias
                                        </p>

                                        <a href="{{ route('admin.categorias_produto.listar') }}"
                                           class="block px-4 py-2 text-gray-700 hover:bg-gray-50 hover:text-indigo-600">
                                            Listar Categorias
                                        </a>

                                        <a href="{{ route('admin.categorias_produto.create') }}"
                                           class="block px-4 py-2 text-gray-700 hover:bg-gray-50 hover:text-indigo-600">
                                            Criar Categoria
                                        </a>

                                        <hr class="my-2">

                                        <p class="px-4 py-2 text-xs uppercase text-gray-400 font-bold">
                                            Cursos
                                        </p>

                                        <a href="#"
                                           class="block px-4 py-2 text-gray-700 hover:bg-gray-50 hover:text-indigo-600">
                                            Listar Cursos
                                        </a>

                                        <a href="#"
                                           class="block px-4 py-2 text-gray-700 hover:bg-gray-50 hover:text-indigo-600">
                                            Criar Curso
                                        </a>

                                        <p class="px-4 py-1 text-xs text-gray-400">
                                            As fotos serão gerenciadas na edição de cada curso.
                                        </p>

                                        <hr class="my-2">

                                        <a href="{{ route('admin.admin_pagina') }}"
                                           class="block px-4 py-2 text-indigo-700 font-semibold hover:bg-indigo-50">
                                            Painel Administrativo
                                        </a>

                                    </div>

                                </div>

                            </div>

                        @endif

                        <span class="text-gray-700">
                            Olá, {{ auth()->user()->name }}
                        </span>

                        <a href="/sair"
                           class="text-red-600 font-semibold hover:text-red-700">
                            Sair
                        </a>

                    @endauth

                </div>

            </div>
        </div>
    </nav>

    {{-- HERO --}}
    <section class="max-w-7xl mx-auto px-6 py-8">

        <div class="bg-gradient-to-r from-indigo-900 to-indigo-700 rounded-2xl overflow-hidden shadow-lg">

            <div class="grid grid-cols-1 md:grid-cols-2 items-center">

                <div class="p-10 md:p-14 text-white">

                    <h1 class="text-4xl md:text-5xl font-bold leading-tight mb-6">
                        Aprenda novas habilidades sem sair de casa
                    </h1>

                    <p class="text-indigo-100 text-lg mb-8">
                        Cursos online com acesso imediato, conteúdos práticos e aprendizado no seu ritmo.
                    </p>

                    <a href="#cursos"
                       class="inline-block bg-white text-indigo-700 px-8 py-4 rounded-xl font-bold hover:bg-gray-100 transition">
                        Explorar Cursos
                    </a>

                </div>

                <div class="hidden md:flex justify-center p-10">

                    <div class="w-80 h-56 bg-white/10 rounded-2xl flex items-center justify-center">
                        <div class="text-center text-white">
                            <div class="text-6xl mb-4">▶</div>
                            <p class="text-indigo-100">
                                Estude onde quiser
                            </p>
                        </div>
                    </div>

                </div>

            </div>

        </div>

    </section>

    {{-- CATEGORIAS POPULARES --}}
    <section class="max-w-7xl mx-auto px-6 py-8">

        <h2 class="text-3xl font-bold text-gray-800 mb-8">
            Categorias Populares
        </h2>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-6">

            @forelse($categorias->take(4) as $categoria)

                <a href="#"
                   class="bg-white rounded-2xl shadow-md p-6 text-center hover:shadow-lg hover:-translate-y-1 transition">

                    <div class="w-16 h-16 bg-indigo-100 text-indigo-700 rounded-full flex items-center justify-center mx-auto mb-4 text-2xl">
                        📚
                    </div>

                    <h3 class="font-bold text-gray-800">
                        {{ $categoria->nome }}
                    </h3>

                    <p class="text-sm text-gray-500 mt-1">
                        {{ $categoria->categoriaFilhas->count() }} subcategorias
                    </p>

                </a>

            @empty

                <div class="col-span-4 bg-white rounded-xl p-6 text-center text-gray-500">
                    Nenhuma categoria cadastrada.
                </div>

            @endforelse

        </div>

    </section>

    {{-- CURSOS --}}
    <section id="cursos" class="max-w-7xl mx-auto px-6 py-10">

        <div class="flex justify-between items-center mb-8">

            <h2 class="text-3xl font-bold text-gray-800">
                Cursos em Destaque
            </h2>

            <a href="#" class="text-indigo-700 font-semibold hover:text-indigo-900">
                Ver todos
            </a>

        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">

            {{-- CARD 1 --}}
            <div class="bg-white rounded-2xl shadow-md overflow-hidden hover:shadow-xl transition">

                <div class="h-40 bg-indigo-100 flex items-center justify-center text-indigo-700 text-4xl font-bold">
                    Laravel
                </div>

                <div class="p-5">

                    <span class="bg-indigo-100 text-indigo-700 text-xs px-3 py-1 rounded-full">
                        Programação
                    </span>

                    <h3 class="font-bold text-lg mt-4">
                        Laravel Completo
                    </h3>

                    <p class="text-gray-500 text-sm mt-2">
                        Aprenda Laravel do básico ao avançado.
                    </p>

                    <div class="flex justify-between items-center mt-6">

                        <span class="font-bold text-lg">
                            R$ 99,90
                        </span>

                        <button class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700 transition">
                            Ver Curso
                        </button>

                    </div>

                </div>

            </div>

            {{-- CARD 2 --}}
            <div class="bg-white rounded-2xl shadow-md overflow-hidden hover:shadow-xl transition">

                <div class="h-40 bg-green-100 flex items-center justify-center text-green-700 text-4xl font-bold">
                    PHP
                </div>

                <div class="p-5">

                    <span class="bg-indigo-100 text-indigo-700 text-xs px-3 py-1 rounded-full">
                        Programação
                    </span>

                    <h3 class="font-bold text-lg mt-4">
                        PHP para Iniciantes
                    </h3>

                    <p class="text-gray-500 text-sm mt-2">
                        Aprenda PHP de forma prática.
                    </p>

                    <div class="flex justify-between items-center mt-6">

                        <span class="font-bold text-lg">
                            R$ 79,90
                        </span>

                        <button class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700 transition">
                            Ver Curso
                        </button>

                    </div>

                </div>

            </div>

            {{-- CARD 3 --}}
            <div class="bg-white rounded-2xl shadow-md overflow-hidden hover:shadow-xl transition">

                <div class="h-40 bg-orange-100 flex items-center justify-center text-orange-600 text-4xl font-bold">
                    Java
                </div>

                <div class="p-5">

                    <span class="bg-indigo-100 text-indigo-700 text-xs px-3 py-1 rounded-full">
                        Programação
                    </span>

                    <h3 class="font-bold text-lg mt-4">
                        Java Completo
                    </h3>

                    <p class="text-gray-500 text-sm mt-2">
                        Domine orientação a objetos com Java.
                    </p>

                    <div class="flex justify-between items-center mt-6">

                        <span class="font-bold text-lg">
                            R$ 89,90
                        </span>

                        <button class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700 transition">
                            Ver Curso
                        </button>

                    </div>

                </div>

            </div>

            {{-- CARD 4 --}}
            <div class="bg-white rounded-2xl shadow-md overflow-hidden hover:shadow-xl transition">

                <div class="h-40 bg-teal-100 flex items-center justify-center text-teal-700 text-4xl font-bold">
                    SQL
                </div>

                <div class="p-5">

                    <span class="bg-indigo-100 text-indigo-700 text-xs px-3 py-1 rounded-full">
                        Banco de Dados
                    </span>

                    <h3 class="font-bold text-lg mt-4">
                        SQL do Zero ao Avançado
                    </h3>

                    <p class="text-gray-500 text-sm mt-2">
                        Aprenda consultas e modelagem de dados.
                    </p>

                    <div class="flex justify-between items-center mt-6">

                        <span class="font-bold text-lg">
                            R$ 69,90
                        </span>

                        <button class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700 transition">
                            Ver Curso
                        </button>

                    </div>

                </div>

            </div>

        </div>

    </section>

    {{-- CARRINHO FLUTUANTE --}}
    <a href="#"
       class="fixed bottom-8 right-8 bg-indigo-700 hover:bg-indigo-800 text-white w-16 h-16 rounded-full shadow-xl flex items-center justify-center text-3xl transition">
        🛒

        <span class="absolute -top-1 -right-1 bg-red-500 text-white text-xs px-2 py-1 rounded-full">
            0
        </span>
    </a>

    {{-- FOOTER --}}
    <footer class="bg-indigo-900 text-white mt-16 py-8">

        <div class="max-w-7xl mx-auto px-6 text-center">

            <h3 class="text-xl font-bold">
                NetCurso
            </h3>

            <p class="text-indigo-200 mt-2">
                Plataforma de cursos online para aprender onde e quando quiser.
            </p>

        </div>

    </footer>

</body>
</html>