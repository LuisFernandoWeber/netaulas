@extends('cliente.layouts.app')

@section('title', 'NetCurso — Finalizar Compra')

@section('content')

<div class="max-w-5xl mx-auto px-6 py-8">

    {{-- Breadcrumb --}}
    <nav class="flex items-center gap-2 text-sm text-gray-500 mb-6">
        <a href="{{ route('cliente.carrinho.index') }}" class="hover:text-indigo-600 transition-colors">Carrinho</a>
        <span class="text-gray-300">/</span>
        <span class="text-gray-800 font-medium">Finalizar Compra</span>
    </nav>

    <h1 class="text-2xl font-bold text-gray-800 mb-6 flex items-center gap-2">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
        </svg>
        Finalizar Compra
    </h1>

    @if(session('erro'))
        <div class="bg-red-50 border border-red-200 text-red-800 rounded-xl px-4 py-3 mb-6">
            {{ session('erro') }}
        </div>
    @endif

    @if(session('success'))
        <div class="bg-green-50 border border-green-200 text-green-800 rounded-xl px-4 py-3 mb-6">
            {{ session('success') }}
        </div>
    @endif

    {{-- Aviso cursos repetidos --}}
    @if($cursosRepetidos->isNotEmpty())
        <div class="bg-yellow-50 border border-yellow-200 text-yellow-800 rounded-xl px-4 py-3 mb-6">
            <p class="font-semibold mb-1">Atenção! Os seguintes cursos já foram comprados por você:</p>
            <ul class="list-disc list-inside text-sm mb-2">
                @foreach($cursosRepetidos as $nome)
                    <li>{{ $nome }}</li>
                @endforeach
            </ul>
            <a href="{{ route('cliente.carrinho.index') }}" class="text-yellow-700 underline text-sm font-semibold">
                Voltar ao carrinho para removê-los.
            </a>
        </div>
    @endif

    @if($errors->any())
        <div class="bg-red-50 border border-red-200 text-red-800 rounded-xl px-4 py-3 mb-6">
            {{ $errors->first() }}
        </div>
    @endif

    <form action="{{ route('cliente.vendas.finalizar') }}" method="POST" id="formCheckout">
        @csrf

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

            {{-- COLUNA PRINCIPAL --}}
            <div class="lg:col-span-2 space-y-6">

                {{-- Endereços --}}
                <div class="bg-white rounded-2xl shadow-md overflow-hidden">
                    <div class="bg-indigo-900 px-6 py-4">
                        <h2 class="text-white font-semibold text-base flex items-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-indigo-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            Endereço de Entrega
                        </h2>
                    </div>

                    <div class="p-6 space-y-3">
                        @foreach($enderecos as $endereco)
                            <label for="end_{{ $endereco->id }}"
                                   class="card-endereco flex items-start gap-4 p-4 rounded-xl border-2 border-gray-200 cursor-pointer hover:border-indigo-400 hover:bg-indigo-50 transition-all duration-150"
                                   onclick="selecionarEndereco(this)">

                                <div class="check-icon mt-0.5 w-6 h-6 rounded-full border-2 border-gray-300 flex items-center justify-center shrink-0 transition-all duration-150">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 text-white hidden check-svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" />
                                    </svg>
                                </div>

                                <div class="flex-1">
                                    <p class="font-semibold text-gray-800 text-sm">{{ $endereco->descricao }}</p>
                                    <p class="text-gray-500 text-xs mt-0.5">
                                        {{ $endereco->logradouro }}, {{ $endereco->numero }} — {{ $endereco->bairro }}<br>
                                        {{ $endereco->cidade->nome }} / {{ $endereco->cidade->estado->sigla }}
                                    </p>
                                </div>

                                <input type="radio"
                                       name="id_endereco"
                                       id="end_{{ $endereco->id }}"
                                       value="{{ $endereco->id }}"
                                       class="hidden"
                                       {{ old('id_endereco') == $endereco->id ? 'checked' : '' }}>
                            </label>
                        @endforeach

                        <a href="{{ route('cliente.enderecos.create') }}"
                           class="inline-flex items-center gap-1.5 text-sm text-indigo-600 font-semibold hover:text-indigo-800 transition-colors mt-1">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                            </svg>
                            Cadastrar novo endereço
                        </a>
                    </div>
                </div>

                {{-- Itens do pedido --}}
                <div class="bg-white rounded-2xl shadow-md overflow-hidden">
                    <div class="bg-indigo-900 px-6 py-4">
                        <h2 class="text-white font-semibold text-base flex items-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-indigo-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                            </svg>
                            Itens do Pedido
                        </h2>
                    </div>

                    <div class="p-6 space-y-3">
                        @foreach($carrinho as $item)
                            <div class="flex items-center gap-3">
                                @if($item['capa'])
                                    <img src="{{ asset('storage/' . $item['capa']) }}"
                                         alt="{{ $item['nome'] }}"
                                         class="w-11 h-11 rounded-xl object-cover shrink-0">
                                @else
                                    <div class="w-11 h-11 rounded-xl bg-gradient-to-br from-indigo-200 to-indigo-400 flex items-center justify-center text-white shrink-0">▶</div>
                                @endif
                                <div class="flex-1 min-w-0">
                                    <p class="font-semibold text-gray-800 text-sm truncate">{{ $item['nome'] }}</p>
                                    <p class="text-gray-400 text-xs">{{ $item['quantidade'] }}x R$ {{ number_format($item['preco'], 2, ',', '.') }}</p>
                                </div>
                                <span class="font-bold text-indigo-700 text-sm shrink-0">
                                    R$ {{ number_format($item['preco'] * $item['quantidade'], 2, ',', '.') }}
                                </span>
                            </div>
                        @endforeach
                    </div>
                </div>

            </div>

            {{-- RESUMO LATERAL --}}
            <div class="lg:col-span-1">
                <div class="bg-white rounded-2xl shadow-md p-6 sticky top-20">

                    <h2 class="font-bold text-gray-800 text-base mb-4">Resumo do Pedido</h2>

                    <div class="flex justify-between text-sm text-gray-500 mb-2">
                        <span>Subtotal ({{ collect($carrinho)->sum('quantidade') }} item{{ collect($carrinho)->sum('quantidade') != 1 ? 's' : '' }})</span>
                        <span>R$ {{ number_format($total, 2, ',', '.') }}</span>
                    </div>

                    <hr class="my-3 border-gray-100">

                    <div class="flex justify-between font-extrabold text-gray-900 mb-6">
                        <span>Total</span>
                        <span class="text-indigo-700 text-lg">R$ {{ number_format($total, 2, ',', '.') }}</span>
                    </div>

                    <button type="submit"
                            id="btnFinalizar"
                            disabled
                            class="w-full bg-indigo-600 text-white py-3 rounded-xl font-bold transition-colors shadow-sm flex items-center justify-center gap-2 disabled:opacity-50 disabled:cursor-not-allowed hover:bg-indigo-700">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                        </svg>
                        Confirmar Compra
                    </button>

                    <p id="avisoEndereco" class="text-xs text-gray-400 text-center mt-2">
                        Selecione um endereço de entrega para continuar.
                    </p>

                    <a href="{{ route('cliente.carrinho.index') }}"
                       class="w-full mt-3 border border-gray-300 text-gray-600 py-2.5 rounded-xl font-semibold hover:bg-gray-50 transition-colors flex items-center justify-center gap-2 text-sm">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                        </svg>
                        Voltar ao Carrinho
                    </a>

                </div>
            </div>

        </div>
    </form>

</div>

@endsection

@push('scripts')
<script>
    function selecionarEndereco(label) {
        document.querySelectorAll('.card-endereco').forEach(c => {
            c.classList.remove('border-indigo-600', 'bg-indigo-50');
            c.classList.add('border-gray-200');
            c.querySelector('.check-icon').classList.remove('bg-indigo-600', 'border-indigo-600');
            c.querySelector('.check-icon').classList.add('border-gray-300');
            c.querySelector('.check-svg').classList.add('hidden');
        });

        label.classList.add('border-indigo-600', 'bg-indigo-50');
        label.classList.remove('border-gray-200');
        label.querySelector('.check-icon').classList.add('bg-indigo-600', 'border-indigo-600');
        label.querySelector('.check-icon').classList.remove('border-gray-300');
        label.querySelector('.check-svg').classList.remove('hidden');
        label.querySelector('input[type=radio]').checked = true;

        document.getElementById('btnFinalizar').disabled = false;
        document.getElementById('avisoEndereco').style.display = 'none';
    }

    document.addEventListener('DOMContentLoaded', () => {
        const marcado = document.querySelector('input[type=radio]:checked');
        if (marcado) {
            selecionarEndereco(marcado.closest('.card-endereco'));
        }
    });
</script>
@endpush