{{-- resources/views/admin/cidades/criar.blade.php --}}

@extends('admin.layouts.app')

@section('title', 'NetCurso — Cadastrar Cidade')

@section('content')

<div class="max-w-4xl mx-auto px-6 py-8">

    {{-- Cabeçalho --}}
    <div class="flex items-center gap-3 mb-6">
        <a href="{{ route('admin.cidades.listar') }}"
           class="text-gray-400 hover:text-indigo-600 transition-colors">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
            </svg>
        </a>
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Cadastrar Cidade</h1>
            <p class="text-sm text-gray-500 mt-0.5">Adicione uma cidade para utilização nos cadastros da plataforma.</p>
        </div>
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

    {{-- Card do formulário --}}
    <div class="bg-white rounded-2xl shadow-md overflow-hidden">

        <div class="bg-indigo-900 px-6 py-4">
            <h2 class="text-white font-semibold text-base flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-indigo-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
                Dados da Cidade
            </h2>
        </div>

        <div class="p-6">
            <form method="POST" action="{{ route('admin.cidades.store') }}" class="space-y-6">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                    {{-- Nome --}}
                    <div>
                        <label for="nome" class="block text-sm font-semibold text-gray-700 mb-1">Nome da Cidade</label>
                        <input type="text" id="nome" name="nome" value="{{ old('nome') }}" required autofocus
                               class="w-full rounded-xl border border-gray-300 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition @error('nome') border-red-400 @enderror">
                        @error('nome') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    {{-- Estado --}}
                    <div>
                        <label for="id_estado" class="block text-sm font-semibold text-gray-700 mb-1">Estado</label>
                        <select id="id_estado" name="id_estado" required
                                class="w-full rounded-xl border border-gray-300 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition bg-white @error('id_estado') border-red-400 @enderror">
                            <option value="">Selecione um estado</option>
                            @foreach($estados as $estado)
                                <option value="{{ $estado->id }}" {{ old('id_estado') == $estado->id ? 'selected' : '' }}>
                                    {{ $estado->nome }} ({{ $estado->sigla }})
                                </option>
                            @endforeach
                        </select>
                        @error('id_estado') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                </div>

                {{-- Botões --}}
                <div class="flex justify-end gap-3 pt-2">
                    <a href="{{ route('admin.cidades.listar') }}"
                       class="px-5 py-2.5 rounded-xl text-sm font-semibold border border-gray-300 text-gray-600 hover:bg-gray-50 transition-colors">
                        Cancelar
                    </a>
                    <button type="submit"
                            class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl text-sm font-semibold bg-indigo-600 text-white hover:bg-indigo-700 transition-colors shadow-sm">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                        Salvar Cidade
                    </button>
                </div>

            </form>
        </div>
    </div>

</div>

@endsection