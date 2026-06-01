{{-- resources/views/cliente/enderecos/listar.blade.php --}}

@extends('cliente.layouts.app')

@section('title', 'NetCurso — Meus Endereços')

@section('content')

<div class="max-w-7xl mx-auto px-6 py-8">

    {{-- Cabeçalho --}}
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800 flex items-center gap-2">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
            </svg>
            Meus Endereços
        </h1>

        <a href="{{ route('cliente.enderecos.create') }}"
           class="inline-flex items-center gap-2 bg-indigo-600 text-white px-4 py-2 rounded-xl font-semibold hover:bg-indigo-700 transition-colors shadow-sm text-sm">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            Novo Endereço
        </a>
    </div>

    {{-- Alerta de sucesso --}}
    @if(session('sucesso'))
        <div class="bg-green-50 border border-green-200 text-green-800 rounded-xl px-4 py-3 mb-6 flex items-center gap-2">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-green-500 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            {{ session('sucesso') }}
        </div>
    @endif

    {{-- Tabela --}}
    <div class="bg-white rounded-2xl shadow-md overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-indigo-900 text-white text-xs uppercase tracking-wide">
                        <th class="px-4 py-3 text-left font-semibold">#</th>
                        <th class="px-4 py-3 text-left font-semibold">Descrição</th>
                        <th class="px-4 py-3 text-left font-semibold">Logradouro</th>
                        <th class="px-4 py-3 text-left font-semibold">Número</th>
                        <th class="px-4 py-3 text-left font-semibold">Bairro</th>
                        <th class="px-4 py-3 text-left font-semibold">Cidade</th>
                        <th class="px-4 py-3 text-left font-semibold">UF</th>
                        <th class="px-4 py-3 text-center font-semibold">Ações</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($enderecos as $endereco)
                        <tr class="hover:bg-indigo-50 transition-colors">
                            <td class="px-4 py-3 text-gray-400 font-mono">{{ $endereco->id }}</td>
                            <td class="px-4 py-3 text-gray-800 font-medium">{{ $endereco->descricao }}</td>
                            <td class="px-4 py-3 text-gray-600">{{ $endereco->logradouro }}</td>
                            <td class="px-4 py-3 text-gray-600">{{ $endereco->numero }}</td>
                            <td class="px-4 py-3 text-gray-600">{{ $endereco->bairro }}</td>
                            <td class="px-4 py-3 text-gray-700">{{ $endereco->cidade->nome }}</td>
                            <td class="px-4 py-3">
                                <span class="bg-indigo-100 text-indigo-700 text-xs font-semibold px-2.5 py-1 rounded-full">
                                    {{ $endereco->cidade->estado->sigla }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-center">
                                <div class="flex items-center justify-center gap-2">

                                    {{-- Editar --}}
                                    <a href="{{ route('cliente.enderecos.editar', $endereco->id) }}"
                                       class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg text-xs font-semibold border border-indigo-200 text-indigo-700 hover:bg-indigo-50 transition-colors"
                                       title="Editar">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                                        </svg>
                                        Editar
                                    </a>

                                    {{-- Excluir --}}
                                    <form action="{{ route('cliente.enderecos.destroy', $endereco->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Excluir o endereço \'{{ addslashes($endereco->descricao) }}\'?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg text-xs font-semibold border border-red-200 text-red-600 hover:bg-red-50 transition-colors"
                                                title="Excluir">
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
                            <td colspan="8" class="text-center text-gray-400 py-12">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-10 h-10 mx-auto mb-2 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                </svg>
                                Nenhum endereço cadastrado ainda.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Paginação --}}
        @if($enderecos->hasPages())
            <div class="px-4 py-3 border-t border-gray-100 flex justify-between items-center flex-wrap gap-2">
                <p class="text-xs text-gray-500">
                    Exibindo {{ $enderecos->firstItem() ?? 0 }}–{{ $enderecos->lastItem() ?? 0 }}
                    de {{ $enderecos->total() }} endereços
                </p>
                {{ $enderecos->withQueryString()->links() }}
            </div>
        @endif
    </div>

</div>

@endsection