<x-guest-layout>

    <div class="max-w-2xl mx-auto">

        {{-- MENSAGEM DE SUCESSO --}}
        @if(session('sucesso'))
            <div class="mb-4 p-4 bg-green-100 border border-green-300 text-green-700 rounded-lg">
                {{ session('sucesso') }}
            </div>
        @endif

        {{-- TÍTULO --}}
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-gray-800">
                Editar Cidade
            </h1>

            <p class="mt-1 text-sm text-gray-500">
                Atualize as informações da cidade cadastrada na plataforma.
            </p>
        </div>

        {{-- CARD --}}
        <div class="bg-white shadow-lg rounded-xl p-6">

            <form method="POST" action="{{ route('admin.cidades.update', $cidade->id) }}">
                @csrf
                @method('PUT')

                {{-- NOME DA CIDADE --}}
                <div>

                    <x-input-label
                        for="nome"
                        :value="__('Nome da Cidade')"
                    />

                    <x-text-input
                        id="nome"
                        class="block mt-1 w-full"
                        type="text"
                        name="nome"
                        :value="old('nome', $cidade->nome)"
                        required
                        autofocus
                    />

                    <x-input-error
                        :messages="$errors->get('nome')"
                        class="mt-2"
                    />

                </div>

                {{-- ESTADO --}}
                <div class="mt-5">

                    <x-input-label
                        for="id_estado"
                        :value="__('Estado')"
                    />

                    <select
                        id="id_estado"
                        name="id_estado"
                        class="block mt-1 w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500"
                        required
                    >

                        <option value="">
                            Selecione um estado
                        </option>

                        @foreach($estados as $estado)

                            <option
                                value="{{ $estado->id }}"
                                {{ old('id_estado', $cidade->id_estado) == $estado->id ? 'selected' : '' }}
                            >
                                {{ $estado->nome }} ({{ $estado->sigla }})
                            </option>

                        @endforeach

                    </select>

                    <x-input-error
                        :messages="$errors->get('id_estado')"
                        class="mt-2"
                    />

                </div>

                {{-- BOTÕES --}}
                <div class="flex justify-end gap-3 mt-8">

                    <a
                        href="{{ route('admin.cidades.listar') }}"
                        class="px-5 py-2 bg-gray-200 text-gray-700 rounded-lg font-semibold text-sm hover:bg-gray-300 transition"
                    >
                        Cancelar
                    </a>

                    <button
                        type="submit"
                        class="px-5 py-2 bg-indigo-600 text-white rounded-lg font-semibold text-sm hover:bg-indigo-700 transition"
                    >
                        Salvar Alterações
                    </button>

                </div>

            </form>

        </div>

    </div>

</x-guest-layout>