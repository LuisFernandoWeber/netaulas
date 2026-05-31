<x-guest-layout>

    @if(session('sucesso'))
        <div style="background:#d1fae5; padding:10px; margin-bottom:16px; border-radius:6px;">
            {{ session('sucesso') }}
        </div>
    @endif

    <form method="POST" action="{{ route('admin.cidades.update', $cidade->id) }}">
        @csrf
        @method('PUT')

        {{-- NOME DA CIDADE --}}
        <div>

            <x-input-label for="nome" :value="__('Nome da Cidade')" />

            <x-text-input
                id="nome"
                class="block mt-1 w-full"
                type="text"
                name="nome"
                :value="old('nome', $cidade->nome)"
                required
            />

            <x-input-error :messages="$errors->get('nome')" class="mt-2" />

        </div>


        {{-- ESTADO --}}
        <div class="mt-4">

            <x-input-label for="id_estado" :value="__('Estado')" />

            <select
                id="id_estado"
                name="id_estado"
                class="block mt-1 w-full border-gray-300 rounded-md shadow-sm"
                required
            >

                <option value="">Selecione...</option>

                @foreach($estados as $estado)

                    <option
                        value="{{ $estado->id }}"
                        {{ old('id_estado', $cidade->id_estado) == $estado->id ? 'selected' : '' }}
                    >
                        {{ $estado->nome }} ({{ $estado->sigla }})
                    </option>

                @endforeach

            </select>

            <x-input-error :messages="$errors->get('id_estado')" class="mt-2" />

        </div>


        {{-- BOTÕES --}}
        <div class="flex items-center justify-end mt-4 gap-4">

            {{-- CANCELAR --}}
            <a
                href="{{ route('admin.cidades.listar') }}"
                class="inline-flex items-center px-4 py-2 bg-gray-300 border border-transparent rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-400 transition"
            >
                Cancelar
            </a>


            {{-- SALVAR --}}
            <x-primary-button>
                {{ __('Salvar Alterações') }}
            </x-primary-button>

        </div>

    </form>

</x-guest-layout>