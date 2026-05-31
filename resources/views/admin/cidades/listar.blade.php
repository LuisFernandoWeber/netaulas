{{-- ============================================================
    resources/views/admin/cidades/listar.blade.php
============================================================ --}}

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NetCurso - Gerenciamento de Cidades</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 min-h-screen">

    {{-- NAVBAR --}}
    <nav class="bg-indigo-900 shadow-md">
        <div class="max-w-7xl mx-auto px-6">

            <div class="flex justify-between items-center h-16">

                {{-- LOGO --}}
                <div class="flex items-center">
                    <a href="{{ route('admin.admin_pagina') }}"
                       class="text-white text-2xl font-bold">
                        NetCurso
                    </a>
                </div>

                {{-- MENU --}}
                <div class="hidden md:flex items-center gap-8">

                    <a href="{{ route('admin.usuarios.listar') }}"
                       class="text-indigo-200 hover:text-white transition">
                        Usuários
                    </a>

                    <a href="{{ route('admin.cidades.listar') }}"
                       class="text-white font-semibold border-b-2 border-indigo-300 pb-1">
                        Cidades
                    </a>

                    <a href="#"
                       class="text-indigo-200 hover:text-white transition">
                        Cursos
                    </a>

                </div>

                {{-- USUÁRIO --}}
                <div class="flex items-center gap-4">

                    <span class="text-indigo-100 text-sm">
                        {{ auth()->user()->name }}
                    </span>

                    <a href="/sair"
                       class="px-4 py-2 text-sm font-medium text-red-200 border border-red-300 rounded-lg hover:bg-red-200 hover:text-indigo-900 transition">
                        Sair
                    </a>

                </div>

            </div>

        </div>
    </nav>

    {{-- CONTEÚDO --}}
    <main class="max-w-7xl mx-auto px-6 py-8">

        {{-- CABEÇALHO --}}
        <div class="flex flex-col md:flex-row md:justify-between md:items-center gap-4 mb-6">

            <div>
                <h1 class="text-3xl font-bold text-gray-800">
                    Gerenciamento de Cidades
                </h1>

                <p class="text-gray-500 mt-1">
                    Gerencie as cidades disponíveis para cadastro dos alunos na plataforma.
                </p>
            </div>

            <a href="{{ route('admin.cidades.create') }}"
               class="inline-flex items-center justify-center px-5 py-3 bg-indigo-600 text-white font-semibold rounded-lg hover:bg-indigo-700 transition">
                Cadastrar Cidade
            </a>

        </div>

        {{-- ALERTA DE SUCESSO --}}
        @if(session('sucesso'))
            <div class="mb-6 p-4 bg-green-100 border border-green-300 text-green-700 rounded-lg">
                {{ session('sucesso') }}
            </div>
        @endif

        {{-- CARD --}}
        <div class="bg-white rounded-2xl shadow-lg overflow-hidden">

            {{-- HEADER DA TABELA --}}
            <div class="px-6 py-4 border-b border-gray-200">

                <h2 class="text-lg font-semibold text-gray-800">
                    Lista de Cidades
                </h2>

            </div>

            {{-- TABELA --}}
            <div class="overflow-x-auto">

                <table class="w-full">

                    <thead class="bg-indigo-900 text-white">

                        <tr>

                            <th class="px-6 py-4 text-left text-sm font-semibold">
                                ID
                            </th>

                            <th class="px-6 py-4 text-left text-sm font-semibold">
                                Cidade
                            </th>

                            <th class="px-6 py-4 text-left text-sm font-semibold">
                                Estado
                            </th>

                            <th class="px-6 py-4 text-left text-sm font-semibold">
                                Sigla
                            </th>

                            <th class="px-6 py-4 text-center text-sm font-semibold">
                                Ações
                            </th>

                        </tr>

                    </thead>

                    <tbody>

                        @forelse($cidades as $cidade)

                            <tr class="border-b border-gray-100 hover:bg-gray-50 transition">

                                <td class="px-6 py-4 text-gray-500">
                                    {{ $cidade->id }}
                                </td>

                                <td class="px-6 py-4 font-medium text-gray-800">
                                    {{ $cidade->nome }}
                                </td>

                                <td class="px-6 py-4 text-gray-700">
                                    {{ $cidade->estado->nome }}
                                </td>

                                <td class="px-6 py-4">

                                    <span class="px-3 py-1 bg-indigo-100 text-indigo-800 text-sm rounded-full">
                                        {{ $cidade->estado->sigla }}
                                    </span>

                                </td>

                                <td class="px-6 py-4">

                                    <div class="flex justify-center gap-2">

                                        {{-- EDITAR --}}
                                        <a
                                            href="{{ route('admin.cidades.editar', $cidade->id) }}"
                                            class="px-3 py-2 bg-blue-100 text-blue-700 rounded-lg hover:bg-blue-200 transition"
                                            title="Editar"
                                        >
                                            Editar
                                        </a>

                                        {{-- EXCLUIR --}}
                                        <form
                                            action="{{ route('admin.cidades.destroy', $cidade->id) }}"
                                            method="POST"
                                            onsubmit="return confirm('Deseja realmente excluir a cidade {{ addslashes($cidade->nome) }}?')"
                                        >
                                            @csrf
                                            @method('DELETE')

                                            <button
                                                type="submit"
                                                class="px-3 py-2 bg-red-100 text-red-700 rounded-lg hover:bg-red-200 transition"
                                            >
                                                Excluir
                                            </button>

                                        </form>

                                    </div>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="5" class="py-12 text-center">

                                    <div class="text-gray-400 text-lg mb-2">
                                        Nenhuma cidade cadastrada
                                    </div>

                                    <p class="text-sm text-gray-500">
                                        Clique em "Cadastrar Cidade" para adicionar a primeira cidade.
                                    </p>

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            {{-- PAGINAÇÃO --}}
            <div class="px-6 py-4 bg-gray-50 border-t border-gray-200 flex flex-col md:flex-row justify-between items-center gap-4">

                <small class="text-gray-500">

                    Exibindo
                    {{ $cidades->firstItem() ?? 0 }}
                    -
                    {{ $cidades->lastItem() ?? 0 }}

                    de

                    {{ $cidades->total() }}

                    cidades

                </small>

                <div>
                    {{ $cidades->withQueryString()->links() }}
                </div>

            </div>

        </div>

    </main>

</body>
</html>