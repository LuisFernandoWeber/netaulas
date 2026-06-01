{{-- resources/views/admin/usuarios/listar.blade.php --}}

@extends('admin.layouts.app')

@section('title', 'NetCurso — Gerenciamento de Usuários')

@section('content')

<div class="max-w-7xl mx-auto px-6 py-8">

    {{-- Cabeçalho --}}
    <div class="flex flex-col md:flex-row md:justify-between md:items-center gap-4 mb-6">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">Gerenciamento de Usuários</h1>
            <p class="text-gray-500 mt-1">Gerencie administradores e alunos cadastrados na plataforma NetCurso.</p>
        </div>
        <a href="{{ route('admin.usuarios.create') }}"
           class="inline-flex items-center gap-2 px-5 py-3 bg-indigo-600 text-white font-semibold rounded-xl hover:bg-indigo-700 transition shadow-sm">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            Cadastrar Usuário
        </a>
    </div>

    {{-- Alertas --}}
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
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            {{ session('erro') }}
        </div>
    @endif

    {{-- Tabela --}}
    <div class="bg-white rounded-2xl shadow-md overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-indigo-900 text-white text-xs uppercase tracking-wide">
                        <th class="px-4 py-3 text-left font-semibold">#</th>
                        <th class="px-4 py-3 text-left font-semibold">Nome</th>
                        <th class="px-4 py-3 text-left font-semibold">CPF</th>
                        <th class="px-4 py-3 text-left font-semibold">RG</th>
                        <th class="px-4 py-3 text-left font-semibold">Nascimento</th>
                        <th class="px-4 py-3 text-left font-semibold">Telefone</th>
                        <th class="px-4 py-3 text-left font-semibold">Email</th>
                        <th class="px-4 py-3 text-left font-semibold">Nível</th>
                        <th class="px-4 py-3 text-center font-semibold">Ações</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($usuarios as $usuario)
                        <tr class="hover:bg-indigo-50 transition-colors">
                            <td class="px-4 py-3 text-gray-400 font-mono">{{ $usuario->id }}</td>
                            <td class="px-4 py-3 font-medium text-gray-800">{{ $usuario->name }}</td>
                            <td class="px-4 py-3 text-gray-600">{{ $usuario->cpf }}</td>
                            <td class="px-4 py-3 text-gray-600">{{ $usuario->rg ?? '—' }}</td>
                            <td class="px-4 py-3 text-gray-600">
                                {{ \Carbon\Carbon::parse($usuario->data_nascimento)->format('d/m/Y') }}
                            </td>
                            <td class="px-4 py-3 text-gray-600">{{ $usuario->telefone ?? '—' }}</td>
                            <td class="px-4 py-3 text-gray-600">{{ $usuario->email }}</td>
                            <td class="px-4 py-3">
                                @php
                                    $nivel = $usuario->nivelAcesso?->nome ?? 'Sem nível';
                                    $corNivel = match($nivel) {
                                        'Administrador' => 'bg-indigo-100 text-indigo-700',
                                        'Cliente'       => 'bg-green-100 text-green-700',
                                        default         => 'bg-gray-100 text-gray-600'
                                    };
                                @endphp
                                <span class="px-2.5 py-1 rounded-full text-xs font-semibold {{ $corNivel }}">
                                    {{ $nivel }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-center">
                                <div class="flex items-center justify-center gap-2">

                                    {{-- Editar --}}
                                    <a href="{{ route('admin.usuarios.editar', $usuario->id) }}"
                                       class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg text-xs font-semibold border border-indigo-200 text-indigo-700 hover:bg-indigo-50 transition-colors">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                                        </svg>
                                        Editar
                                    </a>

                                    {{-- Excluir --}}
                                    <form action="{{ route('admin.usuarios.destroy', $usuario->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Deseja realmente excluir o usuário \'{{ addslashes($usuario->name) }}\'?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg text-xs font-semibold border border-red-200 text-red-600 hover:bg-red-50 transition-colors">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                            Excluir
                                        </button>
                                    </form>

                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center text-gray-400 py-12">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-10 h-10 mx-auto mb-2 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                                Nenhum usuário cadastrado ainda.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Paginação --}}
        @if($usuarios->hasPages())
            <div class="px-4 py-3 border-t border-gray-100 flex justify-between items-center flex-wrap gap-2">
                <p class="text-xs text-gray-500">
                    Exibindo {{ $usuarios->firstItem() ?? 0 }}–{{ $usuarios->lastItem() ?? 0 }}
                    de {{ $usuarios->total() }} usuários
                </p>
                {{ $usuarios->withQueryString()->links() }}
            </div>
        @endif
    </div>

</div>

@endsection