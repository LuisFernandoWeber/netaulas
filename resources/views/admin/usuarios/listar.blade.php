<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NetCurso - Gerenciamento de Usuários</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 min-h-screen">

    {{-- NAVBAR --}}
    <nav class="bg-indigo-900 shadow-md">
        <div class="max-w-7xl mx-auto px-6">

            <div class="flex justify-between items-center h-16">

                <div>
                    <a href="{{ route('admin.admin_pagina') }}"
                       class="text-white text-2xl font-bold">
                        NetCurso
                    </a>
                </div>

                <div class="hidden md:flex items-center gap-8">

                    <a href="{{ route('admin.usuarios.listar') }}"
                       class="text-white font-semibold border-b-2 border-indigo-300 pb-1">
                        Usuários
                    </a>

                    <a href="{{ route('admin.cidades.listar') }}"
                       class="text-indigo-200 hover:text-white transition">
                        Cidades
                    </a>

                    <a href="#"
                       class="text-indigo-200 hover:text-white transition">
                        Cursos
                    </a>

                </div>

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
                    Gerenciamento de Usuários
                </h1>

                <p class="text-gray-500 mt-1">
                    Gerencie administradores e alunos cadastrados na plataforma NetCurso.
                </p>
            </div>

            <a href="{{ route('admin.usuarios.create') }}"
               class="inline-flex items-center justify-center px-5 py-3 bg-indigo-600 text-white font-semibold rounded-lg hover:bg-indigo-700 transition">
                Cadastrar Usuário
            </a>

        </div>

        {{-- ALERTAS --}}
        @if(session('sucesso'))
            <div class="mb-6 p-4 bg-green-100 border border-green-300 text-green-700 rounded-lg">
                {{ session('sucesso') }}
            </div>
        @endif

        @if(session('erro'))
            <div class="mb-6 p-4 bg-red-100 border border-red-300 text-red-700 rounded-lg">
                {{ session('erro') }}
            </div>
        @endif

        {{-- CARD --}}
        <div class="bg-white rounded-2xl shadow-lg overflow-hidden">

            <div class="px-6 py-4 border-b border-gray-200">
                <h2 class="text-lg font-semibold text-gray-800">
                    Lista de Usuários
                </h2>
            </div>

            <div class="overflow-x-auto">

                <table class="w-full">

                    <thead class="bg-indigo-900 text-white">

                        <tr>
                            <th class="px-4 py-4 text-left">ID</th>
                            <th class="px-4 py-4 text-left">Nome</th>
                            <th class="px-4 py-4 text-left">CPF</th>
                            <th class="px-4 py-4 text-left">RG</th>
                            <th class="px-4 py-4 text-left">Nascimento</th>
                            <th class="px-4 py-4 text-left">Telefone</th>
                            <th class="px-4 py-4 text-left">Email</th>
                            <th class="px-4 py-4 text-left">Nível</th>
                            <th class="px-4 py-4 text-center">Ações</th>
                        </tr>

                    </thead>

                    <tbody>

                        @forelse($usuarios as $usuario)

                            <tr class="border-b border-gray-100 hover:bg-gray-50 transition">

                                <td class="px-4 py-4 text-gray-500">
                                    {{ $usuario->id }}
                                </td>

                                <td class="px-4 py-4 font-medium text-gray-800">
                                    {{ $usuario->name }}
                                </td>

                                <td class="px-4 py-4">
                                    {{ $usuario->cpf }}
                                </td>

                                <td class="px-4 py-4">
                                    {{ $usuario->rg ?? '--' }}
                                </td>

                                <td class="px-4 py-4">
                                    {{ \Carbon\Carbon::parse($usuario->data_nascimento)->format('d/m/Y') }}
                                </td>

                                <td class="px-4 py-4">
                                    {{ $usuario->telefone ?? '--' }}
                                </td>

                                <td class="px-4 py-4">
                                    {{ $usuario->email }}
                                </td>

                                <td class="px-4 py-4">

                                    @php
                                        $nivel = $usuario->nivelAcesso?->nome ?? 'Sem nível';

                                        $corNivel = match($nivel) {
                                            'Administrador' => 'bg-indigo-100 text-indigo-800',
                                            'Cliente' => 'bg-green-100 text-green-800',
                                            default => 'bg-gray-100 text-gray-700'
                                        };
                                    @endphp

                                    <span class="px-3 py-1 rounded-full text-sm {{ $corNivel }}">
                                        {{ $nivel }}
                                    </span>

                                </td>

                                <td class="px-4 py-4">

                                    <div class="flex justify-center gap-2">

                                        {{-- EDITAR --}}
                                        <a
                                            href="{{ route('admin.usuarios.editar', $usuario->id) }}"
                                            class="px-3 py-2 bg-blue-100 text-blue-700 rounded-lg hover:bg-blue-200 transition"
                                        >
                                            Editar
                                        </a>

                                        {{-- EXCLUIR --}}
                                        <form
                                            action="{{ route('admin.usuarios.destroy', $usuario->id) }}"
                                            method="POST"
                                            onsubmit="return confirm('Deseja realmente excluir o usuário {{ addslashes($usuario->name) }}?')"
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

                                <td colspan="9" class="py-12 text-center">

                                    <div class="text-gray-400 text-lg mb-2">
                                        Nenhum usuário cadastrado
                                    </div>

                                    <p class="text-sm text-gray-500">
                                        Clique em "Cadastrar Usuário" para adicionar o primeiro usuário.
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
                    {{ $usuarios->firstItem() ?? 0 }}
                    -
                    {{ $usuarios->lastItem() ?? 0 }}

                    de

                    {{ $usuarios->total() }}

                    usuários

                </small>

                <div>
                    {{ $usuarios->withQueryString()->links() }}
                </div>

            </div>

        </div>

    </main>

</body>
</html>