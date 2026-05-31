<x-guest-layout>

    <div class="max-w-4xl mx-auto">

        {{-- MENSAGEM DE SUCESSO --}}
        @if(session('sucesso'))
            <div class="mb-4 p-4 bg-green-100 border border-green-300 text-green-700 rounded-lg">
                {{ session('sucesso') }}
            </div>
        @endif

        {{-- TÍTULO --}}
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-gray-800">
                Editar Usuário
            </h1>

            <p class="mt-1 text-sm text-gray-500">
                Atualize as informações do usuário cadastrado na plataforma NetCurso.
            </p>
        </div>

        {{-- CARD --}}
        <div class="bg-white shadow-lg rounded-xl p-6">

            <form method="POST" action="{{ route('admin.usuarios.update', $usuario->id) }}">
                @csrf
                @method('PUT')

                {{-- DADOS PESSOAIS --}}
                <div>

                    <h2 class="text-lg font-semibold text-gray-800 mb-4">
                        Dados Pessoais
                    </h2>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                        {{-- NOME --}}
                        <div>
                            <x-input-label for="name" :value="__('Nome Completo')" />

                            <x-text-input
                                id="name"
                                class="block mt-1 w-full"
                                type="text"
                                name="name"
                                :value="old('name', $usuario->name)"
                                required
                                autofocus
                            />

                            <x-input-error :messages="$errors->get('name')" class="mt-2" />
                        </div>

                        {{-- CPF --}}
                        <div>
                            <x-input-label for="cpf" :value="__('CPF')" />

                            <x-text-input
                                id="cpf"
                                class="block mt-1 w-full"
                                type="text"
                                name="cpf"
                                :value="old('cpf', $usuario->cpf)"
                                required
                            />

                            <x-input-error :messages="$errors->get('cpf')" class="mt-2" />
                        </div>

                        {{-- RG --}}
                        <div>
                            <x-input-label for="rg" :value="__('RG')" />

                            <x-text-input
                                id="rg"
                                class="block mt-1 w-full"
                                type="text"
                                name="rg"
                                :value="old('rg', $usuario->rg)"
                            />

                            <x-input-error :messages="$errors->get('rg')" class="mt-2" />
                        </div>

                        {{-- DATA NASCIMENTO --}}
                        <div>
                            <x-input-label for="data_nascimento" :value="__('Data de Nascimento')" />

                            <x-text-input
                                id="data_nascimento"
                                class="block mt-1 w-full"
                                type="date"
                                name="data_nascimento"
                                :value="old('data_nascimento', $usuario->data_nascimento)"
                                required
                            />

                            <x-input-error :messages="$errors->get('data_nascimento')" class="mt-2" />
                        </div>

                        {{-- TELEFONE --}}
                        <div>
                            <x-input-label for="telefone" :value="__('Telefone')" />

                            <x-text-input
                                id="telefone"
                                class="block mt-1 w-full"
                                type="text"
                                name="telefone"
                                :value="old('telefone', $usuario->telefone)"
                            />

                            <x-input-error :messages="$errors->get('telefone')" class="mt-2" />
                        </div>

                        {{-- NÍVEL DE ACESSO --}}
                        <div>
                            <x-input-label for="id_nivel_acesso" :value="__('Nível de Acesso')" />

                            <select
                                id="id_nivel_acesso"
                                name="id_nivel_acesso"
                                class="block mt-1 w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500"
                            >

                                <option value="">
                                    Selecione um nível
                                </option>

                                @foreach($niveis as $nivel)

                                    <option
                                        value="{{ $nivel->id }}"
                                        {{ old('id_nivel_acesso', $usuario->id_nivel_acesso) == $nivel->id ? 'selected' : '' }}
                                    >
                                        {{ $nivel->nome }}
                                    </option>

                                @endforeach

                            </select>

                            <x-input-error :messages="$errors->get('id_nivel_acesso')" class="mt-2" />
                        </div>

                    </div>

                </div>

                {{-- DADOS DE ACESSO --}}
                <div class="mt-8 border-t pt-6">

                    <h2 class="text-lg font-semibold text-gray-800 mb-4">
                        Dados de Acesso
                    </h2>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                        {{-- EMAIL --}}
                        <div>
                            <x-input-label for="email" :value="__('Email')" />

                            <x-text-input
                                id="email"
                                class="block mt-1 w-full"
                                type="email"
                                name="email"
                                :value="old('email', $usuario->email)"
                                required
                            />

                            <x-input-error :messages="$errors->get('email')" class="mt-2" />
                        </div>

                        <div></div>

                        {{-- NOVA SENHA --}}
                        <div>
                            <x-input-label for="password" :value="__('Nova Senha')" />

                            <x-text-input
                                id="password"
                                class="block mt-1 w-full"
                                type="password"
                                name="password"
                                placeholder="Preencha apenas se desejar alterar a senha"
                            />

                            <x-input-error :messages="$errors->get('password')" class="mt-2" />
                        </div>

                        {{-- CONFIRMAR NOVA SENHA --}}
                        <div>
                            <x-input-label
                                for="password_confirmation"
                                :value="__('Confirmar Nova Senha')"
                            />

                            <x-text-input
                                id="password_confirmation"
                                class="block mt-1 w-full"
                                type="password"
                                name="password_confirmation"
                                placeholder="Confirme a nova senha"
                            />

                            <x-input-error
                                :messages="$errors->get('password_confirmation')"
                                class="mt-2"
                            />
                        </div>

                    </div>

                </div>

                {{-- BOTÕES --}}
                <div class="flex justify-end gap-3 mt-8">

                    <a
                        href="{{ route('admin.usuarios.listar') }}"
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