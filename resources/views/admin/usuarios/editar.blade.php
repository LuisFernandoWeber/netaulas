{{-- resources/views/admin/usuarios/editar.blade.php --}}

@extends('admin.layouts.app')

@section('title', 'NetCurso — Editar Usuário')

@section('content')

<div class="max-w-4xl mx-auto px-6 py-8">

    {{-- Cabeçalho --}}
    <div class="flex items-center gap-3 mb-6">
        <a href="{{ route('admin.usuarios.listar') }}"
           class="text-gray-400 hover:text-indigo-600 transition-colors">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
            </svg>
        </a>
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Editar Usuário</h1>
            <p class="text-sm text-gray-500 mt-0.5">Atualize as informações do usuário cadastrado na plataforma NetCurso.</p>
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
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                </svg>
                Editando — {{ $usuario->name }}
            </h2>
        </div>

        <div class="p-6">
            <form method="POST" action="{{ route('admin.usuarios.update', $usuario->id) }}" class="space-y-6">
                @csrf
                @method('PUT')

                {{-- Dados Pessoais --}}
                <div>
                    <h3 class="text-sm font-bold text-gray-500 uppercase tracking-wide mb-4">Dados Pessoais</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                        {{-- Nome --}}
                        <div>
                            <label for="name" class="block text-sm font-semibold text-gray-700 mb-1">Nome Completo</label>
                            <input type="text" id="name" name="name" value="{{ old('name', $usuario->name) }}" required autofocus
                                   class="w-full rounded-xl border border-gray-300 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition @error('name') border-red-400 @enderror">
                            @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        {{-- CPF --}}
                        <div>
                            <label for="cpf" class="block text-sm font-semibold text-gray-700 mb-1">CPF</label>
                            <input type="text" id="cpf" name="cpf" value="{{ old('cpf', $usuario->cpf) }}" required
                                   class="w-full rounded-xl border border-gray-300 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition @error('cpf') border-red-400 @enderror">
                            @error('cpf') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        {{-- RG --}}
                        <div>
                            <label for="rg" class="block text-sm font-semibold text-gray-700 mb-1">RG <span class="text-gray-400 font-normal">(opcional)</span></label>
                            <input type="text" id="rg" name="rg" value="{{ old('rg', $usuario->rg) }}"
                                   class="w-full rounded-xl border border-gray-300 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition @error('rg') border-red-400 @enderror">
                            @error('rg') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        {{-- Data de Nascimento --}}
                        <div>
                            <label for="data_nascimento" class="block text-sm font-semibold text-gray-700 mb-1">Data de Nascimento</label>
                            <input type="date" id="data_nascimento" name="data_nascimento" value="{{ old('data_nascimento', $usuario->data_nascimento) }}" required
                                   class="w-full rounded-xl border border-gray-300 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition @error('data_nascimento') border-red-400 @enderror">
                            @error('data_nascimento') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        {{-- Telefone --}}
                        <div>
                            <label for="telefone" class="block text-sm font-semibold text-gray-700 mb-1">Telefone <span class="text-gray-400 font-normal">(opcional)</span></label>
                            <input type="text" id="telefone" name="telefone" value="{{ old('telefone', $usuario->telefone) }}"
                                   class="w-full rounded-xl border border-gray-300 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition @error('telefone') border-red-400 @enderror">
                            @error('telefone') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        {{-- Nível de Acesso --}}
                        <div>
                            <label for="id_nivel_acesso" class="block text-sm font-semibold text-gray-700 mb-1">Nível de Acesso</label>
                            <select id="id_nivel_acesso" name="id_nivel_acesso" required
                                    class="w-full rounded-xl border border-gray-300 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition bg-white @error('id_nivel_acesso') border-red-400 @enderror">
                                <option value="">Selecione um nível</option>
                                @foreach($niveis as $nivel)
                                    <option value="{{ $nivel->id }}"
                                        {{ old('id_nivel_acesso', $usuario->id_nivel_acesso) == $nivel->id ? 'selected' : '' }}>
                                        {{ $nivel->nome }}
                                    </option>
                                @endforeach
                            </select>
                            @error('id_nivel_acesso') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                    </div>
                </div>

                {{-- Dados de Acesso --}}
                <div class="border-t border-gray-100 pt-6">
                    <h3 class="text-sm font-bold text-gray-500 uppercase tracking-wide mb-4">Dados de Acesso</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                        {{-- Email --}}
                        <div class="md:col-span-2 md:w-1/2">
                            <label for="email" class="block text-sm font-semibold text-gray-700 mb-1">Email</label>
                            <input type="email" id="email" name="email" value="{{ old('email', $usuario->email) }}" required
                                   class="w-full rounded-xl border border-gray-300 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition @error('email') border-red-400 @enderror">
                            @error('email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        {{-- Nova Senha --}}
                        <div>
                            <label for="password" class="block text-sm font-semibold text-gray-700 mb-1">
                                Nova Senha <span class="text-gray-400 font-normal">(opcional)</span>
                            </label>
                            <input type="password" id="password" name="password"
                                   placeholder="Preencha apenas se desejar alterar"
                                   class="w-full rounded-xl border border-gray-300 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition @error('password') border-red-400 @enderror">
                            @error('password') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        {{-- Confirmar Nova Senha --}}
                        <div>
                            <label for="password_confirmation" class="block text-sm font-semibold text-gray-700 mb-1">Confirmar Nova Senha</label>
                            <input type="password" id="password_confirmation" name="password_confirmation"
                                   placeholder="Confirme a nova senha"
                                   class="w-full rounded-xl border border-gray-300 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition">
                        </div>

                    </div>
                </div>

                {{-- Botões --}}
                <div class="flex justify-end gap-3 pt-2">
                    <a href="{{ route('admin.usuarios.listar') }}"
                       class="px-5 py-2.5 rounded-xl text-sm font-semibold border border-gray-300 text-gray-600 hover:bg-gray-50 transition-colors">
                        Cancelar
                    </a>
                    <button type="submit"
                            class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl text-sm font-semibold bg-indigo-600 text-white hover:bg-indigo-700 transition-colors shadow-sm">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                        Salvar Alterações
                    </button>
                </div>

            </form>
        </div>
    </div>

</div>

@endsection