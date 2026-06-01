{{-- resources/views/cliente/enderecos/criar.blade.php --}}

@extends('cliente.layouts.app')

@section('title', 'NetCurso — Novo Endereço')

@section('content')

<div class="max-w-2xl mx-auto px-6 py-8">

    {{-- Cabeçalho --}}
    <div class="flex items-center gap-3 mb-6">
        <a href="{{ route('cliente.enderecos.listar') }}"
           class="text-gray-400 hover:text-indigo-600 transition-colors">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
            </svg>
        </a>
        <h1 class="text-2xl font-bold text-gray-800">Novo Endereço</h1>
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
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                Cadastrar Endereço
            </h2>
        </div>

        <div class="p-6">
            <form method="POST" action="{{ route('cliente.enderecos.store') }}" class="space-y-5">
                @csrf

                {{-- Descrição --}}
                <div>
                    <label for="descricao" class="block text-sm font-semibold text-gray-700 mb-1">Descrição</label>
                    <input type="text" id="descricao" name="descricao"
                           value="{{ old('descricao') }}"
                           placeholder="Ex: Casa, Trabalho, Apartamento..."
                           class="w-full rounded-xl border border-gray-300 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition @error('descricao') border-red-400 @enderror"
                           required>
                    @error('descricao')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Logradouro --}}
                <div>
                    <label for="logradouro" class="block text-sm font-semibold text-gray-700 mb-1">Logradouro</label>
                    <input type="text" id="logradouro" name="logradouro"
                           value="{{ old('logradouro') }}"
                           placeholder="Rua, Avenida, Travessa..."
                           class="w-full rounded-xl border border-gray-300 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition @error('logradouro') border-red-400 @enderror"
                           required>
                    @error('logradouro')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Número + Bairro --}}
                <div class="grid grid-cols-5 gap-4">
                    <div class="col-span-2">
                        <label for="numero" class="block text-sm font-semibold text-gray-700 mb-1">Número</label>
                        <input type="text" id="numero" name="numero"
                               value="{{ old('numero') }}"
                               class="w-full rounded-xl border border-gray-300 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition @error('numero') border-red-400 @enderror"
                               required>
                        @error('numero')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="col-span-3">
                        <label for="bairro" class="block text-sm font-semibold text-gray-700 mb-1">Bairro</label>
                        <input type="text" id="bairro" name="bairro"
                               value="{{ old('bairro') }}"
                               class="w-full rounded-xl border border-gray-300 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition @error('bairro') border-red-400 @enderror"
                               required>
                        @error('bairro')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                {{-- Estado --}}
                <div>
                    <label for="id_estado" class="block text-sm font-semibold text-gray-700 mb-1">Estado</label>
                    <select id="id_estado"
                            class="w-full rounded-xl border border-gray-300 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition bg-white"
                            required>
                        <option value="">Selecione um estado...</option>
                        @foreach($estados as $estado)
                            <option value="{{ $estado->id }}">
                                {{ $estado->nome }} ({{ $estado->sigla }})
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Cidade --}}
                <div>
                    <label for="id_cidade" class="block text-sm font-semibold text-gray-700 mb-1">Cidade</label>
                    <select id="id_cidade" name="id_cidade"
                            class="w-full rounded-xl border border-gray-300 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition bg-white @error('id_cidade') border-red-400 @enderror"
                            required>
                        <option value="">Primeiro selecione um estado</option>
                    </select>
                    @error('id_cidade')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Botões --}}
                <div class="flex justify-end gap-3 pt-2">
                    <a href="{{ route('cliente.enderecos.listar') }}"
                       class="px-5 py-2.5 rounded-xl text-sm font-semibold border border-gray-300 text-gray-600 hover:bg-gray-50 transition-colors">
                        Cancelar
                    </a>
                    <button type="submit"
                            class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl text-sm font-semibold bg-indigo-600 text-white hover:bg-indigo-700 transition-colors shadow-sm">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                        Salvar Endereço
                    </button>
                </div>

            </form>
        </div>
    </div>

</div>

@endsection

@push('scripts')
<script>
    const estadoSelect = document.getElementById('id_estado');
    const cidadeSelect = document.getElementById('id_cidade');

    estadoSelect.addEventListener('change', async function () {
        const estadoId = this.value;
        cidadeSelect.innerHTML = '<option value="">Carregando cidades...</option>';

        if (!estadoId) {
            cidadeSelect.innerHTML = '<option value="">Primeiro selecione um estado</option>';
            return;
        }

        const response = await fetch(`/cliente/buscar-cidades/${estadoId}`);
        const cidades = await response.json();

        cidadeSelect.innerHTML = '<option value="">Selecione uma cidade...</option>';
        cidades.forEach(cidade => {
            cidadeSelect.innerHTML += `<option value="${cidade.id}">${cidade.nome}</option>`;
        });
    });
</script>
@endpush