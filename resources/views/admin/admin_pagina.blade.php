<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NetCurso - Painel Administrativo</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 min-h-screen">

    {{-- NAVBAR --}}
    <nav class="bg-indigo-900 shadow-lg">
        <div class="max-w-7xl mx-auto px-6">

            <div class="flex justify-between items-center h-16">

                <a href="{{ route('admin.admin_pagina') }}"
                   class="text-white text-2xl font-bold">
                    NetCurso
                </a>

                <div class="hidden md:flex items-center gap-8">

                    <a href="{{ route('admin.usuarios.listar') }}"
                       class="text-indigo-200 hover:text-white transition">
                        Usuários
                    </a>

                    <a href="{{ route('admin.categorias_produto.listar') }}"
                       class="text-indigo-200 hover:text-white transition">
                        Categorias
                    </a>

                    <a href="#"
                       class="text-indigo-200 hover:text-white transition">
                        Cursos
                    </a>

                    <a href="{{ route('admin.cidades.listar') }}"
                       class="text-indigo-200 hover:text-white transition">
                        Cidades
                    </a>

                </div>

                <div class="flex items-center gap-4">

                    {{-- GERENCIAR --}}
                    <div class="relative group">

                        <button
                            class="px-4 py-2 text-sm border border-indigo-300 text-indigo-100 rounded-lg hover:bg-indigo-800 transition">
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
                                    As fotos serão gerenciadas dentro da edição de cada curso.
                                </p>

                                <hr class="my-2">

                                <p class="px-4 py-2 text-xs uppercase text-gray-400 font-bold">
                                    Sistema
                                </p>

                                <a href="{{ route('admin.usuarios.listar') }}"
                                   class="block px-4 py-2 text-gray-700 hover:bg-gray-50 hover:text-indigo-600">
                                    Gerenciar Usuários
                                </a>

                                <a href="{{ route('admin.cidades.listar') }}"
                                   class="block px-4 py-2 text-gray-700 hover:bg-gray-50 hover:text-indigo-600">
                                    Gerenciar Cidades
                                </a>

                            </div>

                        </div>

                    </div>

                    <span class="text-indigo-100 text-sm">
                        Olá, {{ auth()->user()->name }}
                    </span>

                    <a href="/sair"
                       class="px-4 py-2 text-sm border border-red-300 text-red-200 rounded-lg hover:bg-red-200 hover:text-indigo-900 transition">
                        Sair
                    </a>

                </div>

            </div>

        </div>
    </nav>

    {{-- CONTEÚDO --}}
    <main class="max-w-7xl mx-auto px-6 py-8">

        {{-- BOAS VINDAS --}}
        <div class="mb-8">

            <h1 class="text-4xl font-bold text-gray-800">
                Painel Administrativo
            </h1>

            <p class="text-gray-500 mt-2">
                Gerencie usuários, categorias, cursos, fotos e cidades da plataforma NetCurso.
            </p>

        </div>

        {{-- CARDS DE ESTATÍSTICAS --}}
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">

            <div class="bg-white rounded-2xl shadow-lg p-6 hover:shadow-xl transition">
                <div class="flex justify-between items-center">
                    <div>
                        <p class="text-gray-500 text-sm">Usuários</p>
                        <h2 class="text-4xl font-bold text-indigo-700 mt-2">
                            {{ $totalUsuarios ?? 0 }}
                        </h2>
                        <p class="text-gray-400 text-sm mt-2">cadastrados</p>
                    </div>

                    <div class="w-14 h-14 bg-indigo-100 rounded-xl flex items-center justify-center text-2xl">
                        👥
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-2xl shadow-lg p-6 hover:shadow-xl transition">
                <div class="flex justify-between items-center">
                    <div>
                        <p class="text-gray-500 text-sm">Categorias</p>
                        <h2 class="text-4xl font-bold text-purple-600 mt-2">
                            {{ $totalCategorias ?? 0 }}
                        </h2>
                        <p class="text-gray-400 text-sm mt-2">cadastradas</p>
                    </div>

                    <div class="w-14 h-14 bg-purple-100 rounded-xl flex items-center justify-center text-2xl">
                        🗂️
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-2xl shadow-lg p-6 hover:shadow-xl transition">
                <div class="flex justify-between items-center">
                    <div>
                        <p class="text-gray-500 text-sm">Cursos</p>
                        <h2 class="text-4xl font-bold text-green-600 mt-2">
                            {{ $totalCursos ?? 0 }}
                        </h2>
                        <p class="text-gray-400 text-sm mt-2">disponíveis</p>
                    </div>

                    <div class="w-14 h-14 bg-green-100 rounded-xl flex items-center justify-center text-2xl">
                        📚
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-2xl shadow-lg p-6 hover:shadow-xl transition">
                <div class="flex justify-between items-center">
                    <div>
                        <p class="text-gray-500 text-sm">Cidades</p>
                        <h2 class="text-4xl font-bold text-orange-500 mt-2">
                            {{ $totalCidades ?? 0 }}
                        </h2>
                        <p class="text-gray-400 text-sm mt-2">cadastradas</p>
                    </div>

                    <div class="w-14 h-14 bg-orange-100 rounded-xl flex items-center justify-center text-2xl">
                        📍
                    </div>
                </div>
            </div>

        </div>

        {{-- ACESSO RÁPIDO --}}
        <div class="mb-8">

            <h2 class="text-2xl font-bold text-gray-800 mb-4">
                Acesso Rápido
            </h2>

            <div class="grid grid-cols-1 md:grid-cols-4 gap-6">

                <a href="{{ route('admin.usuarios.listar') }}"
                   class="bg-white rounded-2xl shadow-lg p-6 hover:shadow-xl hover:-translate-y-1 transition">
                    <h3 class="text-lg font-semibold text-gray-800">
                        Gerenciar Usuários
                    </h3>
                    <p class="text-gray-500 mt-2">
                        Cadastre, edite e remova usuários da plataforma.
                    </p>
                </a>

                <a href="{{ route('admin.categorias_produto.listar') }}"
                   class="bg-white rounded-2xl shadow-lg p-6 hover:shadow-xl hover:-translate-y-1 transition">
                    <h3 class="text-lg font-semibold text-gray-800">
                        Gerenciar Categorias
                    </h3>
                    <p class="text-gray-500 mt-2">
                        Organize categorias principais e subcategorias dos cursos.
                    </p>
                </a>

                <a href="#"
                   class="bg-white rounded-2xl shadow-lg p-6 hover:shadow-xl hover:-translate-y-1 transition">
                    <h3 class="text-lg font-semibold text-gray-800">
                        Gerenciar Cursos
                    </h3>
                    <p class="text-gray-500 mt-2">
                        Crie cursos, edite informações e gerencie fotos na edição.
                    </p>
                </a>

                <a href="{{ route('admin.cidades.listar') }}"
                   class="bg-white rounded-2xl shadow-lg p-6 hover:shadow-xl hover:-translate-y-1 transition">
                    <h3 class="text-lg font-semibold text-gray-800">
                        Gerenciar Cidades
                    </h3>
                    <p class="text-gray-500 mt-2">
                        Administre as cidades de atuação cadastradas.
                    </p>
                </a>

            </div>

        </div>

        {{-- SOBRE O SISTEMA --}}
        <div class="bg-white rounded-2xl shadow-lg p-6">

            <h2 class="text-xl font-bold text-gray-800 mb-4">
                Sobre a Plataforma
            </h2>

            <p class="text-gray-600 leading-relaxed">
                A NetCurso é uma plataforma de cursos online desenvolvida como projeto acadêmico.
                O sistema permite o gerenciamento de usuários, categorias, cursos, fotos de produtos
                e localidades. As fotos dos cursos devem ser enviadas por upload dentro da edição
                de cada curso, respeitando o limite máximo de 5 imagens por curso.
            </p>

        </div>

    </main>

</body>
</html>