<x-guest-layout>

    @if(session('sucesso'))
        <div style="background:#d1fae5; padding:10px; margin-bottom:16px; border-radius:6px;">
            {{ session('sucesso') }}
        </div>
    @endif

    <form method="POST" action="{{ route('admin.usuarios.update', $usuario->id) }}">
        @csrf
        @method('PUT')

        <div>
            <x-input-label for="name" :value="__('Nome')" />
            <x-text-input
                id="name"
                class="block mt-1 w-full"
                type="text"
                name="name"
                :value="old('name', $usuario->name)"
                required
            />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <div class="mt-4">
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

        <div class="mt-4">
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

        <div class="mt-4">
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

        <div class="mt-4">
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

        <div class="mt-4">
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

        <div class="mt-4"> 
            <x-input-label for="password" :value="__('Nova Senha')" /> 
            <x-text-input id="password" class="block mt-1 w-full" type="password" name="password" placeholder="Digite apenas se quiser alterar a senha"/> 
            <x-input-error :messages="$errors->get('password')" class="mt-2" /> 
        </div> 
        <div class="mt-4"> 
            <x-input-label for="password_confirmation" :value="__('Confirmar Nova Senha')" /> 
            <x-text-input id="password_confirmation" class="block mt-1 w-full" type="password" name="password_confirmation" placeholder="Digite apenas se quiser alterar a senha" /> 
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" /> 
        </div>

        <div class="mt-4">
            <x-input-label for="id_nivel_acesso" :value="__('Nível de Acesso')" />

            <select
                id="id_nivel_acesso"
                name="id_nivel_acesso"
                class="block mt-1 w-full border-gray-300 rounded-md shadow-sm"
            >
                <option value="">Selecione...</option>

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

        <div class="flex items-center justify-end mt-4 gap-4">
            <a href="{{ route('admin.usuarios.listar') }}" class="inline-flex items-center px-4 py-2 bg-gray-300 border border-transparent rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-400 transition" > 
                Cancelar 
            </a>
        
            <x-primary-button>
                {{ __('Salvar Alterações') }}
            </x-primary-button>
        </div>
    </form>

</x-guest-layout>