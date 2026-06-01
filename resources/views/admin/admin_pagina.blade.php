{{-- resources/views/admin/admin_pagina.blade.php --}}

@extends('admin.layouts.app')

@section('title', 'NetCurso — Painel Administrativo')

@section('content')

<div class="max-w-7xl mx-auto px-6 py-8">

    {{-- Boas-vindas --}}
    <div class="mb-8">
        <h1 class="text-4xl font-bold text-gray-800">Painel Administrativo</h1>
        <p class="text-gray-500 mt-2">
            Gerencie usuários, categorias, cursos e cidades da plataforma NetCurso.
        </p>
    </div>

    {{-- Cards de estatísticas --}}
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">

        <div class="bg-white rounded-2xl shadow-lg p-6 hover:shadow-xl transition">
            <div class="flex justify-between items-center">
                <div>
                    <p class="text-gray-500 text-sm">Usuários</p>
                    <h2 class="text-4xl font-bold text-indigo-700 mt-2">{{ $totalUsuarios ?? 0 }}</h2>
                    <p class="text-gray-400 text-sm mt-2">cadastrados</p>
                </div>
                <div class="w-14 h-14 bg-indigo-100 rounded-xl flex items-center justify-center text-2xl">👥</div>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-lg p-6 hover:shadow-xl transition">
            <div class="flex justify-between items-center">
                <div>
                    <p class="text-gray-500 text-sm">Categorias</p>
                    <h2 class="text-4xl font-bold text-purple-600 mt-2">{{ $totalCategorias ?? 0 }}</h2>
                    <p class="text-gray-400 text-sm mt-2">cadastradas</p>
                </div>
                <div class="w-14 h-14 bg-purple-100 rounded-xl flex items-center justify-center text-2xl">🗂️</div>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-lg p-6 hover:shadow-xl transition">
            <div class="flex justify-between items-center">
                <div>
                    <p class="text-gray-500 text-sm">Cursos</p>
                    <h2 class="text-4xl font-bold text-green-600 mt-2">{{ $totalCursos ?? 0 }}</h2>
                    <p class="text-gray-400 text-sm mt-2">disponíveis</p>
                </div>
                <div class="w-14 h-14 bg-green-100 rounded-xl flex items-center justify-center text-2xl">📚</div>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-lg p-6 hover:shadow-xl transition">
            <div class="flex justify-between items-center">
                <div>
                    <p class="text-gray-500 text-sm">Cidades</p>
                    <h2 class="text-4xl font-bold text-orange-500 mt-2">{{ $totalCidades ?? 0 }}</h2>
                    <p class="text-gray-400 text-sm mt-2">cadastradas</p>
                </div>
                <div class="w-14 h-14 bg-orange-100 rounded-xl flex items-center justify-center text-2xl">📍</div>
            </div>
        </div>

    </div>

    {{-- Acesso rápido --}}
    <div class="mb-8">
        <h2 class="text-2xl font-bold text-gray-800 mb-4">Acesso Rápido</h2>

        <div class="grid grid-cols-1 md:grid-cols-4 gap-6">

            <a href="{{ route('admin.usuarios.listar') }}"
               class="bg-white rounded-2xl shadow-lg p-6 hover:shadow-xl hover:-translate-y-1 transition">
                <div class="w-10 h-10 bg-indigo-100 rounded-xl flex items-center justify-center text-xl mb-4">👥</div>
                <h3 class="text-lg font-semibold text-gray-800">Gerenciar Usuários</h3>
                <p class="text-gray-500 mt-2 text-sm">Cadastre, edite e remova usuários da plataforma.</p>
            </a>

            <a href="{{ route('admin.categorias_produto.listar') }}"
               class="bg-white rounded-2xl shadow-lg p-6 hover:shadow-xl hover:-translate-y-1 transition">
                <div class="w-10 h-10 bg-purple-100 rounded-xl flex items-center justify-center text-xl mb-4">🗂️</div>
                <h3 class="text-lg font-semibold text-gray-800">Gerenciar Categorias</h3>
                <p class="text-gray-500 mt-2 text-sm">Organize categorias principais e subcategorias dos cursos.</p>
            </a>

            <a href="{{ route('admin.produtos.listar') }}"
               class="bg-white rounded-2xl shadow-lg p-6 hover:shadow-xl hover:-translate-y-1 transition">
                <div class="w-10 h-10 bg-green-100 rounded-xl flex items-center justify-center text-xl mb-4">📚</div>
                <h3 class="text-lg font-semibold text-gray-800">Gerenciar Cursos</h3>
                <p class="text-gray-500 mt-2 text-sm">Crie cursos, edite informações e gerencie fotos na edição.</p>
            </a>

            <a href="{{ route('admin.cidades.listar') }}"
               class="bg-white rounded-2xl shadow-lg p-6 hover:shadow-xl hover:-translate-y-1 transition">
                <div class="w-10 h-10 bg-orange-100 rounded-xl flex items-center justify-center text-xl mb-4">📍</div>
                <h3 class="text-lg font-semibold text-gray-800">Gerenciar Cidades</h3>
                <p class="text-gray-500 mt-2 text-sm">Administre as cidades de atuação cadastradas.</p>
            </a>

        </div>
    </div>

    {{-- Sobre o sistema --}}
    <div class="bg-white rounded-2xl shadow-lg p-6">
        <h2 class="text-xl font-bold text-gray-800 mb-4">Sobre a Plataforma</h2>
        <p class="text-gray-600 leading-relaxed">
            A NetCurso é uma plataforma de cursos online desenvolvida como projeto acadêmico.
            O sistema permite o gerenciamento de usuários, categorias, cursos, fotos de produtos
            e localidades. As fotos dos cursos devem ser enviadas por upload dentro da edição
            de cada curso, respeitando o limite máximo de 5 imagens por curso.
        </p>
    </div>

</div>

@endsection