@extends('admin.layouts.app')

@section('title', 'NetCurso — Configurações')

@section('content')

<div class="max-w-7xl mx-auto px-6 py-8">

    <div class="bg-gradient-to-r from-indigo-900 to-indigo-700 rounded-2xl p-8 mb-8 text-white shadow-lg">
        <h1 class="text-4xl font-bold">
            Configurações
        </h1>

        <p class="text-indigo-100 mt-2">
            Configure os dados de integração com o Caçapay.
        </p>
    </div>

    @if(session('success'))
        <div class="bg-green-100 border border-green-300 text-green-700 px-4 py-3 rounded-xl mb-6">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white rounded-2xl shadow-md p-8">

        <h2 class="text-2xl font-bold text-gray-800 mb-2">
            Integração com Caçapay
        </h2>

        <p class="text-gray-500 mb-6">
            Informe a URL da API REST e o token de acesso fornecido pelo sistema Caçapay.
        </p>

        <form method="POST" action="{{ route('admin.configuracoes.update') }}" class="space-y-6">
            @csrf
            @method('PUT')

            <div>
                <label for="cacapay_url" class="block text-sm font-semibold text-gray-700 mb-2">
                    URL da API do Caçapay
                </label>

                <input
                    type="url"
                    id="cacapay_url"
                    name="cacapay_url"
                    value="{{ old('cacapay_url', $cacapay_url) }}"
                    placeholder="Ex: http://127.0.0.1:8001/api"
                    class="w-full rounded-xl border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                >

                @error('cacapay_url')
                    <p class="text-red-600 text-sm mt-2">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="cacapay_token" class="block text-sm font-semibold text-gray-700 mb-2">
                    Token de acesso do Caçapay
                </label>

                <input
                    type="text"
                    id="cacapay_token"
                    name="cacapay_token"
                    value="{{ old('cacapay_token', $cacapay_token) }}"
                    placeholder="Token fornecido pelo Caçapay"
                    class="w-full rounded-xl border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                >

                @error('cacapay_token')
                    <p class="text-red-600 text-sm mt-2">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex justify-end gap-3 pt-4 border-t border-gray-100">
                <a
                    href="{{ route('admin.admin_pagina') }}"
                    class="px-6 py-3 rounded-xl bg-gray-100 text-gray-700 font-semibold hover:bg-gray-200 transition"
                >
                    Cancelar
                </a>

                <button
                    type="submit"
                    class="px-6 py-3 rounded-xl bg-indigo-600 text-white font-semibold hover:bg-indigo-700 transition shadow-md"
                >
                    Salvar configurações
                </button>
            </div>
        </form>

    </div>

</div>

@endsection