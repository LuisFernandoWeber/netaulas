@extends('admin.layouts.app')

@section('title', 'NetCurso — Painel Administrativo')

@section('content')

<div class="max-w-7xl mx-auto px-6 py-8">

    <!-- Titulo -->
    <div class="bg-gradient-to-r from-indigo-900 to-indigo-700 rounded-2xl p-8 mb-8 text-white shadow-lg">
        <h1 class="text-4xl font-bold">
            Painel Administrativo
        </h1>

        <p class="text-indigo-100 mt-2">
            Gerencie usuários, categorias, cursos e cidades da plataforma NetCurso.
        </p>
    </div>

    <!-- Dados de quantiedade -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <div class="bg-white rounded-2xl shadow-md p-6 border-l-4 border-indigo-600">
            <p class="text-gray-500 text-sm">Usuários cadastrados</p>
            <h2 class="text-4xl font-bold text-indigo-700 mt-2">{{ $totalUsuarios }}</h2>
        </div>

        <div class="bg-white rounded-2xl shadow-md p-6 border-l-4 border-purple-600">
            <p class="text-gray-500 text-sm">Categorias cadastradas</p>
            <h2 class="text-4xl font-bold text-purple-600 mt-2">{{ $totalCategorias }}</h2>
        </div>

        <div class="bg-white rounded-2xl shadow-md p-6 border-l-4 border-green-600">
            <p class="text-gray-500 text-sm">Cursos disponíveis</p>
            <h2 class="text-4xl font-bold text-green-600 mt-2">{{ $totalCursos }}</h2>
        </div>

        <div class="bg-white rounded-2xl shadow-md p-6 border-l-4 border-orange-500">
            <p class="text-gray-500 text-sm">Cidades cadastradas</p>
            <h2 class="text-4xl font-bold text-orange-500 mt-2">{{ $totalCidades }}</h2>
        </div>

        <div class="bg-white rounded-2xl shadow-md p-6 border-l-4 border-blue-500">
            <p class="text-gray-500 text-sm">Vendas realizadas</p>
            <h2 class="text-4xl font-bold text-blue-500 mt-2">{{ $totalVendas }}</h2>
        </div>

        <div class="bg-white rounded-2xl shadow-md p-6 border-l-4 border-red-500">
            <p class="text-gray-500 text-sm">Cursos sem estoque</p>
            <h2 class="text-4xl font-bold text-red-500 mt-2">{{ $cursosSemEstoque }}</h2>
        </div>
    </div>

    <!-- Gráfico -->     
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mt-8 mb-8">
        <!-- Categoria mais populares -->
        <div class="bg-white rounded-2xl shadow-md p-6">
            <h2 class="text-xl font-bold text-gray-800 mb-4">Categorias mais populares</h2>
            <canvas id="graficoCategoria"></canvas>
        </div>

        <!-- Receita diárioa -->
        <div class="bg-white rounded-2xl shadow-md p-6">
            <h2 class="text-xl font-bold text-gray-800 mb-4">
                Receita diária — {{ now()->translatedFormat('F Y') }}
            </h2>
            <canvas id="graficoReceita"></canvas>
        </div>
    </div>

    @push('scripts')
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script>
            // Categorias mais populares — Barras
            const ctxCat = document.getElementById('graficoCategoria').getContext('2d');
            new Chart(ctxCat, {
                type: 'bar',
                data: {
                    labels: @json($categoriasMaisPopulares->pluck('nome')),
                    datasets: [{
                        label: 'Nº de cursos',
                        data: @json($categoriasMaisPopulares->pluck('produtos_count')),
                        backgroundColor: [
                            '#6366f1', '#8b5cf6', '#22c55e', '#f97316', '#3b82f6'
                        ],
                        borderRadius: 6,
                    }]
                },
                options: {
                    responsive: true,
                    plugins: { legend: { display: false } },
                    scales: {
                        y: { beginAtZero: true, ticks: { precision: 0 } }
                    }
                }
            });

            // Receita diária — Linha
            const ctxRec = document.getElementById('graficoReceita').getContext('2d');
            new Chart(ctxRec, {
                type: 'line',
                data: {
                    labels: @json($receitaMensal->pluck('dia')),
                    datasets: [{
                        label: 'Receita (R$)',
                        data: @json($receitaMensal->pluck('total')),
                        borderColor: '#6366f1',
                        backgroundColor: 'rgba(99, 102, 241, 0.1)',
                        fill: true,
                        tension: 0.4,
                        pointRadius: 4,
                    }]
                },
                options: {
                    responsive: true,
                    plugins: { legend: { display: false } },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                callback: value => 'R$ ' + value.toLocaleString('pt-BR')
                            }
                        }
                    }
                }
            });
        </script>
    @endpush

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <!-- Gerenciamento -->
        <div class="lg:col-span-2 bg-white rounded-2xl shadow-md p-6">

            <h2 class="text-2xl font-bold text-gray-800 mb-2">
                Gerenciamento
            </h2>

            <p class="text-gray-500 mb-6">
                Acesse rapidamente os módulos administrativos do sistema.
            </p>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                <a href="{{ route('admin.usuarios.listar') }}"
                   class="group rounded-2xl border border-gray-200 p-5 hover:border-indigo-400 hover:bg-indigo-50 transition">
                    <div class="text-3xl mb-3">👥</div>
                    <h3 class="text-lg font-bold text-gray-800 group-hover:text-indigo-700">
                        Usuários
                    </h3>
                    <p class="text-sm text-gray-500 mt-1">
                        Cadastre, edite e remova usuários da plataforma.
                    </p>
                </a>

                <a href="{{ route('admin.categorias_produto.listar') }}"
                   class="group rounded-2xl border border-gray-200 p-5 hover:border-purple-400 hover:bg-purple-50 transition">
                    <div class="text-3xl mb-3">🗂️</div>
                    <h3 class="text-lg font-bold text-gray-800 group-hover:text-purple-700">
                        Categorias
                    </h3>
                    <p class="text-sm text-gray-500 mt-1">
                        Organize categorias principais e subcategorias.
                    </p>
                </a>

                <a href="{{ route('admin.produtos.listar') }}"
                   class="group rounded-2xl border border-gray-200 p-5 hover:border-green-400 hover:bg-green-50 transition">
                    <div class="text-3xl mb-3">📚</div>
                    <h3 class="text-lg font-bold text-gray-800 group-hover:text-green-700">
                        Cursos
                    </h3>
                    <p class="text-sm text-gray-500 mt-1">
                        Crie cursos, edite informações e gerencie fotos.
                    </p>
                </a>

                <a href="{{ route('admin.cidades.listar') }}"
                   class="group rounded-2xl border border-gray-200 p-5 hover:border-orange-400 hover:bg-orange-50 transition">
                    <div class="text-3xl mb-3">📍</div>
                    <h3 class="text-lg font-bold text-gray-800 group-hover:text-orange-600">
                        Cidades
                    </h3>
                    <p class="text-sm text-gray-500 mt-1">
                        Administre as cidades disponíveis no sistema.
                    </p>
                </a>

            </div>

        </div>

        <div class="bg-white rounded-2xl shadow-md p-6">

            <h2 class="text-2xl font-bold text-gray-800 mb-2">
                Ações Rápidas
            </h2>

            <p class="text-gray-500 mb-6">
                Atalhos para cadastros frequentes.
            </p>

            <div class="space-y-3">

                <a href="{{ route('admin.produtos.create') }}"
                   class="flex items-center justify-between rounded-xl border border-gray-200 px-4 py-3 hover:bg-green-50 hover:border-green-300 transition">
                    <span class="font-semibold text-gray-700">Criar curso</span>
                    <span>→</span>
                </a>

                <a href="{{ route('admin.categorias_produto.create') }}"
                   class="flex items-center justify-between rounded-xl border border-gray-200 px-4 py-3 hover:bg-purple-50 hover:border-purple-300 transition">
                    <span class="font-semibold text-gray-700">Criar categoria</span>
                    <span>→</span>
                </a>

                <a href="{{ route('admin.usuarios.create') }}"
                   class="flex items-center justify-between rounded-xl border border-gray-200 px-4 py-3 hover:bg-indigo-50 hover:border-indigo-300 transition">
                    <span class="font-semibold text-gray-700">Criar usuário</span>
                    <span>→</span>
                </a>

                <a href="{{ route('admin.cidades.create') }}"
                   class="flex items-center justify-between rounded-xl border border-gray-200 px-4 py-3 hover:bg-orange-50 hover:border-orange-300 transition">
                    <span class="font-semibold text-gray-700">Criar cidade</span>
                    <span>→</span>
                </a>

                <a href="{{ route('home') }}"
                   class="flex items-center justify-between rounded-xl border border-gray-200 px-4 py-3 hover:bg-gray-50 transition">
                    <span class="font-semibold text-gray-700">Ver loja</span>
                    <span>→</span>
                </a>

            </div>

        </div>

    </div>

    <div class="bg-white rounded-2xl shadow-md p-6 mt-8">
        <h2 class="text-xl font-bold text-gray-800 mb-3">
            Estrutura do Sistema
        </h2>

        <p class="text-gray-600 leading-relaxed">
            O painel administrativo concentra os recursos disponíveis apenas para administradores:
            gerenciamento de usuários, categorias, cursos, fotos dos cursos e cidades de atuação.
            Já funcionalidades como carrinho, endereços, compras e acesso aos cursos adquiridos
            pertencem à área do cliente.
        </p>
    </div>

</div>

@endsection