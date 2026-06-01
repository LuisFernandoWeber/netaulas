{{-- resources/views/cliente/enderecos/editar.blade.php --}}

@extends('cliente.layouts.app')

@section('title', 'NetCurso — Editar Endereço')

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
        <h1 class="text-2xl font-bold text-gray-800">Editar Endereço</h1>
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
                Editar Endereço — {{ $endereco->descricao }}
            </h2>
        </div>

        <div class="p-6">
            <form method="POST" action="{{ route('cliente.enderecos.update', $endereco->id) }}" class="space-y-5">
                @csrf
                @method('PUT')

                {{-- Descrição --}}
                <div>
                    <label for="descricao" class="block text-sm font-semibold text-gray-700 mb-1">Descrição</label>
                    <input type="text" id="descricao" name="descricao"
                           value="{{ old('descricao', $endereco->descricao) }}"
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
                           value="{{ old('logradouro', $endereco->logradouro) }}"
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
                               value="{{ old('numero', $endereco->numero) }}"
                               class="w-full rounded-xl border border-gray-300 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition @error('numero') border-red-400 @enderror"
                               required>
                        @error('numero')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="col-span-3">
                        <label for="bairro" class="block text-sm font-semibold text-gray-700 mb-1">Bairro</label>
                        <input type="text" id="bairro" name="bairro"
                               value="{{ old('bairro', $endereco->bairro) }}"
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
                            <option value="{{ $estado->id }}"
                                {{ $endereco->cidade->id_estado == $estado->id ? 'selected' : '' }}>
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
                        {{-- Mantém a cidade atual até o JS carregar o estado --}}
                        <option value="{{ $endereco->cidade->id }}" selected>
                            {{ $endereco->cidade->nome }}
                        </option>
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
                        Salvar Alterações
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
    const cidadeAtualId = {{ $endereco->cidade->id }};

    // Carrega as cidades do estado já selecionado ao abrir a página
    async function carregarCidades(estadoId, selecionarId = null) {
        if (!estadoId) return;

        cidadeSelect.innerHTML = '<option value="">Carregando cidades...</option>';

        const response = await fetch(`/cliente/buscar-cidades/${estadoId}`);
        const cidades = await response.json();

        cidadeSelect.innerHTML = '<option value="">Selecione uma cidade...</option>';
        cidades.forEach(cidade => {
            const selected = cidade.id === selecionarId ? 'selected' : '';
            cidadeSelect.innerHTML += `<option value="${cidade.id}" ${selected}>${cidade.nome}</option>`;
        });
    }

    // Ao carregar a página, já popula o select com as cidades do estado atual
    const estadoInicial = estadoSelect.value;
    if (estadoInicial) {
        carregarCidades(estadoInicial, cidadeAtualId);
    }

    // Ao trocar o estado
    estadoSelect.addEventListener('change', function () {
        carregarCidades(this.value);
    });
</script>
@endpush