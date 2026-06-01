{{-- resources/views/admin/categorias_produto/criar.blade.php --}}

@extends('admin.layouts.app')

@section('title', 'NetCurso — Nova Categoria de Produto')

@section('content')

<div class="max-w-4xl mx-auto px-6 py-8">

    {{-- Cabeçalho --}}
    <div class="flex items-center gap-3 mb-6">
        <a href="{{ route('admin.categorias_produto.listar') }}"
           class="text-gray-400 hover:text-indigo-600 transition-colors">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
            </svg>
        </a>
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Nova Categoria de Produto</h1>
            <p class="text-sm text-gray-500 mt-0.5">Cadastre uma nova categoria ou subcategoria de cursos.</p>
        </div>
    </div>

    {{-- Erros --}}
    @if($errors->any())
        <div class="bg-red-50 border border-red-200 text-red-800 rounded-xl px-4 py-3 mb-6 flex items-center gap-2">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-red-500 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            {{ $errors->first() }}
        </div>
    @endif

    {{-- Card do formulário --}}
    <div class="bg-white rounded-2xl shadow-md overflow-hidden">

        <div class="bg-indigo-900 px-6 py-4">
            <h2 class="text-white font-semibold text-base flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-indigo-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                </svg>
                Dados da Categoria
            </h2>
        </div>

        <div class="p-6">
            <form method="POST" action="{{ route('admin.categorias_produto.store') }}" class="space-y-5">
                @csrf

                {{-- Nome --}}
                <div>
                    <label for="nome" class="block text-sm font-semibold text-gray-700 mb-1">
                        Nome da Categoria <span class="text-red-500">*</span>
                    </label>
                    <input type="text" id="nome" name="nome" value="{{ old('nome') }}" required autofocus
                           placeholder="Ex: Programação, Design, Marketing..."
                           class="w-full rounded-xl border border-gray-300 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition @error('nome') border-red-400 @enderror">
                    @error('nome') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                {{-- Categoria Pai --}}
                <div>
                    <label for="id_categoria_pai" class="block text-sm font-semibold text-gray-700 mb-1">
                        Categoria Pai
                        <span class="text-gray-400 font-normal">(opcional — preencha apenas se for subcategoria)</span>
                    </label>
                    <select id="id_categoria_pai" name="id_categoria_pai"
                            class="w-full rounded-xl border border-gray-300 px-4 py-2.5 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition @error('id_categoria_pai') border-red-400 @enderror">
                        <option value="">Categoria Principal (sem pai)</option>
                        @foreach($categorias as $categoria)
                            <option value="{{ $categoria->id }}" {{ old('id_categoria_pai') == $categoria->id ? 'selected' : '' }}>
                                {{ $categoria->nome }}
                            </option>
                        @endforeach
                    </select>
                    @error('id_categoria_pai') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                {{-- Botões --}}
                <div class="flex justify-end gap-3 pt-2">
                    <a href="{{ route('admin.categorias_produto.listar') }}"
                       class="px-5 py-2.5 rounded-xl text-sm font-semibold border border-gray-300 text-gray-600 hover:bg-gray-50 transition-colors">
                        Cancelar
                    </a>
                    <button type="submit"
                            class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl text-sm font-semibold bg-indigo-600 text-white hover:bg-indigo-700 transition-colors shadow-sm">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                        Salvar Categoria
                    </button>
                </div>

            </form>
        </div>
    </div>

</div>

@endsection